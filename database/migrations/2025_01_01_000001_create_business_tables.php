<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 商品分类表
        Schema::create('goods_group', function (Blueprint $table) {
            $table->id();
            $table->string('gp_name', 200)->comment('分类名称');
            $table->tinyInteger('is_open')->default(1)->comment('是否启用');
            $table->integer('ord')->default(1)->comment('排序权重');
            $table->timestamps();
            $table->softDeletes();
        });

        // 商品表
        Schema::create('goods', function (Blueprint $table) {
            $table->id();
            $table->integer('group_id')->comment('所属分类id');
            $table->string('gd_name', 200)->comment('商品名称');
            $table->string('gd_description', 200)->comment('商品描述');
            $table->string('gd_keywords', 200)->comment('商品关键字');
            $table->text('picture')->nullable()->comment('商品图片');
            $table->decimal('retail_price', 10, 2)->default(0.00)->comment('零售价');
            $table->decimal('actual_price', 10, 2)->default(0.00)->comment('实际售价');
            $table->integer('in_stock')->default(0)->comment('库存');
            $table->integer('sales_volume')->default(0)->comment('销量');
            $table->integer('ord')->default(1)->comment('排序权重');
            $table->integer('buy_limit_num')->default(0)->comment('限制单次购买最大数量，0为不限制');
            $table->text('buy_prompt')->nullable()->comment('购买提示');
            $table->text('description')->nullable()->comment('商品描述');
            $table->tinyInteger('type')->default(1)->comment('商品类型 1自动发货 2人工处理');
            $table->text('wholesale_price_cnf')->nullable()->comment('批发价配置');
            $table->text('other_ipu_cnf')->nullable()->comment('其他输入框配置');
            $table->text('api_hook')->nullable()->comment('回调事件');
            $table->tinyInteger('is_open')->default(1)->comment('是否启用');
            $table->timestamps();
            $table->softDeletes();
        });

        // 卡密表
        Schema::create('carmis', function (Blueprint $table) {
            $table->id();
            $table->integer('goods_id')->comment('所属商品');
            $table->tinyInteger('status')->default(1)->comment('状态 1未售出 2已售出');
            $table->tinyInteger('is_loop')->default(0)->comment('循环卡密 1是 0否');
            $table->text('carmi')->comment('卡密');
            $table->timestamps();
            $table->softDeletes();
            $table->index('goods_id');
        });

        // 优惠码表
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->decimal('discount', 10, 2)->default(0.00)->comment('优惠金额');
            $table->tinyInteger('is_use')->default(1)->comment('是否已经使用 1未使用 2已使用');
            $table->tinyInteger('is_open')->default(1)->comment('是否启用');
            $table->string('coupon', 150)->comment('优惠码');
            $table->integer('ret')->default(0)->comment('剩余使用次数');
            $table->timestamps();
            $table->softDeletes();
            $table->unique('coupon');
        });

        // 优惠码关联商品表
        Schema::create('coupons_goods', function (Blueprint $table) {
            $table->id();
            $table->integer('goods_id')->comment('商品id');
            $table->integer('coupons_id')->comment('优惠码id');
        });

        // 支付通道表
        Schema::create('pays', function (Blueprint $table) {
            $table->id();
            $table->string('pay_name', 200)->comment('支付名称');
            $table->string('pay_check', 50)->comment('支付标识');
            $table->tinyInteger('pay_method')->comment('支付方式 1跳转 2扫码');
            $table->tinyInteger('pay_client')->default(1)->comment('支付场景 1电脑 2手机 3全部');
            $table->string('merchant_id', 200)->nullable()->comment('商户 ID');
            $table->text('merchant_key')->nullable()->comment('商户 KEY');
            $table->text('merchant_pem')->comment('商户密钥');
            $table->string('pay_handleroute', 200)->comment('支付处理路由');
            $table->tinyInteger('is_open')->default(1)->comment('是否启用');
            $table->timestamps();
            $table->softDeletes();
            $table->unique('pay_check');
        });

        // 订单表
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_sn', 150)->comment('订单号');
            $table->integer('goods_id')->comment('关联商品id');
            $table->integer('coupon_id')->default(0)->comment('关联优惠码id');
            $table->string('title', 200)->comment('订单名称');
            $table->tinyInteger('type')->default(1)->comment('1自动发货 2人工处理');
            $table->decimal('goods_price', 10, 2)->default(0.00)->comment('商品单价');
            $table->integer('buy_amount')->default(1)->comment('购买数量');
            $table->decimal('coupon_discount_price', 10, 2)->default(0.00)->comment('优惠码优惠价格');
            $table->decimal('wholesale_discount_price', 10, 2)->default(0.00)->comment('批发价优惠');
            $table->decimal('total_price', 10, 2)->default(0.00)->comment('订单总价');
            $table->decimal('actual_price', 10, 2)->default(0.00)->comment('实际支付价格');
            $table->string('search_pwd', 200)->default('')->comment('查询密码');
            $table->string('email', 200)->comment('下单邮箱');
            $table->text('info')->nullable()->comment('订单详情');
            $table->integer('pay_id')->nullable()->comment('支付通道id');
            $table->string('buy_ip', 50)->comment('购买者下单IP地址');
            $table->string('trade_no', 200)->default('')->comment('第三方支付订单号');
            $table->tinyInteger('status')->default(1)->comment('1待支付 2待处理 3处理中 4已完成 5失败 6异常 -1过期');
            $table->tinyInteger('coupon_ret_back')->default(0)->comment('优惠码是否已回退 0否 1是');
            $table->timestamps();
            $table->softDeletes();
            $table->unique('order_sn');
            $table->index('goods_id');
            $table->index('email');
        });

        // 邮件模板表
        Schema::create('emailtpls', function (Blueprint $table) {
            $table->id();
            $table->string('tpl_name', 150)->comment('邮件标题');
            $table->text('tpl_content')->comment('邮件内容');
            $table->string('tpl_token', 50)->comment('邮件标识');
            $table->timestamps();
            $table->softDeletes();
            $table->unique('tpl_token', 'mail_token');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emailtpls');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('pays');
        Schema::dropIfExists('coupons_goods');
        Schema::dropIfExists('coupons');
        Schema::dropIfExists('carmis');
        Schema::dropIfExists('goods');
        Schema::dropIfExists('goods_group');
    }
};
