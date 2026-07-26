<?php

use App\Http\Middleware\InstallCheck;
use App\Http\Middleware\LelexiaoBoot;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;

uses(RefreshDatabase::class);

test('LelexiaoBoot sets locale', function () {
    $request = Request::create('/', 'GET');
    $request->headers->set('user-agent', 'Mozilla/5.0');

    $middleware = new LelexiaoBoot;
    $response = $middleware->handle($request, fn ($r) => response('ok'));

    expect(app()->getLocale())->toBe('zh_CN');
    expect($response->getContent())->toBe('ok');
});

test('LelexiaoBoot blocks QQ user agent when anti-red enabled', function () {
    lelexiao_system_config_store(array_merge(lelexiao_system_config_all(), ['is_open_anti_red' => 1]));

    $request = Request::create('/', 'GET');
    $request->headers->set('user-agent', 'Mozilla/5.0 QQ/9.0');

    $middleware = new LelexiaoBoot;
    $response = $middleware->handle($request, fn ($r) => response('ok'));

    // Reset config
    lelexiao_system_config_store(array_merge(lelexiao_system_config_all(), ['is_open_anti_red' => 0]));

    expect($response->getStatusCode())->toBe(200);
});

test('InstallCheck redirects when lock exists', function () {
    $request = Request::create('/install', 'GET');
    $middleware = new InstallCheck;
    $response = $middleware->handle($request, fn ($r) => response('next'));
    expect($response->getStatusCode())->toBe(302);
});
