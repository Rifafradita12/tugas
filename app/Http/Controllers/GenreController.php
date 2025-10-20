<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Genre;

class GenreController extends Controller
{
    // 🔹 GET - Read all data
    public function index()
    {
        return response()->json(Genre::all());
    }

    // 🔹 POST - Create data baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $genre = Genre::create($validated);

        return response()->json([
            'message' => 'Genre berhasil ditambahkan!',
            'data' => $genre
        ], 201);
    }

    // 🔹 GET - Show data by ID
    public function show($id)
    {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json(['message' => 'Genre tidak ditemukan!'], 404);
        }

        return response()->json($genre);
    }

    // 🔹 PUT/PATCH - Update data
    public function update(Request $request, $id)
    {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json(['message' => 'Genre tidak ditemukan!'], 404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $genre->update($validated);

        return response()->json([
            'message' => 'Genre berhasil diperbarui!',
            'data' => $genre
        ]);
    }

    // 🔹 DELETE - Hapus data
    public function destroy($id)
    {
        $genre = Genre::find($id);

        if (!$genre) {
            return response()->json(['message' => 'Genre tidak ditemukan!'], 404);
        }

        $genre->delete();

        return response()->json(['message' => 'Genre berhasil dihapus!']);
    }
}
