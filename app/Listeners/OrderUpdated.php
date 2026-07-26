<?php

namespace App\Listeners;

use App\Events\OrderUpdated as OrderUpdatedEvent;
use App\Jobs\MailSend;
use App\Models\Emailtpl;
use App\Models\Order;
use Illuminate\Contracts\Queue\ShouldQueue;

class OrderUpdated implements ShouldQueue
{
    /** 人工处理订单：状态 → 邮件模板标识 */
    private const STATUS_TEMPLATE = [
        Order::STATUS_PENDING => 'pending_order',
        Order::STATUS_COMPLETED => 'completed_order',
        Order::STATUS_FAILURE => 'failed_order',
    ];

    /**
     * Handle the event.
     *
     * 异步执行（ShouldQueue），不占用支付完成事务，模板缺失也不会影响订单流程。
     */
    public function handle(OrderUpdatedEvent $event): void
    {
        // 仅人工处理订单在状态变更时向顾客推送
        if ($event->order->type != Order::MANUAL_PROCESSING) {
            return;
        }

        $token = self::STATUS_TEMPLATE[$event->order->status] ?? null;
        if ($token === null) {
            return;
        }

        $mailtpl = Emailtpl::query()->where('tpl_token', $token)->first();
        if (! $mailtpl) {
            return;
        }

        $sysCache = cache('system-setting');
        $order = [
            'created_at' => date('Y-m-d H:i'),
            'ord_title' => $event->order->title,
            'webname' => $sysCache['text_logo'] ?? '乐消宝',
            'weburl' => config('app.url'),
            'order_id' => $event->order->order_sn,
            'ord_price' => $event->order->actual_price,
            'ord_info' => str_replace(PHP_EOL, '<br/>', (string) $event->order->info),
        ];

        self::sendMailToOrderStatus($mailtpl->toArray(), $order, $event->order->email);
    }

    /**
     * 邮件发送
     *
     * @param  array  $mailtpl  模板
     * @param  array  $order  内容
     * @param  string  $to  接受者
     */
    private static function sendMailToOrderStatus(array $mailtpl, array $order, string $to): void
    {
        $info = replace_mail_tpl($mailtpl, $order);
        MailSend::dispatch($to, $info['tpl_name'], $info['tpl_content']);
    }
}
