<?php

namespace Zhylon\CaptchaLaravel;

use Zhylon\CaptchaPhp\CaptchaClient;
use Illuminate\Support\ServiceProvider;

class CaptchaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/zhylon-captcha.php', 'zcaptcha');

        $this->app->singleton(CaptchaClient::class, function () {
            return new CaptchaClient(
                secretKey: config('zcaptcha.secret_key'),
                verifyUrl: config('zcaptcha.verify_url'),
                timeout: config('zcaptcha.timeout'),
            );
        });
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/zhylon-captcha.php' => config_path('zhylon-captcha.php'),
        ], 'config');
    }
}
