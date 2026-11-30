<?php

namespace App\Http\Controllers;

use App\Exceptions\ApiUnauthenticatedException;
use App\Services\MegyekApi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private MegyekApi $api)
    {
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Az e-mail cím megadása kötelező.',
            'email.email' => 'Érvényes e-mail címet adj meg.',
            'password.required' => 'A jelszó megadása kötelező.',
        ]);

        $response = $this->api->post('/login', $credentials);

        if ($response->status() === 401) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => $response->json('message', 'Hibás e-mail cím vagy jelszó.')]);
        }

        if ($response->status() === 422) {
            return back()->withInput($request->only('email'))->withErrors($response->json('errors', []));
        }

        if ($response->failed()) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'A bejelentkezés most nem sikerült. Próbáld újra később.']);
        }

        $request->session()->regenerate();
        session([
            MegyekApi::TOKEN_KEY => $response->json('token'),
            'api_user' => $response->json('user'),
        ]);

        return redirect()->intended(route('cities.index'))->with('success', 'Sikeres bejelentkezés.');
    }

    public function logout(Request $request): RedirectResponse
    {
        try {
            $this->api->post('/logout');
        } catch (ApiUnauthenticatedException) {
            // A token már érvénytelen, a helyi kijelentkezés így is megtörténik.
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('cities.index')->with('success', 'Sikeres kijelentkezés.');
    }
}
