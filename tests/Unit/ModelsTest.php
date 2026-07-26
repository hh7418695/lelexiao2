<?php

use App\Models\BaseModel;
use App\Models\Carmis;
use App\Models\Coupon;
use App\Models\Emailtpl;
use App\Models\Goods;
use App\Models\GoodsGroup;
use App\Models\Order;
use App\Models\Pay;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class);
uses(RefreshDatabase::class);

test('GoodsGroup can be created', function () {
    $g = GoodsGroup::create(['gp_name' => '测试分类', 'is_open' => 1, 'ord' => 5]);
    expect($g->gp_name)->toBe('测试分类');
    expect($g->exists)->toBeTrue();
    $g->delete();
})->skip('DB resolver not available in unit context');

test('Goods can be created', function () {
    $group = GoodsGroup::create(['gp_name' => 'GCast', 'is_open' => 1, 'ord' => 1]);
    $g = Goods::create([
        'group_id' => $group->id, 'gd_name' => '测试商品',
        'gd_description' => 'desc', 'gd_keywords' => 'kw',
        'actual_price' => 9.99, 'type' => 1, 'is_open' => 1,
    ]);
    expect($g->gd_name)->toBe('测试商品');
    $g->forceDelete();
    $group->forceDelete();
})->skip('DB resolver not available in unit context');

test('Carmis can be created', function () {
    $group = GoodsGroup::create(['gp_name' => 'CC', 'is_open' => 1, 'ord' => 1]);
    $goods = Goods::create(['group_id' => $group->id, 'gd_name' => 'c', 'gd_description' => 'c', 'gd_keywords' => 'c', 'actual_price' => 1, 'type' => 1, 'is_open' => 1]);
    $c = Carmis::create(['goods_id' => $goods->id, 'status' => 1, 'is_loop' => 1, 'carmi' => 'K-001']);
    expect($c->status)->toBeInt();
    $c->forceDelete();
    $goods->forceDelete();
    $group->forceDelete();
})->skip('DB resolver not available in unit context');

test('Coupon can be created', function () {
    $c = Coupon::create(['coupon' => 'SAVE10', 'discount' => 10.00, 'is_open' => 1, 'ret' => 1]);
    expect((float) $c->discount)->toBe(10.00);
    $c->forceDelete();
})->skip('DB resolver not available in unit context');

test('Order constants are correct', function () {
    expect(Order::STATUS_WAIT_PAY)->toBe(1);
    expect(Order::STATUS_COMPLETED)->toBe(4);
    expect(Order::STATUS_EXPIRED)->toBe(-1);
    expect(count(Order::getStatusMap()))->toBe(7);
});

test('Pay constants are correct', function () {
    expect(Pay::METHOD_JUMP)->toBe(1);
    expect(Pay::METHOD_SCAN)->toBe(2);
    expect(count(Pay::getMethodMap()))->toBe(2);
    expect(count(Pay::getClientMap()))->toBe(3);
});

test('BaseModel constants', function () {
    expect(BaseModel::STATUS_OPEN)->toBe(1);
    expect(BaseModel::STATUS_CLOSE)->toBe(0);
});

test('Emailtpl can be created', function () {
    $e = Emailtpl::create(['tpl_name' => 'T', 'tpl_token' => 'tt_'.time(), 'tpl_content' => 'h']);
    expect($e->tpl_name)->toBe('T');
    $e->forceDelete();
})->skip('DB resolver not available in unit context');

test('guarded attributes are protected', function () {
    $g = Goods::create(['id' => 999, 'gd_name' => 'g', 'gd_description' => 'g', 'gd_keywords' => 'g', 'actual_price' => 1, 'type' => 1, 'is_open' => 1, 'group_id' => 1]);
    expect($g->id)->not->toBe(999);
    $g->forceDelete();
})->skip('DB resolver not available in unit context');
