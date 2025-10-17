<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        Author::create(['name' => 'J.K. Rowling', 'country' => 'UK']);
        Author::create(['name' => 'Stephen King', 'country' => 'USA']);
        Author::create(['name' => 'Agatha Christie', 'country' => 'UK']);
    }
}
