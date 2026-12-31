<?php

use App\Http\Controllers\Api\V1\Auth\CheckUserController;
use App\Http\Controllers\Api\V1\Auth\GetMeController;
use App\Http\Controllers\Api\V1\Auth\LoginController;
use App\Http\Controllers\Api\V1\Auth\RegisterController;
use App\Http\Controllers\Api\V1\Auth\Verification\SendController;
use App\Http\Controllers\Api\V1\Auth\Verification\VerifyController;
use App\Http\Controllers\Api\V1\User\PermissionController;
use App\Http\Controllers\Api\V1\User\RoleController;
use App\Http\Controllers\Api\V1\User\UserController;
use App\Modules\ApiResponse\Facades\ApiResponse;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return ApiResponse::withMessage('hello world')->send();
});

Route::prefix('user')->group(function(){
    Route::prefix('permission')->controller(PermissionController::class)->group(function(){
        Route::get('/','index');
        Route::get('/list','list');
        Route::get('/{permission}','show');
        Route::post('/','store');
        Route::put('/{permission}','update');
        Route::delete('/{permission}','destroy');
    });

    Route::prefix('role')->controller(RoleController::class)->group(function(){
        Route::get('/','index');
        Route::get('/list','list');
        Route::get('/{role}','show');
        Route::post('/','store');
        Route::put('/{role}','update');
        Route::put('/{role}/permissions','updatePermissions');
        Route::delete('/{role}','destroy');
    });

        Route::prefix('/')->controller(UserController::class)->group(function(){
        Route::get('/','index');
        Route::get('/{user}','show');
        Route::post('/','store');
        Route::put('/{user}/roles','updateRoles');
    });
});


Route::prefix('auth')->group(function(){
    Route::post('check-user',CheckUserController::class);
    Route::post('/register',RegisterController::class);
    Route::post('/login',LoginController::class);
    Route::middleware('auth:sanctum')->get('/getme',GetMeController::class);

    Route::prefix('verification')->group(function(){
        Route::post('send',SendController::class);
        Route::post('verify',VerifyController::class);
    });
});