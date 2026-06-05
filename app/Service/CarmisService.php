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

        return Carmis::query()
            ->where('goods_id', $goodsID)
            ->where('status', Carmis::STATUS_UNSOLD)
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
