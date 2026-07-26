<?php

namespace App\Payment\Gateways;

use App\Contracts\NotifyResult;
use App\Contracts\PaymentResponse;
use App\Exceptions\RuleValidationException;
use App\Payment\AbstractGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Yansongda\Pay\Pay;

class WechatGateway extends AbstractGateway
{
    public function gateway(string $payway, string $orderSN): PaymentResponse
    {
        try {
            $this->loadGateWay($orderSN, $payway);

            $config = [
                'wechat' => [
                    'default' => [
                        'mch_id' => $this->payGateway->merchant_key,
                        'mch_secret_key' => $this->payGateway->merchant_pem,
                        'mch_secret_cert' => '',
                        'mch_public_cert_path' => '',
                        'notify_url' => url($this->payGateway->pay_handleroute.'/notify_url'),
                        'mode' => Pay::MODE_NORMAL,
                    ],
                ],
                'logger' => ['enable' => false],
                'http' => ['timeout' => 10.0, 'connect_timeout' => 10.0],
            ];

            Pay::config($config);

            $order = [
                'out_trade_no' => $this->order->order_sn,
                'amount' => ['total' => bcmul($this->order->actual_price, '100', 0)],
                'description' => $this->order->order_sn,
            ];

            if ($payway === 'wescan') {
                try {
                    $result = Pay::wechat()->scan($order)->toArray();
                    $result['qr_code'] = $result['code_url'];
                    $result['payname'] = $this->payGateway->pay_name;
                    $result['actual_price'] = (float) $this->order->actual_price;
                    $result['orderid'] = $this->order->order_sn;

                    return $this->renderQrPay($result);
                } catch (\Exception $e) {
                    throw new RuleValidationException(__('lelexiao.prompt.abnormal_payment_channel').$e->getMessage());
                }
            }

            throw new RuleValidationException(__('lelexiao.prompt.abnormal_payment_channel'));
        } catch (RuleValidationException $e) {
            return $this->error($e->getMessage());
        }
    }

    public function notifyUrl(Request $request): NotifyResult
    {
        // 微信 v3 通知体为加密 JSON，须先用商户 APIv3 密钥配置 SDK 才能验签解密；
        // 由于商户信息在解密前不可得，按通知路由定位启用中的微信通道（单商户部署）。
        $payGateway = $this->payService->detailByHandleRoute('/pay/wepay');
        if (! $payGateway) {
            $this->logNotifyReject('/pay/wepay', 'gateway_not_configured');

            return NotifyResult::fail;
        }

        Pay::config([
            'wechat' => ['default' => [
                'mch_id' => $payGateway->merchant_key,
                'mch_secret_key' => $payGateway->merchant_pem,
                'mch_secret_cert' => '',
                'mch_public_cert_path' => '',
                'mode' => Pay::MODE_NORMAL,
            ]],
            'logger' => ['enable' => false],
        ]);

        try {
            // SDK 完成 v3 验签与解密，失败抛异常（fail-closed）
            $result = Pay::wechat()->callback();

            if (($result['trade_state'] ?? '') !== 'SUCCESS') {
                return NotifyResult::fail;
            }

            $orderSN = (string) ($result['out_trade_no'] ?? '');
            $order = $this->orderService->detailOrderSN($orderSN);
            if (! $order || (int) $order->pay_id !== (int) $payGateway->id) {
                $this->logNotifyReject('/pay/wepay', 'order_gateway_mismatch', $orderSN);

                return NotifyResult::fail;
            }

            // v3 金额在 amount.total（单位：分）
            $total = bcdiv((string) ($result['amount']['total'] ?? 0), '100', 2);
            $this->orderProcessService->completedOrder($orderSN, (float) $total, (string) ($result['transaction_id'] ?? ''));

            return NotifyResult::success;
        } catch (\Throwable $e) {
            Log::error('wechat.notify failed', ['error' => $e->getMessage()]);

            return NotifyResult::fail;
        }
    }
}
