<?php

namespace App\Services;

use App\Models\Book;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use RuntimeException;

/**
 * Esegue le operazioni chieste dal modello. Qui si decide davvero cosa e' consentito:
 * validazione + controllo che il libro appartenga all'utente loggato.
 */
class BookActionExecutor
{
    public function execute(string $tool, array $arguments, int $userId): string
    {
        return match ($tool) {
            'create_book' => $this->create($arguments, $userId),
            'update_book' => $this->update($arguments, $userId),
            'delete_book' => $this->delete($arguments, $userId),
            default => throw new RuntimeException('Operazione non riconosciuta: '.$tool),
        };
    }

    /**
     * Prepara la conferma per un'eliminazione senza toccare il database.
     */
    public function previewDelete(array $arguments, int $userId): string
    {
        $book = $this->ownBook((int) ($arguments['book_id'] ?? 0), $userId);

        return 'Vuoi eliminare il libro "'.$book->title.'"? Questa azione non si puo annullare.';
    }

    private function create(array $arguments, int $userId): string
    {
        $data = $this->validate($arguments);

        $book = new Book($data);
        $book->user_id = $userId;              // l'AI non puo' scegliere il proprietario
        $book->save();
        $book->authors()->sync($data['author_ids']);

        return 'Libro "'.$book->title.'" aggiunto al catalogo.';
    }

    private function update(array $arguments, int $userId): string
    {
        $book = $this->ownBook((int) ($arguments['book_id'] ?? 0), $userId);

        // In modifica sono opzionali: cambiamo solo i campi che il modello ha mandato.
        $fields = array_intersect_key(
            $arguments,
            array_flip(['title', 'isbn', 'year', 'pages', 'genre_id', 'author_ids'])
        );

        if ($fields === []) {
            return 'Nessun campo da modificare per "'.$book->title.'".';
        }

        $data = $this->validate($fields, $book);

        $book->fill($data);
        $book->save();

        if (array_key_exists('author_ids', $data)) {
            $book->authors()->sync($data['author_ids']);
        }

        return 'Libro "'.$book->title.'" aggiornato.';
    }

    private function delete(array $arguments, int $userId): string
    {
        $book = $this->ownBook((int) ($arguments['book_id'] ?? 0), $userId);
        $title = $book->title;

        $book->delete();                       // le righe in author_book spariscono per il cascade

        return 'Libro "'.$title.'" eliminato.';
    }

    /**
     * Il controllo di proprieta' non e' affidato al modello: e' sempre il server a decidere.
     */
    private function ownBook(int $bookId, int $userId): Book
    {
        $book = Book::find($bookId);

        if (! $book) {
            throw new RuntimeException('Libro non trovato.');
        }

        if ((int) $book->user_id !== $userId) {
            throw new RuntimeException('Puoi modificare o eliminare solo i libri che hai aggiunto tu.');
        }

        return $book;
    }

    private function validate(array $arguments, ?Book $book = null): array
    {
        // Il modello a volte manda stringhe vuote: le trattiamo come "non specificato".
        $arguments = array_filter($arguments, fn ($value) => $value !== '' && $value !== null);

        $rules = [
            'title'        => ['required', 'string', 'max:200'],
            'isbn'         => [
                'nullable', 'digits:13',
                Rule::unique('books', 'isbn')->ignore($book?->id),
            ],
            'year'         => ['nullable', 'integer', 'min:1450', 'max:'.date('Y')],
            'pages'        => ['nullable', 'integer', 'min:1'],
            'genre_id'     => ['nullable', 'exists:genres,id'],
            'author_ids'   => ['required', 'array', 'min:1'],
            'author_ids.*' => ['integer', 'exists:authors,id'],
        ];

        if ($book) {
            // In modifica i campi possono mancare: lasciamo intatti i vecchi valori.
            $rules['title'] = ['sometimes', 'required', 'string', 'max:200'];
            $rules['author_ids'] = ['sometimes', 'required', 'array', 'min:1'];
        }

        return Validator::make($arguments, $rules)->validate();
    }
}
