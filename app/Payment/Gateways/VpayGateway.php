<?php

namespace App\Payment\Gateways;

use App\Contracts\NotifyResult;
use App\Contracts\PaymentResponse;
use App\Exceptions\RuleValidationException;
use App\Payment\AbstractGateway;
use Illuminate\Http\Request;

class VpayGateway extends AbstractGateway
{
    public function gateway(string $payway, string $orderSN): PaymentResponse
    {
        try {
            $this->loadGateWay($orderSN, $payway);

            $parameter = [
                'payId' => date('YmdHis').rand(1, 65535),
                'price' => (float) $this->order->actual_price,
                'param' => $this->order->order_sn,
                'returnUrl' => route('vpay-return', ['order_id' => $this->order->order_sn]),
                'notifyUrl' => url($this->payGateway->pay_handleroute.'/notify_url'),
                'isHtml' => 1,
                'type' => $payway === 'vzfb' ? 2 : 1,
            ];
            $parameter['sign'] = md5($parameter['payId'].$parameter['param'].$parameter['type'].$parameter['price'].$this->payGateway->merchant_id);

            $payurl = $this->payGateway->merchant_pem.'createOrder?'.http_build_query($parameter);

            return PaymentResponse::redirectAway($payurl);
        } catch (RuleValidationException $e) {
            return $this->error($e->getMessage());
        }
    }

    public function notifyUrl(Request $request): NotifyResult
    {
        $data = $request->all();
        $order = $this->orderService->detailOrderSN($data['param'] ?? '');
        if (! $order) {
            return NotifyResult::fail;
        }

        $payGateway = $this->payService->detail($order->pay_id);
        if (! $payGateway || $payGateway->pay_handleroute !== '/pay/vpay') {
            return NotifyResult::fail;
        }

        $sign = md5(
            ($data['payId'] ?? '').($data['param'] ?? '').($data['type'] ?? '')
            .($data['price'] ?? '').($data['reallyPrice'] ?? '').$payGateway->merchant_id
        );

        if (! hash_equals($sign, (string) ($data['sign'] ?? ''))) {
            $this->logNotifyReject('/pay/vpay', 'sign_mismatch', $data['param'] ?? null);

            return NotifyResult::fail;
        }

        $this->orderProcessService->completedOrder($data['param'], (float) ($data['price'] ?? 0), $data['payId'] ?? '');

        return NotifyResult::success;
    }

    public function returnUrl(Request $request)
    {
        sleep(2);

        return redirect(url('detail-order-sn', ['orderSN' => $request->get('order_id')]));
    }
}
