<x-layout title="Nuovo autore">
    <form method="POST" action="{{ route('authors.store') }}" class="stack" enctype="multipart/form-data">
        @csrf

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

        <button type="submit">Salva autore</button>
    </form>
</x-layout>
