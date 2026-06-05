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
     * 通用异步通知处理：验证路由 → 完成订单.
     */
    protected function commonNotify(string $orderSN, string $expectedRoute, string $tradeNo, float $amount): NotifyResult
    {
        $order = $this->orderService->detailOrderSN($orderSN);
        if (! $order) {
            return NotifyResult::fail;
        }
        $payGateway = $this->payService->detail($order->pay_id);
        if (! $payGateway) {
            return NotifyResult::fail;
        }
        if ($payGateway->pay_handleroute !== $expectedRoute) {
            return NotifyResult::fail;
        }
        try {
            $this->orderProcessService->completedOrder($orderSN, $amount, $tradeNo);

            return NotifyResult::success;
        } catch (\Exception) {
            return NotifyResult::fail;
        }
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
