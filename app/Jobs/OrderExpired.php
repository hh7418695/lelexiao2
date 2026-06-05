<?php

namespace App\Jobs;

use App\Models\Order;
use App\Service\OrderService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class OrderExpired implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $timeout = 20;

    public function __construct(private readonly string $orderSN) {}

    public function handle(OrderService $orderService): void
    {
        $order = $orderService->detailOrderSN($this->orderSN);
        if ($order && $order->status == Order::STATUS_WAIT_PAY) {
            $orderService->expiredOrderSN($this->orderSN);
            CouponBack::dispatch($order);
        }
    }
}
