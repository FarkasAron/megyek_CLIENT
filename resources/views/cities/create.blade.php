@extends('layouts.app')

@section('title', 'Új város')

@section('content')
    <div class="card narrow">
        <h1>Új város</h1>
        @include('cities._form', [
            'action' => route('cities.store'),
            'method' => 'POST',
            'cancel' => route('cities.index'),
        ])
    </div>
@endsection
