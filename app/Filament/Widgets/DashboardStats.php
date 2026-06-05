<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStats extends BaseWidget
{
    protected function getStats(): array
    {
        $today = now()->startOfDay();

        $totalOrders = Order::count();
        $todayOrders = Order::where('created_at', '>=', $today)->count();
        $completedOrders = Order::where('status', Order::STATUS_COMPLETED)->count();
        $todayRevenue = Order::where('created_at', '>=', $today)
            ->where('status', Order::STATUS_COMPLETED)
            ->sum('actual_price');

        $totalRevenue = Order::where('status', Order::STATUS_COMPLETED)->sum('actual_price');

        return [
            Stat::make('今日订单', $todayOrders)
                ->description('总订单: ' . $totalOrders)
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('primary'),

            Stat::make('今日营收', '¥' . number_format((float) $todayRevenue, 2))
                ->description('总营收: ¥' . number_format((float) $totalRevenue, 2))
                ->descriptionIcon('heroicon-m-currency-yen')
                ->color('success'),

            Stat::make('订单完成率', $totalOrders > 0 ? round($completedOrders / $totalOrders * 100, 1) . '%' : '0%')
                ->description('已完成: ' . $completedOrders . ' 单')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('warning'),

            Stat::make('待处理', Order::where('status', Order::STATUS_PENDING)->count())
                ->description('待支付: ' . Order::where('status', Order::STATUS_WAIT_PAY)->count())
                ->descriptionIcon('heroicon-m-clock')
                ->color('danger'),
        ];
    }
}
