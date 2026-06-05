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

class WorkWeiXinPush implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public int $timeout = 30;

    public function __construct(private readonly Order $order) {}

    public function handle(GoodsService $goodsService): void
    {
        $goodInfo = $goodsService->detail($this->order->goods_id);

        $apiUrl = 'https://qyapi.weixin.qq.com/cgi-bin/webhook/send?key='.lelexiao_config_get('qywxbot_key');

        $params = [
            'msgtype' => 'markdown',
            'markdown' => [
                'content' => __('lelexiao.prompt.new_order_push').'(<font color="warning">'.$this->order->actual_price."</font>元)\n"
                    .'>'.__('order.fields.order_id').': <font color="comment">'.$this->order->id."</font>\n"
                    .'>'.__('order.fields.order_sn').': <font color="comment">'.$this->order->order_sn."</font>\n"
                    .'>'.__('order.fields.pay_id').': <font color="comment">'.$this->order->pay->pay_name."</font>\n"
                    .'>'.__('order.fields.title').': <font color="comment">'.$this->order->title."</font>\n"
                    .'>'.__('order.fields.actual_price').': <font color="comment">'.$this->order->actual_price."</font>\n"
                    .'>'.__('order.fields.email').': <font color="comment">'.$this->order->email."</font>\n"
                    .'>'.__('goods.fields.gd_name').': <font color="comment">'.$goodInfo->gd_name."</font>\n"
                    .'>'.__('goods.fields.in_stock').': <font color="comment">'.$goodInfo->in_stock."</font>\n"
                    .'>'.__('order.fields.order_created').': <font color="comment">'.$this->order->created_at.'</font>',
            ],
        ];

        Http::timeout(8)->connectTimeout(5)
            ->withoutVerifying()
            ->post($apiUrl, $params);
    }
}
