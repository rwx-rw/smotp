<?php

namespace App\Modules\ApiResponse\Facades;

use App\Modules\ApiResponse\ApiResponseBuilder;
use Illuminate\Support\Facades\Facade;

/**
 * @method static ApiResponseBuilder withMessage(string $message)
 * @method static ApiResponseBuilder withStatus(int $status)
 * @method static ApiResponseBuilder withData(mixed $data)
 * @method static ApiResponseBuilder withSuccess(bool $success)
 * @method static ApiResponseBuilder withExtra(mixed $extra)
 * @method static ApiResponseBuilder withErrors(array $errors)
 * @method static ApiResponseBuilder withHeaders(array $headers)
 * @method static ApiResponseBuilder withCookies(array $cookies)
 *
 * @see ApiResponseBuilder
 */
final class ApiResponse extends Facade
{

    protected static function getFacadeAccessor(): string
    {
        return 'apiResponse';
    }
}