<?php

use Illuminate\Routing\RouteCollection;
use Illuminate\Support\Facades\Route;
use Limenet\LaravelAdminer\Http\Controllers\AdminerController;
use Limenet\LaravelAdminer\ServiceProvider;
use Limenet\LaravelAdminer\Tests\TestCase;

pest()->extend(TestCase::class)->in(__DIR__);

/**
 * Adminer prints its output and exits, so replace it in tests which are only about reaching it.
 */
function fakeAdminer(): void
{
    app()->bind(AdminerController::class, fn (): object => new class
    {
        public function __invoke(): string
        {
            return 'adminer reached';
        }
    });
}

/**
 * Register the package's route again with a changed config.
 *
 * @param  array<string, mixed>  $config
 */
function bootWith(array $config): void
{
    foreach ($config as $key => $value) {
        config()->set("adminer.{$key}", $value);
    }

    Route::setRoutes(new RouteCollection);
    new ServiceProvider(app())->boot();
    Route::getRoutes()->refreshNameLookups();
}
