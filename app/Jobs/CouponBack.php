<?php

namespace App\Jobs;

use App\Models\Order;
use App\Service\CouponService;
use App\Service\OrderService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CouponBack implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $timeout = 20;

    public function __construct(private readonly Order $order) {}

    public function handle(CouponService $couponService, OrderService $orderService): void
    {
        if ($this->order->coupon_id) {
            $couponService->retIncrByID($this->order->coupon_id);
            $orderService->couponIsBack($this->order->order_sn);
        }
    }
}
