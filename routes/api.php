<?php

use App\Modules\ApiResponse\Facades\ApiResponse;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return ApiResponse::withMessage('hello world')->send();
});
