@extends('layouts.app')

@section('title', 'Bejelentkezés')

@section('content')
    <div class="card narrow">
        <h1>Bejelentkezés</h1>
        <form method="POST" action="{{ url('/login') }}">
            @csrf
            <div class="field">
                <label for="email">E-mail cím</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="password">Jelszó</label>
                <input id="password" type="password" name="password" required>
                @error('password') <div class="error">{{ $message }}</div> @enderror
            </div>
            <button class="btn btn-primary" type="submit">Belépés</button>
        </form>
    </div>
@endsection
