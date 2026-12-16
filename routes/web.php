<?php

use App\Http\Controllers\AssistantController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('books.index'));

// Pagine pubbliche
Route::get('/books', [BookController::class, 'index'])
    ->name('books.index');                   // il middleware di prova (bootstrap/app.php)
Route::get('/authors', [AuthorController::class, 'index'])->name('authors.index');

// Solo per chi NON e' loggato
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');   // il nome "login" serve al middleware auth
    Route::post('/login', [AuthController::class, 'login']);
});

// Solo per chi e' loggato
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Assistente AI: solo per utenti loggati
    Route::get('/assistant', [AssistantController::class, 'form'])->name('assistant.form');
    Route::post('/assistant', [AssistantController::class, 'ask'])->name('assistant.ask');
    Route::post('/assistant/confirm', [AssistantController::class, 'confirm'])->name('assistant.confirm');

    // I libri inseriti dall'utente loggato
    Route::get('/my-books', [BookController::class, 'mine'])->name('books.mine');

    // Aggiunta autore: solo per utenti loggati (prima di authors/{author})
    Route::get('/authors/create', [AuthorController::class, 'create'])->name('authors.create');
    Route::post('/authors', [AuthorController::class, 'store'])->name('authors.store');
    Route::get('/authors/{author}/edit', [AuthorController::class, 'edit'])->name('authors.edit');
    Route::put('/authors/{author}', [AuthorController::class, 'update'])->name('authors.update');
    Route::delete('/authors/{author}', [AuthorController::class, 'destroy'])->name('authors.destroy');

    // Le 5 rotte del resource che modificano dati: create, store, edit, update, destroy
    Route::resource('books', BookController::class)->except(['index', 'show']);
});

// Dichiarata DOPO authors/create, altrimenti "create" verrebbe letto come {author}
Route::get('/authors/{author}', [AuthorController::class, 'show'])->name('authors.show');

// Dichiarata DOPO books/create, altrimenti "create" verrebbe letto come {book}
Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');
