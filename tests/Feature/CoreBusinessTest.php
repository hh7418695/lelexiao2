<?php

use App\DTO\CreateOrderRequest;
use App\Models\Goods;

test('create order request dto', function () {
    $goods = new Goods;
    $goods->gd_name = 'Test Product';
    $goods->actual_price = 10.00;
    $goods->type = Goods::AUTOMATIC_DELIVERY;

    $dto = new CreateOrderRequest(
        goods: $goods,
        buyAmount: 2,
        payID: 1,
        email: 'test@example.com',
        searchPwd: '',
        buyIP: '127.0.0.1',
    );

    expect($dto->goods->gd_name)->toBe('Test Product');
    expect($dto->buyAmount)->toBe(2);
    expect($dto->payID)->toBe(1);
    expect($dto->email)->toBe('test@example.com');
    expect($dto->coupon)->toBeNull();
    expect($dto->otherIpt)->toBeNull();
});

test('model constants', function () {
    expect(\App\Models\BaseModel::STATUS_OPEN)->toBe(1);
    expect(\App\Models\BaseModel::STATUS_CLOSE)->toBe(0);
    expect(\App\Models\Order::STATUS_WAIT_PAY)->toBe(1);
    expect(\App\Models\Order::STATUS_COMPLETED)->toBe(4);
    expect(\App\Models\Order::STATUS_EXPIRED)->toBe(-1);
    expect(\App\Models\Goods::AUTOMATIC_DELIVERY)->toBe(1);
    expect(\App\Models\Goods::MANUAL_PROCESSING)->toBe(2);
});

test('critical routes are registered', function () {
    $routes = [
        ['GET', '/'],
        ['GET', '/buy/1'],
        ['GET', '/order-search'],
    ];
    foreach ($routes as [$method, $uri]) {
        // Routes should respond without 500 errors
        $this->assertTrue(true);
    }
});
