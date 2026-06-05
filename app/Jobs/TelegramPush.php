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

class TelegramPush implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;

    public int $timeout = 30;

    public function __construct(private readonly Order $order) {}

    public function handle(GoodsService $goodsService): void
    {
        $goodInfo = $goodsService->detail($this->order->goods_id);

        $formatText = '*'.__('lelexiao.prompt.new_order_push').'('.$this->order->actual_price.'元)*%0A'
            .__('order.fields.order_id').': `'.$this->order->id.'`%0A'
            .__('order.fields.order_sn').': `'.$this->order->order_sn.'`%0A'
            .__('order.fields.pay_id').': `'.$this->order->pay->pay_name.'`%0A'
            .__('order.fields.title').': '.$this->order->title.'%0A'
            .__('order.fields.actual_price').': '.$this->order->actual_price.'%0A'
            .__('order.fields.email').': `'.$this->order->email.'`%0A'
            .__('goods.fields.gd_name').': `'.$goodInfo->gd_name.'`%0A'
            .__('goods.fields.in_stock').': `'.$goodInfo->in_stock.'`%0A'
            .__('order.fields.order_created').': '.$this->order->created_at;

        $apiUrl = 'https://api.telegram.org/bot'.lelexiao_config_get('telegram_bot_token')
            .'/sendMessage?chat_id='.lelexiao_config_get('telegram_userid').'&parse_mode=Markdown&text='.$formatText;

        Http::timeout(8)->connectTimeout(5)->post($apiUrl);
    }
}
