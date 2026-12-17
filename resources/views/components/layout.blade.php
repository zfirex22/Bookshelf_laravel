@props(['title' => 'Bookshelf'])

<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} - Bookshelf</title>
    <style>
        :root {
            --nav: #0B2E63; --bg: #FAFAF7; --title: #0B2E63; --title-line: #E5AD32;
            --card: #FFFFFF; --btn: #245EA6; --accent: #E5AD32;
            --badge-bg: #FFF3D6; --badge-text: #946200; --text-muted: #52647B; --border: #DCE5F0;
            --gold: #E5AD32;
        }
        * { box-sizing: border-box; }
        body { font-family: system-ui, sans-serif; margin: 0; color: #222; background: var(--bg); }
        header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;
                 gap: 1.1rem; padding: 1.1rem 1.6rem; background: var(--nav); color: #fff; font-size: 1.15rem;
                 position: sticky; top: 0; z-index: 900; }
        header a, header span { color: #fff; text-decoration: none; margin-right: 1.1rem; }
        header a:hover, nav.nav-right button:hover { text-decoration: underline; }
        nav.nav-left { display: flex; align-items: center; flex-wrap: wrap; }
        nav.nav-right { display: flex; align-items: center; gap: .8rem; margin-left: auto; }
        nav.nav-right a { margin-right: 0; }
        nav.nav-right button { background: var(--accent); color: var(--nav); font-weight: 700; border-radius: 999px; }
        nav.nav-right button:hover { background: #F0C46B; }
        main { max-width: 1280px; margin: 1.5rem auto; padding: 0 1.5rem; }
        .page-main { min-width: 0; }
        h1, h2, h3 { color: var(--title); }
        h1 { border-bottom: 3px solid var(--title-line); padding-bottom: .35rem; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { padding: .5rem; border-bottom: 1px solid var(--border); text-align: left; vertical-align: top;
                 color: var(--text-muted); }
        .book-detail-info a, .inline-link { color: var(--btn); }
        form.stack { display: grid; gap: .8rem; max-width: 520px; }
        form.inline { display: inline; }
        label { display: grid; gap: .25rem; font-weight: 600; }
        input, select, textarea, button { font: inherit; padding: .45rem .6rem; }
        button, .btn { cursor: pointer; background: var(--btn); color: #fff; border: 0; border-radius: 4px;
                       padding: .45rem .9rem; text-decoration: none; display: inline-block; }
        .btn-danger { background: #b00020; }
        .error { color: #b00020; font-weight: 400; margin: 0; }
        .required { color: #b00020; }
        .form-hint { margin: 0; font-size: .9rem; color: var(--text-muted); }
        .flash { padding: .6rem .8rem; border-radius: 4px; background: #e3f2e6; }
        .cover { width: 120px; }
        .mini { width: 40px; height: 56px; object-fit: cover; }
        .book-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 1rem; margin-top: 1rem; }
        .book-card { background: var(--card); border: 1px solid var(--border); border-radius: 10px; overflow: hidden;
                     display: flex; flex-direction: column; box-shadow: 0 4px 12px rgba(0,0,0,.08), 0 1px 3px rgba(46,78,133,.04); }
        .book-card > a, .author-card > a { text-decoration: none; color: inherit; display: block; }
        .book-card-cover { width: 100%; height: 240px; object-fit: cover; background: #DCE7F5; display: block; }
        .book-card-cover.placeholder { display: flex; align-items: center; justify-content: center; color: var(--text-muted);
                                       font-size: .95rem; }
        .author-card { background: var(--card); border: 1px solid var(--border); border-radius: 10px; overflow: hidden;
                       display: flex; flex-direction: column; box-shadow: 0 2px 6px rgba(0,0,0,.05); }
        .author-icon-img { width: 100%; height: 180px; object-fit: cover; display: block; background: #DCE7F5; }
        .author-icon-placeholder { width: 100%; height: 180px; display: flex; align-items: center; justify-content: center;
                                   background: var(--nav); color: var(--gold); font-size: 2.5rem; font-weight: 800; }
        .author-card-body { padding: .8rem; display: flex; flex-direction: column; gap: .35rem; }
        .author-card-name { font-size: 1rem; color: var(--title); text-decoration: none; font-weight: 700; }
        .author-card-name:hover { text-decoration: underline; }
        .detail-panel { background: var(--card); border: 1px solid var(--border); border-radius: 10px;
                        padding: 1.2rem; box-shadow: 0 2px 8px rgba(0,0,0,.05); margin-bottom: 1.5rem; }
        .author-detail-header { display: flex; align-items: center; gap: 1.2rem; flex-wrap: wrap; }
        .author-detail-icon { flex: 0 0 100px; width: 100px; height: 100px; border-radius: 50%; overflow: hidden; }
        .author-detail-icon .author-icon-img, .author-detail-icon .author-icon-placeholder { width: 100%; height: 100%; }
        .author-detail-icon .author-icon-placeholder { font-size: 2rem; }
        .author-detail-identity { flex: 1 1 180px; min-width: 0; }
        .author-detail-identity h2 { margin: 0 0 .4rem; }
        .author-description-box { flex: 1 1 300px; min-width: 0; background: #f8fafd; border: 1px solid var(--border);
                                  border-radius: 8px; padding: .8rem 1rem; }
        .author-description-box h3 { margin: 0 0 .35rem; font-size: .95rem; }
        .author-description-box p { margin: 0; color: var(--text-muted); line-height: 1.5; white-space: pre-line; }
        .page-actions { display: flex; justify-content: flex-end; align-items: center; gap: .6rem;
                        margin-top: 1.5rem; flex-wrap: wrap; }
        .book-detail { display: flex; gap: 1.5rem; align-items: flex-start; flex-wrap: wrap; }
        .book-detail-cover { flex: 0 0 220px; }
        .book-detail-cover-img { width: 220px; max-height: 330px; object-fit: cover; border-radius: 8px; }
        .book-detail-cover-placeholder { width: 220px; height: 300px; display: flex; align-items: center; justify-content: center;
                                         background: #DCE7F5; color: var(--text-muted); border-radius: 8px; }
        .book-detail-info { flex: 1; min-width: 260px; }
        .book-detail-info a.btn, .book-detail-info a.btn:visited { color: #fff; }
        .book-card-body { padding: .8rem; display: flex; flex-direction: column; gap: .35rem; }
        .book-card-title { font-size: 1rem; margin: 0; color: var(--title); text-decoration: none; font-weight: 700; }
        .book-card-title:hover { text-decoration: underline; }
        .book-card-authors { margin: 0; color: var(--text-muted); font-size: .92rem; }
        .book-badge { display: inline-block; align-self: flex-start; background: var(--badge-bg); color: var(--badge-text);
                      border-radius: 999px; padding: .15rem .6rem; font-size: .78rem; font-weight: 600; }
        .book-meta { margin: 0; color: var(--text-muted); font-size: .8rem; }
        nav[role=navigation] { flex: 1; display: flex; align-items: center; flex-wrap: wrap; gap: .2rem; }
        .paginazione { display: flex; gap: .5rem; align-items: center; margin-top: 1rem; flex-wrap: wrap; }
        .page-btn { min-width: 44px; height: 44px; padding: 0 .8rem; display: inline-flex; align-items: center; justify-content: center;
                    border: 1px solid var(--border); border-radius: 7px; background: var(--card); color: var(--btn); text-decoration: none;
                    font-weight: 700; font-size: 1.05rem; }
        .page-btn:hover { background: #eef4fb; }
        .page-btn.active { background: var(--gold); color: var(--nav); border-color: var(--gold); }
        .page-btn.disabled { color: #999; background: #f3f5f8; }

        .page-layout { display: flex; gap: 1.5rem; align-items: flex-start; }
        .page-filters { flex: 0 0 240px; background: var(--card); border: 1px solid var(--border); border-radius: 10px; padding: 1rem; }
        .page-filters h2 { margin: 0 0 .8rem; font-size: 1rem; }
        .filters-form { display: grid; gap: .8rem; }
        .filters-form input, .filters-form select { width: 100%; }
        .filter-reset { color: var(--btn); font-size: .9rem; }
        .page-content { flex: 1; min-width: 0; }

        .search-bar { display: flex; align-items: flex-end; flex-wrap: wrap; gap: .6rem; margin-bottom: 1.2rem;
                      background: transparent; border: 0; padding: .4rem 0; }
        .search-bar label { flex: 1 1 260px; max-width: 420px; }
        .search-bar button { align-self: flex-end; }
        .author-books-header { display: flex; justify-content: space-between; align-items: flex-end;
                               gap: 1rem; flex-wrap: wrap; margin-bottom: 1rem; }
        .author-books-header h3 { margin: 0; }
        .search-bar-inline { flex: 0 1 620px; margin-bottom: 0; }
        .search-bar-inline label { max-width: 340px; }

        .author-list { background: var(--card); border: 1px solid var(--border); border-radius: 10px; overflow: hidden; }
        .author-row { display: flex; align-items: center; gap: 1rem; padding: .9rem 1rem; border-bottom: 1px solid #e6e9ef; }
        .author-row:last-child { border-bottom: 0; }
        .author-row-icon { flex: 0 0 56px; width: 56px; height: 56px; border-radius: 50%; overflow: hidden; display: block; }
        .author-row-icon img, .author-row-placeholder { width: 56px; height: 56px; display: block; }
        .author-row-icon img { object-fit: cover; }
        .author-row-placeholder { display: flex; align-items: center; justify-content: center; background: var(--nav); color: var(--gold);
                                 font-weight: 800; font-size: 1.1rem; }
        .author-row-body { flex: 1; min-width: 0; }
        .author-row-name { color: var(--title); font-weight: 700; text-decoration: none; font-size: 1rem; }
        .author-row-name:hover { text-decoration: underline; }
        .author-row-meta { display: flex; gap: .6rem; align-items: center; flex-wrap: wrap; margin-top: .25rem; }
        .author-row-actions { margin-left: auto; }

        @media (max-width: 800px) {
            .page-layout { flex-direction: column; }
            .page-filters { width: 100%; flex: none; }
            .book-detail { flex-direction: column; }
            .author-detail-header { flex-direction: column; align-items: stretch; }
            .author-detail-icon { flex: 0 0 auto; }
            .author-description-box { width: 100%; }
            .author-books-header { flex-direction: column; align-items: stretch; }
            .search-bar-inline { flex: 1 1 auto; }
        }
        .ai-icon { font-family: 'Segoe UI Symbol', 'Apple Symbols', 'Noto Sans Symbols 2', serif;
                   font-weight: 900; font-size: 1.15em; color: var(--gold); }

        /* Chat assistente */
        .chat-launcher { position: fixed; right: 1.2rem; bottom: 1.2rem; display: flex; align-items: center;
                         gap: .6rem; z-index: 1000; }
        .chat-label { background: var(--gold); color: var(--nav); padding: .5rem .85rem; border-radius: 999px;
                      font-size: .9rem; font-weight: 700; box-shadow: 0 6px 18px rgba(0,0,0,.2); }
        .chat-fab { width: 58px; height: 58px;
                    border-radius: 50%; border: 0; background: var(--nav); color: #fff; font-size: 1.6rem;
                    box-shadow: 0 6px 18px rgba(0,0,0,.25); cursor: pointer; }
        .chat-fab:hover { background: var(--btn); }
        .chat-panel { position: fixed; right: 1.2rem; bottom: 5.2rem; width: min(360px, calc(100vw - 2rem));
                      height: 480px; max-height: calc(100vh - 7rem); background: #fff; border: 1px solid #d7dbe2;
                      border-radius: 12px; box-shadow: 0 10px 28px rgba(0,0,0,.2); display: none;
                      flex-direction: column; overflow: hidden; z-index: 1000; }
        .chat-panel.open { display: flex; }
        .chat-header { background: var(--nav); color: #fff; padding: .75rem 1rem; font-weight: 700;
                       display: flex; justify-content: space-between; align-items: center; }
        .chat-header small { font-weight: 400; color: #d7e6ff; display: block; }
        .chat-close { background: transparent; border: 0; color: #fff; font-size: 1.2rem; cursor: pointer; padding: 0; }
        .chat-messages { flex: 1; padding: .9rem; overflow-y: auto; background: #f3f5f8; display: flex;
                         flex-direction: column; gap: .6rem; }
        .chat-bubble { max-width: 85%; padding: .6rem .75rem; border-radius: 12px; line-height: 1.35;
                       white-space: pre-line; font-size: .95rem; }
        .chat-bubble.user { align-self: flex-end; background: var(--btn); color: #fff; border-bottom-right-radius: 4px; }
        .chat-bubble.assistant { align-self: flex-start; background: #fff; color: #222; border: 1px solid var(--border);
                                 border-bottom-left-radius: 4px; }
        .chat-bubble.error { align-self: flex-start; background: #fdecea; color: #8a1c1c; border: 1px solid #f2caca; }
        .chat-bubble.confirm { border-color: #f0c36a; background: #fffaf0; }
        .chat-actions { display: flex; gap: .5rem; margin-top: .6rem; }
        .chat-actions button { padding: .35rem .7rem; font-size: .9rem; }
        .chat-actions .btn-secondary { background: #6b7280; }
        .chat-form { display: flex; gap: .5rem; padding: .75rem; border-top: 1px solid var(--border); background: #fff; }
        .chat-form input { flex: 1; min-width: 0; border: 1px solid var(--border); border-radius: 6px; }
        .chat-form button { border-radius: 6px; }
        .chat-hint { font-size: .78rem; color: var(--text-muted); padding: 0 .75rem .6rem; background: var(--card); }
    </style>
</head>
<body>
<header>
    <nav class="nav-left">
        <a href="{{ route('books.index') }}">Catalogo</a>
        <a href="{{ route('authors.index') }}">Autori</a>

        {{-- @auth / @guest: il contenuto compare solo se l'utente e' (o non e') loggato --}}
        @auth
            <a href="{{ route('books.create') }}">Nuovo libro</a>
            <a href="{{ route('authors.create') }}">Nuovo autore</a>
            <a href="{{ route('books.mine') }}">I miei libri</a>
            <span>{{ auth()->user()->name }}</span>
        @endauth
    </nav>

    <nav class="nav-right">
        @auth
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit">Esci</button>
            </form>
        @endauth
        @guest
            <a href="{{ route('login') }}">Accedi</a>
            <a href="{{ route('register') }}">Registrati</a>
        @endguest
    </nav>
</header>

<main>
    <div class="page-main">
        @if (session('success'))
            <p class="flash">{{ session('success') }}</p>
        @endif

        <h1>{{ $title }}</h1>
        {{ $slot }}
    </div>
</main>

@auth
    <div class="chat-launcher">
        <span class="chat-label">Assistente AI</span>
        <button type="button" class="chat-fab" id="chat-fab" aria-label="Apri assistente" aria-expanded="false">✦</button>
    </div>

    <section class="chat-panel" id="chat-panel" aria-label="Chat assistente" aria-hidden="true">
        <div class="chat-header">
            <div>
                Assistente AI
                <small>Chiedi sul catalogo o gestisci i tuoi libri</small>
            </div>
            <button type="button" class="chat-close" id="chat-close" aria-label="Chiudi">×</button>
        </div>

        <div class="chat-messages" id="chat-messages">
            <div class="chat-bubble assistant">Ciao! Posso consigliarti libri o aiutarti ad aggiungere, modificare ed eliminare i libri che hai inserito tu.</div>
        </div>

        <form class="chat-form" id="chat-form">
            <input type="text" id="chat-input" maxlength="500" placeholder="Scrivi un messaggio..." autocomplete="off">
            <button type="submit">Invia</button>
        </form>
        <div class="chat-hint">Per eliminare un libro chiedimelo: ti chiederò conferma.</div>
    </section>

    <script>
        (() => {
            const fab = document.getElementById('chat-fab');
            const panel = document.getElementById('chat-panel');
            const closeBtn = document.getElementById('chat-close');
            const form = document.getElementById('chat-form');
            const input = document.getElementById('chat-input');
            const messages = document.getElementById('chat-messages');
            const askUrl = @json(route('assistant.ask'));
            const confirmUrl = @json(route('assistant.confirm'));
            const csrf = document.querySelector('meta[name="csrf-token"]').content;
            let pendingConfirm = false;

            function toggleChat(open) {
                const isOpen = typeof open === 'boolean' ? open : !panel.classList.contains('open');
                panel.classList.toggle('open', isOpen);
                panel.setAttribute('aria-hidden', String(!isOpen));
                fab.setAttribute('aria-expanded', String(isOpen));
                if (isOpen) input.focus();
            }

            function appendMessage(role, text) {
                const div = document.createElement('div');
                div.className = 'chat-bubble ' + role;
                div.textContent = text;
                messages.appendChild(div);
                messages.scrollTop = messages.scrollHeight;
                return div;
            }

            function appendConfirmMessage(text) {
                const div = document.createElement('div');
                div.className = 'chat-bubble assistant confirm';
                div.textContent = text;

                const actions = document.createElement('div');
                actions.className = 'chat-actions';

                const yes = document.createElement('button');
                yes.type = 'button';
                yes.textContent = 'Conferma elimina';

                const no = document.createElement('button');
                no.type = 'button';
                no.textContent = 'Annulla';
                no.className = 'btn-secondary';

                actions.append(yes, no);
                div.appendChild(actions);
                messages.appendChild(div);
                messages.scrollTop = messages.scrollHeight;

                yes.addEventListener('click', () => sendConfirm(true, div, yes, no));
                no.addEventListener('click', () => sendConfirm(false, div, yes, no));
            }

            async function sendConfirm(confirmed, box, yes, no) {
                yes.disabled = true;
                no.disabled = true;
                try {
                    const res = await fetch(confirmUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: JSON.stringify({ confirm: confirmed }),
                    });
                    const data = await res.json();
                    box.remove();
                    appendMessage(data.type === 'error' ? 'error' : 'assistant', data.text || 'Operazione completata.');
                } catch (e) {
                    box.remove();
                    appendMessage('error', 'Errore di rete. Riprova.');
                } finally {
                    pendingConfirm = false;
                    input.disabled = false;
                    input.focus();
                }
            }

            fab.addEventListener('click', () => toggleChat());
            closeBtn.addEventListener('click', () => toggleChat(false));

            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                const question = input.value.trim();
                if (!question || pendingConfirm) return;

                appendMessage('user', question);
                input.value = '';
                input.disabled = true;

                try {
                    const res = await fetch(askUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: JSON.stringify({ question }),
                    });

                    const data = await res.json().catch(() => ({ type: 'error', text: 'Risposta non valida dal server.' }));

                    if (!res.ok && data.type !== 'error') {
                        const msg = data.message || (data.errors && Object.values(data.errors).flat()[0]) || 'Errore durante la richiesta.';
                        appendMessage('error', msg);
                        return;
                    }

                    if (data.type === 'confirm') {
                        pendingConfirm = true;
                        appendConfirmMessage(data.text || 'Confermi l\'operazione?');
                        return;
                    }

                    appendMessage(data.type === 'error' ? 'error' : 'assistant', data.text || 'Nessuna risposta.');
                } catch (e) {
                    appendMessage('error', 'Errore di rete. Riprova.');
                } finally {
                    if (!pendingConfirm) {
                        input.disabled = false;
                        input.focus();
                    }
                }
            });
        })();
    </script>
@endauth
</body>
</html>
