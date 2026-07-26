<?php

use App\Service\CarmisService;

test('CarmisService: negative amount returns empty', function () {
    $svc = app(CarmisService::class);
    expect($svc->withGoodsByAmountAndStatusUnsold(1, -1))->toBe([]);
    expect($svc->withGoodsByAmountAndStatusUnsold(1, 0))->toBe([]);
});
