<?php

return [
    'site_key'   => env('ZHYLON_CAPTCHA_SITE_KEY'),
    'secret_key' => env('ZHYLON_CAPTCHA_SECRET_KEY'),
    'verify_url' => env('ZHYLON_CAPTCHA_VERIFY_URL', 'https://captcha.zhylon.net/captcha/siteverify'),
    'timeout'    => env('ZHYLON_CAPTCHA_TIMEOUT', 5),
];
