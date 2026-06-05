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

        $completed = $days->map(fn ($d) => Order::whereDate('created_at', $d)->where('status', Order::STATUS_COMPLETED)->count());
        $failed = $days->map(fn ($d) => Order::whereDate('created_at', $d)->whereIn('status', [Order::STATUS_FAILURE, Order::STATUS_EXPIRED])->count());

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
