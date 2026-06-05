<?php

namespace App\Service;

use App\DTO\CreateOrderRequest;
use App\Exceptions\RuleValidationException;
use App\Jobs\ApiHook;
use App\Jobs\BarkPush;
use App\Jobs\MailSend;
use App\Jobs\OrderExpired;
use App\Jobs\ServerJiang;
use App\Jobs\TelegramPush;
use App\Jobs\WorkWeiXinPush;
use App\Models\BaseModel;
use App\Models\Goods;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * 订单处理层 — 纯无状态.
 */
class OrderProcessService
{
    const PENDING_CACHE_KEY = 'PENDING_ORDERS_LIST';

    public function __construct(
        private readonly CouponService $couponService,
        private readonly OrderService $orderService,
        private readonly CarmisService $carmisService,
        private readonly EmailtplService $emailtplService,
        private readonly GoodsService $goodsService,
    ) {}

    /**
     * 创建订单.
     *
     * @throws RuleValidationException
     */
    public function createOrder(CreateOrderRequest $req): Order
    {
        try {
            DB::beginTransaction();

            $order = new Order;
            $order->order_sn = strtoupper(Str::random(16));
            $order->goods_id = $req->goods->id;
            $order->title = $req->goods->gd_name.' x '.$req->buyAmount;
            $order->type = $req->goods->type;
            $order->search_pwd = $req->searchPwd;
            $order->email = $req->email;
            $order->pay_id = $req->payID;
            $order->goods_price = $req->goods->actual_price;
            $order->buy_amount = $req->buyAmount;
            $order->info = $req->otherIpt;
            $order->buy_ip = $req->buyIP;

            // ===== 一次计算，避免重复 =====
            $totalPrice = bcmul($req->goods->actual_price, $req->buyAmount, 2);

            // 优惠码优惠
            $couponPrice = $req->coupon ? (float) $req->coupon->discount : 0.00;

            // 批发优惠
            $wholesalePrice = $this->calcWholesale($req->goods, $req->buyAmount, $totalPrice);

            // 实际支付
            $actualPrice = bcsub($totalPrice, (string) $couponPrice, 2);
            $actualPrice = bcsub($actualPrice, (string) $wholesalePrice, 2);
            if (bccomp($actualPrice, '0.00', 2) < 0) {
                $actualPrice = '0.00';
            }

            $order->coupon_discount_price = $couponPrice;
            if ($req->coupon) {
                $order->coupon_id = $req->coupon->id;
            }
            $order->wholesale_discount_price = $wholesalePrice;
            $order->total_price = $totalPrice;
            $order->actual_price = $actualPrice;

            $order->save();

            // 使用优惠券
            if ($req->coupon) {
                $this->couponService->used($req->coupon->coupon);
                $this->couponService->retDecr($req->coupon->coupon);
            }

            // 订单过期队列
            $expiredMinutes = (int) lelexiao_config_get('order_expire_time', 5);
            OrderExpired::dispatch($order->order_sn)->delay(Carbon::now()->addMinutes($expiredMinutes));

            DB::commit();

            return $order;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new RuleValidationException($e->getMessage());
        }
    }

    /**
     * 订单成功处理.
     */
    public function completedOrder(string $orderSN, float $actualPrice, string $tradeNo = ''): Order
    {
        DB::beginTransaction();
        try {
            $order = $this->orderService->detailOrderSN($orderSN);
            if (! $order) {
                throw new \Exception(__('lelexiao.prompt.order_does_not_exist'));
            }
            if ($order->status == Order::STATUS_COMPLETED) {
                throw new \Exception(__('lelexiao.prompt.order_status_completed'));
            }

            if (bccomp($order->actual_price, (string) $actualPrice, 2) != 0) {
                throw new \Exception(__('lelexiao.prompt.order_inconsistent_amounts'));
            }

            $order->actual_price = $actualPrice;
            $order->trade_no = $tradeNo;

            // 区分订单类型处理
            if ($order->type == Order::AUTOMATIC_DELIVERY) {
                $order = $this->processAuto($order);
            } else {
                $order = $this->processManual($order);
            }

            $this->goodsService->salesVolumeIncr($order->goods_id, $order->buy_amount);

            DB::commit();

            // 推送通知 — 按配置分别触发
            $this->dispatchNotifications($order);

            return $order;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new RuleValidationException($e->getMessage());
        }
    }

