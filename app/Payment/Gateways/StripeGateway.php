<?php

namespace App\Payment\Gateways;

use App\Contracts\NotifyResult;
use App\Contracts\PaymentResponse;
use App\Models\Order;
use App\Payment\AbstractGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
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
        $orderSN = (string) $request->input('orderid');
        $order = $this->orderService->detailOrderSN($orderSN);
        if (! $order || $order->status != Order::STATUS_WAIT_PAY) {
            return response()->json(['status' => 'fail', 'msg' => __('lelexiao.prompt.order_does_not_exist'), 'code' => 400]);
        }

        $payGateway = $this->payService->detailByCheck('stripe');
        if (! $payGateway) {
            return response()->json(['status' => 'fail', 'msg' => __('lelexiao.prompt.pay_gateway_does_not_exist'), 'code' => 400]);
        }

        Stripe::setApiKey($payGateway->merchant_id);
        try {
            // 金额一律由服务端按订单价计算，禁止采信客户端传入的 amount
            $amount = (int) bcmul((string) $order->actual_price, '100', 0);
            $charge = Charge::create([
                'amount' => $amount,
                'currency' => 'usd',
                'description' => $order->order_sn,
                'source' => $request->input('stripeToken'),
            ]);

            // Stripe 已确认扣款，权威完成订单（金额用订单自身价，与 completedOrder 内部校验一致）
            $this->orderProcessService->completedOrder($order->order_sn, (float) $order->actual_price, $charge->id);

            return response()->json(['status' => 'success', 'code' => 200]);
        } catch (\Throwable $e) {
            Log::error('stripe.charge failed', ['order_sn' => $orderSN, 'error' => $e->getMessage()]);

            return response()->json(['status' => 'fail', 'msg' => $e->getMessage(), 'code' => 500]);
        }
    }

    public function notifyUrl(Request $request): NotifyResult
    {
        // 订单完成在 charge() 内由 Stripe 确认后同步完成；
        // 异步通知端点无签名校验，禁止其完成订单以防伪造。
        return NotifyResult::fail;
    }

    public function returnUrl(Request $request)
    {
        return redirect(url('detail-order-sn', ['orderSN' => $request->input('orderid')]));
    }
}
