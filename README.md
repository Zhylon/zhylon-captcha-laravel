# captcha-laravel

[![Latest Stable Version](http://poser.pugx.org/zhylon/captcha-laravel/v)](https://packagist.org/packages/zhylon/captcha-laravel)
[![Tests](https://github.com/Zhylon/zhylon-captcha-laravel/actions/workflows/tests.yml/badge.svg)](https://github.com/Zhylon/zhylon-captcha-laravel/actions/workflows/tests.yml)
[![License](http://poser.pugx.org/zhylon/captcha-laravel/license)](https://packagist.org/packages/zhylon/captcha-laravel)

Laravel integration for server-side verification of [Zhylon Captcha](https://captcha.zhylon.net) tokens. Built on top of [zhylon/captcha-php](https://github.com/Zhylon/zhylon-captcha-php).

## Requirements

- PHP 8.2+
- Laravel 12.x or 13.x

## Installation

```bash
composer require zhylon/captcha-laravel
```

Publish the config file:

```bash
php artisan vendor:publish --tag=config
```

This creates `config/zcaptcha.php`.

Set your secret key in `.env`:

```
ZHYLON_CAPTCHA_SITE_KEY=your-site-key
ZHYLON_CAPTCHA_SECRET_KEY=your-secret-key
```

## Usage

Via the `Captcha` facade:

```php
use Zhylon\CaptchaLaravel\Facades\Captcha;

$result = Captcha::verify($request->input('pow_captcha_token'));

if (! $result->success) {
    // $result->reason is one of: invalid_token, config_error, network_error
    // $result->message contains a human-readable explanation
    abort(403, $result->message);
}
```

Or inject `Zhylon\CaptchaPhp\CaptchaClient` wherever you need it — it's bound as a singleton in the container.

### Self-hosted challenge/verify proxy

If your widget's JS should talk to your own domain instead of `captcha.zhylon.net`
directly, the package can forward the `captcha/challenge` and `captcha/verify`
calls for you. It reuses the host already configured via `verify_url`, so no extra
config is needed, and upstream failures never surface as an exception — you always
get back a status code and JSON body.

**Fastest option — built-in routes.** Enable them and the package
registers `GET {prefix}/challenge` and `POST {prefix}/verify` for you, backed
by `Zhylon\CaptchaLaravel\Http\Controllers\CaptchaProxyController`:

```
ZHYLON_CAPTCHA_PROXY_ENABLED=true
```

By default this exposes `GET /captcha/challenge` and `POST /captcha/verify`.
Adjust the prefix or middleware via config (see below) — e.g. to put them behind
`throttle` or `api`.

Then point the widget at them with `data-endpoint="/captcha"`.

**Own paths — use the packaged controller.** It forwards the right fields and headers for you:

```php
use Zhylon\CaptchaLaravel\Http\Controllers\CaptchaProxyController;

Route::get('pow/challenge', [CaptchaProxyController::class, 'challenge']);
Route::post('pow/verify', [CaptchaProxyController::class, 'verify']);
```

Routes in `routes/web.php` are CSRF protected and the widget sends no CSRF token, so
put them in `routes/api.php` or exclude the verify path.

**Manual option — the `CaptchaProxy` facade.** For full control, pass the widget's
fields and the visitor's `Origin`/`Referer` yourself. Without them the API answers
`403 Domain not allowed` for sites with allowed domains:

```php
use Illuminate\Http\Request;
use Zhylon\CaptchaLaravel\Facades\CaptchaProxy;

Route::post('pow/verify', function (Request $request) {
    $response = CaptchaProxy::verify(
        $request->only(['payload', 'solve_ms', 'meta']),
        [
            'Origin'     => $request->header('Origin'),
            'Referer'    => $request->header('Referer'),
            'User-Agent' => $request->userAgent(),
        ],
    );

    return response()->json($response->body, $response->status);
});
```

`CaptchaProxy::challenge()` works the same way with the query fields `sitekey` and `v`.

Or inject `Zhylon\CaptchaPhp\CaptchaProxy` — it's also bound as a singleton, derived from the same `CaptchaClient`.

Note: `CaptchaProxy::verify()` forwards the proof-of-work `captcha/verify` call (returns a `verification_token`). It is unrelated to `Captcha::verify()` / `CaptchaClient::verify()`, which is the server-side `siteverify` check performed with your secret key.

### Config

| Key                | Env variable                   | Default                                         | Description                                        |
|--------------------|--------------------------------|-------------------------------------------------|----------------------------------------------------|
| `site_key`         | `ZHYLON_CAPTCHA_SITE_KEY`      | —                                               | Your Zhylon Captcha site key                       |
| `secret_key`       | `ZHYLON_CAPTCHA_SECRET_KEY`    | —                                               | Your Zhylon Captcha secret key                     |
| `verify_url`       | `ZHYLON_CAPTCHA_VERIFY_URL`    | `https://captcha.zhylon.net/captcha/siteverify` | Verification endpoint                              |
| `timeout`          | `ZHYLON_CAPTCHA_TIMEOUT`       | `5`                                             | Request timeout in seconds                         |
| `proxy.enabled`    | `ZHYLON_CAPTCHA_PROXY_ENABLED` | `false`                                         | Registers the built-in `challenge`/`verify` routes |
| `proxy.prefix`     | `ZHYLON_CAPTCHA_PROXY_PREFIX`  | `captcha`                                       | Route prefix for the built-in proxy routes         |
| `proxy.middleware` | —                              | `['api']`                                       | Middleware applied to the built-in proxy routes    |
| `proxy.timeout`    | `ZHYLON_CAPTCHA_PROXY_TIMEOUT` | `5`                                             | Timeout for the forwarded challenge/verify calls   |

### `CaptchaResult`

| Property  | Type      | Description                                                    |
|-----------|-----------|----------------------------------------------------------------|
| `success` | `bool`    | Whether verification succeeded                                 |
| `reason`  | `?string` | `invalid_token`, `config_error`, or `network_error` on failure |
| `message` | `?string` | Human-readable explanation                                     |

Use `$result->isTechnicalFailure()` to distinguish infrastructure problems (`config_error`, `network_error`) from a genuinely invalid token.

## Upgrading from 1.1

- Version 1.1 cannot proxy widget 3.x. The built-in proxy routes work again after the update. If you call the `CaptchaProxy` facade yourself, add the fields and headers shown above.
- The config file is now published as `config/zcaptcha.php`. A `config/zhylon-captcha.php` from an earlier version was never read: rename it to `config/zcaptcha.php` to use it, or delete it.

## Testing

```bash
composer test
```

## License

The MIT License (MIT). See [LICENSE](LICENSE) for more information.
