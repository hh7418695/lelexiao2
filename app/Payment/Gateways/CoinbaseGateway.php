<?php

namespace App\Payment\Gateways;

use App\Contracts\NotifyResult;
use App\Contracts\PaymentResponse;
use App\Exceptions\RuleValidationException;
use App\Payment\AbstractGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CoinbaseGateway extends AbstractGateway
{
    public function gateway(string $payway, string $orderSN): PaymentResponse
    {
        try {
            $this->loadGateWay($orderSN, $payway);

            $priceAmount = sprintf('%.2f', (float) $this->order->actual_price);
            $fees = (float) ($this->payGateway->merchant_id ?: 0);
            if ($fees > 0.00) {
                $priceAmount = (string) ((float) $priceAmount * (1.00 + $fees));
            }

            $response = Http::timeout(10)->connectTimeout(5)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'X-CC-Api-Key' => $this->payGateway->merchant_key,
                    'X-CC-Version' => '2018-03-22',
                ])
                ->post('https://api.commerce.coinbase.com/charges', [
                    'name' => $this->order->title,
                    'description' => $this->order->title.'需付款'.$priceAmount.'元',
                    'pricing_type' => 'fixed_price',
                    'local_price' => ['amount' => (string) $priceAmount, 'currency' => 'CNY'],
                    'metadata' => ['customer_id' => $this->order->order_sn, 'customer_name' => $this->order->title],
                    'redirect_url' => url('detail-order-sn', ['orderSN' => $this->order->order_sn]),
                    'cancel_url' => url('detail-order-sn', ['orderSN' => $this->order->order_sn]),
                ]);

            $data = $response->json();
            $url = $data['data']['hosted_url'] ?? '';
            if ($url) {
                return PaymentResponse::redirectAway($url);
            }
            throw new RuleValidationException('Coinbase: no hosted_url');
        } catch (RuleValidationException $e) {
            return $this->error($e->getMessage());
        } catch (\Exception $e) {
            return $this->error('Coinbase error: '.$e->getMessage());
        }
    }

    public function notifyUrl(Request $request): NotifyResult
    {
        // 原始请求体用于 HMAC 验签，必须在任何解析之前取得
        $rawBody = $request->getContent();
        $signature = (string) $request->header('X-CC-Webhook-Signature', '');

        $data = $request->json()->all();
        $event = $data['event'] ?? [];

        // 仅在最终确认事件发货，忽略 created/pending/failed 等
        if (! in_array($event['type'] ?? '', ['charge:confirmed', 'charge:resolved'], true)) {
            return NotifyResult::fail;
        }

        $orderSN = $event['data']['metadata']['customer_id'] ?? '';
        $tradeNo = $event['data']['id'] ?? '';
        $amount = (float) ($this->orderService->detailOrderSN($orderSN)?->actual_price ?? 0);

        return $this->commonNotify(
            $orderSN,
            '/pay/coinbase',
            $tradeNo,
            $amount,
            // Coinbase Commerce Webhook shared secret 存放于 merchant_pem 字段
            fn ($payGateway) => $this->verifyWebhook($rawBody, $signature, (string) $payGateway->merchant_pem),
        );
    }

    /**
     * 校验 Coinbase Commerce Webhook 签名（HMAC-SHA256）.
     */
    private function verifyWebhook(string $rawBody, string $signature, string $sharedSecret): bool
    {
        if ($sharedSecret === '' || $signature === '') {
            return false;
        }

        return hash_equals(hash_hmac('sha256', $rawBody, $sharedSecret), $signature);
    }
}
