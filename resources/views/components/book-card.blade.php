@props(['book'])

<article class="book-card">
    <a href="{{ route('books.show', $book) }}">
        @if ($book->cover_path)
            <img src="{{ asset('storage/' . $book->cover_path) }}" alt="Copertina di {{ $book->title }}" class="book-card-cover">
        @else
            <div class="book-card-cover placeholder">Nessuna copertina</div>
        @endif
    </a>

    <div class="book-card-body">
        @if ($book->genre)
            <span class="book-badge">{{ $book->genre->name }}</span>
        @endif

        <a href="{{ route('books.show', $book) }}" class="book-card-title">{{ $book->title }}</a>

        <p class="book-card-authors">
            {{ $book->authors->pluck('full_name')->join(', ') ?: 'Autore sconosciuto' }}
        </p>

        <p class="book-meta">Anno di pubblicazione: {{ $book->year ?? 'n/d' }}</p>
        <p class="book-meta">Pagine: {{ $book->pages ?? 'n/d' }}</p>
    </div>
</article>
