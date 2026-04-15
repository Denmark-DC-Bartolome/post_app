@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>Edit Author</h1>
    
    <form action="{{ route('authors.update', $author) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>First Name</label>
            <input type="text" name="first_name" class="form-control" value="{{ $author->first_name }}">
        </div>
        <div class="mb-3">
            <label>Last Name</label>
            <input type="text" name="last_name" class="form-control" value="{{ $author->last_name }}">
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('authors.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection