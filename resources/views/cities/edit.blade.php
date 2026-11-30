@extends('layouts.app')

@section('title', $city['name'].' szerkesztése')

@section('content')
    <div class="card narrow">
        <h1>{{ $city['name'] }} szerkesztése</h1>
        @include('cities._form', [
            'action' => route('cities.update', $city['id']),
            'method' => 'PUT',
            'cancel' => route('cities.show', $city['id']),
        ])
    </div>
@endsection
