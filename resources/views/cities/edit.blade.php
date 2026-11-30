@extends('layouts.app')

@section('title', $entity->name.' szerkesztése')

@section('content')
    <div class="card narrow">
        <h1>{{ $entity->name }} szerkesztése</h1>
        @include('cities._form', [
            'action' => route('cities.update', $entity->id),
            'method' => 'PUT',
            'cancel' => route('cities.show', $entity->id),
        ])
    </div>
@endsection
