<?php

use Illuminate\Support\Facades\Http;
use Symfony\Component\Process\Process;

/**
 * Adminer needs a real request and exits when done, so these tests run it in a separate web server.
 *
 * @param  array<string, string>  $env
 */
function serveAdminer(array $env, Closure $test): void
{
    $socket = stream_socket_server('tcp://127.0.0.1:0');
    $address = stream_socket_get_name($socket, false);
    fclose($socket);

    $server = new Process([PHP_BINARY, '-S', $address, __DIR__.'/server.php'], env: $env);
    $server->start();
    $server->waitUntil(fn (string $type, string $output): bool => str_contains($output, 'started'));

    try {
        $test("http://{$address}/adminer");
    } finally {
        $server->stop();
    }
}

it('shows the Adminer login page', function (): void {
    serveAdminer([], function (string $url): void {
        $response = Http::get($url);

        expect($response->status())->toBe(200)
            ->and($response->body())
            ->toContain('auth[driver]', 'auth[password]')
            ->not->toContain('Fatal error', 'Warning:', 'Deprecated:');
    });
});

it('sends secure cookies behind a trusted HTTPS proxy', function (): void {
    serveAdminer([], function (string $url): void {
        $cookies = fn (array $headers): string => strtolower(implode("\n", Http::withHeaders($headers)->get($url)->headers()['Set-Cookie']));

        expect($cookies([]))->toContain('adminer_sid')->not->toContain('secure')
            ->and($cookies(['X-Forwarded-Proto' => 'https']))->toMatch('/adminer_sid=.*; secure/');
    });
});

it('loads the configured plugins', function (): void {
    serveAdminer([], function (string $url): void {
        expect(Http::get($url)->body())->toContain('Renamed by plugin');
    });
});

it('logs in to the default database connection with autologin', function (): void {
    serveAdminer(['TEST_AUTOLOGIN' => '1'], function (string $url): void {
        $response = Http::withoutRedirecting()->get($url);

        expect($response->status())->toBe(303)
            ->and(urldecode($response->header('Location')))
            ->toContain('pgsql=db.test:5432', 'username=jane', 'db=shop')
            ->not->toContain('secret');
    });
});
