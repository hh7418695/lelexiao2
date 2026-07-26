<?php

namespace App\Service;

use App\Models\Carmis;

class CarmisService
{
    /**
     * 根据商品id和数量获取未售出的卡密.
     */
    public function withGoodsByAmountAndStatusUnsold(int $goodsID, int $amount): array
    {
        if ($amount <= 0) {
            return [];
        }

        // lockForUpdate 须在事务内（processAuto 由 completedOrder 事务包裹）；
        // 锁定选中的未售卡密行，避免并发订单选到同一批卡密导致超卖/重复发货。
        return Carmis::query()
            ->where('goods_id', $goodsID)
            ->where('status', Carmis::STATUS_UNSOLD)
            ->lockForUpdate()
            ->take($amount)
            ->get()
            ->toArray();
    }

    /**
     * 通过IDs将卡密标记为已售出.
     */
    public function soldByIDS(array $ids): int
    {
        return Carmis::query()->whereIn('id', $ids)->update(['status' => Carmis::STATUS_SOLD]);
    }
}
