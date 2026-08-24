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
        $response = $this->proxy->challenge($request->only(['sitekey']));

        return response()->json($response->body, $response->status);
    }

    public function verify(Request $request): JsonResponse
    {
        $response = $this->proxy->verify($request->only(['nonce', 'solve_ms', 'token']));

        return response()->json($response->body, $response->status);
    }
}
