<?php

namespace App\Jobs;

use App\Models\BaseModel;
use App\Models\Order;
use App\Service\GoodsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;

class BarkPush implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;

    public int $timeout = 30;

    public function __construct(private readonly Order $order) {}

    public function handle(GoodsService $goodsService): void
    {
        $goodInfo = $goodsService->detail($this->order->goods_id);

        $apiUrl = lelexiao_config_get('bark_server').'/'.lelexiao_config_get('bark_token');

        $params = [
            'title' => __('lelexiao.prompt.new_order_push').'('.$this->order->actual_price.'元)',
            'body' => __('order.fields.order_id').': '.$this->order->id."\n"
                .__('order.fields.order_sn').': '.$this->order->order_sn."\n"
                .__('order.fields.pay_id').': '.$this->order->pay->pay_name."\n"
                .__('order.fields.title').': '.$this->order->title."\n"
                .__('order.fields.actual_price').': '.$this->order->actual_price."\n"
                .__('order.fields.email').': '.$this->order->email."\n"
                .__('goods.fields.gd_name').': '.$goodInfo->gd_name."\n"
                .__('goods.fields.in_stock').': '.$goodInfo->in_stock."\n"
                .__('order.fields.order_created').': '.$this->order->created_at,
            'icon' => url('assets/common/images/default.jpg'),
            'level' => 'timeSensitive',
            'group' => lelexiao_config_get('text_logo', '乐消宝'),
        ];

        if (lelexiao_config_get('is_open_bark_push_url', 0) == BaseModel::STATUS_OPEN) {
            $params['url'] = url('detail-order-sn/'.$this->order->order_sn);
        }

        Http::timeout(8)->connectTimeout(5)
            ->withoutVerifying()
            ->asForm()
            ->post($apiUrl, $params);
    }
}
