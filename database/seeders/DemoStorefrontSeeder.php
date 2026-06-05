<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoStorefrontSeeder extends Seeder
{
    /**
     * Seed a minimal storefront flow for local frontend QA.
     *
     * @return void
     */
    public function run()
    {
        $now = now();

        $groupId = DB::table('goods_group')
            ->where('gp_name', '演示专区')
            ->value('id');

        if (! $groupId) {
            $groupId = DB::table('goods_group')->insertGetId([
                'gp_name' => '演示专区',
                'is_open' => 1,
                'ord' => 999,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $goodsId = DB::table('goods')
            ->where('gd_name', '乐消宝演示商品')
            ->value('id');

        if (! $goodsId) {
            $goodsId = DB::table('goods')->insertGetId([
                'group_id' => $groupId,
                'gd_name' => '乐消宝演示商品',
                'gd_description' => '用于本地验收前台购买链路的演示内容',
                'gd_keywords' => '演示,测试,0元',
                'picture' => '',
                'retail_price' => 9.90,
                'actual_price' => 0.00,
                'in_stock' => 1,
                'sales_volume' => 0,
                'ord' => 999,
                'buy_limit_num' => 1,
                'buy_prompt' => '<p>这是本地演示内容，提交后将直接完成订单。</p>',
                'description' => '<p>用于前台验收：下单、确认、完成与查单流程。</p>',
                'type' => 1,
                'wholesale_price_cnf' => null,
                'other_ipu_cnf' => null,
                'api_hook' => null,
                'is_open' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $carmiId = DB::table('carmis')
            ->where('goods_id', $goodsId)
            ->where('carmi', 'DEMO-LELEXIAO-001')
            ->value('id');

        if (! $carmiId) {
            DB::table('carmis')->insert([
                'goods_id' => $goodsId,
                'status' => 1,
                'is_loop' => 1,
                'carmi' => 'DEMO-LELEXIAO-001',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
