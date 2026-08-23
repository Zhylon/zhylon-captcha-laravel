# captcha-laravel

[![Tests](https://github.com/Zhylon/zhylon-captcha-laravel/actions/workflows/tests.yml/badge.svg)](https://github.com/Zhylon/zhylon-captcha-laravel/actions/workflows/tests.yml)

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

Set your secret key in `.env`:

```
ZHYLON_CAPTCHA_SITE_KEY=your-site-key
ZHYLON_CAPTCHA_SECRET_KEY=your-secret-key
```

## Usage

Via the `Captcha` facade:

```php
use Zhylon\CaptchaLaravel\Facades\Captcha;

$result = Captcha::verify($request->input('captcha_token'));

if (! $result->success) {
    // $result->reason is one of: invalid_token, config_error, network_error
    // $result->message contains a human-readable explanation
    abort(403, $result->message);
}
```

Or inject `Zhylon\CaptchaPhp\CaptchaClient` wherever you need it — it's bound as a singleton in the container.

### Config

| Key           | Env variable                 | Default                                          | Description                     |
|---------------|-------------------------------|---------------------------------------------------|----------------------------------|
| `site_key`    | `ZHYLON_CAPTCHA_SITE_KEY`     | —                                                   | Your Zhylon Captcha site key     |
| `secret_key`  | `ZHYLON_CAPTCHA_SECRET_KEY`   | —                                                   | Your Zhylon Captcha secret key   |
| `verify_url`  | `ZHYLON_CAPTCHA_VERIFY_URL`   | `https://captcha.zhylon.net/captcha/siteverify`     | Verification endpoint            |
| `timeout`     | `ZHYLON_CAPTCHA_TIMEOUT`      | `5`                                                  | Request timeout in seconds       |

### `CaptchaResult`

| Property   | Type      | Description                                                     |
|------------|-----------|-------------------------------------------------------------------|
| `success`  | `bool`    | Whether verification succeeded                                    |
| `reason`   | `?string` | `invalid_token`, `config_error`, or `network_error` on failure    |
| `message`  | `?string` | Human-readable explanation                                        |

Use `$result->isTechnicalFailure()` to distinguish infrastructure problems (`config_error`, `network_error`) from a genuinely invalid token.

## Testing

```bash
composer test
```

## License

The MIT License (MIT). See [LICENSE](LICENSE) for more information.
