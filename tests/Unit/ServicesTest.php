<?php

use App\Service\CarmisService;
use App\Service\CouponService;
use App\Service\EmailtplService;
use App\Service\GoodsService;
use App\Service\PayService;

test('CarmisService: negative amount returns empty', function () {
    $svc = app(CarmisService::class);
    expect($svc->withGoodsByAmountAndStatusUnsold(1, -1))->toBe([]);
    expect($svc->withGoodsByAmountAndStatusUnsold(1, 0))->toBe([]);
});
