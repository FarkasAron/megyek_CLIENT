@extends('layouts.app')

@section('title', $entity->name)

@section('content')
    <div class="page-head">
        <h2>{{ $entity->name }}</h2>
        @if (session('api_token'))
            <div class="actions">
                <a class="btn" href="{{ route('cities.edit', $entity->id) }}">Szerkesztés</a>
                <form method="POST" action="{{ route('cities.destroy', $entity->id) }}"
                      onsubmit="return confirm('Biztosan törlöd: {{ e($entity->name) }}?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger" type="submit">Törlés</button>
                </form>
            </div>
        @endif
    </div>

    <div class="card">
        <dl>
            <dt>Irányítószám</dt><dd>{{ $entity->zip_code }}</dd>
            <dt>Lakosság</dt><dd>{{ number_format($entity->population, 0, ',', ' ') }} fő</dd>
            <dt>Megye</dt>
            <dd>
                <a href="{{ route('counties.show', $entity->county->id) }}">{{ $entity->county->name }}</a>
                @if ($entity->county->badge_url)
                    <img class="badge" src="{{ $entity->county->badge_url }}" alt="{{ $entity->county->name }} címere">
                @endif
            </dd>
        </dl>
    </div>

    <p><a href="{{ route('cities.index') }}">← Vissza a városokhoz</a></p>
@endsection
