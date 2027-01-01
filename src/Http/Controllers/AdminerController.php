<?php

namespace Limenet\LaravelAdminer\Http\Controllers;

use Illuminate\Routing\Controllers\HasMiddleware;
use LogicException;

class AdminerController implements HasMiddleware
{
    /**
     * Read on each request, so that middleware configured at runtime is respected.
     *
     * @return array<mixed>
     */
    public static function middleware(): array
    {
        $middleware = config('adminer.middleware');
        $middleware = is_array($middleware) ? $middleware : [$middleware];

        // Laravel skips empty middleware, which would open Adminer to everyone
        if (array_any($middleware, fn (mixed $item): bool => blank($item))) {
            throw new LogicException('Adminer is not served because adminer.middleware is missing or contains an empty value.');
        }

        return $middleware;
    }

    public function __invoke(): void
    {
        $resources = __DIR__.'/../../../resources';

        include_once $resources.'/plugin-loader.php';
        include_once $resources.'/adminer.php';
    }
}
