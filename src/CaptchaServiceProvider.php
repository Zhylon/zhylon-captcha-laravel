<?php

namespace Zhylon\CaptchaLaravel;

use Zhylon\CaptchaPhp\CaptchaProxy;
use Zhylon\CaptchaPhp\CaptchaClient;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Zhylon\CaptchaLaravel\Http\Controllers\CaptchaProxyController;

class CaptchaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/zhylon-captcha.php', 'zcaptcha');

        $this->app->singleton(CaptchaClient::class, function () {
            return new CaptchaClient(
                // Empty instead of null, so a missing key gives a config_error result.
                secretKey: (string) config('zcaptcha.secret_key'),
                verifyUrl: config('zcaptcha.verify_url'),
                timeout: config('zcaptcha.timeout'),
            );
        });

        $this->app->singleton(CaptchaProxy::class, function ($app) {
            return CaptchaProxy::forClient(
                $app->make(CaptchaClient::class),
                timeout: config('zcaptcha.proxy.timeout', 5),
            );
        });
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/zhylon-captcha.php' => config_path('zcaptcha.php'),
        ], 'config');

        if (config('zcaptcha.proxy.enabled')) {
            Route::prefix(config('zcaptcha.proxy.prefix', 'captcha'))
                ->middleware(config('zcaptcha.proxy.middleware', []))
                ->group(function () {
                    Route::get('challenge', [CaptchaProxyController::class, 'challenge'])->name('zcaptcha.proxy.challenge');
                    Route::post('verify', [CaptchaProxyController::class, 'verify'])->name('zcaptcha.proxy.verify');
                });
        }
    }
}
