@extends('layouts.app')

@section('title', $entity->name)

@section('content')
    <div class="page-head">
        <h2>{{ $entity->name }}</h2>
        @if (session('api_token'))
            <div class="actions">
                <a class="btn" href="{{ route('counties.edit', $entity->id) }}">Szerkesztés</a>
                <form method="POST" action="{{ route('counties.destroy', $entity->id) }}"
                      onsubmit="return confirm('Biztosan törlöd: {{ e($entity->name) }}?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger" type="submit">Törlés</button>
                </form>
            </div>
        @endif
    </div>

    <div class="card">
        @if ($entity->badge_url)
            <img class="badge" src="{{ $entity->badge_url }}" alt="{{ $entity->name }} címere">
        @endif
        <dl>
            <dt>Összlakosság</dt><dd>{{ number_format($entity->population ?? 0, 0, ',', ' ') }} fő</dd>
            <dt>Városok száma</dt><dd>{{ count($entity->cities) }}</dd>
        </dl>
    </div>

    <h3>Városok</h3>
    @if (count($entity->cities) === 0)
        <p class="empty">A megyéhez nem tartozik város.</p>
    @else
        <ul>
            @foreach ($entity->cities as $city)
                <li><a href="{{ route('cities.show', $city->id) }}">{{ $city->name }}</a> ({{ $city->zip_code }})</li>
            @endforeach
        </ul>
    @endif

    <p><a href="{{ route('counties.index') }}">← Vissza a megyékhez</a></p>
@endsection
