<?php

/**
 * Serves the package over HTTP for AdminerTest: php -S 127.0.0.1:8000 tests/server.php
 */

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Middleware\TrustProxies;
use Illuminate\Http\Request;
use Limenet\LaravelAdminer\ServiceProvider;
use Limenet\LaravelAdminer\Tests\NamePlugin;
use Orchestra\Testbench\Foundation\Application;

require __DIR__.'/../vendor/autoload.php';

TrustProxies::at('*');

$app = Application::create(
    resolvingCallback: fn ($app) => $app->booting(function () use ($app): void {
        $app['config']->set('app.key', 'base64:'.base64_encode(str_repeat('a', 32)));
        $app['config']->set('adminer', [
            'autologin' => getenv('TEST_AUTOLOGIN') === '1',
            'middleware' => [],
            'plugins' => [NamePlugin::class => 'Renamed by plugin'],
        ] + require __DIR__.'/../config/adminer.php');
        $app['config']->set('database.default', 'main');
        $app['config']->set('database.connections.main', [
            'driver' => 'pgsql',
            'host' => 'db.test',
            'port' => 5432,
            'database' => 'shop',
            'username' => 'jane',
            'password' => 'secret',
        ]);
    }),
    options: ['extra' => ['providers' => [ServiceProvider::class]]],
);

$kernel = $app->make(Kernel::class);
$response = $kernel->handle($request = Request::capture())->send();
$kernel->terminate($request, $response);
