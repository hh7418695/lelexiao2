<?php

namespace App\Service;

use App\Exceptions\RuleValidationException;
use App\Models\Carmis;
use App\Models\Goods;
use App\Models\GoodsGroup;

/**
 * 商品服务层
 */
class GoodsService
{
    /**
     * 获取所有分类并加载该分类下的商品.
     */
    public function withGroup(): ?array
    {
        $goods = GoodsGroup::query()
            ->with(['goods' => function ($query) {
                $query->withCount(['carmis' => function ($query) {
                    $query->where('status', Carmis::STATUS_UNSOLD);
                }])->where('is_open', Goods::STATUS_OPEN)->orderBy('ord', 'DESC');
            }])
            ->where('is_open', GoodsGroup::STATUS_OPEN)
            ->orderBy('ord', 'DESC')
            ->get();

        return $goods ? $goods->toArray() : null;
    }

    /**
     * 商品详情.
     */
    public function detail(int $id): ?Goods
    {
        return Goods::query()
            ->with(['coupon'])
            ->withCount(['carmis' => function ($query) {
                $query->where('status', Carmis::STATUS_UNSOLD);
            }])->where('id', $id)->first();
    }

    /**
     * 格式化商品信息.
     */
    public function format(Goods $goods): Goods
    {
        $goods->wholesale_price_cnf = $goods->wholesale_price_cnf
            ? format_wholesale_price($goods->wholesale_price_cnf)
            : null;

        $goods->other_ipu = $goods->other_ipu_cnf
            ? format_charge_input($goods->other_ipu_cnf)
            : null;

        return $goods;
    }

    /**
     * 验证商品状态.
     *
     * @throws RuleValidationException
     */
    public function validatorGoodsStatus(Goods $goods): Goods
    {
        if (empty($goods)) {
            throw new RuleValidationException(__('lelexiao.prompt.goods_does_not_exist'));
        }
        if ($goods->is_open != Goods::STATUS_OPEN) {
            throw new RuleValidationException(__('lelexiao.prompt.the_goods_is_not_on_the_shelves'));
        }

        return $goods;
    }

    /**
     * 库存减去（带下限保护，库存不足时不扣减）.
     */
    public function inStockDecr(int $id, int $number = 1): bool
    {
        return (bool) Goods::query()
            ->where('id', $id)
            ->where('in_stock', '>=', $number)
            ->decrement('in_stock', $number);
    }

    /**
     * 商品销量加.
     */
    public function salesVolumeIncr(int $id, int $number = 1): bool
    {
        return (bool) Goods::query()->where('id', $id)->increment('sales_volume', $number);
    }
}
