<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Author;
use App\Models\Book;

class AuthorBookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $authors = [
            ['name' => 'George R.R. Martin', 'email' => 'grrm@example.com'],
            ['name' => 'J.K. Rowling', 'email' => 'jkrowling@example.com'],
            ['name' => 'J.R.R. Tolkien', 'email' => 'tolkien@example.com'],
        ];

        foreach ($authors as $authorData) {
            $author = Author::create($authorData);
            
            $author->books()->createMany([
                ['title' => $author->name . ' - Book 1', 'description' => 'Description for book 1 by ' . $author->name],
                ['title' => $author->name . ' - Book 2', 'description' => 'Description for book 2 by ' . $author->name],
            ]);
        }
    }
}
