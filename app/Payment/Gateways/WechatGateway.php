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
        $xml = file_get_contents('php://input');
        $arr = json_decode(json_encode(simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA)), true);
        $oid = $arr['out_trade_no'] ?? '';
        $order = $this->orderService->detailOrderSN($oid);
        if (! $order) {
            return NotifyResult::error;
        }

        $payGateway = $this->payService->detail($order->pay_id);
        if (! $payGateway || $payGateway->pay_handleroute !== '/pay/wepay') {
            return NotifyResult::fail;
        }

        $config = [
            'wechat' => ['default' => [
                'mch_id' => $payGateway->merchant_key,
                'mch_secret_key' => $payGateway->merchant_pem,
                'mch_secret_cert' => '',
                'mch_public_cert_path' => '',
            ]],
            'logger' => ['enable' => false],
        ];
        Pay::config($config);

        try {
            $result = Pay::wechat()->callback();
            $totalFee = bcdiv((string) $result->total_fee, '100', 2);
            $this->orderProcessService->completedOrder($result->out_trade_no, (float) $totalFee, $result->transaction_id);

            return NotifyResult::success;
        } catch (\Exception $e) {
            Log::error('wechat.notify failed', ['order_sn' => $oid, 'error' => $e->getMessage()]);

            return NotifyResult::fail;
        }
    }
}
