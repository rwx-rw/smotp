<?php

namespace App\Modules\ApiResponse;

use Illuminate\Http\JsonResponse;

final class ApiResponseBuilder
{
    private ApiResponse $response;

    public function __construct()
    {
        $this->response = new ApiResponse();
    }

    public function withMessage(string $message): self
    {
        $this->response->setMessage($message);
        return $this;
    }

    public function withStatus(int $status): self
    {
        $this->response->setStatus($status);
        return $this;
    }

    public function withData(mixed $data): self
    {
        $this->response->setData($data);
        return $this;
    }

    public function withExtra(mixed $extra): self
    {
        $this->response->setExtra($extra);
        return $this;
    }

    public function withErrors(array $errors): self
    {
        $this->response->setErrors($errors);
        return $this;
    }

    public function withHeaders(array $headers): self
    {
        $this->response->setHeaders($headers);
        return $this;
    }

    public function withCookies(array $cookies): self
    {
        $this->response->setCookies($cookies);
        return $this;
    }

    public function send() : JsonResponse
    {
        return clone $this->response->send();
    }

}