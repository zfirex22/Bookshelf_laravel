<x-layout :title="'Modifica: ' . $author->full_name">
    <form method="POST" action="{{ route('authors.update', $author) }}" class="stack" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <p class="form-hint">I campi contrassegnati con * sono obbligatori.</p>

        <label>
            Nome <span class="required" title="Obbligatorio">*</span>
            <input type="text" name="first_name" value="{{ old('first_name', $author->first_name) }}" required>
        </label>
        @error('first_name')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>
            Cognome <span class="required" title="Obbligatorio">*</span>
            <input type="text" name="last_name" value="{{ old('last_name', $author->last_name) }}" required>
        </label>
        @error('last_name')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>
            Descrizione (max 300 caratteri)
            <textarea name="description" rows="4" maxlength="300">{{ old('description', $author->description) }}</textarea>
        </label>
        @error('description')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>
            Nazionalità
            <input type="text" name="nationality" value="{{ old('nationality', $author->nationality) }}">
        </label>
        @error('nationality')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>
            Anno di nascita
            <input type="number" name="birth_year" value="{{ old('birth_year', $author->birth_year) }}" min="0" max="{{ date('Y') }}">
        </label>
        @error('birth_year')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>
            Icona
            <input type="file" name="icon" accept="image/jpeg,image/png,image/webp">
        </label>
        @error('icon')
            <p class="error">{{ $message }}</p>
        @enderror

        @if ($author->icon_path)
            <p>
                Icona attuale:<br>
                <img src="{{ asset('storage/' . $author->icon_path) }}" alt="Icona di {{ $author->full_name }}" class="cover">
            </p>
        @endif

        <button type="submit">Aggiorna autore</button>
    </form>
</x-layout>
