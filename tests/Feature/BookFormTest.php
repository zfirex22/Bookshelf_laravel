<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_form_libri_mostra_nota_obbligatorieta_senza_scritte_facoltative(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create(['user_id' => $user->id]);

        foreach ([route('books.create'), route('books.edit', $book)] as $url) {
            $this->actingAs($user)->get($url)
                ->assertOk()
                ->assertSee('I campi contrassegnati con * sono obbligatori.')
                ->assertDontSee('facoltativa')
                ->assertDontSee('facoltativo');
        }
    }
}
