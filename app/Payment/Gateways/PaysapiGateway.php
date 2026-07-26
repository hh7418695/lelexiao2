<?php

namespace App\Payment\Gateways;

use App\Contracts\NotifyResult;
use App\Contracts\PaymentResponse;
use App\Exceptions\RuleValidationException;
use App\Payment\AbstractGateway;
use Illuminate\Http\Request;

class PaysapiGateway extends AbstractGateway
{
    private const PAY_URI = 'https://pay.bearsoftware.net.cn/';

    public function gateway(string $payway, string $orderSN): PaymentResponse
    {
        try {
            $this->loadGateWay($orderSN, $payway);

            $price = (float) $this->order->actual_price;
            $orderuid = $this->order->email;
            $goodsname = $this->order->order_sn;
            $orderid = $this->order->order_sn;
            $uid = $this->payGateway->merchant_id;
            $token = $this->payGateway->merchant_pem;
            $returnUrl = route('paysapi-return', ['order_id' => $this->order->order_sn]);
            $notifyUrl = url($this->payGateway->pay_handleroute.'/notify_url');
            $istype = $payway === 'pszfb' ? 1 : 2;
            $key = md5($goodsname.$istype.$notifyUrl.$orderid.$orderuid.$price.$returnUrl.$token.$uid);

            $html = view('payment.paysapi-auto-submit', compact(
                'goodsname', 'istype', 'key', 'notifyUrl', 'orderid', 'orderuid', 'price', 'returnUrl', 'uid'
            ))->render();

            return PaymentResponse::html($html);
        } catch (RuleValidationException $e) {
            return $this->error($e->getMessage());
        }
    }

    public function notifyUrl(Request $request): NotifyResult
    {
        $data = $request->post();
        $order = $this->orderService->detailOrderSN($data['orderid'] ?? '');
        if (! $order) {
            return NotifyResult::error;
        }

        $payGateway = $this->payService->detail($order->pay_id);
        if (! $payGateway || $payGateway->pay_handleroute !== '/pay/paysapi') {
            return NotifyResult::error;
        }

        $temps = md5(($data['orderid'] ?? '').($data['orderuid'] ?? '').($data['paysapi_id'] ?? '').($data['price'] ?? '').($data['realprice'] ?? '').$payGateway->merchant_pem);
        if (! hash_equals($temps, (string) ($data['key'] ?? ''))) {
            $this->logNotifyReject('/pay/paysapi', 'key_mismatch', $data['orderid'] ?? null);

            return NotifyResult::fail;
        }

        $this->orderProcessService->completedOrder($data['orderid'], (float) ($data['price'] ?? 0), $data['paysapi_id'] ?? '');

        return NotifyResult::success;
    }

    public function returnUrl(Request $request)
    {
        sleep(1);

        return redirect(url('detail-order-sn', ['orderSN' => $request->input('order_id')]));
    }
}
