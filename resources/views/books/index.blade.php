@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>Books</h1>
    <a href="{{ route('books.create') }}" class="btn btn-primary mb-3">+ Create Book</a>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Title</th>
                <th>ISBN</th>
                <th>Author</th>
                <th>Created By</th>
                <th>Categories</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($books as $book)
            <tr>
                <td>{{ $book->title }}</td>
                <td>{{ $book->isbn->isbn_number ?? 'N/A' }}</td>
                <td>{{ $book->author->first_name }} {{ $book->author->last_name }}</td>
                <td>{{ $book->user->name ?? 'N/A' }}</td>
                <td>
                    @foreach($book->categories as $cat)
                    <span class="badge bg-secondary">{{ $cat->name }}</span>
                    @endforeach
                </td>
                <td>
                    <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-info">View</a>
                    @if(auth()->user()->isAdmin() || auth()->id() === $book->user_id)
                    <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('books.destroy', $book) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection