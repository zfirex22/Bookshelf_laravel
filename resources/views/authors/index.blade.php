<x-layout title="Autori">
    <form method="GET" action="{{ route('authors.index') }}" class="search-bar">
        <label>
            Cerca
            <input type="search" name="q" value="{{ $q }}" placeholder="Nome o cognome">
        </label>
        <button type="submit">Cerca</button>
    </form>

    <div class="author-list">
        @forelse ($authors as $author)
            <article class="author-row">
                <a href="{{ route('authors.show', $author) }}" class="author-row-icon">
                    @if ($author->icon_path)
                        <img src="{{ asset('storage/' . $author->icon_path) }}" alt="Icona di {{ $author->full_name }}">
                    @else
                        <div class="author-row-placeholder">{{ $author->first_name[0] }}{{ $author->last_name[0] }}</div>
                    @endif
                </a>

                <div class="author-row-body">
                    <a href="{{ route('authors.show', $author) }}" class="author-row-name">{{ $author->full_name }}</a>
                    <div class="author-row-meta">
                        @if ($author->nationality)
                            <span class="book-meta">Nazionalità: <span class="book-badge">{{ $author->nationality }}</span></span>
                        @endif
                        @if ($author->birth_year)
                            <span class="book-meta">Nato nel {{ $author->birth_year }}</span>
                        @endif
                        <span class="book-meta">{{ $author->books_count }} libri</span>
                    </div>
                </div>
            </article>
        @empty
            <p>Nessun autore trovato.</p>
        @endforelse
    </div>

    {{ $authors->links('pagination.semplice') }}
</x-layout>
