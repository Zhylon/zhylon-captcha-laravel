<?php

namespace Zhylon\CaptchaLaravel\Facades;

use Zhylon\CaptchaPhp\CaptchaClient;
use Illuminate\Support\Facades\Facade;

/**
 * @method static \Zhylon\CaptchaPhp\CaptchaResult verify(?string $token)
 */
class Captcha extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return CaptchaClient::class;
    }
}
