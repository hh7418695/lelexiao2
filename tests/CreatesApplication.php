<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;

trait CreatesApplication
{
    /**
     * Creates the application.
     *
     * @return Application
     */
    public function createApplication()
    {
        $app = require __DIR__.'/../bootstrap/app.php';

        $app->make(Kernel::class)->bootstrap();

        // Ensure install.lock exists so LelexiaoBoot middleware passes
        $lockFile = $app->basePath('install.lock');
        if (! file_exists($lockFile)) {
            file_put_contents($lockFile, 'test');
        }

        // Ensure a basic system config file exists
        $configPath = $app->storagePath('app/system-setting.json');
        if (! is_dir(dirname($configPath))) {
            mkdir(dirname($configPath), 0755, true);
        }
        if (! file_exists($configPath)) {
            file_put_contents($configPath, json_encode([
                'language' => 'zh_CN',
                'template' => 'unicorn',
                'text_logo' => '乐消宝',
                'is_open_anti_red' => 0,
                'is_open_geetest' => 0,
            ]));
        }

        return $app;
    }
}
