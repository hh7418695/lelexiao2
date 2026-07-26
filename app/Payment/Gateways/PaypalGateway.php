<?php

namespace App\Payment\Gateways;

use App\Contracts\NotifyResult;
use App\Contracts\PaymentResponse;
use App\Exceptions\RuleValidationException;
use App\Models\Order;
use App\Models\Pay;
use App\Payment\AbstractGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaypalGateway extends AbstractGateway
{
    private const CURRENCY = 'USD';

    private const API_BASE = 'https://api-m.paypal.com';

    public function gateway(string $payway, string $orderSN): PaymentResponse
    {
        try {
            $this->loadGateWay($orderSN, $payway);

            $total = number_format($this->convertCnyToUsd((float) $this->order->actual_price), 2, '.', '');

            $accessToken = $this->accessToken($this->payGateway);

            $orderData = [
                'intent' => 'CAPTURE',
                'purchase_units' => [[
                    'amount' => ['currency_code' => self::CURRENCY, 'value' => $total],
                    'description' => $this->order->title,
                ]],
                'application_context' => [
                    'return_url' => route('paypal-return').'?order_id='.$this->order->order_sn,
                    'cancel_url' => url('detail-order-sn', ['orderSN' => $this->order->order_sn]),
                ],
            ];

            $response = Http::withToken($accessToken)
                ->post(self::API_BASE.'/v2/checkout/orders', $orderData);

            $paypalOrder = $response->json();

            foreach (($paypalOrder['links'] ?? []) as $link) {
                if ($link['rel'] === 'approve') {
                    return PaymentResponse::redirectAway($link['href']);
                }
            }

            throw new RuleValidationException('PayPal: no approval URL');
        } catch (RuleValidationException $e) {
            return $this->error($e->getMessage());
        } catch (\Exception $e) {
            return $this->error('PayPal error: '.$e->getMessage());
        }
    }

    public function notifyUrl(Request $request): NotifyResult
    {
        // 完成动作由 returnUrl 中的服务端 capture 权威确认；
        // 该端点未做 Webhook 验签，禁止其完成订单以防伪造。
        return NotifyResult::fail;
    }

    public function returnUrl(Request $request)
    {
        $orderSN = (string) $request->get('order_id');
        // PayPal 回跳时追加的订单 token，是服务端向 PayPal 核实/捕获款项的唯一凭据
        $token = (string) $request->get('token');

        $order = $this->orderService->detailOrderSN($orderSN);
        if ($order && $order->status == Order::STATUS_WAIT_PAY && $token !== '') {
            $payGateway = $this->payService->detail($order->pay_id);
            if ($payGateway) {
                $this->captureAndComplete($payGateway, $order, $token);
            }
        }

        return redirect(url('detail-order-sn', ['orderSN' => $orderSN]));
    }

    /**
     * 向 PayPal 捕获款项并在确认 COMPLETED 后完成订单.
     */
    private function captureAndComplete(Pay $payGateway, Order $order, string $token): void
    {
        try {
            $accessToken = $this->accessToken($payGateway);
            $res = Http::withToken($accessToken)
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post(self::API_BASE."/v2/checkout/orders/{$token}/capture");

            $body = $res->json();
            if (($body['status'] ?? '') !== 'COMPLETED') {
                Log::warning('paypal.capture not completed', ['order_sn' => $order->order_sn, 'status' => $body['status'] ?? null]);

                return;
            }

            $tradeNo = $body['purchase_units'][0]['payments']['captures'][0]['id'] ?? ('paypal_'.$token);
            // 金额用订单自身价，与 completedOrder 内部校验一致；真正的安全性来自 PayPal 的 capture 确认
            $this->orderProcessService->completedOrder($order->order_sn, (float) $order->actual_price, $tradeNo);
        } catch (\Throwable $e) {
            Log::error('paypal.capture failed', ['order_sn' => $order->order_sn, 'error' => $e->getMessage()]);
        }
    }

    /**
     * 获取 PayPal 访问令牌.
     */
    private function accessToken(Pay $payGateway): string
    {
        $res = Http::asForm()
            ->withBasicAuth($payGateway->merchant_key, $payGateway->merchant_pem)
            ->post(self::API_BASE.'/v1/oauth2/token', ['grant_type' => 'client_credentials']);

        return (string) $res->json('access_token');
    }

    private function convertCnyToUsd(float $cny): float
    {
        try {
            $res = Http::timeout(5)->get('https://api.exchangerate-api.com/v4/latest/CNY');
            $rate = (float) ($res->json('rates.USD') ?? 0.14);

            return $cny * $rate;
        } catch (\Exception) {
            return $cny * 0.14;
        }
    }
}
