<x-layout title="Catalogo">
    <form method="GET" action="{{ route('books.index') }}" class="search-bar">
        <label>
            Cerca
            <input type="search" name="q" value="{{ $q }}" placeholder="Titolo o cognome autore">
        </label>
        @if (request('genre'))
            <input type="hidden" name="genre" value="{{ request('genre') }}">
        @endif
        @if ($sort)
            <input type="hidden" name="sort" value="{{ $sort }}">
        @endif
        <button type="submit">Cerca</button>
    </form>

    <div class="page-layout">
        <aside class="page-filters">
            <h2>Filtri</h2>
            <form method="GET" action="{{ route('books.index') }}" class="filters-form">
                @if ($q)
                    <input type="hidden" name="q" value="{{ $q }}">
                @endif

                <label>
                    Genere
                    <select name="genre">
                        <option value="">Tutti</option>
                        @foreach ($genres as $g)
                            <option value="{{ $g->id }}" @selected((string) request('genre') === (string) $g->id)>{{ $g->name }}</option>
                        @endforeach
                    </select>
                </label>

                <label>
                    Anno di pubblicazione
                    <select name="sort">
                        <option value="">Predefinito</option>
                        <option value="recent" @selected($sort === 'recent')>Più recente</option>
                        <option value="oldest" @selected($sort === 'oldest')>Meno recente</option>
                    </select>
                </label>

                <button type="submit">Applica</button>
                <a class="filter-reset" href="{{ route('books.index') }}">Azzera</a>
            </form>
        </aside>

        <section class="page-content">
            <div class="book-grid">
                @forelse ($books as $book)
                    <x-book-card :book="$book" />
                @empty
                    <p>Nessun libro trovato.</p>
                @endforelse
            </div>

            {{ $books->links('pagination.semplice') }}
        </section>
    </div>
</x-layout>
