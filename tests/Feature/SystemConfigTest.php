<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('system config store and retrieve', function () {
    lelexiao_system_config_store(['test_config_key_'.time() => 'hello']);
    // Note: static cache in lelexiao_config_get won't refresh in same request
    // but the file should be written
    $all = lelexiao_system_config_all();
    expect($all)->toHaveKey('test_config_key_'.time());
});

test('system config defaults work', function () {
    expect(lelexiao_config_get('nonexistent_'.time(), 'default_val'))->toBe('default_val');
    expect(lelexiao_config_get('nonexistent_'.time()))->toBeNull();
});

test('lelexiao_system_config_all returns array', function () {
    $all = lelexiao_system_config_all();
    expect(is_array($all))->toBeTrue();
});
