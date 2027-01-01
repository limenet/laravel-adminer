# Changelog

## Unreleased (1.0.0)

First release as `limenet/laravel-adminer`, a drop-in replacement for [onecentlin/laravel-adminer](https://github.com/onecentlin/laravel-adminer) 8.0.3, from which it was forked.

### Changed

- Require PHP 8.5 and Laravel 12 or 13
- Update Adminer from 5.0.4 to [6.3.4](https://github.com/vrana/adminer/releases/tag/v6.3.4), which includes many security fixes. Update your Adminer plugins as well.
- Update the optional theme `adminer.css` to its version for Adminer 6
- Rename the namespace from `Onecentlin\Adminer` to `Limenet\LaravelAdminer`. The old service provider name still works.

### Removed

- The Traditional Chinese build of Adminer. Adminer is always in English now.

### Fixed

- The default middleware starts the session, so logged-in users are no longer rejected
- Autologin supports the `mariadb` driver and connections without a port
