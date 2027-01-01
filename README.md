# Laravel Adminer

[![CI](https://github.com/limenet/laravel-adminer/actions/workflows/ci.yml/badge.svg)](https://github.com/limenet/laravel-adminer/actions/workflows/ci.yml)

Serves the [Adminer](https://www.adminer.org) database management tool from a route in your Laravel application, behind your own authentication.

This is a maintained fork of, and a drop-in replacement for, [onecentlin/laravel-adminer](https://github.com/onecentlin/laravel-adminer) by Winnie Lin.

## Installation

Requires PHP 8.5+ and Laravel 12 or 13.

```bash
composer require limenet/laravel-adminer
php artisan vendor:publish --provider="Limenet\LaravelAdminer\ServiceProvider"
```

Adminer stays off until you publish the config. After that, it is available at `/adminer` to **every logged-in user**, so [restrict access](#restricting-access) before you deploy.

The command publishes:

- `config/adminer.php`: the configuration
- `public/adminer.css`: an optional theme. Delete it to use Adminer's default design, or replace it with [another one](https://www.adminer.org/#extras).
- `resources/adminer/plugins`: a directory for plugins

## Configuration

| Key | Environment variable | Default | |
| --- | --- | --- | --- |
| `enabled` | `ADMINER_ENABLED` | `true` | Register the route |
| `autologin` | `ADMINER_AUTO_LOGIN` | `false` | Log in to the default database connection automatically |
| `route_prefix` | `ADMINER_ROUTE_PREFIX` | `adminer` | URL of Adminer |
| `middleware` | | session and `auth` | Who can access Adminer |
| `plugins` | | `[]` | Adminer plugins to load |

> [!WARNING]
> With `autologin`, everyone who passes the middleware gets full access to your database.

### Restricting access

Define a gate, for example in `AppServiceProvider::boot()`:

```php
Gate::define('use-adminer', fn (User $user) => $user->is_admin);
```

Then add it to the middleware in `config/adminer.php`:

```php
'middleware' => [
    EncryptCookies::class,
    StartSession::class,
    'auth',
    'can:use-adminer',
],
```

Do not use the `web` group. Its CSRF check rejects Adminer's own forms, which carry a separate CSRF token.

### Plugins

Put [Adminer plugins](https://www.adminer.org/en/plugins/) into `resources/adminer/plugins`, in the version matching the bundled Adminer, and list their class names in `config/adminer.php`:

```php
'plugins' => [
    'PluginWithoutArguments',
    'PluginWithOneArgument' => 'value',
    'PluginWithMoreArguments' => ['first', 'second'],
],
```

## Switching from onecentlin/laravel-adminer

```bash
composer remove onecentlin/laravel-adminer
composer require limenet/laravel-adminer
```

On PHP 8.5+ and Laravel 12 or 13, nothing else needs to change: your published config and plugins, the environment variables, the route name `adminer::index` and a manually registered `Onecentlin\Adminer\ServiceProvider` keep working. Version numbers start again at 1.0.0.

## Development

```bash
composer test     # Pest
composer analyse  # Larastan
composer lint     # check with Rector and Pint
composer format   # fix with Rector and Pint
```

A GitHub action checks for a new Adminer release every day and opens a pull request. To update it yourself, run `bin/update-adminer`.

## Credits

- [Winnie Lin](https://github.com/onecentlin), the author of the original package, and [its contributors](https://github.com/onecentlin/laravel-adminer/graphs/contributors)
- [Jakub Vrána](https://www.vrana.cz), the author of Adminer
- [miroc/Laravel-Adminer](https://github.com/miroc/Laravel-Adminer), which inspired the original package

## License

This package is released under the [MIT License](LICENSE.md). The bundled copy of Adminer is licensed separately, under the [Apache License 2.0](https://www.apache.org/licenses/LICENSE-2.0) or the [GPL 2](https://www.gnu.org/licenses/gpl-2.0.html), at your choice.
