<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        Book::create([
            'title' => 'Harry Potter',
            'author_id' => 1,
            'year' => 1997,
            'description' => 'A young wizard story.'
        ]);

        Book::create([
            'title' => 'The Shining',
            'author_id' => 2,
            'year' => 1977,
            'description' => 'A horror novel.'
        ]);

        Book::create([
            'title' => 'Murder on the Orient Express',
            'author_id' => 3,
            'year' => 1934,
            'description' => 'A detective novel.'
        ]);
    }
}
