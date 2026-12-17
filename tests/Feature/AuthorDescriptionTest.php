<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorDescriptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_creazione_autore_salva_la_descrizione(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('authors.store'), [
            'first_name' => 'Italo',
            'last_name' => 'Calvino',
            'description' => 'Scrittore italiano.',
        ]);

        $author = Author::query()->where('last_name', 'Calvino')->firstOrFail();

        $response->assertRedirect(route('authors.show', $author));
        $this->assertSame('Scrittore italiano.', $author->description);
    }

    public function test_descrizione_non_e_obbligatoria(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('authors.store'), [
            'first_name' => 'Italo',
            'last_name' => 'Calvino',
        ])->assertRedirect();

        $this->assertDatabaseHas('authors', [
            'first_name' => 'Italo',
            'last_name' => 'Calvino',
            'description' => null,
        ]);
    }

    public function test_pagina_autore_mostra_la_descrizione(): void
    {
        $author = Author::factory()->create([
            'description' => 'Biografia di prova.',
        ]);

        $this->get(route('authors.show', $author))
            ->assertOk()
            ->assertSee('Descrizione')
            ->assertSee('Biografia di prova.');
    }

    public function test_form_autori_mostrano_campo_descrizione_e_nota_obbligatorieta(): void
    {
        $user = User::factory()->create();
        $author = Author::factory()->create();

        $this->actingAs($user)->get(route('authors.create'))
            ->assertOk()
            ->assertSee('name="description"', false)
            ->assertSee('I campi contrassegnati con * sono obbligatori.');

        $this->actingAs($user)->get(route('authors.edit', $author))
            ->assertOk()
            ->assertSee('name="description"', false)
            ->assertSee('I campi contrassegnati con * sono obbligatori.');
    }

    public function test_modifica_autore_aggiorna_la_descrizione(): void
    {
        $user = User::factory()->create();
        $author = Author::factory()->create(['description' => 'Vecchia descrizione.']);

        $this->actingAs($user)->put(route('authors.update', $author), [
            'first_name' => $author->first_name,
            'last_name' => $author->last_name,
            'description' => 'Nuova descrizione.',
        ])->assertRedirect(route('authors.show', $author));

        $this->assertSame('Nuova descrizione.', $author->fresh()->description);
    }
}
