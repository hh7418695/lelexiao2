<?php

namespace App\Http\Controllers;

use App\Exceptions\RuleValidationException;
use App\Models\Order;
use App\Service\OrderProcessService;
use App\Service\OrderService;
use App\Service\PayService;

class PayController extends BaseController
{
    /** 支付网关 */
    protected $payGateway;

    /** 订单 */
    protected $order;

    public function __construct(
        protected readonly OrderService $orderService,
        protected readonly PayService $payService,
        protected readonly OrderProcessService $orderProcessService,
    ) {}

    /**
     * 订单检测.
     *
     * @throws RuleValidationException
     */
    public function checkOrder(string $orderSN): void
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
    }

    /**
     * 加载支付网关.
     *
     * @throws RuleValidationException
     */
    public function loadGateWay(string $orderSN, string $payCheck): void
    {
        $this->checkOrder($orderSN);
        $this->payGateway = $this->payService->detailByCheck($payCheck);
        if (! $this->payGateway) {
            throw new RuleValidationException(__('lelexiao.prompt.pay_gateway_does_not_exist'));
        }
        $this->order->pay_id = $this->payGateway->id;
        $this->order->save();
    }

    /**
     * 网关处理.
     */
    public function redirectGateway(string $handle, string $payway, string $orderSN)
    {
        try {
            $this->checkOrder($orderSN);

            if (bccomp((string) $this->order->actual_price, '0.00', 2) == 0) {
                $this->orderProcessService->completedOrder($this->order->order_sn, 0.00);

                return redirect(url('detail-order-sn', ['orderSN' => $this->order->order_sn]));
            }

            return redirect(url(urldecode($handle), ['payway' => $payway, 'orderSN' => $orderSN]));
        } catch (RuleValidationException $e) {
            return $this->err($e->getMessage());
        }
    }
}
