<?php

namespace Limenet\LaravelAdminer;

class Credentials
{
    /**
     * Adminer login data for the default database connection.
     *
     * @return array<string, string>
     */
    public static function forDefaultConnection(): array
    {
        $connection = config('database.connections.'.config('database.default'));
        $host = $connection['host'] ?? '';
        $port = $connection['port'] ?? '';

        return [
            'driver' => self::driver($connection['driver'] ?? null),
            'server' => $port ? "{$host}:{$port}" : $host,
            'db' => $connection['database'] ?? '',
            'username' => $connection['username'] ?? '',
            'password' => $connection['password'] ?? '',
        ];
    }

    /**
     * Map a Laravel database driver to its Adminer equivalent.
     */
    private static function driver(?string $driver): string
    {
        return match ($driver) {
            null, 'mysql', 'mariadb' => 'server',
            'sqlsrv' => 'mssql',
            default => $driver,
        };
    }
}
