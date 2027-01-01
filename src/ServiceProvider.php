<?php

namespace Limenet\LaravelAdminer;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider as BaseServiceProvider;
use Limenet\LaravelAdminer\Http\Controllers\AdminerController;

class ServiceProvider extends BaseServiceProvider
{
    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../public' => public_path(),
            __DIR__.'/../config/adminer.php' => config_path('adminer.php'),
            __DIR__.'/../resources/plugins' => resource_path('adminer/plugins'),
        ], 'adminer');

        // The config is deliberately not merged: Adminer stays off until the config file is published.
        if (! config('adminer.enabled') || $this->app->routesAreCached()) {
            return;
        }

        Route::name('adminer::index')
            ->middleware(config('adminer.middleware', 'adminer'))
            ->any(config('adminer.route_prefix') ?: 'adminer', AdminerController::class);
    }
}
