@extends('layouts.app')

@section('title', 'Megyék')

@section('content')
    <div class="page-head">
        <h1>Megyék <span class="muted">({{ count($counties) }})</span></h1>
        @if (session('api_token'))
            <a class="btn btn-primary" href="{{ route('counties.create') }}">Új megye</a>
        @endif
    </div>

    <form class="filters" method="GET" action="{{ route('counties.index') }}">
        <input type="search" name="needle" value="{{ $needle }}" placeholder="Keresés a megye nevében…">
        <button class="btn" type="submit">Keresés</button>
        @if ($needle !== '')
            <a class="btn" href="{{ route('counties.index') }}">Törlés</a>
        @endif
    </form>

    @if (count($counties) === 0)
        <p class="empty">Nincs a feltételeknek megfelelő megye.</p>
    @else
        <table>
            <thead>
            <tr>
                <th>Címer</th>
                <th>Név</th>
                <th class="num">Összlakosság</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @foreach ($counties as $county)
                <tr>
                    <td>
                        @if ($county['badge_url'])
                            <img class="badge badge-small" src="{{ $county['badge_url'] }}" alt="">
                        @endif
                    </td>
                    <td><a href="{{ route('counties.show', $county['id']) }}">{{ $county['name'] }}</a></td>
                    <td class="num">{{ number_format($county['population'] ?? 0, 0, ',', ' ') }}</td>
                    <td class="actions">
                        <a class="btn btn-small" href="{{ route('cities.index', ['county' => $county['id']]) }}">Városok</a>
                        @if (session('api_token'))
                            <a class="btn btn-small" href="{{ route('counties.edit', $county['id']) }}">Szerkesztés</a>
                            <form method="POST" action="{{ route('counties.destroy', $county['id']) }}"
                                  onsubmit="return confirm('Biztosan törlöd: {{ e($county['name']) }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-small btn-danger" type="submit">Törlés</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
@endsection
