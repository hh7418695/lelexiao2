<?php

use App\Models\Pay;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

test('pay credentials are encrypted at rest and decrypted on read', function () {
    $pay = Pay::create([
        'pay_name' => 'Enc',
        'pay_check' => 'enc',
        'pay_method' => Pay::METHOD_JUMP,
        'pay_client' => Pay::PAY_CLIENT_ALL,
        'merchant_id' => 'secret-id',
        'merchant_key' => 'secret-key',
        'merchant_pem' => 'secret-pem',
        'pay_handleroute' => '/pay/enc',
        'is_open' => 1,
    ]);

    // 落库为密文
    $raw = DB::table('pays')->where('id', $pay->id)->first();
    expect($raw->merchant_id)->not->toBe('secret-id');
    expect($raw->merchant_key)->not->toBe('secret-key');
    expect($raw->merchant_pem)->not->toBe('secret-pem');

    // 模型读取时透明解密
    $fresh = Pay::find($pay->id);
    expect($fresh->merchant_id)->toBe('secret-id');
    expect($fresh->merchant_key)->toBe('secret-key');
    expect($fresh->merchant_pem)->toBe('secret-pem');
});
