<?php

namespace App\Services\Auth;

use App\Enums\V1\Auth\VerificationActionType;
use App\Models\User\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class AuthService
{
    private function getVerificationCacheKey(VerificationActionType $verificationActionType, string $phone)
    {
        return md5("verification:{$verificationActionType->value}:$phone");
    }

    private function getAccessCacheKey(VerificationActionType $verificationActionType, string $phone)
    {
        return md5("access:{$verificationActionType->value}:$phone");
    }

    private function sendVerificationSMS(string $phone): bool
    {
        sleep(3);

        return true;
        //
    }

    public function checkUser(string $phone)
    {
        return User::where('phone', $phone)->exists();
    }

    public function createVerificationCode(VerificationActionType $verificationActionType, string $phone): bool
    {
        $code = rand(100000, 999999);
        $expiryTime = now()->addMinutes(2);

        Cache::put($this->getVerificationCacheKey($verificationActionType, $phone), [
            'code' => $code,
            'expiryTime' => $expiryTime->toDateTimeString(),
        ], $expiryTime);

        $sendSMSResult = $this->sendVerificationSMS($phone);

        if (! $sendSMSResult) {
            $this->deleteVerificationCode($verificationActionType, $phone);

            return false;
        }

        return true;
    }

    public function deleteVerificationCode(VerificationActionType $verificationActionType, string $phone): bool
    {
        Cache::forget($this->getVerificationCacheKey($verificationActionType, $phone));

        return true;
    }

    public function deleteAccessToken(VerificationActionType $verificationActionType, string $phone): bool
    {
        Cache::forget($this->getAccessCacheKey($verificationActionType, $phone));

        return true;
    }

    public function checkSendVerificationRetryTime(VerificationActionType $verificationActionType, string $phone): ?int
    {
        $verificationData = Cache::get($this->getVerificationCacheKey($verificationActionType, $phone));

        if (is_null($verificationData)) {
            return null;
        }

        return now()->diffInSeconds(Carbon::parse($verificationData['expiryTime']));
    }

    public function checkVerification(VerificationActionType $verificationActionType, string $phone, string $code): array
    {
        $result = [];
        $verificationData = Cache::get($this->getVerificationCacheKey($verificationActionType, $phone));

        if (is_null($verificationData)) {
            $result['result'] = false;
            $result['message'] = 'invalid token';
        }

        if (! is_null($verificationData) && (string) $verificationData['code'] !== (string) $code) {
            $result['result'] = false;
            $result['message'] = 'invalid code';
        }

        if (! is_null($verificationData) && (string) $verificationData['code'] === (string) $code) {
            $result['result'] = true;
            $this->deleteVerificationCode($verificationActionType, $phone);
        }

        return $result;
    }

    public function createAccessToken(VerificationActionType $verificationActionType, string $phone): string
    {
        $expiryTime = now()->addMinutes(20);
        $token = str()->random(120);

        Cache::put($this->getAccessCacheKey($verificationActionType, $phone), [
            'token' => $token,
        ], $expiryTime);

        return $token;
    }

    public function checkAccessToken(VerificationActionType $verificationActionType, string $phone, string $accessToken): array
    {
        $result = [];
        $accessTokenData = Cache::get($this->getAccessCacheKey($verificationActionType, $phone));

        if (is_null($accessTokenData)) {
            $result['result'] = false;
            $result['message'] = 'invalid data';
        }

        if (! is_null($accessTokenData) && (string) $accessTokenData['token'] !== (string) $accessToken) {
            $result['result'] = false;
            $result['message'] = 'invalid token';
        }

        if (! is_null($accessTokenData) && (string) $accessTokenData['token'] === (string) $accessToken) {
            $result['result'] = true;
            $this->deleteAccessToken($verificationActionType, $phone);
        }

        return $result;
    }

    public function registerUser(string $phone)
    {
        $data = [
            'phone' => $phone,
            'phone_verified_at' => now()
        ];

        return (User::create($data))->createApiToken('Access Token');
    }

    public function loginUser(string $phone): bool|string
    {
        if(!Auth::loginUsingId(User::query()->select('id')->where('phone',$phone)->first()->id)){
            return false;
        }

        return (Auth::user())->createApiToken('Access Token');
    }
}
