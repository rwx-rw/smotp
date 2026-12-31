<?php

namespace App\Http\Controllers\Api\V1\Auth\Verification;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Auth\Verification\SendRequest;
use App\Modules\ApiResponse\Facades\ApiResponse;
use App\Services\Auth\AuthService;

class SendController extends Controller
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = app(AuthService::class);
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(SendRequest $request)
    {
        $verificationCodeGenerationResult = $this->authService->createVerificationCode($request->verificationActionType, $request->input('phone'));

        if (! $verificationCodeGenerationResult) {
            return ApiResponse::withStatus(500)
                ->withMessage(__('auth.sms_send_failed'))
                ->withErrors(['phone' => __('auth.sms_send_failed')])
                ->send();
        }

        return ApiResponse::withMessage(__('auth.sms_send_completed'))
            ->send();
    }
}
