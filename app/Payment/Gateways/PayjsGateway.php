<?php

namespace App\Payment\Gateways;

use App\Contracts\NotifyResult;
use App\Contracts\PaymentResponse;
use App\Exceptions\RuleValidationException;
use App\Payment\AbstractGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PayjsGateway extends AbstractGateway
{
    public function gateway(string $payway, string $orderSN): PaymentResponse
    {
        try {
            $this->loadGateWay($orderSN, $payway);

            $data = [
                'body' => $this->order->order_sn,
                'total_fee' => bcmul((string) $this->order->actual_price, '100', 0),
                'out_trade_no' => $this->order->order_sn,
                'notify_url' => url($this->payGateway->pay_handleroute.'/notify_url'),
                'mchid' => $this->payGateway->merchant_id,
            ];
            $data['sign'] = $this->sign($data, $this->payGateway->merchant_pem);

            $response = Http::asForm()->post('https://payjs.cn/api/native', $data);
            $payres = $response->json();

            if (($payres['return_code'] ?? 0) != 1) {
                throw new RuleValidationException($payres['return_msg'] ?? 'Payjs error');
            }

            return $this->renderQrPay([
                'payname' => $this->payGateway->pay_name,
                'actual_price' => (float) $this->order->actual_price,
                'orderid' => $this->order->order_sn,
                'qr_code' => $payres['code_url'],
            ]);
        } catch (RuleValidationException $e) {
            return $this->error($e->getMessage());
        }
    }

    public function notifyUrl(Request $request): NotifyResult
    {
        $orderSN = $request->input('out_trade_no');
        $order = $this->orderService->detailOrderSN($orderSN);
        if (! $order) {
            return NotifyResult::error;
        }

        $payGateway = $this->payService->detail($order->pay_id);
        if (! $payGateway || $payGateway->pay_handleroute !== '/pay/payjs') {
            return NotifyResult::fail;
        }

        $notifyData = $request->all();
        $sign = $this->sign($notifyData, $payGateway->merchant_pem);
        if (! hash_equals($sign, (string) ($notifyData['sign'] ?? ''))) {
            $this->logNotifyReject('/pay/payjs', 'sign_mismatch', $orderSN);

            return NotifyResult::fail;
        }

        $totalFee = bcdiv((string) ($notifyData['total_fee'] ?? 0), '100', 2);
        $this->orderProcessService->completedOrder($notifyData['out_trade_no'], (float) $totalFee, $notifyData['payjs_order_id'] ?? '');

        return NotifyResult::success;
    }

    private function sign(array $data, string $key): string
    {
        ksort($data);
        $str = '';
        foreach ($data as $k => $v) {
            if ($k === 'sign' || $v === '') {
                continue;
            }
            $str .= "$k=$v&";
        }
        $str .= 'key='.$key;

        return strtoupper(md5($str));
    }
}
