@extends('layouts.app')

@section('title', 'Új megye')

@section('content')
    <div class="card narrow">
        <h1>Új megye</h1>
        @include('counties._form', [
            'action' => route('counties.store'),
            'method' => 'POST',
            'cancel' => route('counties.index'),
        ])
    </div>
@endsection
