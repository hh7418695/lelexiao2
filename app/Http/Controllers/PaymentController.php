<?php

namespace App\Http\Controllers;

use App\Contracts\PaymentResponseType;
use App\Contracts\ProvidesCustomAck;
use App\Exceptions\RuleValidationException;
use App\Models\Order;
use App\Payment\GatewayRegistry;
use App\Service\OrderProcessService;
use App\Service\OrderService;
use App\Service\PayService;
use Illuminate\Http\Request;

class PaymentController extends BaseController
{
    public function __construct(
        private readonly GatewayRegistry $registry,
        private readonly OrderProcessService $orderProcessService,
        private readonly OrderService $orderService,
        private readonly PayService $payService,
    ) {}

    /**
     * 统一支付入口 — 路由到对应 Gateway.
     */
    public function gateway(string $payway, string $orderSN)
    {
        try {
            $gateway = $this->registry->resolve($payway);
            $response = $gateway->gateway($payway, $orderSN);

            return match ($response->type) {
                PaymentResponseType::View => $this->render(
                    $response->data['template'],
                    $response->data['data'],
                    $response->data['pageTitle'] ?? ''
                ),
                PaymentResponseType::Redirect => redirect($response->data),
                PaymentResponseType::RedirectAway => redirect()->away($response->data),
                PaymentResponseType::Html => $response->data,
                PaymentResponseType::Raw => $response->data,
            };
        } catch (RuleValidationException $e) {
            return $this->err($e->getMessage());
        }
    }

    /**
     * 统一异步通知入口.
     */
    public function notify(string $payway, Request $request)
    {
        try {
            $gateway = $this->registry->resolve($payway);
            $result = $gateway->notifyUrl($request);

            // 需自定义 ACK 格式的网关（如微信 v3 JSON）优先走其应答
            if ($gateway instanceof ProvidesCustomAck) {
                return $gateway->ackResponse($result);
            }

            return $result->value;
        } catch (\Exception) {
            return 'fail';
        }
    }

    /**
     * 支付网关跳转 — 处理零元订单 + 路由转发.
     */
    public function redirectGateway(string $handle, string $payway, string $orderSN)
    {
        try {
            // 防开放重定向：仅允许已知支付路径
            $decoded = urldecode($handle);
            if (! preg_match('#^/pay/[a-z]+$#', $decoded)) {
                return $this->err(__('lelexiao.prompt.server_illegal_request'));
            }

            $order = $this->orderService->detailOrderSN($orderSN);
            if (! $order) {
                return $this->err(__('lelexiao.prompt.order_does_not_exist'));
            }
            if ($order->status == Order::STATUS_EXPIRED) {
                return $this->err(__('lelexiao.prompt.order_is_expired'));
            }
            if ($order->status > Order::STATUS_WAIT_PAY) {
                return $this->err(__('lelexiao.prompt.order_already_paid'));
            }

            if (bccomp((string) $order->actual_price, '0.00', 2) == 0) {
                $this->orderProcessService->completedOrder($order->order_sn, 0.00);

                return redirect(url('detail-order-sn', ['orderSN' => $order->order_sn]));
            }

            return redirect(url($decoded, ['payway' => $payway, 'orderSN' => $orderSN]));
        } catch (RuleValidationException $e) {
            return $this->err($e->getMessage());
        }
    }

    // === Stripe ===
    public function stripeCharge(Request $request)
    {
        return $this->registry->resolve('stripe')->charge($request);
    }

    public function stripeReturn(Request $request)
    {
        return $this->registry->resolve('stripe')->returnUrl($request);
    }

    // === Return URL handlers ===
    public function paysapiReturn(Request $request)
    {
        return $this->registry->resolve('pswx')->returnUrl($request);
    }

    public function yipayReturn(Request $request)
    {
        return $this->registry->resolve('yipay')->returnUrl($request);
    }

    public function paypalReturn(Request $request)
    {
        return $this->registry->resolve('paypal')->returnUrl($request);
    }

    public function vpayReturn(Request $request)
    {
        return $this->registry->resolve('vwx')->returnUrl($request);
    }

    public function epusdtReturn(Request $request)
    {
        return $this->registry->resolve('epusdt')->returnUrl($request);
    }

    // === Test ===
    public function testAlipaySuccess(string $orderSN)
    {
        $order = $this->orderService->detailOrderSN($orderSN);
        if (! $order) {
            return 'error';
        }
        try {
            $this->orderProcessService->completedOrder($orderSN, $order->actual_price, 'TEST'.time());

            return 'success';
        } catch (\Exception) {
            return 'fail';
        }
    }
}
