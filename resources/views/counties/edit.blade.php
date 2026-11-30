@extends('layouts.app')

@section('title', $entity->name.' szerkesztése')

@section('content')
    <div class="card narrow">
        <h1>{{ $entity->name }} szerkesztése</h1>
        @include('counties._form', [
            'action' => route('counties.update', $entity->id),
            'method' => 'PUT',
            'cancel' => route('counties.show', $entity->id),
        ])
    </div>
@endsection
