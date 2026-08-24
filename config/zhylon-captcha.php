<?php

return [
    'site_key'   => env('ZHYLON_CAPTCHA_SITE_KEY'),
    'secret_key' => env('ZHYLON_CAPTCHA_SECRET_KEY'),
    'verify_url' => env('ZHYLON_CAPTCHA_VERIFY_URL', 'https://captcha.zhylon.net/captcha/siteverify'),
    'timeout'    => env('ZHYLON_CAPTCHA_TIMEOUT', 5),

    /*
     * Self-hosted challenge/verify proxy. When enabled, the package registers
     * `GET {prefix}/challenge` and `POST {prefix}/verify` routes that forward
     * to the Zhylon Captcha host derived from `verify_url` above, so the
     * widget can talk to your own domain instead of captcha.zhylon.net directly.
     */
    'proxy' => [
        'enabled'    => env('ZHYLON_CAPTCHA_PROXY_ENABLED', false),
        'prefix'     => env('ZHYLON_CAPTCHA_PROXY_PREFIX', 'captcha'),
        'middleware' => ['api'],
        'timeout'    => env('ZHYLON_CAPTCHA_PROXY_TIMEOUT', 5),
    ],
];
