# Laravel Adminer

[![Latest version on Packagist](https://img.shields.io/packagist/v/limenet/laravel-adminer)](https://packagist.org/packages/limenet/laravel-adminer)
[![CI](https://github.com/limenet/laravel-adminer/actions/workflows/ci.yml/badge.svg?branch=master)](https://github.com/limenet/laravel-adminer/actions/workflows/ci.yml)
[![PHP version](https://img.shields.io/packagist/dependency-v/limenet/laravel-adminer/php)](https://packagist.org/packages/limenet/laravel-adminer)
[![Total downloads](https://img.shields.io/packagist/dt/limenet/laravel-adminer)](https://packagist.org/packages/limenet/laravel-adminer/stats)

Serves the [Adminer](https://www.adminer.org) database management tool from a route in your Laravel application, behind your own authentication.

This is a maintained fork of [onecentlin/laravel-adminer](https://github.com/onecentlin/laravel-adminer) by Winnie Lin. It puts security before backward compatibility: Adminer is closed until you decide who can use it, and new Adminer releases are picked up automatically. See [how to switch](#switching-from-onecentlinlaravel-adminer).

## Installation

Requires PHP 8.5+ and Laravel 12 or 13.

```bash
composer require limenet/laravel-adminer
php artisan vendor:publish --provider="Limenet\LaravelAdminer\ServiceProvider"
```

Then define who can use Adminer, for example in `AppServiceProvider::boot()`:

```php
Gate::define('use-adminer', fn (User $user) => $user->is_admin);
```

Adminer is now available at `/adminer`. Without the published config the route does not exist, and without the gate nobody has access.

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
| `middleware` | | session, `auth` and `can:use-adminer` | Who can access Adminer |
| `plugins` | | `[]` | Adminer plugins to load |

> [!WARNING]
> With `autologin`, everyone who passes the middleware gets full access to your database.

### Middleware

You can replace the default middleware in `config/adminer.php`, with these limits:

- Keep `EncryptCookies` and `StartSession`, or Laravel won't recognize logged-in users.
- Do not use the `web` group. Its CSRF check rejects Adminer's own forms, which carry a separate CSRF token.
- An empty value such as `null` or `''` is refused with an error. An empty array opens Adminer to everyone.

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

This is not a drop-in replacement. The config keys, the `ADMINER_*` variables and the route name `adminer::index` are the same, but:

1. In your code, replace `Onecentlin\Adminer\ServiceProvider` with `Limenet\LaravelAdminer\ServiceProvider`. Routes to the old controller and classes extending the old provider need to be rewritten.
2. If `composer.json` lists `onecentlin/laravel-adminer` under `dont-discover`, rename it there. Otherwise the new package gets registered automatically.
3. Swap the packages in one step:

   ```bash
   composer remove --no-update onecentlin/laravel-adminer
   composer require limenet/laravel-adminer
   ```

4. Define the `use-adminer` gate and add the new [middleware](config/adminer.php) to your published config. An old config keeps its own middleware, which may let in every logged-in user.
5. Update the files in `resources/adminer/plugins` to their Adminer 6 versions. Older plugins can break the page.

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
