<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /** 需加密的密钥字段（均为 text 类型，避免 varchar 截断；merchant_id 保持明文） */
    private const FIELDS = ['merchant_key', 'merchant_pem'];

    public function up(): void
    {
        // 将存量明文密钥就地加密；对已加密值幂等跳过
        foreach (DB::table('pays')->get() as $row) {
            $update = [];
            foreach (self::FIELDS as $field) {
                $value = $row->{$field};
                if ($value === null) {
                    continue;
                }
                // 能解密说明已是密文，跳过；否则视为明文并加密
                try {
                    Crypt::decryptString($value);

                    continue;
                } catch (Throwable) {
                    $update[$field] = Crypt::encryptString($value);
                }
            }
            if ($update) {
                DB::table('pays')->where('id', $row->id)->update($update);
            }
        }
    }

    public function down(): void
    {
        // 将密文解回明文
        foreach (DB::table('pays')->get() as $row) {
            $update = [];
            foreach (self::FIELDS as $field) {
                $value = $row->{$field};
                if ($value === null) {
                    continue;
                }
                try {
                    $update[$field] = Crypt::decryptString($value);
                } catch (Throwable) {
                    // 已是明文，保持不变
                }
            }
            if ($update) {
                DB::table('pays')->where('id', $row->id)->update($update);
            }
        }
    }
};
