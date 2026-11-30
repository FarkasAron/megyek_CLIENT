@extends('layouts.app')

@section('title', 'Megyék')

@section('content')
    <div class="page-head">
        <h1>Megyék</h1>
        @if (session('api_token'))
            <a class="btn btn-primary" href="{{ route('counties.create') }}">Új megye</a>
        @endif
    </div>

    <form class="filters" method="GET" action="{{ route('counties.index') }}">
        <input type="search" name="needle" value="{{ $needle }}" placeholder="Keresés a megye nevében…">
        <button class="btn" type="submit">Keresés</button>
    </form>

    @if (count($entities) === 0)
        <p class="empty">Nincs megjeleníthető megye.</p>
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
            @foreach ($entities as $entity)
                <tr>
                    <td>
                        @if ($entity->badge_url)
                            <img class="badge badge-small" src="{{ $entity->badge_url }}" alt="">
                        @endif
                    </td>
                    <td><a href="{{ route('counties.show', $entity->id) }}">{{ $entity->name }}</a></td>
                    <td class="num">{{ number_format($entity->population ?? 0, 0, ',', ' ') }}</td>
                    <td class="actions">
                        @if (session('api_token'))
                            <a class="btn btn-small" href="{{ route('counties.edit', $entity->id) }}">Szerkesztés</a>
                            <form method="POST" action="{{ route('counties.destroy', $entity->id) }}"
                                  onsubmit="return confirm('Biztosan törlöd: {{ e($entity->name) }}?')">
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
