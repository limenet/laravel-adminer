<?php

use Limenet\LaravelAdminer\Credentials;

it('uses the default database connection', function (): void {
    config()->set('database.default', 'main');
    config()->set('database.connections.main', [
        'driver' => 'pgsql',
        'host' => 'db.test',
        'port' => 5432,
        'database' => 'shop',
        'username' => 'jane',
        'password' => 'secret',
    ]);

    expect(Credentials::forDefaultConnection())->toBe([
        'driver' => 'pgsql',
        'server' => 'db.test:5432',
        'db' => 'shop',
        'username' => 'jane',
        'password' => 'secret',
    ]);
});

it('omits a missing port', function (): void {
    config()->set('database.default', 'main');
    config()->set('database.connections.main', ['driver' => 'mysql', 'host' => 'db.test']);

    expect(Credentials::forDefaultConnection()['server'])->toBe('db.test');
});

it('maps Laravel drivers to Adminer drivers', function (?string $laravel, string $adminer): void {
    config()->set('database.default', 'main');
    config()->set('database.connections.main', ['driver' => $laravel, 'database' => ':memory:']);

    expect(Credentials::forDefaultConnection()['driver'])->toBe($adminer);
})->with([
    ['mysql', 'server'],
    ['mariadb', 'server'],
    ['pgsql', 'pgsql'],
    ['sqlite', 'sqlite'],
    ['sqlsrv', 'mssql'],
    [null, 'server'],
]);
