<?php

namespace Zhylon\CaptchaLaravel\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Zhylon\CaptchaPhp\CaptchaProxy;

class CaptchaProxyController extends Controller
{
    public function __construct(private readonly CaptchaProxy $proxy) {}

    public function challenge(Request $request): JsonResponse
    {
        $response = $this->proxy->challenge($request->only(['sitekey', 'v']), $this->visitorHeaders($request));

        return response()->json($response->body, $response->status);
    }

    public function verify(Request $request): JsonResponse
    {
        // Widget 3.x sends payload and meta, widget 1.x token and nonce.
        $params = $request->only(['payload', 'nonce', 'solve_ms', 'token', 'meta']);
        $response = $this->proxy->verify($params, $this->visitorHeaders($request));

        return response()->json($response->body, $response->status);
    }

    /**
     * The API checks the allowed domains of the site against Origin or Referer.
     *
     * @return array<string, string|null>
     */
    private function visitorHeaders(Request $request): array
    {
        $origin = $request->header('Origin');
        $referer = $request->header('Referer');

        // Browsers send no Origin with same-origin GET requests, and no Referer either if the
        // page has "Referrer-Policy: no-referrer". The page is then on this host.
        if (! $origin && ! $referer && 'same-origin' === $request->header('Sec-Fetch-Site')) {
            $origin = $request->getSchemeAndHttpHost();
        }

        return [
            'Origin'     => $origin,
            'Referer'    => $referer,
            'User-Agent' => $request->userAgent(),
        ];
    }
}
