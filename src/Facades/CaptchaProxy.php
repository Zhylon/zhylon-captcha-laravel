<?php

namespace Zhylon\CaptchaLaravel\Facades;

use Illuminate\Support\Facades\Facade;
use Zhylon\CaptchaPhp\CaptchaProxy as BaseCaptchaProxy;

/**
 * @method static \Zhylon\CaptchaPhp\CaptchaProxyResponse challenge(array $params = [], array $headers = [])
 * @method static \Zhylon\CaptchaPhp\CaptchaProxyResponse verify(array $params = [], array $headers = [])
 */
class CaptchaProxy extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return BaseCaptchaProxy::class;
    }
}
