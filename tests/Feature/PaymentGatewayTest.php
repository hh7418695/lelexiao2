<?php

use App\Contracts\NotifyResult;
use App\Contracts\PaymentResponseType;
use App\Exceptions\RuleValidationException;
use App\Payment\GatewayRegistry;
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

test('payment gateways resolve correctly', function (string $payway, string $class) {
    $registry = app(GatewayRegistry::class);
    $gateway = $registry->resolve($payway);
    expect($gateway)->toBeInstanceOf($class);
})->with([
    ['zfbf2f', AlipayGateway::class],
    ['aliweb', AlipayGateway::class],
    ['wescan', WechatGateway::class],
    ['wepay', WechatGateway::class],
    ['stripe', StripeGateway::class],
    ['paypal', PaypalGateway::class],
    ['coinbase', CoinbaseGateway::class],
    ['epusdt', EpusdtGateway::class],
    ['mqq', MapayGateway::class],
    ['mzfb', MapayGateway::class],
    ['pswx', PaysapiGateway::class],
    ['payjswescan', PayjsGateway::class],
    ['vwx', VpayGateway::class],
    ['yipay', YipayGateway::class],
]);

test('unknown gateway throws exception', function () {
    $registry = app(GatewayRegistry::class);
    $registry->resolve('nonexistent');
})->throws(RuleValidationException::class);

test('notify result enum values', function () {
    expect(NotifyResult::success->value)->toBe('success');
    expect(NotifyResult::fail->value)->toBe('fail');
    expect(NotifyResult::error->value)->toBe('error');
    expect(NotifyResult::ok->value)->toBe('ok');
});

test('payment response types', function () {
    expect(PaymentResponseType::View->value)->toBe('view');
    expect(PaymentResponseType::Redirect->value)->toBe('redirect');
    expect(PaymentResponseType::Html->value)->toBe('html');
});
