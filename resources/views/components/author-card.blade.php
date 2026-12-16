@props(['author'])

<article class="author-card">
    <a href="{{ route('authors.show', $author) }}">
        @if ($author->icon_path)
            <img src="{{ asset('storage/' . $author->icon_path) }}" alt="Icona di {{ $author->full_name }}" class="author-icon-img">
        @else
            <div class="author-icon-placeholder">{{ $author->first_name[0] }}{{ $author->last_name[0] }}</div>
        @endif
    </a>

    <div class="author-card-body">
        <a href="{{ route('authors.show', $author) }}" class="author-card-name">{{ $author->full_name }}</a>

        @if ($author->nationality)
            <span class="book-badge">{{ $author->nationality }}</span>
        @endif

        <p class="book-meta">Libri: {{ $author->books_count ?? $author->books()->count() }}</p>
        @if ($author->birth_year)
            <p class="book-meta">Nato nel: {{ $author->birth_year }}</p>
        @endif
    </div>
</article>
