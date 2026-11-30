<?php

use App\Exceptions\ApiUnauthenticatedException;
use App\Exceptions\ApiUnavailableException;
use App\Http\Middleware\RequireApiToken;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['api.token' => RequireApiToken::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (ApiUnavailableException $e, Request $request) {
            return response()->view('errors.api-unavailable', [], 503);
        });

        $exceptions->render(function (ApiUnauthenticatedException $e, Request $request) {
            return redirect()->route('login')->with('error', 'A munkamenet lejárt, jelentkezz be újra.');
        });
    })->create();
