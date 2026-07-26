<?php

use App\Filament\Widgets\DashboardStats;
use App\Filament\Widgets\OrderStatusChart;
use App\Filament\Widgets\RevenueChart;
use App\Filament\Widgets\SalesVolumeChart;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeOrderAt(int $status, float $price, string $when): void
{
    $order = Order::create([
        'order_sn' => 'W'.uniqid(),
        'goods_id' => 1,
        'coupon_id' => 0,
        'title' => 'W',
        'type' => 1,
        'goods_price' => $price,
        'buy_amount' => 1,
        'total_price' => $price,
        'actual_price' => $price,
        'email' => 'w@e.com',
        'buy_ip' => '127.0.0.1',
        'pay_id' => 0,
        'status' => $status,
    ]);
    // created_at 属 $guarded，须直接赋值绕过批量赋值保护
    $order->created_at = $when;
    $order->save();
}

function invokeGetData(object $widget): array
{
    $m = new ReflectionMethod($widget, 'getData');
    $m->setAccessible(true);

    return $m->invoke($widget);
}

function invokeGetStats(object $widget): array
{
    $m = new ReflectionMethod($widget, 'getStats');
    $m->setAccessible(true);

    return $m->invoke($widget);
}

test('DashboardStats consolidated aggregation returns correct totals', function () {
    $today = now()->toDateTimeString();
    $old = now()->subDays(3)->toDateTimeString();

    makeOrderAt(Order::STATUS_COMPLETED, 10.00, $today);
    makeOrderAt(Order::STATUS_COMPLETED, 20.00, $old);
    makeOrderAt(Order::STATUS_WAIT_PAY, 5.00, $today);
    makeOrderAt(Order::STATUS_PENDING, 5.00, $today);

    $stats = invokeGetStats(new DashboardStats);

    // 4 个 Stat 卡片，且查询无异常即证明多绑定聚合 SQL 正确执行
    expect($stats)->toHaveCount(4);
    // 今日订单 = 3（今天创建的 completed + wait_pay + pending）
    expect((string) $stats[0]->getValue())->toBe('3');
    // 今日营收 = 10.00
    expect($stats[1]->getValue())->toBe('¥10.00');
});

test('RevenueChart groups by day without error', function () {
    makeOrderAt(Order::STATUS_COMPLETED, 30.00, now()->toDateTimeString());

    $data = invokeGetData(new RevenueChart);

    expect($data['datasets'])->toHaveCount(2);
    expect($data['labels'])->toHaveCount(7);
    // 最后一天（今天）营收为 30
    expect((float) end($data['datasets'][0]['data']))->toBe(30.00);
});

test('SalesVolumeChart groups by day without error', function () {
    makeOrderAt(Order::STATUS_COMPLETED, 1.00, now()->toDateTimeString());

    $data = invokeGetData(new SalesVolumeChart);

    expect($data['datasets'])->toHaveCount(2);
    expect($data['labels'])->toHaveCount(7);
});

test('OrderStatusChart includes all status buckets (incl. PROCESSING)', function () {
    makeOrderAt(Order::STATUS_PROCESSING, 1.00, now()->toDateTimeString());

    $data = invokeGetData(new OrderStatusChart);

    // getStatusMap 含 7 个状态
    expect($data['labels'])->toHaveCount(count(Order::getStatusMap()));
    expect($data['datasets'][0]['data'])->toHaveCount(count(Order::getStatusMap()));
});
