@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h4>Welcome, {{ auth()->user()->name }}</h4>
        <hr>
        <div class="d-flex align-items-center py-2 px-4 bg-light rounded-3 border">
            <h4 class="mb-0">Email: {{ auth()->user()->email }}</h4>
        </div>
    </div>
@endsection
