<x-layout :title="$author->full_name">
    <div class="author-detail-header">
        <div class="author-detail-icon">
            @if ($author->icon_path)
                <img src="{{ asset('storage/' . $author->icon_path) }}" alt="Icona di {{ $author->full_name }}" class="author-icon-img">
            @else
                <div class="author-icon-placeholder">{{ $author->first_name[0] }}{{ $author->last_name[0] }}</div>
            @endif
        </div>

        <div>
            <h2 style="margin:0">{{ $author->full_name }}</h2>
            @if ($author->nationality)
                <span class="book-badge">{{ $author->nationality }}</span>
            @endif
            @if ($author->birth_year)
                <p class="book-meta">Nato nel: {{ $author->birth_year }}</p>
            @endif

            @auth
                <p style="margin-top:.6rem">
                    <a class="btn" href="{{ route('authors.edit', $author) }}">Modifica</a>
                    <form method="POST" action="{{ route('authors.destroy', $author) }}" class="inline"
                          onsubmit="return confirm('Eliminare questo autore?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">Elimina</button>
                    </form>
                </p>
            @endauth
        </div>
    </div>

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
</x-layout>
