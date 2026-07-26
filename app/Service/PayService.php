<?php

namespace App\Service;

use App\Models\Pay;

class PayService
{
    /**
     * 加载支付网关.
     */
    public function pays(string $payClient = Pay::PAY_CLIENT_PC): ?array
    {
        $payGateway = Pay::query()
            ->whereIn('pay_client', [$payClient, Pay::PAY_CLIENT_ALL])
            ->where('is_open', Pay::STATUS_OPEN)
            ->get();

        return $payGateway ? $payGateway->toArray() : null;
    }

    /**
     * 通过支付标识获得支付配置.
     */
    public function detailByCheck(string $check): ?Pay
    {
        return Pay::query()
            ->where('pay_check', $check)
            ->where('is_open', Pay::STATUS_OPEN)
            ->first();
    }

    /**
     * 通过id查询支付网关.
     */
    public function detail(int $id): ?Pay
    {
        return Pay::query()
            ->where('id', $id)
            ->where('is_open', Pay::STATUS_OPEN)
            ->first();
    }

    /**
     * 通过处理路由查询启用的支付网关（用于无法从通知体定位商户的场景，如微信 v3）.
     */
    public function detailByHandleRoute(string $route): ?Pay
    {
        return Pay::query()
            ->where('pay_handleroute', $route)
            ->where('is_open', Pay::STATUS_OPEN)
            ->first();
    }
}
