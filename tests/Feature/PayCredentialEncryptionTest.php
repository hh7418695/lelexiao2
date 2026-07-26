<?php

use App\Models\Pay;
use App\Payment\Gateways\WechatGateway;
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

    // 密钥字段落库为密文（merchant_id 保持明文，避免 varchar 截断）
    $raw = DB::table('pays')->where('id', $pay->id)->first();
    expect($raw->merchant_id)->toBe('secret-id');
    expect($raw->merchant_key)->not->toBe('secret-key');
    expect($raw->merchant_pem)->not->toBe('secret-pem');

    // 模型读取时透明解密
    $fresh = Pay::find($pay->id);
    expect($fresh->merchant_id)->toBe('secret-id');
    expect($fresh->merchant_key)->toBe('secret-key');
    expect($fresh->merchant_pem)->toBe('secret-pem');
});

test('wechat buildConfig maps v3 credential fields correctly', function () {
    $pay = Pay::create([
        'pay_name' => '微信',
        'pay_check' => 'wescan',
        'pay_method' => Pay::METHOD_SCAN,
        'pay_client' => Pay::PAY_CLIENT_ALL,
        'merchant_key' => 'MCH123',          // 商户号
        'merchant_pem' => 'APIV3KEY',        // APIv3 密钥
        'merchant_cert' => '-----CERT-----', // apiclient_cert.pem
        'merchant_private_key' => '-----KEY-----', // apiclient_key.pem
        'pay_handleroute' => '/pay/wepay',
        'is_open' => 1,
    ]);

    $gateway = app(WechatGateway::class);
    $m = new ReflectionMethod($gateway, 'buildConfig');
    $m->setAccessible(true);
    $config = $m->invoke($gateway, $pay->fresh(), 'https://x/notify');

    $default = $config['wechat']['default'];
    expect($default['mch_id'])->toBe('MCH123');
    expect($default['mch_secret_key'])->toBe('APIV3KEY');
    expect($default['mch_secret_cert'])->toBe('-----KEY-----');
    expect($default['mch_public_cert_path'])->toBe('-----CERT-----');
    expect($default['notify_url'])->toBe('https://x/notify');
});

test('new wechat cert fields are encrypted at rest', function () {
    $pay = Pay::create([
        'pay_name' => '微信',
        'pay_check' => 'wescan2',
        'pay_method' => Pay::METHOD_SCAN,
        'pay_client' => Pay::PAY_CLIENT_ALL,
        'merchant_pem' => 'k',
        'merchant_cert' => 'CERT-CONTENT',
        'merchant_private_key' => 'KEY-CONTENT',
        'pay_handleroute' => '/pay/wepay',
        'is_open' => 1,
    ]);

    $raw = DB::table('pays')->where('id', $pay->id)->first();
    expect($raw->merchant_cert)->not->toBe('CERT-CONTENT');
    expect($raw->merchant_private_key)->not->toBe('KEY-CONTENT');

    $fresh = Pay::find($pay->id);
    expect($fresh->merchant_cert)->toBe('CERT-CONTENT');
    expect($fresh->merchant_private_key)->toBe('KEY-CONTENT');
});

test('plaintext credentials are read without crashing (install.sql / legacy tolerance)', function () {
    // 模拟 install.sql 明文种子：直接写明文入库
    $id = DB::table('pays')->insertGetId([
        'pay_name' => 'Legacy',
        'pay_check' => 'legacy',
        'pay_method' => Pay::METHOD_JUMP,
        'pay_client' => Pay::PAY_CLIENT_ALL,
        'merchant_id' => 'plain-id',
        'merchant_key' => 'plain-key',
        'merchant_pem' => 'plain-pem',
        'pay_handleroute' => '/pay/legacy',
        'is_open' => 1,
    ]);

    $pay = Pay::find($id);
    // 明文原样返回，不抛 DecryptException
    expect($pay->merchant_id)->toBe('plain-id');
    expect($pay->merchant_key)->toBe('plain-key');
    expect($pay->merchant_pem)->toBe('plain-pem');
});
