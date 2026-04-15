@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1>Create Book</h1>
    
    <form action="{{ route('books.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
            @error('title') <span class="invalid-feedback">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label>Author</label>
            <select name="author_id" class="form-control @error('author_id') is-invalid @enderror" required>
                <option value="">Select Author</option>
                @foreach($authors as $author)
                <option value="{{ $author->id }}">{{ $author->first_name }} {{ $author->last_name }}</option>
                @endforeach
            </select>
            @error('author_id') <span class="invalid-feedback">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label>ISBN Number</label>
            <input type="text" name="isbn_number" class="form-control @error('isbn_number') is-invalid @enderror" value="{{ old('isbn_number') }}" required>
            @error('isbn_number') <span class="invalid-feedback">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label>Categories</label>
            <div>
                @foreach($categories as $category)
                <div class="form-check">
                    <input type="checkbox" name="categories[]" value="{{ $category->id }}" class="form-check-input">
                    <label class="form-check-label">{{ $category->name }}</label>
                </div>
                @endforeach
            </div>
        </div>

        <button type="submit" class="btn btn-success">Create Book</button>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection