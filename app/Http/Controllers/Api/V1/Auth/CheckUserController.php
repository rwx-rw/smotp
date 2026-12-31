<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\CheckUserRequest;
use App\Modules\ApiResponse\Facades\ApiResponse;
use App\Services\Auth\AuthService;

class CheckUserController extends Controller
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = app(AuthService::class);
    }
    /**
     * Handle the incoming request.
     */
    public function __invoke(CheckUserRequest $request)
    {
        $result = $this->authService->checkUser($request->input('phone'));

        return ApiResponse::withData(['user' => ['exists' => $result]])->send();
    }
}
