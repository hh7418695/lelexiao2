<?php

use App\Contracts\NotifyResult;
use App\Exceptions\RuleValidationException;
use App\Models\Goods;
use App\Models\Order;
use App\Models\Pay;
use App\Payment\Gateways\CoinbaseGateway;
use App\Payment\Gateways\PaypalGateway;
use App\Payment\Gateways\StripeGateway;
use App\Payment\Gateways\WechatGateway;
use App\Service\OrderProcessService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;

uses(RefreshDatabase::class);

function makePay(array $attrs = []): Pay
{
    return Pay::create(array_merge([
        'pay_name' => 'Test',
        'pay_check' => 'coinbase',
        'pay_method' => Pay::METHOD_JUMP,
        'pay_client' => Pay::PAY_CLIENT_ALL,
        'merchant_id' => '',
        'merchant_key' => 'api-key',
        'merchant_pem' => 'shared-secret',
        'pay_handleroute' => '/pay/coinbase',
        'is_open' => 1,
    ], $attrs));
}

function makeOrder(array $attrs = []): Order
{
    return Order::create(array_merge([
        'order_sn' => 'ORDERTEST'.uniqid(),
        'goods_id' => 1,
        'coupon_id' => 0,
        'title' => 'Test Order',
        'type' => Goods::AUTOMATIC_DELIVERY,
        'goods_price' => 10.00,
        'buy_amount' => 1,
        'total_price' => 10.00,
        'actual_price' => 10.00,
        'email' => 'buyer@example.com',
        'buy_ip' => '127.0.0.1',
        'pay_id' => 0,
        'status' => Order::STATUS_WAIT_PAY,
    ], $attrs));
}

function coinbaseRequest(string $body, string $signature): Request
{
    return Request::create('/pay/coinbase/notify_url', 'POST', [], [], [], [
        'CONTENT_TYPE' => 'application/json',
        'HTTP_X_CC_WEBHOOK_SIGNATURE' => $signature,
    ], $body);
}

// ============ 海外网关：伪造回调防护 ============

test('Coinbase notify rejects confirmed event with invalid signature', function () {
    $pay = makePay();
    $order = makeOrder(['pay_id' => $pay->id]);

    $body = json_encode(['event' => [
        'type' => 'charge:confirmed',
        'data' => ['id' => 'cb_trade_1', 'metadata' => ['customer_id' => $order->order_sn]],
    ]]);

    $gateway = app(CoinbaseGateway::class);
    $result = $gateway->notifyUrl(coinbaseRequest($body, 'totally-wrong-signature'));

    expect($result)->toBe(NotifyResult::fail);
    // 订单未被完成
    expect($order->fresh()->status)->toBe(Order::STATUS_WAIT_PAY);
});

test('Coinbase notify ignores non-final events even with valid signature', function () {
    $pay = makePay();
    $order = makeOrder(['pay_id' => $pay->id]);

    $body = json_encode(['event' => [
        'type' => 'charge:created',
        'data' => ['id' => 'cb_trade_2', 'metadata' => ['customer_id' => $order->order_sn]],
    ]]);
    $validSig = hash_hmac('sha256', $body, 'shared-secret');

    $gateway = app(CoinbaseGateway::class);
    $result = $gateway->notifyUrl(coinbaseRequest($body, $validSig));

    expect($result)->toBe(NotifyResult::fail);
    expect($order->fresh()->status)->toBe(Order::STATUS_WAIT_PAY);
});

test('Coinbase notify passes signature gate with correct HMAC', function () {
    $pay = makePay();
    $order = makeOrder(['pay_id' => $pay->id]);

    $body = json_encode(['event' => [
        'type' => 'charge:confirmed',
        'data' => ['id' => 'cb_trade_3', 'metadata' => ['customer_id' => $order->order_sn]],
    ]]);
    $validSig = hash_hmac('sha256', $body, 'shared-secret');

    // 直接验证私有验签逻辑：正确 HMAC 应通过
    $ref = new ReflectionMethod(CoinbaseGateway::class, 'verifyWebhook');
    $ref->setAccessible(true);
    $ok = $ref->invoke(app(CoinbaseGateway::class), $body, $validSig, 'shared-secret');

    expect($ok)->toBeTrue();
});

test('Stripe async notify can no longer complete an order (forgery closed)', function () {
    $gateway = app(StripeGateway::class);
    $request = Request::create('/pay/stripe/notify_url', 'POST', [
        'orderid' => 'ANY', 'amount' => 1000, 'trade_no' => 'x',
    ]);

    expect($gateway->notifyUrl($request))->toBe(NotifyResult::fail);
});

test('PayPal async notify can no longer complete an order (forgery closed)', function () {
    $gateway = app(PaypalGateway::class);
    $request = Request::create('/pay/paypal/notify_url', 'POST', ['order_id' => 'ANY']);

    expect($gateway->notifyUrl($request))->toBe(NotifyResult::fail);
});

// ============ 订单完成：幂等与金额校验 ============

test('completedOrder is idempotent for already-processed orders', function () {
    $goods = Goods::create([
        'gd_name' => 'G', 'gd_description' => 'd', 'gd_keywords' => 'k',
        'group_id' => 1, 'type' => Goods::AUTOMATIC_DELIVERY,
        'retail_price' => 10, 'actual_price' => 10,
        'in_stock' => 5, 'sales_volume' => 3, 'is_open' => 1, 'ord' => 0,
    ]);
    $order = makeOrder([
        'goods_id' => $goods->id,
        'status' => Order::STATUS_COMPLETED,
        'actual_price' => 10.00,
    ]);

    $svc = app(OrderProcessService::class);
    $result = $svc->completedOrder($order->order_sn, 10.00, 'retry-trade');

    // 早退：不重复扣库存/加销量
    expect($result->status)->toBe(Order::STATUS_COMPLETED);
    expect($goods->fresh()->in_stock)->toBe(5);
    expect($goods->fresh()->sales_volume)->toBe(3);
});

test('completedOrder rejects amount mismatch', function () {
    $order = makeOrder(['status' => Order::STATUS_WAIT_PAY, 'actual_price' => 10.00]);

    $svc = app(OrderProcessService::class);
    $svc->completedOrder($order->order_sn, 5.00, 'wrong-amount');
})->throws(RuleValidationException::class);

test('Wechat provides v3-compliant JSON ack', function () {
    $gateway = app(WechatGateway::class);

    $ok = $gateway->ackResponse(NotifyResult::success);
    expect($ok->getStatusCode())->toBe(200);
    expect($ok->getData(true))->toBe(['code' => 'SUCCESS', 'message' => '成功']);

    $bad = $gateway->ackResponse(NotifyResult::fail);
    expect($bad->getStatusCode())->toBe(500);
    expect($bad->getData(true)['code'])->toBe('FAIL');
});
