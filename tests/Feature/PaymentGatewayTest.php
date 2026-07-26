<?php

use App\Payment\GatewayRegistry;

test('payment gateways resolve correctly', function (string $payway, string $class) {
    $registry = app(GatewayRegistry::class);
    $gateway = $registry->resolve($payway);
    expect($gateway)->toBeInstanceOf($class);
})->with([
    ['zfbf2f', App\Payment\Gateways\AlipayGateway::class],
    ['aliweb', App\Payment\Gateways\AlipayGateway::class],
    ['wescan', App\Payment\Gateways\WechatGateway::class],
    ['wepay', App\Payment\Gateways\WechatGateway::class],
    ['stripe', App\Payment\Gateways\StripeGateway::class],
    ['paypal', App\Payment\Gateways\PaypalGateway::class],
    ['coinbase', App\Payment\Gateways\CoinbaseGateway::class],
    ['epusdt', App\Payment\Gateways\EpusdtGateway::class],
    ['mqq', App\Payment\Gateways\MapayGateway::class],
    ['mzfb', App\Payment\Gateways\MapayGateway::class],
    ['pswx', App\Payment\Gateways\PaysapiGateway::class],
    ['payjswescan', App\Payment\Gateways\PayjsGateway::class],
    ['vwx', App\Payment\Gateways\VpayGateway::class],
    ['yipay', App\Payment\Gateways\YipayGateway::class],
]);

test('unknown gateway throws exception', function () {
    $registry = app(GatewayRegistry::class);
    $registry->resolve('nonexistent');
})->throws(\App\Exceptions\RuleValidationException::class);

test('notify result enum values', function () {
    expect(\App\Contracts\NotifyResult::success->value)->toBe('success');
    expect(\App\Contracts\NotifyResult::fail->value)->toBe('fail');
    expect(\App\Contracts\NotifyResult::error->value)->toBe('error');
    expect(\App\Contracts\NotifyResult::ok->value)->toBe('ok');
});

test('payment response types', function () {
    expect(\App\Contracts\PaymentResponseType::View->value)->toBe('view');
    expect(\App\Contracts\PaymentResponseType::Redirect->value)->toBe('redirect');
    expect(\App\Contracts\PaymentResponseType::Html->value)->toBe('html');
});
