<?php

namespace Zhylon\CaptchaLaravel\Tests;

use Zhylon\CaptchaLaravel\Facades\Captcha;
use Orchestra\Testbench\TestCase as Orchestra;
use Zhylon\CaptchaLaravel\Facades\CaptchaProxy;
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
            'Captcha'      => Captcha::class,
            'CaptchaProxy' => CaptchaProxy::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('zcaptcha.proxy.enabled', true);
        $app['config']->set('zcaptcha.proxy.middleware', []);
    }
}
