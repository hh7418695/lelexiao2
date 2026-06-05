<?php

namespace App\Providers;

use App\Service\CarmisService;
use App\Service\CouponService;
use App\Service\EmailtplService;
use App\Service\GoodsService;
use App\Service\OrderProcessService;
use App\Service\OrderService;
use App\Service\PayService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(GoodsService::class);
        $this->app->singleton(PayService::class);
        $this->app->singleton(CarmisService::class);
        $this->app->singleton(OrderService::class);
        $this->app->singleton(CouponService::class);
        $this->app->singleton(OrderProcessService::class);
        $this->app->singleton(EmailtplService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
