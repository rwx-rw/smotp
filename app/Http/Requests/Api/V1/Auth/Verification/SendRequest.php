<?php

namespace App\Http\Requests\Api\V1\Auth\Verification;

use App\Enums\V1\Auth\VerificationActionType;
use App\Validations\V1\Auth\SendVerificationCheckRetryTime;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Validation\Validator;
use Override;

class SendRequest extends FormRequest
{
    public ?VerificationActionType $verificationActionType;

    #[Override]
    protected function prepareForValidation()
    {
        $this->verificationActionType = VerificationActionType::tryFrom($this->input('action'));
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
            'action' => [
                'required',
                'string',
                new Enum(VerificationActionType::class),
            ],
            'phone' => [
                'required',
                'string',
                'phone:mobile',
                ...$this->getValidationRules()
            ],
        ];
    }

    private function getValidationRules()
    {
        if(is_null($this->verificationActionType)){
            return [];
        }
        if ($this->verificationActionType->needToBeExists()) {
            return ['exists:users,phone'];
        }

        if ($this->verificationActionType->needToBeUnique()) {
            return ['unique:users,phone'];
        }

    }

    /**
     * Get the "after" validation callables for the request.
     */
    public function after(): array
    {
        return [
            fn (Validator $validator) => (new SendVerificationCheckRetryTime)($validator, $this->verificationActionType, $this->input('phone')),
        ];
    }
}
