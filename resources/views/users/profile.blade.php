@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>My Profile</h1>
    
    <div class="card">
        <div class="card-body">
            <p><strong>Name:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Role:</strong> <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : 'secondary' }}">{{ $user->role }}</span></p>
        </div>
    </div>
    
    <a href="{{ route('profile.edit') }}" class="btn btn-warning mt-3">Edit Profile</a>
    <a href="/dashboard" class="btn btn-secondary mt-3">Back</a>
</div>
@endsection