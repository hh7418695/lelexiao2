<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\DashboardStats;
use App\Filament\Widgets\OrderStatusChart;
use App\Filament\Widgets\RevenueChart;
use App\Filament\Widgets\SalesVolumeChart;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = '控制台';

    public function getWidgets(): array
    {
        return [
            DashboardStats::class,
            RevenueChart::class,
            OrderStatusChart::class,
            SalesVolumeChart::class,
        ];
    }
}
