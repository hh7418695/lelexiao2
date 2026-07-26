<?php

namespace App\Payment\Gateways;

use App\Contracts\NotifyResult;
use App\Contracts\PaymentResponse;
use App\Exceptions\RuleValidationException;
use App\Payment\AbstractGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Yansongda\Pay\Pay;

class AlipayGateway extends AbstractGateway
{
    public function gateway(string $payway, string $orderSN): PaymentResponse
    {
        try {
            $this->loadGateWay($orderSN, $payway);

            $config = [
                'alipay' => [
                    'default' => [
                        'app_id' => $this->payGateway->merchant_id,
                        'app_secret_cert' => $this->payGateway->merchant_pem,
                        'app_public_cert_path' => $this->payGateway->merchant_key ?: '',
                        'alipay_public_cert_path' => '',
                        'alipay_root_cert_path' => '',
                        'notify_url' => url($this->payGateway->pay_handleroute.'/notify_url'),
                        'return_url' => url('detail-order-sn', ['orderSN' => $this->order->order_sn]),
                        'mode' => Pay::MODE_NORMAL,
                    ],
                ],
                'logger' => ['enable' => false],
                'http' => ['timeout' => 10.0, 'connect_timeout' => 10.0],
            ];

            Pay::config($config);

            $order = [
                'out_trade_no' => $this->order->order_sn,
                'total_amount' => (float) $this->order->actual_price,
                'subject' => $this->order->order_sn,
            ];

            return match ($payway) {
                'zfbf2f', 'alipayscan' => $this->handleScan($order),
                'aliweb' => $this->handleWeb($order),
                default => throw new RuleValidationException(__('lelexiao.prompt.abnormal_payment_channel')),
            };
        } catch (RuleValidationException $e) {
            return $this->error($e->getMessage());
        }
    }

    private function handleScan(array $order): PaymentResponse
    {
        try {
            $result = Pay::alipay()->scan($order)->toArray();
            $result['payname'] = $this->order->order_sn;
            $result['actual_price'] = (float) $this->order->actual_price;
            $result['orderid'] = $this->order->order_sn;
            $result['jump_payuri'] = $result['qr_code'];

            return $this->renderQrPay($result);
        } catch (\Exception $e) {
            return $this->error(__('lelexiao.prompt.abnormal_payment_channel').$e->getMessage());
        }
    }

    private function handleWeb(array $order): PaymentResponse
    {
        try {
            return PaymentResponse::raw(Pay::alipay()->web($order));
        } catch (\Exception $e) {
            return $this->error(__('lelexiao.prompt.abnormal_payment_channel').$e->getMessage());
        }
    }

    public function notifyUrl(Request $request): NotifyResult
    {
        $orderSN = $request->input('out_trade_no');
        $order = $this->orderService->detailOrderSN($orderSN);
        if (! $order) {
            return NotifyResult::error;
        }

        $payGateway = $this->payService->detail($order->pay_id);
        if (! $payGateway || $payGateway->pay_handleroute !== '/pay/alipay') {
            return NotifyResult::fail;
        }

        $config = [
            'alipay' => ['default' => [
                'app_id' => $payGateway->merchant_id,
                'app_secret_cert' => $payGateway->merchant_pem,
                'app_public_cert_path' => $payGateway->merchant_key ?: '',
                'alipay_public_cert_path' => '',
                'alipay_root_cert_path' => '',
            ]],
            'logger' => ['enable' => false],
        ];
        Pay::config($config);

        try {
            $result = Pay::alipay()->callback();
            if ($result->trade_status === 'TRADE_SUCCESS' || $result->trade_status === 'TRADE_FINISHED') {
                $this->orderProcessService->completedOrder($result->out_trade_no, $result->total_amount, $result->trade_no);

                return NotifyResult::success;
            }

            // 非成功交易状态（如 WAIT_BUYER_PAY / 交易关闭）不完成订单，回 fail 交由支付宝按需重试
            return NotifyResult::fail;
        } catch (\Exception $e) {
            Log::error('alipay.notify failed', ['order_sn' => $orderSN, 'error' => $e->getMessage()]);

            return NotifyResult::fail;
        }
    }
}
