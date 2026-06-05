<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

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

        $revenue = $days->map(function ($day) {
            return (float) Order::whereDate('created_at', $day)
                ->where('status', Order::STATUS_COMPLETED)
                ->sum('actual_price');
        });

        $orders = $days->map(function ($day) {
            return Order::whereDate('created_at', $day)->count();
        });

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
