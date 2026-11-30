@extends('layouts.app')

@section('title', 'Az API nem érhető el')

@section('content')
    <div class="card narrow">
        <h1>Az API nem érhető el</h1>
        <p>Nem sikerült kapcsolódni a REST API-hoz ({{ config('services.api.base_uri') }}).</p>
        <p class="muted">Ellenőrizd, hogy a <code>megyek_REST_API</code> fut-e (<code>php artisan serve</code>), és hogy az <code>API_URL</code> beállítás helyes-e.</p>
        <a class="btn" href="{{ url()->current() }}">Újrapróbálás</a>
    </div>
@endsection
