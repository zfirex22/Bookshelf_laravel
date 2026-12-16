<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use App\Models\User;
use App\Models\Book;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class Bookshelf_Test extends TestCase
{

    use RefreshDatabase;

    public function test_utente_non_puo_eliminare_libro_di_un_altro_utente(): void
    {
        $proprietario = User::factory()->create();
        $utente = User::factory()->create();

        $book = Book::factory()->create([
            'user_id' => $proprietario->id
        ]);

        $this->actingAs($utente);

        $this->deleteJson("/books/{$book->id}")
            ->assertForbidden();
    }
}