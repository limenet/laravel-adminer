# Laravel Adminer

Laravel package which serves [Adminer](https://www.adminer.org) from a route. Drop-in replacement for the abandoned `onecentlin/laravel-adminer`. Supports PHP 8.5+ and Laravel 12 and 13.

## Commands

- `composer test`: Pest
- `composer analyse`: Larastan
- `composer lint`: check with Rector and Pint
- `composer format`: fix with Rector and Pint

Run all of them before committing; CI does the same.

## How it works

- `src/ServiceProvider.php` registers a single route, only if `adminer.enabled` is set. The config is not merged on purpose: Adminer stays off until the config is published.
- `src/Http/Controllers/AdminerController.php` includes Adminer, which reads the superglobals, prints its output and usually calls `exit`. Code after the include may never run.
- `src/Credentials.php` turns the default database connection into Adminer login data for autologin.

## Rules

- Never edit `resources/adminer-*.php`. They are official Adminer builds.
- Stay a drop-in replacement: keep the config keys, the `ADMINER_*` variables, the publish tag `adminer`, the route name `adminer::index` and `compat/`.
- This package exposes databases: cover any change to the middleware or to autologin with tests.
- Tests about reaching Adminer replace the controller with `fakeAdminer()`. Tests of Adminer itself run in a separate web server, see `tests/AdminerTest.php`.
- Add user-facing changes to `CHANGELOG.md`.
- Keep the attribution to Winnie Lin and Jakub Vrána in `README.md` and `LICENSE.md`.
