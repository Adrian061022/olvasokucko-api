<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Book::factory()->count(3)->create();

        Book::create([
            'title' => 'Sample Book Title',
            'author' => 'Sample Author',
            'available_copies' => 5,
        ]);
        Book::create([
            'title' => 'Another Book Title',
            'author' => 'Another Author',
            'available_copies' => 3,
        ]);
        Book::create([
            'title' => 'Third Book Title',
            'author' => 'Third Author',
            'available_copies' => 2,
        ]);
    }
}
