@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>{{ $book->title }}</h1>
    
    <div class="card">
        <div class="card-body">
            <p><strong>Author:</strong> {{ $book->author->first_name }} {{ $book->author->last_name }}</p>
            <p><strong>ISBN:</strong> {{ $book->isbn->isbn_number ?? 'N/A' }}</p>
            <p><strong>Categories:</strong>
                @foreach($book->categories as $cat)
                <span class="badge bg-secondary">{{ $cat->name }}</span>
                @endforeach
            </p>
        </div>
    </div>
    
    @if(auth()->user()->isAdmin() || auth()->id() === $book->user_id)
    <a href="{{ route('books.edit', $book) }}" class="btn btn-warning mt-3">Edit</a>
    <form action="{{ route('books.destroy', $book) }}" method="POST" style="display:inline;">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-danger mt-3" onclick="return confirm('Delete?')">Delete</button>
    </form>
    @endif
    
    <a href="{{ route('books.index') }}" class="btn btn-secondary mt-3">Back</a>
</div>
@endsection