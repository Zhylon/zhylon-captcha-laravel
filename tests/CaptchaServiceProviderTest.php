<?php

use Zhylon\CaptchaPhp\CaptchaClient;
use Zhylon\CaptchaLaravel\Facades\Captcha;

it('merges the default config', function () {
    expect(config('zcaptcha.verify_url'))->toBe('https://captcha.zhylon.net/captcha/siteverify')
        ->and(config('zcaptcha.timeout'))->toBe(5);
});

it('binds the captcha client as a singleton', function () {
    config()->set('zcaptcha.secret_key', 'secret');

    $client = $this->app->make(CaptchaClient::class);

    expect($client)->toBeInstanceOf(CaptchaClient::class)
        ->and($this->app->make(CaptchaClient::class))->toBe($client);
});

it('resolves the facade to the captcha client', function () {
    config()->set('zcaptcha.secret_key', 'secret');

    $result = Captcha::verify(null);

    expect($result->success)->toBeFalse()
        ->and($result->message)->toBe('No token provided');
});

it('publishes the config file', function () {
    $this->artisan('vendor:publish', ['--tag' => 'config'])->run();

    expect(file_exists(config_path('zhylon-captcha.php')))->toBeTrue();

    @unlink(config_path('zhylon-captcha.php'));
});
