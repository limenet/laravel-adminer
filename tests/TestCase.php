<?php

namespace Limenet\LaravelAdminer\Tests;

use Limenet\LaravelAdminer\ServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [ServiceProvider::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:'.base64_encode(str_repeat('a', 32)));
        $app['config']->set('adminer', require __DIR__.'/../config/adminer.php');
    }
}
