<?php

namespace App\Service;

use App\Exceptions\RuleValidationException;
use App\Models\BaseModel;
use App\Models\Carmis;
use App\Models\Coupon;
use App\Models\Goods;
use App\Models\Order;
use App\Rules\SearchPwd;
use App\Rules\VerifyImg;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class OrderService
{
    public function __construct(
        private readonly GoodsService $goodsService,
        private readonly CouponService $couponService,
    ) {}

    /**
     * 验证下单请求.
     *
     * @throws RuleValidationException
     */
    public function validatorCreateOrder(Request $request): void
    {
        $validator = Validator::make($request->all(), [
            'gid' => 'required',
            'email' => ['required', 'email'],
            'payway' => ['required', 'integer'],
            'search_pwd' => [new SearchPwd],
            'by_amount' => ['required', 'integer', 'min:1'],
            'img_verify_code' => [new VerifyImg],
        ], [
            'by_amount.required' => __('lelexiao.prompt.buy_amount_format_error'),
            'by_amount.integer' => __('lelexiao.prompt.buy_amount_format_error'),
            'by_amount.min' => __('lelexiao.prompt.buy_amount_format_error'),
            'payway.required' => __('lelexiao.prompt.please_select_mode_of_payment'),
            'payway.integer' => __('lelexiao.prompt.please_select_mode_of_payment'),
            'email.required' => __('lelexiao.prompt.email_format_error'),
            'email.email' => __('lelexiao.prompt.email_format_error'),
            'gid.required' => __('lelexiao.prompt.goods_does_not_exist'),
        ]);

        if ($validator->fails()) {
            throw new RuleValidationException($validator->errors()->first());
        }

        // 极验验证
        if (
            lelexiao_config_get('is_open_geetest') == BaseModel::STATUS_OPEN
            && ! Validator::make($request->all(),
                ['geetest_challenge' => 'geetest'],
                ['geetest' => __('lelexiao.prompt.geetest_validate_fail')])
        ) {
            throw new RuleValidationException(__('lelexiao.prompt.geetest_validate_fail'));
        }
    }

    /**
     * 验证商品.
     *
     * @throws RuleValidationException
     */
    public function validatorGoods(Request $request): Goods
    {
        $goods = $this->goodsService->detail($request->input('gid'));
        $this->goodsService->validatorGoodsStatus($goods);

        if ($goods->buy_limit_num > 0 && $request->input('by_amount') > $goods->buy_limit_num) {
            throw new RuleValidationException(__('lelexiao.prompt.purchase_limit_exceeded'));
        }
        if ($request->input('by_amount') > $goods->in_stock) {
            throw new RuleValidationException(__('lelexiao.prompt.inventory_shortage'));
        }

        return $goods;
    }

    /**
     * 验证循环卡密.
     *
     * @throws RuleValidationException
     */
    public function validatorLoopCarmis(Request $request): int
    {
        $carmis = Carmis::query()
            ->where('goods_id', $request->input('gid'))
            ->where('status', Carmis::STATUS_UNSOLD)
            ->where('is_loop', true)
            ->count();

        if ($carmis > 0 && $request->input('by_amount') > 1) {
            throw new RuleValidationException(__('lelexiao.prompt.loop_carmis_limit'));
        }

        return $carmis;
    }

    /**
     * 优惠码验证.
     *
     * @throws RuleValidationException
     */
    public function validatorCoupon(Request $request): ?Coupon
    {
        if ($request->filled('coupon_code')) {
            $coupon = $this->couponService->withHasGoods($request->input('coupon_code'), $request->input('gid'));
            if (empty($coupon)) {
                throw new RuleValidationException(__('lelexiao.prompt.coupon_does_not_exist'));
            }
            if ($coupon->ret <= 0) {
                throw new RuleValidationException(__('lelexiao.prompt.coupon_lack_of_available_opportunities'));
            }

            return $coupon;
        }

        return null;
    }

    /**
     * 代充框验证.
     *
     * @throws RuleValidationException
     */
    public function validatorChargeInput(Goods $goods, Request $request): string
    {
        $otherIpt = '';
        if ($goods->type == Goods::MANUAL_PROCESSING && ! empty($goods->other_ipu_cnf)) {
            $formatIpt = format_charge_input($goods->other_ipu_cnf);
            foreach ($formatIpt as $item) {
                if ($item['rule'] && ! $request->filled($item['field'])) {
                    throw new RuleValidationException($item['desc'].__('lelexiao.prompt.can_not_be_empty'));
                }
                $otherIpt .= $item['desc'].':'.$request->input($item['field']).PHP_EOL;
            }
        }

        return $otherIpt;
    }

    /**
     * 通过订单号查询订单.
     */
    public function detailOrderSN(string $orderSN): ?Order
    {
        return Order::query()->with(['coupon', 'pay', 'goods'])->where('order_sn', $orderSN)->first();
    }

    /**
     * 通过订单号加行锁查询订单（须在事务内调用）.
     *
     * 用于支付完成等并发敏感场景，串行化对同一订单的处理，避免重复发货。
     */
    public function detailOrderSNForUpdate(string $orderSN): ?Order
    {
        return Order::query()
            ->where('order_sn', $orderSN)
            ->lockForUpdate()
            ->with(['coupon', 'pay', 'goods'])
            ->first();
    }

    /**
     * 根据订单号过期订单.
     */
    public function expiredOrderSN(string $orderSN): bool
    {
        return (bool) Order::query()->where('order_sn', $orderSN)->update(['status' => Order::STATUS_EXPIRED]);
    }

    /**
     * 设置订单优惠码已回退.
     */
    public function couponIsBack(string $orderSN): bool
    {
        return (bool) Order::query()->where('order_sn', $orderSN)->update(['coupon_ret_back' => Order::COUPON_BACK_OK]);
    }

    /**
     * 通过邮箱和查询密码查询.
     */
    public function withEmailAndPassword(string $email, string $searchPwd = '')
    {
        return Order::query()
            ->where('email', $email)
            ->when(! empty($searchPwd), function ($query) use ($searchPwd) {
                $query->where('search_pwd', $searchPwd);
            })
            ->orderBy('created_at', 'DESC')
            ->take(5)
            ->get();
    }

    /**
     * 通过订单号集合查询.
     */
    public function byOrderSNS(array $orderSNS)
    {
        return Order::query()
            ->whereIn('order_sn', $orderSNS)
            ->orderBy('created_at', 'DESC')
            ->take(5)
            ->get();
    }
}
