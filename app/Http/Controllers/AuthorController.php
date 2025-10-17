<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index()
    {
        $authors = [
            ['id' => 1, 'name' => 'Andi Prasetyo', 'country' => 'Indonesia'],
            ['id' => 2, 'name' => 'Budi Santoso', 'country' => 'Indonesia'],
            ['id' => 3, 'name' => 'Citra Ayu', 'country' => 'Indonesia'],
            ['id' => 4, 'name' => 'Dewi Lestari', 'country' => 'Indonesia'],
            ['id' => 5, 'name' => 'Eko Nugroho', 'country' => 'Indonesia'],
        ];

        return response()->json($authors);
    }
}
