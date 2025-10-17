<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = [
            ['id' => 1, 'title' => 'Belajar Laravel', 'genre' => 'Programming', 'author' => 'Andi Prasetyo'],
            ['id' => 2, 'title' => 'Mahir PHP', 'genre' => 'Web Dev', 'author' => 'Budi Santoso'],
            ['id' => 3, 'title' => 'Tips MySQL', 'genre' => 'Database', 'author' => 'Citra Ayu'],
            ['id' => 4, 'title' => 'Dasar JavaScript', 'genre' => 'Frontend', 'author' => 'Dewi Lestari'],
            ['id' => 5, 'title' => 'Belajar API', 'genre' => 'Backend', 'author' => 'Eko Nugroho'],
        ];

        return response()->json($books);
    }
}
