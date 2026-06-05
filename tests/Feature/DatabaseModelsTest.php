<?php

use App\Service\CarmisService;
use App\Service\CouponService;
use App\Service\EmailtplService;
use App\Service\GoodsService;
use App\Service\PayService;
use App\Models\GoodsGroup;
use App\Models\Goods;
use App\Models\Carmis;
use App\Models\Coupon;
use App\Models\Emailtpl;

test('GoodsService::detail returns null for not-found', function () {
    $svc = app(GoodsService::class);
    expect($svc->detail(99999))->toBeNull();
});

test('GoodsService::withGroup returns array', function () {
    $svc = app(GoodsService::class);
    $result = $svc->withGroup();
    expect($result)->toBeArray();
});

test('GoodsService::validatorGoodsStatus throws on null', function () {
    $svc = app(GoodsService::class);
    $svc->validatorGoodsStatus(null);
})->throws(\TypeError::class); // PHP 8.3 strict type — null not accepted by Goods type hint

test('CarmisService: positive amount queries', function () {
    $svc = app(CarmisService::class);
    $result = $svc->withGoodsByAmountAndStatusUnsold(999, 5);
    expect($result)->toBeArray();
});

test('CouponService::withHasGoods returns null for missing', function () {
    $svc = app(CouponService::class);
    expect($svc->withHasGoods('NONEXISTENT', 1))->toBeNull();
});

test('EmailtplService::detailByToken returns null for missing', function () {
    $svc = app(EmailtplService::class);
    expect($svc->detailByToken('nonexistent_'.time()))->toBeNull();
});

test('PayService::pays returns array', function () {
    $svc = app(PayService::class);
    $result = $svc->pays();
    expect(is_array($result) || $result === null)->toBeTrue();
});

test('PayService::detailByCheck returns null for missing', function () {
    $svc = app(PayService::class);
    expect($svc->detailByCheck('nonexistent_pay'))->toBeNull();
});

test('PayService::detail returns null for missing', function () {
    $svc = app(PayService::class);
    expect($svc->detail(99999))->toBeNull();
});

test('GoodsGroup model CRUD', function () {
    $g = GoodsGroup::create(['gp_name' => 'FMTest', 'is_open' => 1, 'ord' => 5]);
    expect($g->gp_name)->toBe('FMTest');
    expect($g->exists)->toBeTrue();
    $g->delete();
});

test('Goods model CRUD', function () {
    $group = GoodsGroup::create(['gp_name' => 'FMG', 'is_open' => 1, 'ord' => 1]);
    $g = Goods::create(['group_id' => $group->id, 'gd_name' => 'FMG Goods', 'gd_description' => 'x', 'gd_keywords' => 'x', 'actual_price' => 1, 'type' => 1, 'is_open' => 1]);
    expect($g->gd_name)->toBe('FMG Goods');
    $g->forceDelete();
    $group->forceDelete();
});

test('Carmis model CRUD', function () {
    $group = GoodsGroup::create(['gp_name' => 'FMC', 'is_open' => 1, 'ord' => 1]);
    $goods = Goods::create(['group_id' => $group->id, 'gd_name' => 'FMC G', 'gd_description' => 'x', 'gd_keywords' => 'x', 'actual_price' => 1, 'type' => 1, 'is_open' => 1]);
    $c = Carmis::create(['goods_id' => $goods->id, 'status' => 1, 'is_loop' => 0, 'carmi' => 'FM-001']);
    expect($c->status)->toBe(1);
    $c->forceDelete();
    $goods->forceDelete();
    $group->forceDelete();
});

test('Coupon model CRUD', function () {
    $c = Coupon::create(['coupon' => 'FMCOUPON', 'discount' => 5.00, 'is_open' => 1, 'ret' => 3]);
    expect((float) $c->discount)->toBe(5.00);
    $c->forceDelete();
});

test('Emailtpl model CRUD', function () {
    $e = Emailtpl::create(['tpl_name' => 'FMT', 'tpl_token' => 'fmt_'.time(), 'tpl_content' => 'test']);
    expect($e->tpl_name)->toBe('FMT');
    $e->forceDelete();
});
