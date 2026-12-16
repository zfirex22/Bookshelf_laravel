<x-layout title="Assistente AI">
    <p>Chiedi qualcosa alla libreria, oppure chiedi all'assistente di aggiungere, modificare o eliminare un libro.</p>

    <form method="POST" action="{{ route('assistant.ask') }}" class="stack">
        @csrf
        <label for="question">La tua domanda</label>
        <textarea id="question" name="question" rows="3" maxlength="500"
                  placeholder="Es. Aggiungi un libro intitolato Prova di Italo Calvino">{{ old('question', $question) }}</textarea>
        @error('question')
            <p class="error">{{ $message }}</p>
        @enderror
        <button type="submit">Chiedi all'assistente</button>
    </form>

    <p>
        <small>
            Esempi: "Consigliami un libro breve" ·
            "Aggiungi un libro intitolato Prova di Italo Calvino" ·
            "Cambia le pagine del libro Prova" ·
            "Elimina il libro Prova"<br>
            Puoi modificare o eliminare solo i libri che hai aggiunto tu.
        </small>
    </p>

    @if ($answer)
        <h2>{{ $action ? 'Operazione eseguita' : 'Risposta' }}</h2>
        <div class="flash" style="white-space: pre-line">{{ $answer }}</div>

        @if (!empty($confirmPending))
            <div style="display:flex; gap:.5rem; margin-top:.8rem;">
                <form method="POST" action="{{ route('assistant.confirm') }}" class="inline">
                    @csrf
                    <input type="hidden" name="confirm" value="1">
                    <button type="submit">Conferma elimina</button>
                </form>
                <form method="POST" action="{{ route('assistant.confirm') }}" class="inline">
                    @csrf
                    <input type="hidden" name="confirm" value="0">
                    <button type="submit" class="btn-secondary" style="background:#6b7280;">Annulla</button>
                </form>
            </div>
        @endif
    @endif

    @if ($error)
        <p class="error">{{ $error }}</p>
    @endif
</x-layout>
