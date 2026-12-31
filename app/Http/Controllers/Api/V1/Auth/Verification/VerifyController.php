<?php

namespace App\Http\Controllers\Api\V1\Auth\Verification;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\Verification\VerifyRequest;
use App\Modules\ApiResponse\Facades\ApiResponse;
use App\Services\Auth\AuthService;

class VerifyController extends Controller
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = app(AuthService::class);
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(VerifyRequest $request)
    {
        $accessTokenGenerationResult = $this->authService->createAccessToken($request->verificationActionType, $request->input('phone'));

        return ApiResponse::withData(['accessToken' => $accessTokenGenerationResult])
            ->send();
    }
}
