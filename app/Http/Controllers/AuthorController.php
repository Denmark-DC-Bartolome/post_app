<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;

class AuthorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $authors = Author::with('user')->paginate(10);
        return view('authors.index', compact('authors'));
    }

    public function create()
    {
        return view('authors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
        ]);

        Author::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'user_id' => Auth::id(),
        ]);

        return redirect('/authors')->with('success', 'Author created!');
    }

    public function show(Author $author)
    {
        return view('authors.show', compact('author'));
    }

    public function edit(Author $author)
    {
        if (!Auth::user()->isAdmin() && $author->user_id !== Auth::id()) {
            return redirect('/authors')->with('error', 'You can only edit your own authors');
        }

        return view('authors.edit', compact('author'));
    }

    public function update(Request $request, Author $author)
    {
        if (!Auth::user()->isAdmin() && $author->user_id !== Auth::id()) {
            return redirect('/authors')->with('error', 'You can only edit your own authors');
        }

        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
        ]);

        $author->update($request->only('first_name', 'last_name'));
        return redirect('/authors')->with('success', 'Author updated!');
    }

    public function destroy(Author $author)
    {
        if (!Auth::user()->isAdmin() && $author->user_id !== Auth::id()) {
            return redirect('/authors')->with('error', 'You can only delete your own authors');
        }

        $author->delete();
        return redirect('/authors')->with('success', 'Author deleted!');
    }
}