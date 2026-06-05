<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(\Tests\TestCase::class);
uses(RefreshDatabase::class);

test('md5_signquery', function () {
    $result = md5_signquery(['a' => '1', 'b' => '2'], 'secret');
    expect($result)->toContain('sign=');
});

test('signquery_string', function () {
    $result = signquery_string(['b' => '2', 'a' => '1', 'sign' => 'xxx']);
    expect($result)->toBe('a=1&b=2');
});

test('delete_html_code', function () {
    $result = delete_html_code(" hello\t\n\r world ");
    expect($result)->toBe('helloworld');
});

test('format_wholesale_price', function () {
    $result = format_wholesale_price("5=9.99\n10=8.88");
    expect($result)->toBeArray();
    expect($result)->toHaveCount(2);
    expect($result[0]['number'])->toBe('5');
    expect($result[0]['price'])->toBe('9.99');
});

test('format_charge_input', function () {
    $result = format_charge_input("field1=desc1=true\nfield2=desc2=false");
    expect($result)->toBeArray();
    expect($result)->toHaveCount(2);
    expect($result[0]['field'])->toBe('field1');
    expect($result[0]['rule'])->toBeTrue();
});

test('site_url', function () {
    $_SERVER['HTTPS'] = 'off';
    $_SERVER['SERVER_PORT'] = 80;
    $_SERVER['HTTP_HOST'] = 'example.com';
    expect(site_url())->toBe('http://example.com/');
});

test('assoc_unique', function () {
    $arr = [['id' => 1], ['id' => 2], ['id' => 1]];
    $result = assoc_unique($arr, 'id');
    expect($result)->toHaveCount(2);
});

test('picture_url alias exists', function () {
    expect(function_exists('picture_url'))->toBeTrue();
    expect(function_exists('picture_ulr'))->toBeTrue();
});

test('replace_mail_tpl with data', function () {
    $tpl = ['tpl_name' => 'Hello {name}', 'tpl_content' => 'Hi {name}, welcome!'];
    $result = replace_mail_tpl($tpl, ['name' => 'Alice']);
    expect($result['tpl_name'])->toBe('Hello Alice');
    expect($result['tpl_content'])->toContain('Hi Alice');
});

test('replace_mail_tpl empty input returns false', function () {
    expect(replace_mail_tpl([], []))->toBeFalse();
});

test('admin_trans is defined', function () {
    expect(function_exists('admin_trans'))->toBeTrue();
    expect(admin_trans('order.fields.order_id'))->toBeString();
});

test('format_wholesale_price invalid returns null', function () {
    expect(format_wholesale_price("invalid"))->toBeNull();
});

test('format_charge_input invalid returns null', function () {
    expect(format_charge_input("invalid"))->toBeNull();
});
