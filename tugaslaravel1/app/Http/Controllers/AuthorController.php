<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;

class AuthorController extends Controller
{
    // GET - Tampilkan semua author
    public function index()
    {
        $authors = Author::all();
        return response()->json($authors);
    }

    // POST - Tambahkan author baru
    public function store(Request $request)
    {
        $author = Author::create([
            'name' => $request->name,
        ]);

        return response()->json([
            'message' => 'Author berhasil ditambahkan!',
            'data' => $author
        ]);
    }
}
