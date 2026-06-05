<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Carmis extends BaseModel
{
    use SoftDeletes;

    protected $table = 'carmis';

    protected $casts = [
        'status' => 'integer',
        'is_loop' => 'boolean',
    ];

    /**
     * 未售出
     */
    const STATUS_UNSOLD = 1;

    /**
     * 已售出
     */
    const STATUS_SOLD = 2;

    /**
     * 获取组建映射
     *
     * @return array
     */
    public static function getStatusMap()
    {
        return [
            self::STATUS_UNSOLD => admin_trans('carmis.fields.status_unsold'),
            self::STATUS_SOLD => admin_trans('carmis.fields.status_sold'),
        ];
    }

    /**
     * 关联商品
     *
     * @return BelongsTo
     */
    public function goods()
    {
        return $this->belongsTo(Goods::class, 'goods_id');
    }
}
