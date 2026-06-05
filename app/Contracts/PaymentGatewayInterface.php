<?php

namespace App\Contracts;

use Illuminate\Http\Request;

interface PaymentGatewayInterface
{
    /**
     * 发起支付，返回 PaymentResponse.
     */
    public function gateway(string $payway, string $orderSN): PaymentResponse;

    /**
     * 处理异步通知，返回 NotifyResult.
     */
    public function notifyUrl(Request $request): NotifyResult;
}
