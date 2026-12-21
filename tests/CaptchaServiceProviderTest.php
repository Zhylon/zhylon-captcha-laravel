<?php

use Zhylon\CaptchaPhp\CaptchaClient;
use Zhylon\CaptchaLaravel\Facades\Captcha;
use Zhylon\CaptchaPhp\CaptchaProxy as BaseCaptchaProxy;

it('merges the default config', function () {
    expect(config('zcaptcha.verify_url'))->toBe('https://captcha.zhylon.net/captcha/siteverify')
        ->and(config('zcaptcha.timeout'))->toBe(5);
});

it('disables the proxy routes by default', function () {
    $defaults = require __DIR__.'/../config/zhylon-captcha.php';

    expect($defaults['proxy']['enabled'])->toBeFalse()
        ->and($defaults['proxy']['prefix'])->toBe('captcha');
});

it('binds the captcha client as a singleton', function () {
    config()->set('zcaptcha.secret_key', 'secret');

    $client = $this->app->make(CaptchaClient::class);

    expect($client)->toBeInstanceOf(CaptchaClient::class)
        ->and($this->app->make(CaptchaClient::class))->toBe($client);
});

it('binds the captcha proxy as a singleton derived from the client', function () {
    config()->set('zcaptcha.secret_key', 'secret');

    $proxy = $this->app->make(BaseCaptchaProxy::class);

    expect($proxy)->toBeInstanceOf(BaseCaptchaProxy::class)
        ->and($this->app->make(BaseCaptchaProxy::class))->toBe($proxy);
});

it('resolves the facade to the captcha client', function () {
    config()->set('zcaptcha.secret_key', 'secret');

    $result = Captcha::verify(null);

    expect($result->success)->toBeFalse()
        ->and($result->message)->toBe('No token provided');
});

it('publishes the config file', function () {
    $this->artisan('vendor:publish', ['--tag' => 'config'])->run();

    // The file name has to match the config key, otherwise Laravel loads it under a key nobody reads.
    expect(file_exists(config_path('zcaptcha.php')))->toBeTrue();

    @unlink(config_path('zcaptcha.php'));
});

it('reports a missing secret key as a config error', function () {
    config()->set('zcaptcha.secret_key', null);

    expect(Captcha::verify('some-token')->reason)->toBe('config_error');
});
