<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;

class OrderStatusChart extends ChartWidget
{
    protected static ?string $heading = '订单状态分布';
    protected static ?int $sort = 2;

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $statuses = Order::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $map = Order::getStatusMap();

        return [
            'datasets' => [[
                'data' => [
                    $statuses[Order::STATUS_WAIT_PAY] ?? 0,
                    $statuses[Order::STATUS_PENDING] ?? 0,
                    $statuses[Order::STATUS_COMPLETED] ?? 0,
                    $statuses[Order::STATUS_FAILURE] ?? 0,
                    $statuses[Order::STATUS_ABNORMAL] ?? 0,
                    $statuses[Order::STATUS_EXPIRED] ?? 0,
                ],
                'backgroundColor' => [
                    '#fbbf24', // 待支付 - amber
                    '#60a5fa', // 待处理 - blue
                    '#4ade80', // 已完成 - green
                    '#f87171', // 失败 - red
                    '#fb923c', // 异常 - orange
                    '#9ca3af', // 过期 - gray
                ],
            ]],
            'labels' => [
                $map[Order::STATUS_WAIT_PAY] ?? '待支付',
                $map[Order::STATUS_PENDING] ?? '待处理',
                $map[Order::STATUS_COMPLETED] ?? '已完成',
                $map[Order::STATUS_FAILURE] ?? '失败',
                $map[Order::STATUS_ABNORMAL] ?? '异常',
                $map[Order::STATUS_EXPIRED] ?? '过期',
            ],
        ];
    }
}
