<?php

use Zhylon\CaptchaPhp\CaptchaProxy;
use Zhylon\CaptchaLaravel\Facades\CaptchaProxy as CaptchaProxyFacade;

it('forwards the challenge route to the upstream and relays status + body', function () {
    $this->app->instance(CaptchaProxy::class, new CaptchaProxy(transport: function (string $method, string $url, array $params, int $timeout) {
        expect($method)->toBe('GET')
            ->and($url)->toBe('https://captcha.zhylon.net/captcha/challenge')
            ->and($params)->toBe(['sitekey' => 'my-site-key']);

        return ['status' => 200, 'body' => json_encode(['token' => 'abc', 'difficulty' => 18]), 'errno' => 0];
    }));

    $this->getJson('/captcha/challenge?sitekey=my-site-key')
        ->assertStatus(200)
        ->assertExactJson(['token' => 'abc', 'difficulty' => 18]);
});

it('forwards the verify route to the upstream and relays status + body', function () {
    $this->app->instance(CaptchaProxy::class, new CaptchaProxy(transport: function (string $method, string $url, array $params, int $timeout) {
        expect($method)->toBe('POST')
            ->and($url)->toBe('https://captcha.zhylon.net/captcha/verify')
            ->and($params)->toBe(['nonce' => '1', 'solve_ms' => '20', 'token' => 't']);

        return ['status' => 200, 'body' => json_encode(['success' => true, 'verification_token' => 'xyz']), 'errno' => 0];
    }));

    $this->postJson('/captcha/verify', ['nonce' => '1', 'solve_ms' => '20', 'token' => 't'])
        ->assertStatus(200)
        ->assertExactJson(['success' => true, 'verification_token' => 'xyz']);
});

it('relays an upstream failure as a clean 502 instead of throwing', function () {
    $this->app->instance(CaptchaProxy::class, new CaptchaProxy(
        transport: fn () => ['status' => 0, 'body' => false, 'errno' => 7]
    ));

    $this->getJson('/captcha/challenge')
        ->assertStatus(502)
        ->assertExactJson(['error' => 'upstream_unreachable']);
});

it('resolves the proxy facade to the same forwarding behaviour', function () {
    $this->app->instance(CaptchaProxy::class, new CaptchaProxy(
        transport: fn () => ['status' => 200, 'body' => json_encode(['token' => 'abc']), 'errno' => 0]
    ));

    $response = CaptchaProxyFacade::challenge(['sitekey' => 'abc']);

    expect($response->status)->toBe(200)
        ->and($response->body)->toBe(['token' => 'abc']);
});

it('forwards everything widget 3.x sends', function () {
    $calls = [];
    $this->app->instance(CaptchaProxy::class, new CaptchaProxy(transport: function (string $method, string $url, array $params, int $timeout, array $headers) use (&$calls) {
        $calls[] = compact('params', 'headers');

        return ['status' => 200, 'body' => '{}', 'errno' => 0];
    }));

    $body = [
        'payload'  => ['challenge' => ['parameters' => ['cost' => 1000]], 'solution' => ['counter' => 42, 'derivedKey' => 'ff']],
        'solve_ms' => 12,
        'meta'     => ['version' => '3.0.0', 'interacted' => true],
    ];
    $headers = ['Origin' => 'https://example.com', 'User-Agent' => 'Browser', 'Cookie' => 'session=secret'];

    $this->getJson('/captcha/challenge?v=3.0.0&sitekey=abc', $headers)->assertOk();
    $this->postJson('/captcha/verify', $body, $headers)->assertOk();

    $forwarded = ['Origin' => 'https://example.com', 'User-Agent' => 'Browser'];

    expect($calls[0]['params'])->toEqual(['v' => '3.0.0', 'sitekey' => 'abc'])
        ->and($calls[0]['headers'])->toBe($forwarded)
        ->and($calls[1]['params'])->toBe($body)
        ->and($calls[1]['headers'])->toBe($forwarded);
});

it('uses its own host as origin only for same-origin requests without origin and referer', function (array $headers, ?string $origin) {
    $captured = null;
    $this->app->instance(CaptchaProxy::class, new CaptchaProxy(transport: function (string $method, string $url, array $params, int $timeout, array $headers) use (&$captured) {
        $captured = $headers;

        return ['status' => 200, 'body' => '{}', 'errno' => 0];
    }));

    $this->getJson('https://shop.example.com/captcha/challenge', $headers)->assertOk();

    expect($captured['Origin'] ?? null)->toBe($origin);
})->with([
    'same-origin'              => [['Sec-Fetch-Site' => 'same-origin'], 'https://shop.example.com'],
    'cross-site'               => [['Sec-Fetch-Site' => 'cross-site'], null],
    'unknown'                  => [[], null],
    'same-origin with referer' => [['Sec-Fetch-Site' => 'same-origin', 'Referer' => 'https://shop.example.com/contact'], null],
]);

it('relays the rate limit answer the widget needs', function () {
    $this->app->instance(CaptchaProxy::class, new CaptchaProxy(
        transport: fn () => ['status' => 429, 'body' => json_encode(['error' => 'rate_limited', 'retry_after' => 60]), 'errno' => 0]
    ));

    $this->getJson('/captcha/challenge')
        ->assertStatus(429)
        ->assertExactJson(['error' => 'rate_limited', 'retry_after' => 60]);
});
