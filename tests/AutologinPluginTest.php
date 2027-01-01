<?php

use Limenet\LaravelAdminer\AutologinPlugin;

// Adminer defines these from the URL of the request
define('Adminer\DRIVER', 'pgsql');
define('Adminer\SERVER', 'db.test:5432');

beforeEach(function (): void {
    config()->set('database.default', 'main');
    config()->set('database.connections.main', [
        'driver' => 'pgsql',
        'host' => 'db.test',
        'port' => 5432,
        'database' => 'shop',
        'username' => 'jane',
        'password' => 'secret',
    ]);
});

afterEach(function (): void {
    $_GET = [];
    $_POST = [];
});

it('submits the login data unless a database is open', function (): void {
    $plugin = new AutologinPlugin;

    expect($_POST['auth'])->toMatchArray(['username' => 'jane', 'db' => 'shop'])
        ->and($plugin->verifyLoginToken())->toBeFalse();
});

it('keeps the CSRF check for the login form', function (): void {
    $_GET['db'] = 'shop';
    $plugin = new AutologinPlugin;

    expect($_POST)->not->toHaveKey('auth')
        ->and($plugin->verifyLoginToken())->toBeNull();
});

it('skips the password check of Adminer only for the configured connection', function (): void {
    $plugin = new AutologinPlugin;

    expect($plugin->login('jane', 'secret'))->toBeTrue()
        ->and($plugin->login('jane', 'other'))->toBeNull()
        ->and($plugin->login('john', 'secret'))->toBeNull();

    config()->set('database.connections.main.host', 'other.test');
    expect(new AutologinPlugin()->login('jane', 'secret'))->toBeNull();

    config()->set('database.connections.main.driver', 'mysql');
    config()->set('database.connections.main.host', 'db.test');
    expect(new AutologinPlugin()->login('jane', 'secret'))->toBeNull();
});

it('leaves connections without a password to Adminer', function (): void {
    config()->set('database.connections.main.password', '');

    expect(new AutologinPlugin()->login('jane', ''))->toBeNull();
});
