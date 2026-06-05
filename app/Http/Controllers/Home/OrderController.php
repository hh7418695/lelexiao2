<?php

namespace App\Http\Controllers\Home;

use App\DTO\CreateOrderRequest;
use App\Exceptions\RuleValidationException;
use App\Http\Controllers\BaseController;
use App\Models\BaseModel;
use App\Models\Order;
use App\Service\OrderProcessService;
use App\Service\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class OrderController extends BaseController
{
    public function __construct(
        private readonly OrderService $orderService,
        private readonly OrderProcessService $orderProcessService,
    ) {}

    /**
     * 创建订单.
     */
    public function createOrder(Request $request)
    {
        try {
            $this->orderService->validatorCreateOrder($request);
            $goods = $this->orderService->validatorGoods($request);
            $this->orderService->validatorLoopCarmis($request);
            $coupon = $this->orderService->validatorCoupon($request);
            $otherIpt = $this->orderService->validatorChargeInput($goods, $request);

            $dto = new CreateOrderRequest(
                goods: $goods,
                buyAmount: (int) $request->input('by_amount'),
                payID: (int) $request->input('payway'),
                email: $request->input('email'),
                searchPwd: $request->input('search_pwd', ''),
                buyIP: $request->getClientIp(),
                coupon: $coupon,
                otherIpt: $otherIpt,
            );

            $order = $this->orderProcessService->createOrder($dto);
            $this->queueCookie($order->order_sn);

            return redirect(url('/bill', ['orderSN' => $order->order_sn]));
        } catch (RuleValidationException $e) {
            return $this->err($e->getMessage());
        }
    }

    /**
     * 设置订单cookie.
     */
    private function queueCookie(string $orderSN): void
    {
        $cookies = Cookie::get('lelexiao_orders');
        $orderSNS = json_decode((string) $cookies, true);

        if (! is_array($orderSNS)) {
            $orderSNS = [];
        }

        array_unshift($orderSNS, $orderSN);
        $orderSNS = array_values(array_unique($orderSNS));
        $orderSNS = array_slice($orderSNS, 0, 5);

        Cookie::queue('lelexiao_orders', json_encode($orderSNS), 60 * 24 * 30);
    }

    /**
     * 结账.
     */
    public function bill(string $orderSN)
    {
        $order = $this->orderService->detailOrderSN($orderSN);
        if (empty($order)) {
            return $this->err(__('lelexiao.prompt.order_does_not_exist'));
        }
        if ($order->status == Order::STATUS_EXPIRED) {
            return $this->err(__('lelexiao.prompt.order_is_expired'));
        }

        return $this->render('static_pages/bill', $order, __('lelexiao.page-title.bill'));
    }

    /**
     * 订单状态监测.
     */
    public function checkOrderStatus(string $orderSN)
    {
        $order = $this->orderService->detailOrderSN($orderSN);
        if (! $order || $order->status == Order::STATUS_EXPIRED) {
            return response()->json(['msg' => 'expired', 'code' => 400001]);
        }
        if ($order->status == Order::STATUS_WAIT_PAY) {
            return response()->json(['msg' => 'wait....', 'code' => 400000]);
        }

        return response()->json(['msg' => 'success', 'code' => 200]);
    }

    /**
     * 通过订单号展示订单详情.
     */
    public function detailOrderSN(string $orderSN)
    {
        // 订单号格式校验：仅允许字母数字，长度 6-50
        if (! preg_match('/^[A-Za-z0-9]{6,50}$/', $orderSN)) {
            return $this->err(__('lelexiao.prompt.order_does_not_exist'));
        }
        $order = $this->orderService->detailOrderSN($orderSN);
        if (! $order) {
            return $this->err(__('lelexiao.prompt.order_does_not_exist'));
        }

        return $this->render('static_pages/orderinfo', ['orders' => [$order]], __('lelexiao.page-title.order-detail'));
    }

    /**
     * 订单号查询.
     */
    public function searchOrderBySN(Request $request)
    {
        return $this->detailOrderSN($request->input('order_sn', ''));
    }

    /**
     * 通过邮箱查询.
     */
    public function searchOrderByEmail(Request $request)
    {
        $email = trim($request->input('email', ''));
        if (
            ! filter_var($email, FILTER_VALIDATE_EMAIL)
            || (
                lelexiao_config_get('is_open_search_pwd', BaseModel::STATUS_CLOSE) == BaseModel::STATUS_OPEN
                && ! $request->has('search_pwd')
            )
        ) {
            return $this->err(__('lelexiao.prompt.server_illegal_request'));
        }
        $orders = $this->orderService->withEmailAndPassword($email, $request->input('search_pwd', ''));
        if (! $orders) {
            return $this->err(__('lelexiao.prompt.no_related_order_found'));
        }

        return $this->render('static_pages/orderinfo', ['orders' => $orders], __('lelexiao.page-title.order-detail'));
    }

    /**
     * 通过浏览器缓存查询.
     */
    public function searchOrderByBrowser(Request $request)
    {
        $cookies = Cookie::get('lelexiao_orders');
        if (empty($cookies)) {
            return $this->err(__('lelexiao.prompt.no_related_order_found_for_cache'));
        }
        $orderSNS = json_decode($cookies, true);
        if (! is_array($orderSNS) || empty($orderSNS)) {
            return $this->err(__('lelexiao.prompt.no_related_order_found_for_cache'));
        }

        $orderSNS = array_slice(array_values(array_unique($orderSNS)), 0, 5);
        $orders = $this->orderService->byOrderSNS($orderSNS);

        return $this->render('static_pages/orderinfo', ['orders' => $orders], __('lelexiao.page-title.order-detail'));
    }

    /**
     * 订单查询页.
     */
    public function orderSearch(Request $request)
    {
        return $this->render('static_pages/searchOrder', [], __('lelexiao.page-title.order-search'));
    }
}
