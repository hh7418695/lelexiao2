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

        // 单条条件聚合，替代原先 7 条独立 count/sum 查询
        $s = Order::query()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(CASE WHEN created_at >= ? THEN 1 ELSE 0 END) as today', [$today])
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as completed', [Order::STATUS_COMPLETED])
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as pending', [Order::STATUS_PENDING])
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as wait_pay', [Order::STATUS_WAIT_PAY])
            ->selectRaw('SUM(CASE WHEN status = ? THEN actual_price ELSE 0 END) as total_revenue', [Order::STATUS_COMPLETED])
            ->selectRaw('SUM(CASE WHEN status = ? AND created_at >= ? THEN actual_price ELSE 0 END) as today_revenue', [Order::STATUS_COMPLETED, $today])
            ->first();

        $totalOrders = (int) $s->total;
        $completedOrders = (int) $s->completed;

        return [
            Stat::make('今日订单', (int) $s->today)
                ->description('总订单: '.$totalOrders)
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('primary'),

            Stat::make('今日营收', '¥'.number_format((float) $s->today_revenue, 2))
                ->description('总营收: ¥'.number_format((float) $s->total_revenue, 2))
                ->descriptionIcon('heroicon-m-currency-yen')
                ->color('success'),

            Stat::make('订单完成率', $totalOrders > 0 ? round($completedOrders / $totalOrders * 100, 1).'%' : '0%')
                ->description('已完成: '.$completedOrders.' 单')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('warning'),

            Stat::make('待处理', (int) $s->pending)
                ->description('待支付: '.(int) $s->wait_pay)
                ->descriptionIcon('heroicon-m-clock')
                ->color('danger'),
        ];
    }
}
