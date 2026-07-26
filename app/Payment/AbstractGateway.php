<?php

namespace App\Payment;

use App\Contracts\NotifyResult;
use App\Contracts\PaymentGatewayInterface;
use App\Contracts\PaymentResponse;
use App\Exceptions\RuleValidationException;
use App\Models\Order;
use App\Models\Pay;
use App\Service\OrderProcessService;
use App\Service\OrderService;
use App\Service\PayService;
use Illuminate\Support\Facades\Log;

abstract class AbstractGateway implements PaymentGatewayInterface
{
    protected ?Pay $payGateway = null;

    protected ?Order $order = null;

    public function __construct(
        protected readonly OrderService $orderService,
        protected readonly PayService $payService,
        protected readonly OrderProcessService $orderProcessService,
    ) {}

    /**
     * 加载支付网关和订单.
     */
    protected function loadGateWay(string $orderSN, string $payCheck): void
    {
        $this->order = $this->orderService->detailOrderSN($orderSN);
        if (! $this->order) {
            throw new RuleValidationException(__('lelexiao.prompt.order_does_not_exist'));
        }
        if ($this->order->status == Order::STATUS_EXPIRED) {
            throw new RuleValidationException(__('lelexiao.prompt.order_is_expired'));
        }
        if ($this->order->status > Order::STATUS_WAIT_PAY) {
            throw new RuleValidationException(__('lelexiao.prompt.order_already_paid'));
        }

        $this->payGateway = $this->payService->detailByCheck($payCheck);
        if (! $this->payGateway) {
            throw new RuleValidationException(__('lelexiao.prompt.pay_gateway_does_not_exist'));
        }

        $this->order->pay_id = $this->payGateway->id;
        $this->order->save();
    }

    /**
     * 通用异步通知处理：定位订单/网关 → 验签 → 完成订单.
     *
     * @param  callable|null  $verify  签名校验闭包 fn(Pay $payGateway, Order $order): bool；
     *                                 返回 false 视为验签失败。异步通知必须传入，否则可被伪造。
     */
    protected function commonNotify(
        string $orderSN,
        string $expectedRoute,
        string $tradeNo,
        float $amount,
        ?callable $verify = null,
    ): NotifyResult {
        $order = $this->orderService->detailOrderSN($orderSN);
        if (! $order) {
            Log::warning('payment.notify order not found', ['route' => $expectedRoute, 'order_sn' => $orderSN]);

            return NotifyResult::fail;
        }
        $payGateway = $this->payService->detail($order->pay_id);
        if (! $payGateway || $payGateway->pay_handleroute !== $expectedRoute) {
            Log::warning('payment.notify gateway mismatch', ['route' => $expectedRoute, 'order_sn' => $orderSN]);

            return NotifyResult::fail;
        }
        if ($verify !== null && ! $verify($payGateway, $order)) {
            Log::warning('payment.notify signature verify failed', ['route' => $expectedRoute, 'order_sn' => $orderSN]);

            return NotifyResult::fail;
        }
        try {
            $this->orderProcessService->completedOrder($orderSN, $amount, $tradeNo);

            return NotifyResult::success;
        } catch (\Throwable $e) {
            Log::error('payment.notify complete failed', [
                'route' => $expectedRoute,
                'order_sn' => $orderSN,
                'error' => $e->getMessage(),
            ]);

            return NotifyResult::fail;
        }
    }

    /**
     * 记录一次异步通知被拒绝（验签失败、订单/网关不匹配等）.
     */
    protected function logNotifyReject(string $route, string $reason, ?string $orderSN = null): void
    {
        Log::warning('payment.notify rejected', [
            'route' => $route,
            'reason' => $reason,
            'order_sn' => $orderSN,
        ]);
    }

    /**
     * 渲染二维码支付页面.
     */
    protected function renderQrPay(array $result): PaymentResponse
    {
        return PaymentResponse::view('static_pages/qrpay', $result, __('lelexiao.scan_qrcode_to_pay'));
    }

    /**
     * 渲染错误页面.
     */
    protected function error(string $message): PaymentResponse
    {
        return PaymentResponse::view('errors/error', [
            'title' => __('lelexiao.error_title'),
            'content' => $message,
            'url' => '',
        ]);
    }
}
