<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** 需加密的支付凭据字段 */
    private const FIELDS = ['merchant_id', 'merchant_key', 'merchant_pem'];

    public function up(): void
    {
        // 加密后的密文远长于 200 字符，merchant_id 原为 varchar(200)，加宽为 text
        Schema::table('pays', function (Blueprint $table) {
            $table->text('merchant_id')->nullable()->change();
        });

        // 将存量明文凭据就地加密；对已加密值幂等跳过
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

        Schema::table('pays', function (Blueprint $table) {
            $table->string('merchant_id', 200)->nullable()->change();
        });
    }
};
