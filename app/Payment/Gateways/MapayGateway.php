<?php

namespace App\Payment\Gateways;

use App\Contracts\NotifyResult;
use App\Contracts\PaymentResponse;
use App\Exceptions\RuleValidationException;
use App\Payment\AbstractGateway;
use Illuminate\Http\Request;

class MapayGateway extends AbstractGateway
{
    public function gateway(string $payway, string $orderSN): PaymentResponse
    {
        try {
            $this->loadGateWay($orderSN, $payway);

            $parameter = [
                'id' => (int) $this->payGateway->merchant_id,
                'price' => (float) $this->order->actual_price,
                'pay_id' => $this->order->order_sn,
                'param' => $this->payGateway->pay_check,
                'act' => 0,
                'outTime' => 120,
                'page' => 1,
                'return_url' => url('detail-order-sn', ['orderSN' => $this->order->order_sn]),
                'notify_url' => url($this->payGateway->pay_handleroute.'/notify_url'),
                'pay_type' => 0,
                'chart' => 'utf-8',
            ];

            $parameter['type'] = match ($payway) {
                'mqq' => 2,
                'mzfb' => 1,
                default => 3,
            };

            $quri = md5_signquery($parameter, $this->payGateway->merchant_pem);
            $payurl = $this->payGateway->merchant_key.$quri;

            return PaymentResponse::redirectAway($payurl);
        } catch (RuleValidationException $e) {
            return $this->error($e->getMessage());
        }
    }

    public function notifyUrl(Request $request): NotifyResult
    {
        $data = $request->post();
        $order = $this->orderService->detailOrderSN($data['pay_id'] ?? '');
        if (! $order) {
            return NotifyResult::fail;
        }

        $payGateway = $this->payService->detail($order->pay_id);
        if (! $payGateway || $payGateway->pay_handleroute !== '/pay/mapay') {
            return NotifyResult::fail;
        }

        $query = signquery_string($data);
        if (empty($data['pay_no']) || ! hash_equals(md5($query.$payGateway->merchant_pem), (string) ($data['sign'] ?? ''))) {
            $this->logNotifyReject('/pay/mapay', 'sign_mismatch', $data['pay_id'] ?? null);

            return NotifyResult::fail;
        }

        $this->orderProcessService->completedOrder($data['pay_id'], (float) ($data['money'] ?? 0), $data['pay_id'] ?? '');

        return NotifyResult::success;
    }
}
