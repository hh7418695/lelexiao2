<?php

namespace App\Payment\Gateways;

use App\Contracts\NotifyResult;
use App\Contracts\PaymentResponse;
use App\Contracts\ProvidesCustomAck;
use App\Exceptions\RuleValidationException;
use App\Payment\AbstractGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Yansongda\Pay\Pay;

class WechatGateway extends AbstractGateway implements ProvidesCustomAck
{
    public function gateway(string $payway, string $orderSN): PaymentResponse
    {
        try {
            $this->loadGateWay($orderSN, $payway);

            Pay::config($this->buildConfig(
                $this->payGateway,
                notifyUrl: url($this->payGateway->pay_handleroute.'/notify_url'),
            ));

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

        Pay::config($this->buildConfig($payGateway));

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

    /**
     * 微信 v3 要求的应答格式：成功 200 + code=SUCCESS，失败 5xx + code=FAIL（触发重试）.
     */
    public function ackResponse(NotifyResult $result): Response
    {
        if ($result === NotifyResult::success) {
            return response()->json(['code' => 'SUCCESS', 'message' => '成功'], 200);
        }

        return response()->json(['code' => 'FAIL', 'message' => '失败'], 500);
    }

    /**
     * 构建微信 v3 SDK 配置.
     *
     * 字段映射：merchant_key=商户号(mch_id)，merchant_pem=APIv3 密钥，
     * merchant_cert=商户证书 apiclient_cert.pem，merchant_private_key=商户私钥 apiclient_key.pem。
     * yansongda v3 的证书项既接受文件路径也接受 PEM 内容本身；平台证书由 SDK 自动下载。
     */
    private function buildConfig(\App\Models\Pay $payGateway, ?string $notifyUrl = null): array
    {
        $default = [
            'mch_id' => $payGateway->merchant_key,
            'mch_secret_key' => $payGateway->merchant_pem,
            'mch_secret_cert' => $payGateway->merchant_private_key ?: '',
            'mch_public_cert_path' => $payGateway->merchant_cert ?: '',
            'mode' => Pay::MODE_NORMAL,
        ];
        if ($notifyUrl !== null) {
            $default['notify_url'] = $notifyUrl;
        }

        return [
            'wechat' => ['default' => $default],
            'logger' => ['enable' => false],
            'http' => ['timeout' => 10.0, 'connect_timeout' => 10.0],
        ];
    }
}