    /**
     * 手动处理订单.
     */
    public function processManual(Order $order): Order
    {
        $order->status = Order::STATUS_PENDING;
        $order->save();
        $this->goodsService->inStockDecr($order->goods_id, $order->buy_amount);

        $mailData = [
            'created_at' => $order->created_at,
            'product_name' => $order->goods->gd_name,
            'webname' => lelexiao_config_get('text_logo', '乐消宝'),
            'weburl' => config('app.url', 'http://localhost'),
            'ord_info' => str_replace(PHP_EOL, '<br/>', $order->info),
            'ord_title' => $order->title,
            'order_id' => $order->order_sn,
            'buy_amount' => $order->buy_amount,
            'ord_price' => $order->actual_price,
        ];
        $tpl = $this->emailtplService->detailByToken('manual_send_manage_mail');
        $mailBody = replace_mail_tpl($tpl, $mailData);
        $manageMail = lelexiao_config_get('manage_email', '');
        MailSend::dispatch($manageMail, $mailBody['tpl_name'], $mailBody['tpl_content']);

        return $order;
    }

    /**
     * 自动发货处理.
     */
    public function processAuto(Order $order): Order
    {
        $carmis = $this->carmisService->withGoodsByAmountAndStatusUnsold($order->goods_id, $order->buy_amount);

        if (count($carmis) != $order->buy_amount) {
            $order->info = __('lelexiao.prompt.order_carmis_insufficient_quantity_available');
            $order->status = Order::STATUS_ABNORMAL;
            $order->save();

            return $order;
        }

        $carmisInfo = array_column($carmis, 'carmi');
        $ids = array_column($carmis, 'id');
        $order->info = implode(PHP_EOL, $carmisInfo);
        $order->status = Order::STATUS_COMPLETED;
        $order->save();

        $this->carmisService->soldByIDS($ids);

        $mailData = [
            'created_at' => $order->created_at,
            'product_name' => $order->goods->gd_name,
            'webname' => lelexiao_config_get('text_logo', '乐消宝'),
            'weburl' => config('app.url', 'http://localhost'),
            'ord_info' => implode('<br/>', $carmisInfo),
            'ord_title' => $order->title,
            'order_id' => $order->order_sn,
            'buy_amount' => $order->buy_amount,
            'ord_price' => $order->actual_price,
        ];
        $tpl = $this->emailtplService->detailByToken('card_send_user_email');
        $mailBody = replace_mail_tpl($tpl, $mailData);
        MailSend::dispatch($order->email, $mailBody['tpl_name'], $mailBody['tpl_content']);

        return $order;
    }

    /**
     * 计算批发优惠.
     */
    private function calcWholesale(Order|Goods $goods, int $buyAmount, string $totalPrice): float
    {
        $wholesalePrice = 0;
        if ($goods->wholesale_price_cnf) {
            $formatWholesalePrice = format_wholesale_price($goods->wholesale_price_cnf);
            foreach ($formatWholesalePrice as $item) {
                if ($buyAmount >= $item['number']) {
                    $wholesalePrice = (float) $item['price'];
                }
            }
        }
        if ($wholesalePrice > 0) {
            $newTotal = bcmul((string) $wholesalePrice, (string) $buyAmount, 2);

            return (float) bcsub($totalPrice, $newTotal, 2);
        }

        return 0.00;
    }

    /**
     * 按配置分发推送通知.
     */
    private function dispatchNotifications(Order $order): void
    {
        if (lelexiao_config_get('is_open_server_jiang', 0) == BaseModel::STATUS_OPEN) {
            ServerJiang::dispatch($order);
        }
        if (lelexiao_config_get('is_open_telegram_push', 0) == BaseModel::STATUS_OPEN) {
            TelegramPush::dispatch($order);
        }
        if (lelexiao_config_get('is_open_bark_push', 0) == BaseModel::STATUS_OPEN) {
            BarkPush::dispatch($order);
        }
        if (lelexiao_config_get('is_open_qywxbot_push', 0) == BaseModel::STATUS_OPEN) {
            WorkWeiXinPush::dispatch($order);
        }
        ApiHook::dispatch($order);
    }
}
