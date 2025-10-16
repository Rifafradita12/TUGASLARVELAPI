<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('author')->get(); // eager loading supaya author langsung ikut
       return view('books.index', compact('books'));

    }
}
