<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            [
                'title' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'year' => 1925,
                'stock' => 5,
                'is_visible' => true,
            ],
            [
                'title' => '1984',
                'author' => 'George Orwell',
                'year' => 1949,
                'stock' => 3,
                'is_visible' => true,
            ],
            [
                'title' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'year' => 1960,
                'stock' => 4,
                'is_visible' => true,
            ],
            [
                'title' => 'Invisible Book',
                'author' => 'Anonymous',
                'year' => 2020,
                'stock' => 0,
                'is_visible' => false,
            ],
        ];

        foreach ($books as $book) {
            Book::firstOrCreate(
                ['title' => $book['title']],
                $book
            );
        }
    }
}
