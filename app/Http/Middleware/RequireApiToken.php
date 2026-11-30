<?php

namespace App\Http\Middleware;

use App\Services\MegyekApi;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireApiToken
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->has(MegyekApi::TOKEN_KEY)) {
            $request->session()->put('url.intended', $request->fullUrl());

            return redirect()->route('login')->with('error', 'A művelethez be kell jelentkezni.');
        }

        return $next($request);
    }
}
