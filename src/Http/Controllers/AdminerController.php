<?php

namespace Limenet\LaravelAdminer\Http\Controllers;

use Illuminate\Routing\Controllers\HasMiddleware;
use LogicException;

class AdminerController implements HasMiddleware
{
    /**
     * Read on each request, so that middleware configured at runtime is respected. Refusals are closures,
     * because this is also called outside of requests, e.g. by route:list.
     *
     * @return array<mixed>
     */
    public static function middleware(): array
    {
        // The route may still be cached from when Adminer was enabled
        if (! config('adminer.enabled')) {
            return [fn (): never => abort(404)];
        }

        $middleware = config('adminer.middleware');
        $middleware = is_array($middleware) ? $middleware : [$middleware];

        // Laravel skips empty middleware, which would open Adminer to everyone
        if (array_any($middleware, fn (mixed $item): bool => blank($item))) {
            return [fn (): never => throw new LogicException('Adminer is not served because adminer.middleware is missing or contains an empty value.')];
        }

        return $middleware;
    }

    public function __invoke(): void
    {
        // Adminer does not know the trusted proxies of Laravel, but needs this to send secure cookies
        if (request()->isSecure()) {
            $_SERVER['HTTPS'] = 'on';
        }

        $resources = __DIR__.'/../../../resources';

        include_once $resources.'/plugin-loader.php';
        include_once $resources.'/adminer.php';
    }
}
