@extends('layouts.app')

@section('title', 'Városok')

@section('content')
    <div class="page-head">
        <h1>Városok</h1>
        @if (session('api_token'))
            <a class="btn btn-primary" href="{{ route('cities.create') }}">Új város</a>
        @endif
    </div>

    <form class="filters" method="GET" action="{{ route('cities.index') }}">
        <input type="search" name="needle" value="{{ $needle }}" placeholder="Keresés a város nevében…">
        <button class="btn" type="submit">Keresés</button>
    </form>

    @if (count($entities) === 0)
        <p class="empty">Nincs megjeleníthető város.</p>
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
            @foreach ($entities as $entity)
                <tr>
                    <td><a href="{{ route('cities.show', $entity->id) }}">{{ $entity->name }}</a></td>
                    <td>{{ $entity->zip_code }}</td>
                    <td><a href="{{ route('counties.show', $entity->county->id) }}">{{ $entity->county->name }}</a></td>
                    <td class="num">{{ number_format($entity->population, 0, ',', ' ') }}</td>
                    <td class="actions">
                        @if (session('api_token'))
                            <a class="btn btn-small" href="{{ route('cities.edit', $entity->id) }}">Szerkesztés</a>
                            <form method="POST" action="{{ route('cities.destroy', $entity->id) }}"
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
