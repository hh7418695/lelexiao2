<?php

namespace App\Contracts;

use Symfony\Component\HttpFoundation\Response;

/**
 * 需要自定义异步通知应答（ACK）格式的网关实现此接口。
 *
 * 多数网关接受纯文本 success/fail/ok（NotifyResult->value）即可，无需实现；
 * 少数协议（如微信 v3 要求 JSON {"code":"SUCCESS"}）才需要自定义应答体与状态码。
 */
interface ProvidesCustomAck
{
    public function ackResponse(NotifyResult $result): Response;
}
