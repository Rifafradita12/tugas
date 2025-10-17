<?php

namespace App\Models;

class GenreModel
{
    public function getAllGenres()
    {
        return [
            ['id' => 1, 'name' => 'Fiction'],
            ['id' => 2, 'name' => 'Romance'],
            ['id' => 3, 'name' => 'Horror'],
            ['id' => 4, 'name' => 'Fantasy'],
            ['id' => 5, 'name' => 'Science Fiction'],
        ];
    }
}
