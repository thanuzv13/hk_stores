<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    /**
     * Display a listing of the authors.
     */
    public function index()
    {
        $authors = Author::withCount('songs')->orderBy('name', 'asc')->get();
        return view('authors.index', compact('authors'));
    }

    /**
     * Display the specified author.
     */
    public function show($slug)
    {
        $author = Author::with('songs')->where('slug', $slug)->firstOrFail();
        return view('authors.show', compact('author'));
    }
}
