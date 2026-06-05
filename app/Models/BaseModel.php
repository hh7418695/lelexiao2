<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BaseModel extends Model
{
    const STATUS_OPEN = 1; // 状态开启

    const STATUS_CLOSE = 0; // 状态关闭

    const AUTOMATIC_DELIVERY = 1; // 自动发货

    const MANUAL_PROCESSING = 2; // 人工处理

    protected $guarded = ['id', 'created_at', 'updated_at', 'deleted_at'];

    protected $hidden = ['password'];

    /**
     * map
     *
     * @return array
     */
    public static function getIsOpenMap()
    {
        return [
            self::STATUS_OPEN => admin_trans('lelexiao.status_open'),
            self::STATUS_CLOSE => admin_trans('lelexiao.status_close'),
        ];
    }
}
