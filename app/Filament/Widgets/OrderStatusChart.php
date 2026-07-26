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

        // 状态 → 颜色；遍历 getStatusMap() 动态生成，避免手工枚举漏项（如 PROCESSING）
        $colors = [
            Order::STATUS_WAIT_PAY => '#fbbf24',   // 待支付 - amber
            Order::STATUS_PENDING => '#60a5fa',    // 待处理 - blue
            Order::STATUS_PROCESSING => '#a78bfa', // 处理中 - violet
            Order::STATUS_COMPLETED => '#4ade80',  // 已完成 - green
            Order::STATUS_FAILURE => '#f87171',    // 失败 - red
            Order::STATUS_ABNORMAL => '#fb923c',   // 异常 - orange
            Order::STATUS_EXPIRED => '#9ca3af',    // 过期 - gray
        ];

        $data = [];
        $labels = [];
        $backgroundColor = [];
        foreach (Order::getStatusMap() as $status => $label) {
            $labels[] = $label;
            $data[] = $statuses[$status] ?? 0;
            $backgroundColor[] = $colors[$status] ?? '#9ca3af';
        }

        return [
            'datasets' => [[
                'data' => $data,
                'backgroundColor' => $backgroundColor,
            ]],
            'labels' => $labels,
        ];
    }
}
