<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('books.index'));

Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');

<<<<<<< HEAD
// 8.2
// int nel parametro agisce come un normale casting php quindi se anno è una stringa viene sollevato l'errore 500 perchè è un errore php sul server
Route::get('/anno/{anno}', fn (int $anno) => "Libri del $anno")
    ->whereNumber('anno') //viene eseguito quando viene valutata la rotta. Se anno non è numerico la rotta viene saltata e se non ce n'è un'altra che corrisponde da errore 204
    ->name('anno');

Route::get('/cerca/{testo?}', fn (?string $testo = null) =>
    $testo ? "Hai cercato: $testo" : 'Scrivi qualcosa da cercare');

// 2.4 rotte con nome
Route::get('/info', function () {
     return view("info");})->name('info');

Route::get("/anno/{anno}", fn (int $anno) => "Libri del $anno")->name("anno");

Route::get("/cerca/{testo?}", fn ($testo) => "Hai cercato: $testo");

Route::get("/libro-del-giorno", function () {
    return view("libro", ['titolo' => 'Il barone rampante', 'autore' => 'Italo Calvino', 'anno' => 1957]);
})->name("libro");
=======
Route::get('/authors', [AuthorController::class, 'index'])->name('authors.index');
Route::get('/authors/{author}', [AuthorController::class, 'show'])->name('authors.show');
>>>>>>> 3cee98bbd33c1f01226d9b513b9c8040c4adadaf
