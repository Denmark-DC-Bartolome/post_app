@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>Authors</h1>
    <a href="{{ route('authors.create') }}" class="btn btn-primary mb-3">+ Create Author</a>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Created By</th>
                <th>Books</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($authors as $author)
            <tr>
                <td>{{ $author->first_name }}</td>
                <td>{{ $author->last_name }}</td>
                <td>{{ $author->user->name ?? 'N/A' }}</td>
                <td>{{ $author->books->count() }}</td>
                <td>
                    <a href="{{ route('authors.show', $author) }}" class="btn btn-sm btn-info">View</a>
                    @if(auth()->user()->isAdmin() || auth()->id() === $author->user_id)
                    <a href="{{ route('authors.edit', $author) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('authors.destroy', $author) }}" method="POST" style="display:inline;">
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