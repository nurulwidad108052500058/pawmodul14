
@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h1>My Profile</h1>

        <div class="card mt-3">
            <div class="card-body">
                <p><strong>Nama:</strong> {{ $user->name }}</p>
                <p><strong>Email:</strong> {{ $user->email }}</p>
            </div>
        </div>
    </div>
@endsection
