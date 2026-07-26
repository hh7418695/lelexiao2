<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class RevenueChart extends ChartWidget
{
    protected static ?string $heading = '近 7 日营收趋势';

    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $days = collect(range(6, 0))->map(fn ($i) => Carbon::today()->subDays($i));
        $start = Carbon::today()->subDays(6);

        // 单条聚合查询按天分组，避免逐天 N 次往返
        $revenueByDay = Order::query()
            ->where('status', Order::STATUS_COMPLETED)
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as d, SUM(actual_price) as total')
            ->groupBy('d')
            ->pluck('total', 'd');

        $ordersByDay = Order::query()
            ->where('created_at', '>=', $start)
            ->selectRaw('DATE(created_at) as d, COUNT(*) as cnt')
            ->groupBy('d')
            ->pluck('cnt', 'd');

        $revenue = $days->map(fn ($d) => (float) ($revenueByDay[$d->toDateString()] ?? 0));
        $orders = $days->map(fn ($d) => (int) ($ordersByDay[$d->toDateString()] ?? 0));

        return [
            'datasets' => [
                [
                    'label' => '营收 (¥)',
                    'data' => $revenue->toArray(),
                    'borderColor' => '#4ade80',
                    'backgroundColor' => 'rgba(74, 222, 128, 0.1)',
                    'fill' => true,
                    'tension' => 0.3,
                    'yAxisID' => 'y',
                ],
                [
                    'label' => '订单数',
                    'data' => $orders->toArray(),
                    'borderColor' => '#60a5fa',
                    'backgroundColor' => 'rgba(96, 165, 250, 0.1)',
                    'fill' => true,
                    'tension' => 0.3,
                    'yAxisID' => 'y1',
                ],
            ],
            'labels' => $days->map(fn ($d) => $d->format('m/d'))->toArray(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'type' => 'linear',
                    'position' => 'left',
                    'title' => ['display' => true, 'text' => '营收 (¥)'],
                ],
                'y1' => [
                    'type' => 'linear',
                    'position' => 'right',
                    'title' => ['display' => true, 'text' => '订单数'],
                    'grid' => ['drawOnChartArea' => false],
                ],
            ],
        ];
    }
}
