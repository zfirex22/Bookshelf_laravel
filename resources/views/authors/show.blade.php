<x-layout :title="$author->full_name">
    <section class="detail-panel author-detail-panel">
        <div class="author-detail-header">
            <div class="author-detail-icon">
                @if ($author->icon_path)
                    <img src="{{ asset('storage/' . $author->icon_path) }}" alt="Icona di {{ $author->full_name }}" class="author-icon-img">
                @else
                    <div class="author-icon-placeholder">{{ $author->first_name[0] }}{{ $author->last_name[0] }}</div>
                @endif
            </div>

            <div class="author-detail-identity">
                <h2>{{ $author->full_name }}</h2>
                @if ($author->nationality)
                    <p class="book-meta">Nazionalità: <span class="book-badge">{{ $author->nationality }}</span></p>
                @endif
                @if ($author->birth_year)
                    <p class="book-meta">Nato nel: {{ $author->birth_year }}</p>
                @endif
            </div>

            <div class="author-description-box">
                <h3>Descrizione</h3>
                <p>{{ $author->description ?: 'Nessuna descrizione disponibile.' }}</p>
            </div>
        </div>
    </section>

    <div class="author-books-header">
        <h3>Libri di {{ $author->full_name }}</h3>

        <form method="GET" action="{{ route('authors.show', $author) }}" class="search-bar search-bar-inline">
            <label>
                Cerca libro
                <input type="search" name="q" value="{{ $q }}" placeholder="Titolo del libro">
            </label>
            <button type="submit">Cerca</button>
        </form>
    </div>

    <div class="book-grid">
        @forelse ($author->books as $book)
            <x-book-card :book="$book" />
        @empty
            <p>Nessun libro.</p>
        @endforelse
    </div>

    @auth
        <div class="page-actions">
            <a class="btn" href="{{ route('authors.edit', $author) }}">Modifica</a>
            <form method="POST" action="{{ route('authors.destroy', $author) }}" class="inline"
                  onsubmit="return confirm('Eliminare questo autore?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger">Elimina</button>
            </form>
        </div>
    @endauth
</x-layout>
