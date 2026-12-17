<x-layout :title="$book->title">
    <section class="detail-panel book-detail-panel">
        <div class="book-detail">
            <div class="book-detail-cover">
                @if ($book->cover_path)
                    <img src="{{ asset('storage/' . $book->cover_path) }}" alt="Copertina di {{ $book->title }}" class="book-detail-cover-img">
                @else
                    <div class="book-detail-cover-placeholder">Nessuna copertina</div>
                @endif
            </div>

            <div class="book-detail-info">
                <table>
                    <tr>
                        <th>Autori</th>
                        <td>
                            @foreach ($book->authors as $author)
                                <a href="{{ route('authors.show', $author) }}">{{ $author->full_name }}</a>@if (! $loop->last), @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr><th>Genere</th><td>{{ $book->genre?->name ?? '-' }}</td></tr>
                    <tr><th>Anno</th><td>{{ $book->year ?? '-' }}</td></tr>
                    <tr><th>Pagine</th><td>{{ $book->pages ?? '-' }}</td></tr>
                    <tr><th>ISBN</th><td>{{ $book->isbn ?? '-' }}</td></tr>
                    <tr><th>Inserito da</th><td>{{ $book->user?->name ?? '-' }}</td></tr>
                </table>

                {{-- Pulsanti visibili solo al proprietario. Il controllo vero e' nel controller:
                     nascondere un pulsante non protegge niente. --}}
                @auth
                    @if ((int) $book->user_id === (int) auth()->id())
                        <div class="page-actions page-actions-left">
                            <a class="btn" href="{{ route('books.edit', $book) }}">Modifica</a>

                            {{-- Eliminare con un form, non con un link: una GET non deve modificare dati --}}
                            <form method="POST" action="{{ route('books.destroy', $book) }}" class="inline"
                                  onsubmit="return confirm('Eliminare il libro?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger">Elimina</button>
                            </form>
                        </div>
                    @endif
                @endauth

                <p class="back-link"><a href="{{ route('books.index') }}">Torna all'elenco</a></p>
            </div>
        </div>
    </section>
</x-layout>
