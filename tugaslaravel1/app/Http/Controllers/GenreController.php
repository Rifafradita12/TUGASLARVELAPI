<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Genre;

class GenreController extends Controller
{
    // GET - Tampilkan semua genre
    public function index()
    {
        $genres = Genre::all();
        return response()->json($genres);
    }

    // POST - Tambahkan genre baru
    public function store(Request $request)
    {
        $genre = Genre::create([
            'name' => $request->name,
        ]);

        return response()->json([
            'message' => 'Genre berhasil ditambahkan!',
            'data' => $genre
        ]);
    }
}
