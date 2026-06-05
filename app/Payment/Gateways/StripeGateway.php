<?php

namespace App\Payment\Gateways;

use App\Contracts\NotifyResult;
use App\Contracts\PaymentResponse;
use App\Payment\AbstractGateway;
use Illuminate\Http\Request;
use Stripe\Charge;
use Stripe\Stripe;

class StripeGateway extends AbstractGateway
{
    public function gateway(string $payway, string $orderSN): PaymentResponse
    {
        try {
            $this->loadGateWay($orderSN, $payway);
            Stripe::setApiKey($this->payGateway->merchant_id);

            $amount = bcmul((string) $this->order->actual_price, '100', 2);
            $price = $this->order->actual_price;
            $orderid = $this->order->order_sn;
            $pk = $this->payGateway->merchant_id;
            $returnUrl = site_url().$this->payGateway->pay_handleroute.'/return_url/?orderid='.$this->order->order_sn;

            return PaymentResponse::view('payment.stripe', compact('amount', 'price', 'orderid', 'pk', 'returnUrl'));
        } catch (\Exception $e) {
            return $this->error($e->getMessage());
        }
    }

    public function charge(Request $request)
    {
        Stripe::setApiKey($this->payService->detailByCheck('stripe')?->merchant_id ?? '');
        try {
            $token = $request->input('stripeToken');
            Charge::create([
                'amount' => (int) $request->input('amount'),
                'currency' => 'usd',
                'description' => $request->input('orderid'),
                'source' => $token,
            ]);

            return response()->json(['status' => 'success', 'code' => 200]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'fail', 'msg' => $e->getMessage(), 'code' => 500]);
        }
    }

    public function notifyUrl(Request $request): NotifyResult
    {
        return $this->commonNotify(
            $request->input('orderid', ''),
            '/pay/stripe',
            $request->input('trade_no', ''),
            (float) ($request->input('amount', 0) / 100),
        );
    }

    public function returnUrl(Request $request)
    {
        sleep(1);

        return redirect(url('detail-order-sn', ['orderSN' => $request->input('orderid')]));
    }
}
