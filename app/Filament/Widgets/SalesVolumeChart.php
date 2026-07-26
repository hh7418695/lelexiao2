<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class SalesVolumeChart extends ChartWidget
{
    protected static ?string $heading = '近 7 日销售笔数';

    protected static ?int $sort = 3;

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $days = collect(range(6, 0))->map(fn ($i) => Carbon::today()->subDays($i));
        $start = Carbon::today()->subDays(6);

        // 单条聚合按天分组，避免逐天 N 次往返
        $completedByDay = Order::query()
            ->where('status', Order::STATUS_COMPLETED)
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as d, COUNT(*) as cnt')
            ->groupBy('d')
            ->pluck('cnt', 'd');

        $failedByDay = Order::query()
            ->whereIn('status', [Order::STATUS_FAILURE, Order::STATUS_EXPIRED])
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as d, COUNT(*) as cnt')
            ->groupBy('d')
            ->pluck('cnt', 'd');

        $completed = $days->map(fn ($d) => (int) ($completedByDay[$d->toDateString()] ?? 0));
        $failed = $days->map(fn ($d) => (int) ($failedByDay[$d->toDateString()] ?? 0));

        return [
            'datasets' => [
                [
                    'label' => '已完成',
                    'data' => $completed->toArray(),
                    'backgroundColor' => '#4ade80',
                ],
                [
                    'label' => '未完成',
                    'data' => $failed->toArray(),
                    'backgroundColor' => '#f87171',
                ],
            ],
            'labels' => $days->map(fn ($d) => $d->format('m/d'))->toArray(),
        ];
    }
}
