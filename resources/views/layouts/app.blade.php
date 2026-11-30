<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Megyék és városok')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="topbar">
    <div class="container topbar-inner">
        <a class="brand" href="{{ route('cities.index') }}">Megyék és városok</a>
        <nav>
            <a href="{{ route('cities.index') }}" @class(['active' => request()->routeIs('cities.*')])>Városok</a>
            <a href="{{ route('counties.index') }}" @class(['active' => request()->routeIs('counties.*')])>Megyék</a>
        </nav>
        <div class="auth">
            @if (session('api_token'))
                <span class="muted">{{ session('api_user.name', session('api_user.email')) }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-small" type="submit">Kijelentkezés</button>
                </form>
            @else
                <a class="btn btn-small" href="{{ route('login') }}">Bejelentkezés</a>
            @endif
        </div>
    </div>
</header>

<main class="container">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @yield('content')
</main>
</body>
</html>
