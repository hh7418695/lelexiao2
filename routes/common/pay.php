<?php

use Illuminate\Support\Facades\Route;

// 支付网关跳转（零元订单检测 + 路由转发）
Route::get('pay-gateway/{handle}/{payway}/{orderSN}', 'PaymentController@redirectGateway');

// 统一支付网关路由
Route::group(['prefix' => 'pay', 'middleware' => ['web', 'lelexiao.pay_gate_way']], function () {
    // 网关入口 + 异步通知
    Route::get('{gateway}/{payway}/{orderSN}', 'PaymentController@gateway');
    Route::post('{gateway}/notify_url', 'PaymentController@notify');

    // Stripe 特殊路由
    Route::get('stripe/return_url', 'PaymentController@stripeReturn');
    Route::post('stripe/charge', 'PaymentController@stripeCharge');

    // 测试路由（仅限本地调试环境，防止生产环境被恶意标记订单已支付）
    if (config('app.debug')) {
        Route::get('test/alipay-success/{orderSN}', 'PaymentController@testAlipaySuccess');
    }

    // 同步返回路由（命名路由）
    Route::get('paysapi/return_url', 'PaymentController@paysapiReturn')->name('paysapi-return');
    Route::get('yipay/return_url', 'PaymentController@yipayReturn')->name('yipay-return');
    Route::get('paypal/return_url', 'PaymentController@paypalReturn')->name('paypal-return');
    Route::get('vpay/return_url', 'PaymentController@vpayReturn')->name('vpay-return');
    Route::get('epusdt/return_url', 'PaymentController@epusdtReturn')->name('epusdt-return');
});
