<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;


class BookController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $books = Book::with('author', 'categories', 'user', 'isbn')->paginate(10);
        return view('books.index', compact('books'));
    }

    public function create()
    {
        $authors = Author::all();
        $categories = Category::all();
        return view('books.create', compact('authors', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'author_id' => 'required|exists:authors,id',
            'isbn_number' => 'required|unique:isbns,isbn_number',
            'categories' => 'array',
        ]);

        $book = Book::create([
            'title' => $request->title,
            'author_id' => $request->author_id,
            'user_id' => Auth::id(),
        ]);

        // Create ISBN record
        $book->isbn()->create([
            'isbn_number' => $request->isbn_number,
        ]);

        if ($request->has('categories')) {
            $book->categories()->attach($request->categories);
        }

        return redirect('/books')->with('success', 'Book created!');
    }

    public function show(Book $book)
    {
        $book->load('isbn');
        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        if (!Auth::user()->isAdmin() && $book->user_id !== Auth::id()) {
            return redirect('/books')->with('error', 'You can only edit your own books');
        }

        $authors = Author::all();
        $categories = Category::all();
        $book->load('isbn');
        return view('books.edit', compact('book', 'authors', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        if (!Auth::user()->isAdmin() && $book->user_id !== Auth::id()) {
            return redirect('/books')->with('error', 'You can only edit your own books');
        }

        $request->validate([
            'title' => 'required',
            'author_id' => 'required|exists:authors,id',
            'isbn_number' => 'required|unique:isbns,isbn_number,' . ($book->isbn->id ?? null),
            'categories' => 'array',
        ]);

        $book->update([
            'title' => $request->title,
            'author_id' => $request->author_id,
        ]);

        // Update ISBN
        if ($book->isbn) {
            $book->isbn()->update([
                'isbn_number' => $request->isbn_number,
            ]);
        } else {
            $book->isbn()->create([
                'isbn_number' => $request->isbn_number,
            ]);
        }

        if ($request->has('categories')) {
            $book->categories()->sync($request->categories);
        }

        return redirect('/books')->with('success', 'Book updated!');
    }

    public function destroy(Book $book)
    {
        if (!Auth::user()->isAdmin() && $book->user_id !== Auth::id()) {
            return redirect('/books')->with('error', 'You can only delete your own books');
        }

        $book->delete();
        return redirect('/books')->with('success', 'Book deleted!');
    }
}