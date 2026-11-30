<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireApiToken
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! session('api_token')) {
            return redirect()->route('login')->with('error', 'A művelethez be kell jelentkezni.');
        }

        return $next($request);
    }
}
