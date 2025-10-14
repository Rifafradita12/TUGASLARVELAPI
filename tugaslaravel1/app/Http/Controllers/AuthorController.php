<?php

namespace App\Http\Controllers;

use App\Models\AuthorModel;

class AuthorController extends Controller
{
    public function index()
    {
        $authorModel = new AuthorModel();
        $data = $authorModel->getAllAuthors();

        return view('author', ['authors' => $data]);
    }
}
