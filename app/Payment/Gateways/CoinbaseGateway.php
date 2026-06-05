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
        $data = $request->all();
        $orderSN = $data['event']['data']['metadata']['customer_id'] ?? '';
        $tradeNo = $data['event']['data']['id'] ?? '';

        return $this->commonNotify($orderSN, '/pay/coinbase', $tradeNo, $this->orderService->detailOrderSN($orderSN)?->actual_price ?? 0);
    }
}
