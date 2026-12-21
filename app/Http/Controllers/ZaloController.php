<?php

namespace App\Http\Controllers;

use App\Services\ZaloService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ZaloController extends Controller
{
    protected $zaloService;

    public function __construct(ZaloService $zaloService)
    {
        $this->zaloService = $zaloService;
    }

    public function hook()
    {
        return response()->json(data: [['status' => 'success']], status: 200);
    }

    /**
     * Bắt đầu luồng cấp quyền OA (OAuth v4 + PKCE).
     * code_verifier được giữ trong cache theo state, callback lấy lại để đổi code lấy token.
     */
    public function redirect(Request $request)
    {
        $callbackUrl = route('zalo.callback');
        $state = Str::random(40);
        $codeVerifier = Str::random(64);
        $codeChallenge = rtrim(strtr(base64_encode(hash('sha256', $codeVerifier, true)), '+/', '-_'), '=');

        Cache::put("zalo_oauth_pkce_{$state}", $codeVerifier, now()->addMinutes(15));

        $url = $this->zaloService->getAuthorizationUrl($callbackUrl, $state, 1, $codeChallenge);

        return redirect($url);
    }

    public function callback(Request $request)
    {
        $code = $request->input('code');
        $error = $request->input('error');
        $state = (string) $request->input('state', '');
        Log::info('ZaloService::callback', ['has_code' => (bool) $code, 'error' => $error, 'oa_id' => $request->input('oa_id')]);

        if ($error) {
            return response()->json([
                'error' => $error,
                'message' => 'Zalo permission denied',
            ], 400);
        }

        if (!$code) {
            return response()->json([
                'message' => 'Authorization code not found',
            ], 400);
        }

        // state phải do chính server tạo ở bước redirect (chống giả mạo callback)
        $codeVerifier = $state !== '' ? Cache::pull("zalo_oauth_pkce_{$state}") : null;
        if (!$codeVerifier) {
            return response()->json([
                'message' => 'Phiên cấp quyền không hợp lệ hoặc đã hết hạn. Vui lòng mở lại /zalo/redirect.',
            ], 400);
        }

        $result = $this->zaloService->getAccessTokenFromCode($code, 1, $codeVerifier);

        if (!$result['success']) {
            return response()->json([
                'message' => $result['message'],
            ], 500);
        }

        // Không trả token ra trình duyệt
        return response()->json([
            'message' => 'Zalo Token Initialized Successfully',
            'expires_in' => $result['expires_in'] ?? null,
        ]);
    }
}
