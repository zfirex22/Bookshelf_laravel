<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// 2.1 rotte con closure
Route::get('/ciao', fn () => 'Ciao dal corso!');

// 2.2 e 2.3 parametri e vista
Route::get('/ciao/{nome}', function (string $nome) {
    return view('saluto', ['nome' => $nome]);
});

Route::get('/pagina/{numero?}', fn (int $numero = 1) => "Pagina $numero");

Route::get('/libri/{id}', fn (int $id) => "Libro $id")
    ->whereNumber('id');

// 2.4 rotte con nome
Route::get('/info', function () {
     return view("info");})->name('info');

Route::get("/anno/{anno}", fn (int $anno) => "Libri del $anno")->name("anno");

Route::get("/cerca/{testo?}", fn ($testo) => "Hai cercato: $testo");

Route::get("/libro-del-giorno", function () {
    return view("libro", ['titolo' => 'Il barone rampante', 'autore' => 'Italo Calvino', 'anno' => 1957]);
})->name("libro");
