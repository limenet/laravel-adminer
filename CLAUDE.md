# Laravel Adminer

Laravel package which serves [Adminer](https://www.adminer.org) from a route. Fork of the abandoned `onecentlin/laravel-adminer`, which puts security before backward compatibility. Supports PHP 8.5+ and Laravel 12 and 13.

## Commands

- `composer test`: Pest
- `composer analyse`: Larastan
- `composer lint`: check with Rector and Pint
- `composer format`: fix with Rector and Pint
- `bin/update-adminer`: download the latest Adminer. A GitHub action runs it daily and opens a pull request.

Run all of them before committing; CI does the same.

## How it works

- `src/ServiceProvider.php` registers a single route, only if `adminer.enabled` is set. The config is not merged on purpose: Adminer stays off until the config is published.
- `src/Http/Controllers/AdminerController.php` declares the middleware, read from the config on each request, and includes Adminer, which reads the superglobals, prints its output and usually calls `exit`. Code after the include may never run.
- `resources/plugin-loader.php` defines `adminer_object()`, which Adminer calls to load the configured plugins.
- `src/AutologinPlugin.php` logs in to the default database connection, using the login data from `src/Credentials.php`.

## Rules

- Never edit `resources/adminer.php`. It is the official English build of Adminer.
- Fail closed: a missing or unclear setting must never open Adminer. Breaking changes for better security are fine, but document them in the switching guide in `README.md`.
- This package exposes databases: cover any change to the middleware or to autologin with tests.
- Tests about reaching Adminer replace the controller with `fakeAdminer()`. Tests of Adminer itself run in a separate web server, see `tests/AdminerTest.php`.
- Add user-facing changes to `CHANGELOG.md`.
- Keep the attribution to Winnie Lin and Jakub Vrána in `README.md` and `LICENSE.md`.
