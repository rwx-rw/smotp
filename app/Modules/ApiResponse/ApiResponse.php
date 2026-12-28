<?php

namespace App\Modules\ApiResponse;

use Illuminate\Http\JsonResponse;

class ApiResponse
{
    private string $message = '';

    private int $status = 200;

    private mixed $data = [];

    private mixed $extra = [];

    private array $errors = [];

    private array $headers = [];

    private array $cookies = [];

    public function getMessage(): string
    {
        return $this->message;
    }

    public function setMessage(string $message): void
    {
        $this->message = $message;
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function setStatus(int $status): void
    {
        $this->status = $status;
    }

    public function getData(): mixed
    {
        return $this->data;
    }

    public function setData(mixed $data): void
    {
        $this->data = $data;
    }

    public function getExtra(): mixed
    {
        return $this->extra;
    }

    public function setExtra(mixed $extra): void
    {
        $this->extra = $extra;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function setErrors(array $errors): void
    {
        $this->errors = $errors;
    }

    public function getHeaders(): array
    {
        return $this->headers;
    }

    public function setHeaders(array $headers): void
    {
        $this->headers = $headers;
    }

    public function getCookies(): array
    {
        return $this->cookies;
    }

    public function setCookies(array $cookies): void
    {
        $this->cookies = $cookies;
    }

    public function send(): JsonResponse
    {
        $body = [];

        $body['message'] = $this->getMessage();
        $body['data'] = $this->getData();
        $body['extra'] = $this->getExtra();
        $body['errors'] = $this->getErrors();

        return response()->json($body, $this->getStatus())->withHeaders($this->getHeaders())->withCookies($this->getCookies());
    }
}
