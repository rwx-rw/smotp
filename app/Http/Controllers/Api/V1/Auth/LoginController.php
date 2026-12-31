<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\LoginRequest;
use App\Modules\ApiResponse\Facades\ApiResponse;
use App\Services\Auth\AuthService;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = app(AuthService::class);
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(LoginRequest $request)
    {
        $accessToken = $this->authService->loginUser($request->input('phone'));

        if ($accessToken === false) {
            return ApiResponse::withStatus(401)->withMessage('Unauthorized.')->send();
        }

        return ApiResponse::withData(['accessToken' => $accessToken])->send();
    }
}
