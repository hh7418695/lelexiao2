<?php

namespace App\DTO;

use App\Models\Coupon;
use App\Models\Goods;

final class CreateOrderRequest
{
    public function __construct(
        public readonly Goods $goods,
        public readonly int $buyAmount,
        public readonly int $payID,
        public readonly string $email,
        public readonly string $searchPwd,
        public readonly string $buyIP,
        public readonly ?Coupon $coupon = null,
        public readonly ?string $otherIpt = null,
    ) {}
}
