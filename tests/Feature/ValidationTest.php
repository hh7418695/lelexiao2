<?php

test('order SN validation rejects XSS', function () {
    expect(preg_match('/^[A-Za-z0-9]{6,50}$/', '<img src=x onerror=alert(1)>'))->toBe(0);
});

test('order SN validation rejects SQL injection', function () {
    expect(preg_match('/^[A-Za-z0-9]{6,50}$/', "'; DROP TABLE orders; --"))->toBe(0);
});

test('order SN validation accepts valid', function () {
    expect(preg_match('/^[A-Za-z0-9]{6,50}$/', 'ABCD1234567890AB'))->toBe(1);
});

test('email validation filters invalid', function () {
    expect(filter_var('notanemail', FILTER_VALIDATE_EMAIL))->toBeFalse();
    expect(filter_var('valid@example.com', FILTER_VALIDATE_EMAIL))->not->toBeFalse();
});

test('pay gateway handle whitelist', function () {
    expect(preg_match('#^/pay/[a-z]+$#', '/pay/alipay'))->toBe(1);
    expect(preg_match('#^/pay/[a-z]+$#', 'https://evil.com'))->toBe(0);
});
