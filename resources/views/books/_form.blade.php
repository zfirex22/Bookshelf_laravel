{{-- Campi comuni a create ed edit, inclusi con @include('books._form') --}}

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li class="error">{{$error}}</li>
        @endforeach
    @endif
    </ul>

<p class="form-hint">I campi contrassegnati con * sono obbligatori.</p>

<label>Titolo <span class="required" title="Obbligatorio">*</span>
    <input type="text" name="title" value="{{ old('title', $book->title) }}">
    @error('title') <span class="error">{{ $message }}</span> @enderror
</label>

<label>Autori <span class="required" title="Obbligatorio">*</span>
    <span class="form-hint">Ctrl/Cmd per selezionare più autori.</span>
    @php
        $selected = old('author_ids', $book->exists ? $book->authors->pluck('id')->all() : []);
    @endphp
    <select name="author_ids[]" multiple size="6">
        @foreach ($authors as $author)
            <option value="{{ $author->id }}" @selected(in_array($author->id, $selected))>
                {{ $author->last_name }}, {{ $author->first_name }}
            </option>
        @endforeach
    </select>
    @error('author_ids') <span class="error">{{ $message }}</span> @enderror
</label>

<label>Genere
    <select name="genre_id">
        <option value="">-- nessuno --</option>
        @foreach ($genres as $genre)
            <option value="{{ $genre->id }}" @selected(old('genre_id', $book->genre_id) == $genre->id)>
                {{ $genre->name }}
            </option>
        @endforeach
    </select>
    @error('genre_id') <span class="error">{{ $message }}</span> @enderror
</label>

{{-- Anno, pagine e ISBN: esercizio 11.1 --}}

<label>Anno
    <input type="number" name="year" value="{{ old('year', $book->year) }}" min="1450">
    @error('year') <span class="error">{{ $message }}</span> @enderror
</label>

<label>Pagine
    <input type="number" name="pages" value="{{ old('pages', $book->pages) }}">
    @error('pages') <span class="error">{{ $message }}</span> @enderror
</label>

<label>ISBN (13 caratteri)
    <input type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}">
    @error('isbn') <span class="error">{{ $message }}</span> @enderror
</label>

<label>Copertina
    <input type="file" name="cover" accept="image/jpeg,image/png,image/webp">
    @error('cover') <span class="error">{{ $message }}</span> @enderror
</label>

@if ($book->cover_path)
    <p>
        Copertina attuale:<br>
        <img src="{{ asset('storage/' . $book->cover_path) }}" alt="Copertina di {{ $book->title }}" class="cover">
    </p>
@endif