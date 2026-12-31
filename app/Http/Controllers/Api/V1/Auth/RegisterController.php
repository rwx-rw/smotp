<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\RegisterRequest;
use App\Modules\ApiResponse\Facades\ApiResponse;
use App\Services\Auth\AuthService;

class RegisterController extends Controller
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = app(AuthService::class);
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(RegisterRequest $request)
    {
        $accessToken = $this->authService->registerUser($request->input('phone'));

        return ApiResponse::withData(['accessToken' => $accessToken])->send();
    }
}
