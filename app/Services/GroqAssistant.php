<?php

namespace App\Services;

use App\Models\Author;
use App\Models\Book;
use App\Models\Genre;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Parla con l'API di Groq usando il catalogo della libreria come contesto.
 * Può rispondere con testo oppure chiedere un'operazione sui libri tramite tool calling.
 * E' un esercizio: nessuna cronologia delle domande, nessuna memoria tra richieste.
 */
class GroqAssistant
{
    /**
     * @return array{type: string, text?: string, tool?: string, arguments?: array}
     */
    public function ask(string $question, int $userId): array
    {
        // Su alcune installazioni Windows PHP manca il bundle CA di sistema:
        // se lo abbiamo nel progetto, lo usiamo senza disattivare la verifica SSL.
        $options = [];
        $caBundle = storage_path('certs/cacert.pem');

        if (is_file($caBundle)) {
            $options['verify'] = $caBundle;
        }

        $response = Http::withOptions($options)
            ->withHeaders([
                'Authorization' => 'Bearer '.config('services.groq.key'),
            ])
            ->timeout(30)
            ->post('https://api.groq.com/openai/v1/chat/completions', [
                'model' => config('services.groq.model'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => "Sei l'assistente di una piccola biblioteca. "
                            ."Rispondi sempre in italiano, in modo breve e gentile. "
                            ."Usa solo i libri dell'elenco qui sotto: non inventare titoli, autori o dati. "
                            ."Se il libro chiesto non c'e', dillo chiaramente. "
                            ."Presenta i libri in maniera leggibile, senza usare tabelle, e senza scrivere id di libri o autori. "
                            ."Puoi fare consigli e confronti basandoti su genere, anno e numero di pagine. "
                            ."Quando l'utente chiede di aggiungere, modificare o eliminare un libro, "
                            ."chiama lo strumento adatto invece di limitarti a descrivere l'operazione. "
                            ."Per modificare o eliminare usa il book_id dell'elenco e solo i libri "
                            ."segnalati come 'tuo': gli altri non sono modificabili. "
                            ."Per autore e genere usa gli ID degli elenchi qui sotto. "
                            ."Se mancano dati obbligatori (titolo e almeno un autore per un libro nuovo), "
                            ."chiedili all'utente invece di inventarli.\n\n"
                            ."Catalogo:\n".$this->catalog($userId)
                            ."\n\nAutori disponibili (id | nome):\n".$this->authors()
                            ."\n\nGeneri disponibili (id | nome):\n".$this->genres(),
                    ],
                    [
                        'role' => 'user',
                        'content' => $question,
                    ],
                ],
                'tools' => $this->tools(),
                'tool_choice' => 'auto',
                'temperature' => 0.3,
                'max_tokens' => 1200,          // il modello reasoning consuma token anche prima della risposta
                'reasoning_effort' => 'low',
            ]);

        if ($response->failed()) {
            $detail = $response->json('error.message');

            throw new RuntimeException(
                'Richiesta a Groq fallita (HTTP '.$response->status().')'.($detail ? ': '.$detail : '.')
            );
        }

        $message = $response->json('choices.0.message') ?? [];
        $calls = $message['tool_calls'] ?? [];

        if ($calls !== []) {
            $function = $calls[0]['function'] ?? [];
            $arguments = json_decode((string) ($function['arguments'] ?? '{}'), true);

            return [
                'type' => 'action',
                'tool' => (string) ($function['name'] ?? ''),
                'arguments' => is_array($arguments) ? $arguments : [],
            ];
        }

        $answer = trim((string) ($message['content'] ?? ''));

        if ($answer === '') {
            throw new RuntimeException('Groq ha risposto senza testo.');
        }

        return ['type' => 'answer', 'text' => $answer];
    }

    /**
     * Le tre operazioni che il modello può richiedere. Il DB viene toccato
     * solo dal controller, dopo le verifiche lato server.
     */
    private function tools(): array
    {
        $title = ['type' => 'string', 'description' => 'Titolo del libro'];
        $authorIds = [
            'type' => 'array',
            'items' => ['type' => 'integer'],
            'description' => 'ID degli autori, presi dall\'elenco Autori disponibili',
        ];
        $genreId = ['type' => 'integer', 'description' => 'ID del genere, preso dall\'elenco Generi disponibili'];
        $year = ['type' => 'integer', 'description' => 'Anno di pubblicazione'];
        $pages = ['type' => 'integer', 'description' => 'Numero di pagine'];
        $isbn = ['type' => 'string', 'description' => 'ISBN di 13 cifre, opzionale'];

        return [
            [
                'type' => 'function',
                'function' => [
                    'name' => 'create_book',
                    'description' => 'Aggiunge un libro al catalogo, assegnandolo all\'utente corrente',
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'title' => $title,
                            'author_ids' => $authorIds,
                            'genre_id' => $genreId,
                            'year' => $year,
                            'pages' => $pages,
                            'isbn' => $isbn,
                        ],
                        'required' => ['title', 'author_ids'],
                        'additionalProperties' => false,
                    ],
                ],
            ],
            [
                'type' => 'function',
                'function' => [
                    'name' => 'update_book',
                    'description' => 'Modifica un libro segnato come "tuo". book_id e\' obbligatorio; gli altri campi sono opzionali',
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'book_id' => ['type' => 'integer', 'description' => 'ID del libro da modificare'],
                            'title' => $title,
                            'author_ids' => $authorIds,
                            'genre_id' => $genreId,
                            'year' => $year,
                            'pages' => $pages,
                            'isbn' => $isbn,
                        ],
                        'required' => ['book_id'],
                        'additionalProperties' => false,
                    ],
                ],
            ],
            [
                'type' => 'function',
                'function' => [
                    'name' => 'delete_book',
                    'description' => 'Elimina un libro segnato come "tuo"',
                    'parameters' => [
                        'type' => 'object',
                        'properties' => [
                            'book_id' => ['type' => 'integer', 'description' => 'ID del libro da eliminare'],
                        ],
                        'required' => ['book_id'],
                        'additionalProperties' => false,
                    ],
                ],
            ],
        ];
    }

    /**
     * Elenco testuale dei libri: include gli ID e l'informazione sul proprietario.
     */
    private function catalog(int $userId): string
    {
        $books = Book::query()
            ->with(['authors', 'genre'])
            ->orderBy('title')
            ->limit(100)
            ->get();

        if ($books->isEmpty()) {
            return 'Il catalogo e\' vuoto.';
        }

        return $books->map(fn (Book $book) => sprintf(
            '- book_id=%d | %s | autori: %s (id autori: %s) | genere: %s (id genere: %s) | anno: %s | pagine: %s | %s',
            $book->id,
            $book->title,
            $book->authors->pluck('full_name')->join(', ') ?: 'sconosciuti',
            $book->authors->pluck('id')->join(',') ?: '-',
            $book->genre?->name ?? 'sconosciuto',
            $book->genre_id ?? '-',
            $book->year ?? '?',
            $book->pages ?? '?',
            (int) $book->user_id === $userId ? 'tuo (modificabile)' : 'di un altro utente (non modificabile)',
        ))->implode("\n");
    }

    private function authors(): string
    {
        return Author::orderBy('last_name')->limit(100)->get()
            ->map(fn (Author $author) => sprintf('- id=%d | %s', $author->id, $author->full_name))
            ->implode("\n");
    }

    private function genres(): string
    {
        return Genre::orderBy('name')->limit(100)->get()
            ->map(fn (Genre $genre) => sprintf('- id=%d | %s', $genre->id, $genre->name))
            ->implode("\n");
    }
}
