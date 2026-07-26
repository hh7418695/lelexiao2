<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pays', function (Blueprint $table) {
            // 微信支付 v3 所需的商户证书与私钥（PEM 内容），其它网关可留空
            $table->text('merchant_cert')->nullable()->comment('商户证书 apiclient_cert.pem（微信 v3）')->after('merchant_pem');
            $table->text('merchant_private_key')->nullable()->comment('商户私钥 apiclient_key.pem（微信 v3）')->after('merchant_cert');
        });
    }

    public function down(): void
    {
        Schema::table('pays', function (Blueprint $table) {
            $table->dropColumn(['merchant_cert', 'merchant_private_key']);
        });
    }
};
