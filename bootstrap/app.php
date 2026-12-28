<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        commands: __DIR__.'/../routes/console.php',
        using: function () {
            Route::domain(config('app.api_domain'))->middleware('api')->name('api.')->group(function () {
                Route::prefix('/')->group(__DIR__.'/../routes/api.php');
                Route::prefix('/v1')->group(__DIR__.'/../routes/api_v1.php');
            });

            Route::prefix('/')->middleware('web')->group(__DIR__.'/../routes/web.php');
        }
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => (str_contains($request->url(), app()->isLocal() ? 'http://api.' : 'https://api.')) || $request->expectsJson(),
        );
    })->create();
