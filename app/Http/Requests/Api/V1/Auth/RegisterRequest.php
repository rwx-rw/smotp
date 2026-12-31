<?php

namespace App\Http\Requests\Api\V1\Auth;

use App\Enums\V1\Auth\VerificationActionType;
use App\Validations\V1\Auth\CheckAccessToken;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;
use Override;

class RegisterRequest extends FormRequest
{
    public ?VerificationActionType $verificationActionType;

    #[Override]
    protected function prepareForValidation()
    {
        $this->verificationActionType = VerificationActionType::REGISTER;
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'phone' => [
                'required',
                'string',
                'phone:mobile',
            ],
            'access_token' => [
                'required',
                'string',
            ],
        ];
    }

    /**
     * Get the "after" validation callables for the request.
     */
    public function after(): array
    {
        return [
            fn (Validator $validator) => (new CheckAccessToken)($validator, $this->verificationActionType, $this->input('phone'), $this->input('access_token')),
        ];
    }
}
