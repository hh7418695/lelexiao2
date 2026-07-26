<?php

use App\DTO\CreateOrderRequest;
use App\Models\Coupon;
use App\Models\Goods;

test('CreateOrderRequest DTO construction', function () {
    $goods = new Goods;
    $goods->gd_name = 'DTO Test';
    $goods->actual_price = 9.99;
    $goods->type = Goods::AUTOMATIC_DELIVERY;

    $dto = new CreateOrderRequest(
        goods: $goods, buyAmount: 2, payID: 3,
        email: 'dto@example.com', searchPwd: 'pwd123', buyIP: '10.0.0.1',
    );

    expect($dto->goods->gd_name)->toBe('DTO Test');
    expect($dto->buyAmount)->toBe(2);
    expect($dto->payID)->toBe(3);
    expect($dto->email)->toBe('dto@example.com');
    expect($dto->searchPwd)->toBe('pwd123');
    expect($dto->buyIP)->toBe('10.0.0.1');
    expect($dto->coupon)->toBeNull();
});

test('CreateOrderRequest with coupon and other fields', function () {
    $goods = new Goods;
    $goods->gd_name = 'Coupon DTO';
    $goods->actual_price = 99.00;
    $goods->type = Goods::MANUAL_PROCESSING;

    $coupon = new Coupon;
    $coupon->discount = 20.00;

    $dto = new CreateOrderRequest(
        goods: $goods, buyAmount: 1, payID: 1,
        email: 'c@t.com', searchPwd: '', buyIP: '1.1.1.1',
        coupon: $coupon, otherIpt: 'phone:13800001111',
    );

    expect($dto->coupon)->not->toBeNull();
    expect((float) $dto->coupon->discount)->toBe(20.00);
    expect($dto->otherIpt)->toBe('phone:13800001111');
});
