# Changelog

All notable changes to this package are documented here.
Format loosely follows [Keep a Changelog](https://keepachangelog.com/), versioning is semver.

## [1.2.0] - 2026-12-21

The proxy works with widget 3.x and with sites that have allowed domains. The built-in proxy routes
need no changes in your app. If you call the `CaptchaProxy` facade yourself or have published the
config file, see "Upgrading from 1.1" in the [README](README.md#upgrading-from-11).

### Added
- `CaptchaProxy::challenge()` and `verify()` (facade) take the visitor's headers as optional second argument.
- `SECURITY.md` and this changelog.

### Changed
- Requires PHP 8.3 or newer. PHP 8.2 reaches its end of life on 2026-12-31; projects on 8.2 stay on 1.1.
- Requires `zhylon/captcha-php` 1.2.
- 4xx answers of the API that carry an `error` (e.g. 429 `rate_limited`) are relayed by the proxy
  routes with their status instead of becoming a 502.

### Fixed
- The proxy routes forward all fields of widget 3.x (`v`, `payload`, `meta`). Before, the widget got
  a challenge in the old format and rejected it.
- The proxy routes forward `Origin`, `Referer` and `User-Agent`. Before, sites with allowed domains
  always got 403 `Domain not allowed`.
- The config file is published as `config/zcaptcha.php`, matching the key the package reads. The
  former `config/zhylon-captcha.php` was never read.
- A missing secret key gives a `config_error` result instead of a `TypeError`.
- README: the widget's form field is `pow_captcha_token`, not `captcha_token`.

## [1.1.0] - 2026-08-24

### Added
- Optional proxy routes `GET {prefix}/challenge` and `POST {prefix}/verify`, so the widget can talk
  to your own domain. Off by default, enabled with `ZHYLON_CAPTCHA_PROXY_ENABLED=true`.
- `CaptchaProxy` facade and singleton binding.

### Changed
- Requires `zhylon/captcha-php` 1.1.

## [1.0.0] - 2026-08-23

### Added
- `Captcha` facade and singleton binding for `CaptchaClient`.
- Config with site key, secret key, verify URL and timeout, set via `.env`.
