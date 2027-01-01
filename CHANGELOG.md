# Changelog

## Unreleased (1.0.0)

First release as `limenet/laravel-adminer`, forked from [onecentlin/laravel-adminer](https://github.com/onecentlin/laravel-adminer) 8.0.3. It is not a drop-in replacement, see [how to switch](README.md#switching-from-onecentlinlaravel-adminer).

### Security

- Nobody has access by default until the `use-adminer` gate is defined
- Refuse to serve Adminer if the middleware is missing or empty
- Disabling Adminer also works while the routes are cached
- Send secure cookies behind a trusted HTTPS proxy
- Update Adminer from 5.0.4 to [6.3.4](https://github.com/vrana/adminer/releases/tag/v6.3.4), which includes many security fixes

### Changed

- Require PHP 8.5 and Laravel 12 or 13
- Rename the namespace from `Onecentlin\Adminer` to `Limenet\LaravelAdminer`
- Adminer plugins must support Adminer 6
- Update the optional theme `adminer.css` to its version for Adminer 6

### Removed

- The Traditional Chinese build of Adminer. Adminer is always in English now.
- The overridable `map()` and `publish()` methods of the service provider

### Fixed

- The default middleware starts the session, so logged-in users are recognized
- Autologin supports the `mariadb` driver, connections without a port and servers which accept any password
