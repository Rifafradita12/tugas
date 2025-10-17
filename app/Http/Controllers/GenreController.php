<?php

namespace App\Http\Controllers;

use App\Models\GenreModel;

class GenreController extends Controller
{
    public function index()
    {
        $genreModel = new GenreModel();
        $data = $genreModel->getAllGenres();

        return view('genre', ['genres' => $data]);
    }
}
