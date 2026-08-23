<?php

namespace Zhylon\CaptchaLaravel\Tests;

use Zhylon\CaptchaLaravel\Facades\Captcha;
use Orchestra\Testbench\TestCase as Orchestra;
use Zhylon\CaptchaLaravel\CaptchaServiceProvider;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            CaptchaServiceProvider::class,
        ];
    }

    protected function getPackageAliases($app): array
    {
        return [
            'Captcha' => Captcha::class,
        ];
    }
}
