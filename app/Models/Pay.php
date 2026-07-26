<?php

namespace App\Models;

use App\Casts\EncryptedOrPlain;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pay extends BaseModel
{
    use SoftDeletes;

    protected $table = 'pays';

    protected $casts = [
        'is_open' => 'boolean',
        'pay_method' => 'integer',
        'pay_client' => 'integer',
        // 商户密钥静态加密（读取透明解密，网关代码无需改动）。
        // 仅加密 text 类型的密钥字段，避免 varchar 截断；merchant_id 保持明文。
        // 使用容错 cast：兼容 install.sql 明文种子与历史明文，逐步加密，避免部署即崩。
        'merchant_key' => EncryptedOrPlain::class,
        'merchant_pem' => EncryptedOrPlain::class,
        'merchant_cert' => EncryptedOrPlain::class,
        'merchant_private_key' => EncryptedOrPlain::class,
    ];

    /**
     * 跳转
     */
    const METHOD_JUMP = 1;

    /**
     * 扫码
     */
    const METHOD_SCAN = 2;

    /**
     * 电脑
     */
    const PAY_CLIENT_PC = 1;

    /**
     * 手机
     */
    const PAY_CLIENT_MOBILE = 2;

    /**
     * 通用
     */
    const PAY_CLIENT_ALL = 3;

    public static function getMethodMap()
    {
        return [
            self::METHOD_JUMP => __('pay.fields.method_jump'),
            self::METHOD_SCAN => __('pay.fields.method_scan'),
        ];
    }

    public static function getClientMap()
    {
        return [
            self::PAY_CLIENT_PC => __('pay.fields.pay_client_pc'),
            self::PAY_CLIENT_MOBILE => __('pay.fields.pay_client_mobile'),
            self::PAY_CLIENT_ALL => __('pay.fields.pay_client_all'),
        ];
    }
}
