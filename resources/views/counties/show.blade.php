@extends('layouts.app')

@section('title', $county['name'])

@section('content')
    <div class="page-head">
        <h1>{{ $county['name'] }}</h1>
        @if (session('api_token'))
            <div class="actions">
                <a class="btn" href="{{ route('counties.edit', $county['id']) }}">Szerkesztés</a>
                <form method="POST" action="{{ route('counties.destroy', $county['id']) }}"
                      onsubmit="return confirm('Biztosan törlöd: {{ e($county['name']) }}?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger" type="submit">Törlés</button>
                </form>
            </div>
        @endif
    </div>

    <div class="card">
        @if ($county['badge_url'])
            <img class="badge" src="{{ $county['badge_url'] }}" alt="{{ $county['name'] }} címere">
        @endif
        <dl>
            <dt>Összlakosság</dt><dd>{{ number_format($county['population'] ?? 0, 0, ',', ' ') }} fő</dd>
            <dt>Városok száma</dt><dd>{{ $citiesTotal }}</dd>
        </dl>
    </div>

    <h2>Városok</h2>
    @if (count($cities) === 0)
        <p class="empty">A megyéhez nem tartozik város.</p>
    @else
        <table>
            <thead>
            <tr><th>Név</th><th>Irányítószám</th><th class="num">Lakosság</th></tr>
            </thead>
            <tbody>
            @foreach ($cities as $city)
                <tr>
                    <td><a href="{{ route('cities.show', $city['id']) }}">{{ $city['name'] }}</a></td>
                    <td>{{ $city['zip_code'] }}</td>
                    <td class="num">{{ number_format($city['population'], 0, ',', ' ') }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        @if ($citiesTotal > count($cities))
            <p class="muted">Az első {{ count($cities) }} város látható.
                <a href="{{ route('cities.index', ['county' => $county['id']]) }}">Mind megtekintése lapozva →</a></p>
        @endif
    @endif

    <p><a href="{{ route('counties.index') }}">← Vissza a megyékhez</a></p>
@endsection
