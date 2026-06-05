<?php

namespace App\Payment\Gateways;

use App\Contracts\NotifyResult;
use App\Contracts\PaymentResponse;
use App\Exceptions\RuleValidationException;
use App\Models\Order;
use App\Payment\AbstractGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PaypalGateway extends AbstractGateway
{
    private const CURRENCY = 'USD';

    public function gateway(string $payway, string $orderSN): PaymentResponse
    {
        try {
            $this->loadGateWay($orderSN, $payway);

            $clientId = $this->payGateway->merchant_key;
            $secret = $this->payGateway->merchant_pem;
            $total = number_format($this->convertCnyToUsd((float) $this->order->actual_price), 2, '.', '');

            // Get access token
            $tokenRes = Http::asForm()->withBasicAuth($clientId, $secret)
                ->post('https://api-m.paypal.com/v1/oauth2/token', ['grant_type' => 'client_credentials']);

            $accessToken = $tokenRes->json('access_token');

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
                ->post('https://api-m.paypal.com/v2/checkout/orders', $orderData);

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
        /** PayPal IPN/webhook — mark order as completed via returnUrl callback flow */
        return NotifyResult::success;
    }

    public function returnUrl(Request $request)
    {
        $oid = $request->get('order_id');
        $order = $this->orderService->detailOrderSN($oid);
        if ($order && $order->status == Order::STATUS_WAIT_PAY) {
            $this->orderProcessService->completedOrder($oid, $order->actual_price, 'paypal_'.time());
        }
        sleep(1);

        return redirect(url('detail-order-sn', ['orderSN' => $oid]));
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
