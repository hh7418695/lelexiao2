<?php

use App\Payment\Gateways\AlipayGateway;
use App\Payment\Gateways\MapayGateway;
use App\Payment\Gateways\VpayGateway;
use App\Payment\Gateways\YipayGateway;
use App\Payment\Gateways\PayjsGateway;
use App\Payment\Gateways\EpusdtGateway;
use App\Payment\Gateways\PaysapiGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;

uses(RefreshDatabase::class);

test('Alipay notify returns error for invalid request', function () {
    $gateway = app(AlipayGateway::class);
    $request = Request::create('/pay/alipay/notify_url', 'POST', ['out_trade_no' => 'XXXX']);
    $result = $gateway->notifyUrl($request);
    expect($result)->toBe(\App\Contracts\NotifyResult::error);
});

test('Mapay notify validates signature', function () {
    $gateway = app(MapayGateway::class);
    $request = Request::create('/pay/mapay/notify_url', 'POST', [
        'pay_id' => 'BAD_SIGN_DATA', 'sign' => 'invalid_sign',
    ]);
    $result = $gateway->notifyUrl($request);
    expect($result)->toBe(\App\Contracts\NotifyResult::fail);
});

test('Vpay notify validates signature', function () {
    $gateway = app(VpayGateway::class);
    $request = Request::create('/pay/vpay/notify_url', 'POST', [
        'param' => 'INVALID_PARAM', 'payId' => '123', 'type' => '1', 'price' => '1.00', 'reallyPrice' => '1.00', 'sign' => 'bad_md5',
    ]);
    $result = $gateway->notifyUrl($request);
    expect($result)->toBe(\App\Contracts\NotifyResult::fail);
});

test('Yipay notify validates signature', function () {
    $gateway = app(YipayGateway::class);
    $request = Request::create('/pay/yipay/notify_url', 'GET', [
        'out_trade_no' => 'MISSING_ORDER', 'sign' => 'bad_md5',
    ]);
    $result = $gateway->notifyUrl($request);
    expect($result)->toBe(\App\Contracts\NotifyResult::fail);
});

test('Payjs notify validates signature', function () {
    $gateway = app(PayjsGateway::class);
    $request = Request::create('/pay/payjs/notify_url', 'POST', [
        'out_trade_no' => 'NOT_FOUND', 'sign' => 'bad_sign',
    ]);
    $result = $gateway->notifyUrl($request);
    expect($result)->toBe(\App\Contracts\NotifyResult::error);
});

test('Epusdt notify validates signature', function () {
    $gateway = app(EpusdtGateway::class);
    $request = Request::create('/pay/epusdt/notify_url', 'POST', [
        'order_id' => 'NOT_FOUND', 'signature' => 'bad_sig', 'amount' => 1, 'trade_id' => 't1',
    ]);
    $result = $gateway->notifyUrl($request);
    expect($result)->toBe(\App\Contracts\NotifyResult::fail);
});

test('Paysapi notify validates key', function () {
    $gateway = app(PaysapiGateway::class);
    $request = Request::create('/pay/paysapi/notify_url', 'POST', ['orderid' => 'BAD', 'key' => 'wrong']);
    $result = $gateway->notifyUrl($request);
    expect($result)->toBe(\App\Contracts\NotifyResult::error);
});
