<?php

namespace App\Payment\Gateways;

use App\Contracts\NotifyResult;
use App\Contracts\PaymentResponse;
use App\Exceptions\RuleValidationException;
use App\Payment\AbstractGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class EpusdtGateway extends AbstractGateway
{
    public function gateway(string $payway, string $orderSN): PaymentResponse
    {
        try {
            $this->loadGateWay($orderSN, $payway);

            $parameter = [
                'amount' => (float) $this->order->actual_price,
                'order_id' => $this->order->order_sn,
                'redirect_url' => route('epusdt-return', ['order_id' => $this->order->order_sn]),
                'notify_url' => url($this->payGateway->pay_handleroute.'/notify_url'),
            ];
            $parameter['signature'] = $this->sign($parameter, $this->payGateway->merchant_id);

            $response = Http::timeout(10)->connectTimeout(5)
                ->post($this->payGateway->merchant_pem, $parameter);

            $body = $response->json();
            if (($body['status_code'] ?? 0) !== 200) {
                return $this->error(__('lelexiao.prompt.abnormal_payment_channel').($body['message'] ?? ''));
            }

            return PaymentResponse::redirectAway($body['data']['payment_url']);
        } catch (RuleValidationException $e) {
            return $this->error($e->getMessage());
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function notifyUrl(Request $request): NotifyResult
    {
        $data = $request->all();
        $orderSN = $data['order_id'] ?? '';
        $order = $this->orderService->detailOrderSN($orderSN);
        if (! $order) {
            return NotifyResult::fail;
        }

        $payGateway = $this->payService->detail($order->pay_id);
        if (! $payGateway || $payGateway->pay_handleroute !== '/pay/epusdt') {
            return NotifyResult::fail;
        }

        $signature = $this->sign($data, $payGateway->merchant_id);
        if (! hash_equals($signature, (string) ($data['signature'] ?? ''))) {
            $this->logNotifyReject('/pay/epusdt', 'sign_mismatch', $orderSN);

            return NotifyResult::fail;
        }

        $this->orderProcessService->completedOrder($data['order_id'], (float) ($data['amount'] ?? 0), $data['trade_id'] ?? '');

        return NotifyResult::ok;
    }

    private function sign(array $parameter, string $signKey): string
    {
        ksort($parameter);
        $sign = '';
        foreach ($parameter as $key => $val) {
            if ($val === '' || $key === 'signature') {
                continue;
            }
            if ($sign !== '') {
                $sign .= '&';
            }
            $sign .= "$key=$val";
        }

        return md5($sign.$signKey);
    }
}
