<?php

namespace App\Validations\V1\Auth;

use App\Enums\V1\Auth\VerificationActionType;
use App\Services\Auth\AuthService;
use Illuminate\Validation\Validator;

class SendVerificationCheckRetryTime
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = app(AuthService::class);
    }

    public function __invoke(Validator $validator, VerificationActionType $verificationActionType, string $phone)
    {
        if ($validator->errors()->isNotEmpty()) {
            return;
        }

        $retryTime = $this->authService->checkSendVerificationRetryTime($verificationActionType, $phone);

        if (! is_null($retryTime) && $retryTime > 0) {
            $validator->errors()->add('retry_time', $retryTime);
        }
    }
}
