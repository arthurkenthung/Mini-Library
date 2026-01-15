<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    public function index()
    {
        if (Auth::user()->role !== 'user') {
            abort(403);
        }

        $books = Book::with('category')->get();

        return view('user.books.index', compact('books'));
    }

    public function show(Book $book)
    {
        if (Auth::user()->role !== 'user') {
            abort(403);
        }

        return view('user.books.show', compact('book'));
    }
}
