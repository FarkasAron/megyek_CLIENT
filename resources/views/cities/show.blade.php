@extends('layouts.app')

@section('title', $city['name'])

@section('content')
    <div class="page-head">
        <h1>{{ $city['name'] }}</h1>
        @if (session('api_token'))
            <div class="actions">
                <a class="btn" href="{{ route('cities.edit', $city['id']) }}">Szerkesztés</a>
                <form method="POST" action="{{ route('cities.destroy', $city['id']) }}"
                      onsubmit="return confirm('Biztosan törlöd: {{ e($city['name']) }}?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger" type="submit">Törlés</button>
                </form>
            </div>
        @endif
    </div>

    <div class="card">
        <dl>
            <dt>Irányítószám</dt><dd>{{ $city['zip_code'] }}</dd>
            <dt>Lakosság</dt><dd>{{ number_format($city['population'], 0, ',', ' ') }} fő</dd>
            <dt>Megye</dt>
            <dd>
                <a href="{{ route('counties.show', $city['county']['id']) }}">{{ $city['county']['name'] }}</a>
                @if ($city['county']['badge_url'])
                    <img class="badge" src="{{ $city['county']['badge_url'] }}" alt="{{ $city['county']['name'] }} címere">
                @endif
            </dd>
        </dl>
    </div>

    <p><a href="{{ route('cities.index') }}">← Vissza a városokhoz</a></p>
@endsection
