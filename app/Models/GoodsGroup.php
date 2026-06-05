<?php

namespace App\Models;

use App\Events\GoodsGroupDeleted;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class GoodsGroup extends BaseModel
{
    use SoftDeletes;

    protected $table = 'goods_group';

    protected $casts = [
        'is_open' => 'boolean',
    ];

    protected $dispatchesEvents = [
        'deleted' => GoodsGroupDeleted::class,
    ];

    /**
     * 关联商品
     *
     * @return HasMany
     */
    public function goods()
    {
        return $this->hasMany(Goods::class, 'group_id');
    }
}
