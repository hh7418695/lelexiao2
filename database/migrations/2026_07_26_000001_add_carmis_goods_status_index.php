<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carmis', function (Blueprint $table) {
            // 取未售卡密的核心查询按 (goods_id, status) 过滤，复合索引覆盖之
            $table->index(['goods_id', 'status'], 'carmis_goods_id_status_index');
            // 原单列 goods_id 索引已被复合索引的前导列覆盖，移除以免冗余
            $table->dropIndex('carmis_goods_id_index');
        });
    }

    public function down(): void
    {
        Schema::table('carmis', function (Blueprint $table) {
            $table->index('goods_id', 'carmis_goods_id_index');
            $table->dropIndex('carmis_goods_id_status_index');
        });
    }
};
