<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;


class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $categories = Category::with('user')->paginate(10);
        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);

        Category::create([
            'name' => $request->name,
            'user_id' => Auth::id(),
        ]);

        return redirect('/categories')->with('success', 'Category created!');
    }

    public function show(Category $category)
    {
        return view('categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        if (!Auth::user()->isAdmin() && $category->user_id !== Auth::id()) {
            return redirect('/categories')->with('error', 'You can only edit your own categories');
        }

        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        if (!Auth::user()->isAdmin() && $category->user_id !== Auth::id()) {
            return redirect('/categories')->with('error', 'You can only edit your own categories');
        }

        $request->validate([
            'name' => 'required',
        ]);

        $category->update($request->only('name'));
        return redirect('/categories')->with('success', 'Category updated!');
    }

    public function destroy(Category $category)
    {
        if (!Auth::user()->isAdmin() && $category->user_id !== Auth::id()) {
            return redirect('/categories')->with('error', 'You can only delete your own categories');
        }

        $category->delete();
        return redirect('/categories')->with('success', 'Category deleted!');
    }
}