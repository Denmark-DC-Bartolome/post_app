@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>{{ $category->name }}</h1>
    
    <div class="card">
        <div class="card-body">
            <h5>Books in this category:</h5>
            <ul>
                @foreach($category->books as $book)
                <li>{{ $book->title }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    
    @if(auth()->user()->isAdmin())
    <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning mt-3">Edit</a>
    <form action="{{ route('categories.destroy', $category) }}" method="POST" style="display:inline;">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-danger mt-3" onclick="return confirm('Delete?')">Delete</button>
    </form>
    @endif
    
    <a href="{{ route('categories.index') }}" class="btn btn-secondary mt-3">Back</a>
</div>
@endsection