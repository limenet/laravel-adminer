<?php

use Illuminate\Support\Facades\Route;

it('registers the route', function (): void {
    expect(route('adminer::index', absolute: false))->toBe('/adminer');
});

it('supports a custom prefix', function (): void {
    bootWith(['route_prefix' => 'tools/db']);

    expect(route('adminer::index', absolute: false))->toBe('/tools/db');
});

it('falls back to the default prefix', function (?string $prefix): void {
    bootWith(['route_prefix' => $prefix]);

    expect(route('adminer::index', absolute: false))->toBe('/adminer');
})->with([null, '']);

it('registers no route unless enabled', function (?bool $enabled): void {
    bootWith(['enabled' => $enabled]);

    expect(Route::has('adminer::index'))->toBeFalse();
    $this->get('/adminer')->assertNotFound();
})->with([
    'disabled' => false,
    'config not published' => null,
]);

it('is not served if disabled after the route was registered', function (): void {
    fakeAdminer();
    config()->set('adminer.middleware', []);
    $this->get('/adminer')->assertOk();

    Route::getRoutes()->getByName('adminer::index')->flushController();
    config()->set('adminer.enabled', false);
    $this->get('/adminer')->assertNotFound();
});
