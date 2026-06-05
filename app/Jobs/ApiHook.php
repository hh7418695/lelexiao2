<?php

namespace App\Jobs;

use App\Models\Order;
use App\Service\GoodsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;

class ApiHook implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;

    public int $timeout = 30;

    public function __construct(private readonly Order $order) {}

    public function handle(GoodsService $goodsService): void
    {
        $goodInfo = $goodsService->detail($this->order->goods_id);
        if (empty($goodInfo->api_hook)) {
            return;
        }

        Http::timeout(15)
            ->withOptions(['verify' => true])
            ->post($goodInfo->api_hook, [
                'title' => $this->order->title,
                'order_sn' => $this->order->order_sn,
                'email' => $this->order->email,
                'actual_price' => $this->order->actual_price,
                'order_info' => $this->order->info,
                'good_id' => $goodInfo->id,
                'gd_name' => $goodInfo->gd_name,
            ]);
    }
}
