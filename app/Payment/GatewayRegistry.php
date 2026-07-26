<?php

namespace App\Payment;

use App\Contracts\PaymentGatewayInterface;
use App\Exceptions\RuleValidationException;
use App\Payment\Gateways\AlipayGateway;
use App\Payment\Gateways\CoinbaseGateway;
use App\Payment\Gateways\EpusdtGateway;
use App\Payment\Gateways\MapayGateway;
use App\Payment\Gateways\PayjsGateway;
use App\Payment\Gateways\PaypalGateway;
use App\Payment\Gateways\PaysapiGateway;
use App\Payment\Gateways\StripeGateway;
use App\Payment\Gateways\VpayGateway;
use App\Payment\Gateways\WechatGateway;
use App\Payment\Gateways\YipayGateway;
use App\Service\OrderProcessService;
use App\Service\OrderService;
use App\Service\PayService;

class GatewayRegistry
{
    /** @var array<string, class-string<PaymentGatewayInterface>> */
    private const GATEWAYS = [
        'zfbf2f' => AlipayGateway::class,
        'alipayscan' => AlipayGateway::class,
        'aliweb' => AlipayGateway::class,
        'wescan' => WechatGateway::class,
        'wepay' => WechatGateway::class,   // 微信 v3 异步通知路由（pay_handleroute=/pay/wepay）
        'stripe' => StripeGateway::class,
        'paypal' => PaypalGateway::class,
        'coinbase' => CoinbaseGateway::class,
        'epusdt' => EpusdtGateway::class,
        'mqq' => MapayGateway::class,
        'mzfb' => MapayGateway::class,
        'mwx' => MapayGateway::class,
        'pszfb' => PaysapiGateway::class,
        'pswx' => PaysapiGateway::class,
        'payjswescan' => PayjsGateway::class,
        'vzfb' => VpayGateway::class,
        'vwx' => VpayGateway::class,
        'yipay' => YipayGateway::class,
    ];

    public function __construct(
        private readonly OrderService $orderService,
        private readonly PayService $payService,
        private readonly OrderProcessService $orderProcessService,
    ) {}

    /**
     * @throws RuleValidationException
     */
    public function resolve(string $payway): PaymentGatewayInterface
    {
        $class = self::GATEWAYS[$payway] ?? null;
        if (! $class) {
            throw new RuleValidationException('Unsupported payment gateway: '.$payway);
        }

        return new $class($this->orderService, $this->payService, $this->orderProcessService);
    }
}
