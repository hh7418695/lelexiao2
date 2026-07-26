<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Support\Facades\Crypt;

/**
 * 容错加密 cast：写入时加密，读取时尝试解密；
 * 若解密失败（历史明文 / install.sql 明文种子），原样返回，避免读取崩溃。
 *
 * 用于在不中断既有明文数据的前提下，逐步将敏感字段迁移为静态加密：
 * 通过后台保存即完成该行加密，也可用一次性迁移批量加密存量数据。
 */
class EncryptedOrPlain implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes)
    {
        if ($value === null) {
            return null;
        }

        try {
            return Crypt::decryptString($value);
        } catch (\Throwable) {
            // 尚未加密的历史明文，原样返回
            return $value;
        }
    }

    public function set($model, string $key, $value, array $attributes)
    {
        return $value === null ? null : Crypt::encryptString($value);
    }
}
