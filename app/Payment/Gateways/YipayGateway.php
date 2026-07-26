<?php

namespace App\Payment\Gateways;

use App\Contracts\NotifyResult;
use App\Contracts\PaymentResponse;
use App\Exceptions\RuleValidationException;
use App\Payment\AbstractGateway;
use Illuminate\Http\Request;

class YipayGateway extends AbstractGateway
{
    public function gateway(string $payway, string $orderSN): PaymentResponse
    {
        try {
            $this->loadGateWay($orderSN, $payway);

            $parameter = [
                'pid' => $this->payGateway->merchant_id,
                'type' => $payway,
                'out_trade_no' => $this->order->order_sn,
                'return_url' => route('yipay-return', ['order_id' => $this->order->order_sn]),
                'notify_url' => url($this->payGateway->pay_handleroute.'/notify_url'),
                'name' => $this->order->order_sn,
                'money' => (float) $this->order->actual_price,
                'sign_type' => 'MD5',
            ];
            $parameter['sign'] = $this->sign($parameter, $this->payGateway->merchant_pem);

            $html = "<form id='alipaysubmit' name='alipaysubmit' action='".$this->payGateway->merchant_key."' method='get'>";
            foreach ($parameter as $key => $val) {
                $html .= "<input type='hidden' name='".$key."' value='".$val."'/>";
            }
            $html .= "<input type='submit' value=''></form>";
            $html .= "<script>document.forms['alipaysubmit'].submit();</script>";

            return PaymentResponse::html($html);
        } catch (RuleValidationException $e) {
            return $this->error($e->getMessage());
        }
    }

    public function notifyUrl(Request $request): NotifyResult
    {
        $data = $request->all();
        $order = $this->orderService->detailOrderSN($data['out_trade_no'] ?? '');
        if (! $order) {
            return NotifyResult::fail;
        }

        $payGateway = $this->payService->detail($order->pay_id);
        if (! $payGateway || $payGateway->pay_handleroute !== '/pay/yipay') {
            return NotifyResult::fail;
        }

        $sign = $this->sign($data, $payGateway->merchant_pem);
        if (empty($data['trade_no']) || ! hash_equals($sign, (string) ($data['sign'] ?? ''))) {
            $this->logNotifyReject('/pay/yipay', 'sign_mismatch', $data['out_trade_no'] ?? null);

            return NotifyResult::fail;
        }

        $this->orderProcessService->completedOrder($data['out_trade_no'], (float) ($data['money'] ?? 0), $data['trade_no']);

        return NotifyResult::success;
    }

    public function returnUrl(Request $request)
    {
        sleep(2);

        return redirect(url('detail-order-sn', ['orderSN' => $request->get('order_id')]));
    }

    private function sign(array $parameter, string $key): string
    {
        ksort($parameter);
        $sign = '';
        foreach ($parameter as $k => $v) {
            if ($k === 'sign' || $k === 'sign_type' || $v === '') {
                continue;
            }
            if ($sign !== '') {
                $sign .= '&';
            }
            $sign .= "$k=$v";
        }

        return md5($sign.$key);
    }
}
