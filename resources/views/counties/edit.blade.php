@extends('layouts.app')

@section('title', $county['name'].' szerkesztése')

@section('content')
    <div class="card narrow">
        <h1>{{ $county['name'] }} szerkesztése</h1>
        @include('counties._form', [
            'action' => route('counties.update', $county['id']),
            'method' => 'PUT',
            'cancel' => route('counties.show', $county['id']),
        ])
    </div>
@endsection
