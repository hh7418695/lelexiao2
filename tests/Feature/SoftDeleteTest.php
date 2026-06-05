<?php

use App\Models\GoodsGroup;
use App\Models\Goods;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('GoodsGroup soft delete', function () {
    $group = GoodsGroup::create(['gp_name' => 'SDTest', 'is_open' => 1, 'ord' => 999]);
    expect($group->exists)->toBeTrue();

    $group->delete();
    expect(GoodsGroup::find($group->id))->toBeNull();
    expect(GoodsGroup::withTrashed()->find($group->id))->not->toBeNull();

    $group->restore();
    expect(GoodsGroup::find($group->id))->not->toBeNull();

    $group->forceDelete();
    expect(GoodsGroup::withTrashed()->find($group->id))->toBeNull();
});

test('Goods soft delete does not crash', function () {
    $group = GoodsGroup::create(['gp_name' => 'SDG', 'is_open' => 1, 'ord' => 1]);
    $goods = Goods::create([
        'group_id' => $group->id, 'gd_name' => 'SDG Goods', 'gd_description' => 's', 'gd_keywords' => 's',
        'actual_price' => 1.00, 'type' => 1, 'is_open' => 1,
    ]);
    expect($goods->exists)->toBeTrue();

    $goods->delete();
    expect(Goods::find($goods->id))->toBeNull();

    $goods->forceDelete();
    $group->forceDelete();
});

test('GoodsGroup soft delete cascades to goods', function () {
    $group = GoodsGroup::create(['gp_name' => 'Cascade', 'is_open' => 1, 'ord' => 1]);
    $goods = Goods::create([
        'group_id' => $group->id, 'gd_name' => 'Cascade Goods', 'gd_description' => 'c', 'gd_keywords' => 'c',
        'actual_price' => 5.00, 'type' => 1, 'is_open' => 1,
    ]);

    $group->delete(); // GoodsGroupDeleted event cascades to goods
    expect(GoodsGroup::find($group->id))->toBeNull();
    expect(Goods::find($goods->id))->toBeNull(); // cascade soft-deleted

    $goods->forceDelete();
    $group->forceDelete();
});
