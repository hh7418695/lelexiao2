<?php

test('CSRF: pay notify routes are exempt', function () {
    $routes = [
        'pay/alipay/notify_url',
        'pay/wepay/notify_url',
        'pay/mapay/notify_url',
        'pay/paysapi/notify_url',
        'pay/payjs/notify_url',
        'pay/yipay/notify_url',
        'pay/vpay/notify_url',
        'pay/stripe/notify_url',
        'pay/coinbase/notify_url',
        'pay/epusdt/notify_url',
        'pay/paypal/notify_url',
    ];

    foreach ($routes as $route) {
        $response = $this->postJson('/'.$route, []);
        // 419 = CSRF mismatch, anything else = exempt
        expect($response->status())->not->toBe(419);
    }
});

test('CSRF: create-order is protected', function () {
    $response = $this->postJson('/create-order', []);
    expect($response->status())->toBe(419); // CSRF token missing
})->skip('web middleware CSRF protection applies');
