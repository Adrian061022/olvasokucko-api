<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Book;

class BookTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that index endpoint returns all books.
     */
    public function test_index_show_all(): void
    {
        //arrange
        Book::factory()->count(3)->create();
        // $this->seed(); // --- IGNORE ---

        //act
        $response = $this->getJson('/api/books');
        
        //assert
        $response->assertStatus(200);
        $response->assertJsonCount(3); // közvetlenül tömböt ad vissza a controller
    }
}