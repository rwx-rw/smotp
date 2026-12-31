<?php

namespace App\Validations\V1\Auth;

use App\Enums\V1\Auth\VerificationActionType;
use App\Services\Auth\AuthService;
use Illuminate\Validation\Validator;

class CheckAccessToken
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = app(AuthService::class);
    }

    public function __invoke(Validator $validator, VerificationActionType $verificationActionType, string $phone, string $accessToken)
    {
        $checkResult = $this->authService->checkAccessToken($verificationActionType, $phone, $accessToken);

        if (! $checkResult['result']) {
            $validator->errors()->add('result', $checkResult['message']);
        }
    }
}
