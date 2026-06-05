<?php

namespace App\Service;

use App\Models\Coupon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CouponService
{
    /**
     * 获得优惠码，通过商品关联
     *
     * @param  string  $coupon  优惠码
     * @param  int  $goodsID  商品id
     * @return Builder|Model|object|null
     */
    public function withHasGoods(string $couponCode, int $goodsID)
    {
        return Coupon::query()->whereHas('goods', function ($query) use ($goodsID) {
            $query->where('goods_id', $goodsID);
        })->where('is_open', Coupon::STATUS_OPEN)->where('coupon', $couponCode)->first();
    }

    /**
     * 设置优惠券已使用
     */
    public function used(string $coupon): bool
    {
        return Coupon::query()
            ->where('coupon', $coupon)
            ->update(['is_use' => Coupon::STATUS_USE]);
    }

    /**
     * 设置优惠券使用次数 -1
     *
     * @return int
     */
    public function retDecr(string $coupon)
    {
        return Coupon::query()
            ->where('coupon', $coupon)
            ->decrement('ret', 1);
    }

    /**
     * 设置优惠券次数+1
     *
     * @return int
     */
    public function retIncrByID(int $id)
    {
        return Coupon::query()->where('id', $id)->increment('ret', 1);
    }
}
