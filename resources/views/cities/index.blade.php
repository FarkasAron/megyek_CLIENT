@extends('layouts.app')

@section('title', 'Városok')

@section('content')
    <div class="page-head">
        <h1>Városok <span class="muted">({{ number_format($cities->total(), 0, ',', ' ') }})</span></h1>
        @if (session('api_token'))
            <a class="btn btn-primary" href="{{ route('cities.create') }}">Új város</a>
        @endif
    </div>

    <form class="filters" method="GET" action="{{ route('cities.index') }}">
        <input type="search" name="needle" value="{{ $needle }}" placeholder="Keresés a város nevében…">
        <select name="county">
            <option value="">Minden megye</option>
            @foreach ($counties as $county)
                <option value="{{ $county['id'] }}" @selected((string) $countyFilter === (string) $county['id'])>{{ $county['name'] }}</option>
            @endforeach
        </select>
        <select name="per_page" title="Elem / oldal">
            @foreach ([10, 25, 50, 100] as $n)
                <option value="{{ $n }}" @selected($perPage == $n)>{{ $n }} / oldal</option>
            @endforeach
        </select>
        <button class="btn" type="submit">Szűrés</button>
        @if ($needle !== '' || $countyFilter !== '')
            <a class="btn" href="{{ route('cities.index') }}">Törlés</a>
        @endif
    </form>

    @if (count($cities) === 0)
        <p class="empty">Nincs a feltételeknek megfelelő város.</p>
    @else
        <table>
            <thead>
            <tr>
                <th>Név</th>
                <th>Irányítószám</th>
                <th>Megye</th>
                <th class="num">Lakosság</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @foreach ($cities as $city)
                <tr>
                    <td><a href="{{ route('cities.show', $city['id']) }}">{{ $city['name'] }}</a></td>
                    <td>{{ $city['zip_code'] }}</td>
                    <td><a href="{{ route('counties.show', $city['county']['id']) }}">{{ $city['county']['name'] }}</a></td>
                    <td class="num">{{ number_format($city['population'], 0, ',', ' ') }}</td>
                    <td class="actions">
                        @if (session('api_token'))
                            <a class="btn btn-small" href="{{ route('cities.edit', $city['id']) }}">Szerkesztés</a>
                            <form method="POST" action="{{ route('cities.destroy', $city['id']) }}"
                                  onsubmit="return confirm('Biztosan törlöd: {{ e($city['name']) }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-small btn-danger" type="submit">Törlés</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        {{ $cities->links('pagination.simple') }}
    @endif
@endsection
