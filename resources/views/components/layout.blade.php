@props(['title' => 'Bookshelf'])

<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} - Bookshelf</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,700&family=Source+Serif+4:opsz,wght@8..60,500;8..60,600;8..60,700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #102A43;
            --ink-soft: #243B53;
            --paper: #F7F4EE;
            --paper-warm: #F2EDE3;
            --card: #FCFAF6;
            --line: #D8D1C4;
            --line-strong: #B9AE9A;
            --brass: #C89B3C;
            --brass-soft: #F1E3BF;
            --muted: #5F6F7F;
            --danger: #A23A3A;
            --danger-bg: #FBF1F1;
            --radius: 4px;
            --shadow: 0 1px 2px rgba(16, 42, 67, 0.04);
            /* legacy aliases used by existing markup */
            --nav: var(--ink);
            --bg: var(--paper);
            --title: var(--ink);
            --title-line: var(--brass);
            --btn: var(--ink-soft);
            --accent: var(--brass);
            --badge-bg: #F6ECD2;
            --badge-text: #7A5A12;
            --text-muted: var(--muted);
            --border: var(--line);
            --gold: var(--brass);
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'DM Sans', sans-serif;
            margin: 0;
            color: var(--ink);
            background: var(--paper);
            line-height: 1.5;
            font-size: 16px;
        }
        header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;
                 gap: 1rem 1.5rem; padding: 1rem 1.75rem; background: var(--ink); color: #F7F4EE;
                 position: sticky; top: 0; z-index: 900; border-bottom: 2px solid #1F3F5F; }
        header a, header span { color: #F7F4EE; text-decoration: none; margin-right: 1.25rem; font-size: .95rem; }
        header a:hover { color: #F1E3BF; }
        nav.nav-left { display: flex; align-items: center; flex-wrap: wrap; }
        nav.nav-left .brand-link { font-family: 'Source Serif 4', serif; font-size: 1.25rem; font-weight: 600;
                                     letter-spacing: .01em; margin-right: 1.75rem; color: #FCFAF6; display: inline-flex; align-items: center; gap: .55rem; }
        nav.nav-left .brand-link:hover { color: #FCFAF6; }
        .brand-icon { width: 22px; height: 22px; flex: 0 0 auto; display: block; }
        nav.nav-right { display: flex; align-items: center; gap: .9rem; margin-left: auto; }
        nav.nav-right a { margin-right: 0; }
        nav.nav-right button { background: transparent; color: #F7F4EE; font-weight: 500; border: 1px solid rgba(247,244,238,.35);
                               border-radius: var(--radius); padding: .45rem .9rem; }
        nav.nav-right button:hover { border-color: var(--brass); color: #F1E3BF; background: transparent; }
        main { max-width: 1240px; margin: 2rem auto 3rem; padding: 0 1.5rem; }
        .page-main { min-width: 0; }
        h1, h2, h3 { color: var(--ink); font-family: 'Source Serif 4', serif; font-weight: 600; letter-spacing: -.01em; }
        h1 { font-size: clamp(2rem, 4vw, 3rem); line-height: 1.1; margin: 0 0 1.5rem; padding-bottom: .9rem;
             border-bottom: 1px solid var(--line-strong); }
        h2 { line-height: 1.2; }
        p { max-width: 75ch; }
        table { width: 100%; border-collapse: collapse; background: transparent; }
        th, td { padding: .7rem 0; border-bottom: 1px solid var(--line); text-align: left; vertical-align: top; }
        th { color: var(--muted); font-weight: 500; width: 9rem; padding-right: 1rem; }
        td { color: var(--ink); }
        .book-detail-info a, .inline-link { color: var(--ink-soft); text-decoration-thickness: 1px; text-underline-offset: 3px; }
        .book-detail-info a:hover, .inline-link:hover { color: var(--ink); }
        form.stack { display: grid; gap: 1rem; max-width: 560px; }
        form.inline { display: inline; }
        label { display: grid; gap: .35rem; font-weight: 500; font-size: .95rem; color: var(--ink); }
        input, select, textarea { font: inherit; padding: .65rem .75rem; border: 1px solid #C9C2B5; border-radius: var(--radius);
                                  background: #FFFDFC; color: var(--ink); width: 100%; }
        input:focus, select:focus, textarea:focus { outline: 2px solid rgba(200,155,60,.25); border-color: #A88A4A; }
        .checkbox-row { display: inline-flex; align-items: center; gap: .6rem; font-weight: 400; color: var(--ink); }
        .checkbox-row input[type="checkbox"] { width: 1rem; height: 1rem; margin: 0; padding: 0; flex: 0 0 auto; accent-color: #2C4A68; }
        textarea { resize: vertical; min-height: 110px; line-height: 1.5; }
        button, .btn { cursor: pointer; font: inherit; background: var(--ink-soft); color: #FCFAF6; border: 1px solid var(--ink-soft);
                       border-radius: var(--radius); padding: .6rem 1rem; text-decoration: none; display: inline-block; font-weight: 500; }
        button:hover, .btn:hover { background: var(--ink); border-color: var(--ink); }
        .btn-danger { background: transparent; color: var(--danger); border-color: #D8BDBD; }
        .btn-danger:hover { background: var(--danger-bg); color: #8F2F2F; border-color: #D8BDBD; }
        .error { color: #A23A3A; font-weight: 400; margin: 0; font-size: .9rem; }
        .required { color: #A23A3A; }
        .form-hint { margin: 0; font-size: .9rem; color: var(--muted); }
        .flash { padding: .8rem 1rem; border-radius: var(--radius); background: #EEF4EA; border: 1px solid #D5E2CB; color: #2E4A2B; }
        .cover { width: 120px; }
        .mini { width: 40px; height: 56px; object-fit: cover; }
        .book-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 1.25rem; margin-top: 1.25rem; }
        .book-card { background: var(--card); border: 1px solid var(--line); border-radius: var(--radius); overflow: hidden;
                     display: flex; flex-direction: column; box-shadow: var(--shadow); }
        .book-card > a, .author-card > a { text-decoration: none; color: inherit; display: block; }
        .book-card-cover { width: 100%; height: 250px; object-fit: cover; background: #DDD6C9; display: block; border-bottom: 1px solid var(--line); }
        .book-card-cover.placeholder { display: flex; align-items: center; justify-content: center; color: #7A7468;
                                       font-size: .9rem; background: linear-gradient(180deg, #E7E1D6 0%, #DDD5C7 100%); }
        .author-card { background: var(--card); border: 1px solid var(--line); border-radius: var(--radius); overflow: hidden;
                       display: flex; flex-direction: column; box-shadow: var(--shadow); }
        .author-icon-img { width: 100%; height: 180px; object-fit: cover; display: block; background: #DDD6C9; border-bottom: 1px solid var(--line); }
        .author-icon-placeholder { width: 100%; height: 180px; display: flex; align-items: center; justify-content: center;
                                   background: #DCD4C4; color: var(--ink-soft); font-family: 'Source Serif 4', serif; font-size: 2.6rem; font-weight: 600; }
        .author-card-body { padding: 1rem; display: flex; flex-direction: column; gap: .35rem; }
        .author-card-name { font-size: 1.1rem; color: var(--ink); text-decoration: none; font-weight: 600;
                            font-family: 'Source Serif 4', serif; line-height: 1.25; }
        .author-card-name:hover { color: var(--ink-soft); }
        .detail-panel { background: var(--card); border: 1px solid var(--line); border-radius: var(--radius);
                        padding: 1.5rem; box-shadow: var(--shadow); margin-bottom: 1.75rem; }
        .author-detail-header { display: flex; align-items: flex-start; gap: 1.5rem; flex-wrap: wrap; }
        .author-detail-icon { flex: 0 0 96px; width: 96px; height: 96px; border-radius: 50%; overflow: hidden; border: 1px solid var(--line); }
        .author-detail-icon .author-icon-img, .author-detail-icon .author-icon-placeholder { width: 100%; height: 100%; }
        .author-detail-icon .author-icon-placeholder { font-size: 2rem; font-family: 'Source Serif 4', serif; background: #DCD4C4; color: var(--ink-soft); }
        .author-detail-identity { flex: 1 1 220px; min-width: 0; }
        .author-detail-identity h2 { margin: 0 0 .45rem; font-size: clamp(1.8rem, 3vw, 2.5rem); }
        .author-description-box { flex: 1 1 320px; min-width: 0; max-width: 100%; background: var(--paper-warm); border: 1px solid var(--line);
                                  border-radius: var(--radius); padding: 1rem 1.1rem; overflow: hidden; }
        .author-description-box h3 { margin: 0 0 .4rem; font-size: .9rem; font-family: 'DM Sans', sans-serif; font-weight: 700;
                                     color: var(--muted); letter-spacing: .01em; }
        .author-description-box p { margin: 0; color: #3E4C59; line-height: 1.7; white-space: pre-line; max-width: 62ch;
                                    overflow-wrap: anywhere; word-break: break-word; }
        .page-actions { display: flex; justify-content: flex-end; align-items: center; gap: .75rem;
                        margin-top: 1.5rem; flex-wrap: wrap; }
        .page-actions-left { justify-content: flex-start; margin-top: 1.25rem; }
        .back-link { margin: 1rem 0 0; font-size: .92rem; }
        .book-detail { display: flex; gap: 2rem; align-items: flex-start; flex-wrap: wrap; }
        .book-detail-cover { flex: 0 0 240px; }
        .book-detail-cover-img { width: 240px; max-height: 340px; object-fit: cover; border-radius: 2px; border: 1px solid var(--line); display: block; }
        .book-detail-cover-placeholder { width: 240px; height: 320px; display: flex; align-items: center; justify-content: center;
                                         background: linear-gradient(180deg, #E7E1D6 0%, #DDD5C7 100%); color: #7A7468; border-radius: 2px; border: 1px solid var(--line); }
        .book-detail-info { flex: 1; min-width: 280px; }
        .book-detail-info a.btn, .book-detail-info a.btn:visited { color: #FCFAF6; }
        .book-card-body { padding: 1rem 1rem 1.1rem; display: flex; flex-direction: column; gap: .4rem; }
        .book-card-title { font-size: 1.15rem; margin: 0; color: var(--ink); text-decoration: none; font-weight: 600;
                           font-family: 'Source Serif 4', serif; line-height: 1.25; }
        .book-card-title:hover { color: #2C4A68; }
        .book-card-authors { margin: 0; color: var(--muted); font-size: .92rem; line-height: 1.45; }
        .book-badge { display: inline-block; align-self: flex-start; background: var(--brass-soft); color: var(--badge-text);
                      border: 1px solid #E8D8A8; border-radius: 2px; padding: .18rem .55rem; font-size: .76rem; font-weight: 600; }
        .book-meta { margin: 0; color: var(--muted); font-size: .84rem; }
        nav[role=navigation] { flex: 1; display: flex; align-items: center; flex-wrap: wrap; gap: .2rem; }
        .paginazione { display: flex; gap: .5rem; align-items: center; margin-top: 1.5rem; flex-wrap: wrap; }
        .page-btn { min-width: 42px; height: 42px; padding: 0 .75rem; display: inline-flex; align-items: center; justify-content: center;
                    border: 1px solid var(--line); border-radius: var(--radius); background: transparent; color: var(--ink); text-decoration: none;
                    font-weight: 500; font-size: .95rem; }
        .page-btn:hover { background: var(--paper-warm); }
        .page-btn.active { background: var(--ink); color: #FCFAF6; border-color: var(--ink); }
        .page-btn.disabled { color: #9A958C; background: transparent; border-color: #DDD7CC; }

        .page-layout { display: flex; gap: 1.75rem; align-items: flex-start; }
        .page-filters { flex: 0 0 250px; background: var(--card); border: 1px solid var(--line); border-radius: var(--radius); padding: 1.25rem; }
        .page-filters h2 { margin: 0 0 1rem; font-size: 1.2rem; }
        .filters-form { display: grid; gap: 1rem; }
        .filters-form input, .filters-form select { width: 100%; }
        .filter-reset { color: var(--muted); font-size: .9rem; text-underline-offset: 3px; }
        .filter-reset:hover { color: var(--ink); }
        .page-content { flex: 1; min-width: 0; }

        .search-bar { display: flex; align-items: flex-end; flex-wrap: wrap; gap: .75rem; margin-bottom: 1.5rem;
                      background: transparent; border: 0; padding: 0; }
        .search-bar label { flex: 1 1 260px; max-width: 420px; }
        .search-bar button { align-self: flex-end; }
        .author-books-header { display: flex; justify-content: space-between; align-items: flex-end;
                               gap: 1rem; flex-wrap: wrap; margin-bottom: 1rem; padding-bottom: .75rem; border-bottom: 1px solid var(--line); }
        .author-books-header h3 { margin: 0; font-size: 1.6rem; }
        .search-bar-inline { flex: 0 1 520px; margin-bottom: 0; }
        .search-bar-inline label { max-width: 320px; }

        .author-list { background: var(--card); border: 1px solid var(--line); border-radius: var(--radius); overflow: hidden; }
        .author-row { display: flex; align-items: center; gap: 1rem; padding: 1rem 1.1rem; border-bottom: 1px solid var(--line); }
        .author-row:last-child { border-bottom: 0; }
        .author-row-icon { flex: 0 0 52px; width: 52px; height: 52px; border-radius: 50%; overflow: hidden; display: block; border: 1px solid var(--line); }
        .author-row-icon img, .author-row-placeholder { width: 52px; height: 52px; display: block; }
        .author-row-icon img { object-fit: cover; }
        .author-row-placeholder { display: flex; align-items: center; justify-content: center; background: #DCD4C4; color: var(--ink-soft);
                                 font-weight: 600; font-size: 1rem; font-family: 'Source Serif 4', serif; }
        .author-row-body { flex: 1; min-width: 0; }
        .author-row-name { color: var(--ink); font-weight: 600; text-decoration: none; font-size: 1.1rem; font-family: 'Source Serif 4', serif; }
        .author-row-name:hover { color: #2C4A68; }
        .author-row-meta { display: flex; gap: .75rem; align-items: center; flex-wrap: wrap; margin-top: .3rem; }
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
        .ai-icon { font-family: 'Source Serif 4', serif; font-weight: 700; font-size: 1.1em; color: var(--brass); }

        /* Chat assistente */
        .chat-launcher { position: fixed; right: 1.25rem; bottom: 1.25rem; display: flex; align-items: center;
                         gap: .6rem; z-index: 1000; }
        .chat-label { background: var(--card); color: var(--ink); padding: .55rem .85rem; border-radius: 2px;
                      font-size: .85rem; font-weight: 500; border: 1px solid var(--line); box-shadow: var(--shadow); }
        .chat-fab { width: 54px; height: 54px; border-radius: 50%; border: 1px solid #2A4663; background: var(--ink);
                    color: #F1E3BF; font-size: 1.35rem; box-shadow: 0 6px 16px rgba(16,42,67,.18); cursor: pointer; }
        .chat-fab:hover { background: #183A5A; }
        .chat-panel { position: fixed; right: 1.25rem; bottom: 5.2rem; width: min(360px, calc(100vw - 2rem));
                      height: 480px; max-height: calc(100vh - 7rem); background: #FCFAF6; border: 1px solid var(--line);
                      border-radius: 4px; box-shadow: 0 12px 30px rgba(16,42,67,.14); display: none;
                      flex-direction: column; overflow: hidden; z-index: 1000; }
        .chat-panel.open { display: flex; }
        .chat-header { background: var(--ink); color: #F7F4EE; padding: .85rem 1rem; font-weight: 600;
                       display: flex; justify-content: space-between; align-items: center; font-family: 'Source Serif 4', serif; }
        .chat-header small { font-weight: 400; color: #D6DCE3; display: block; font-family: 'DM Sans', sans-serif; font-size: .8rem; margin-top: .15rem; }
        .chat-close { background: transparent; border: 0; color: #F7F4EE; font-size: 1.2rem; cursor: pointer; padding: 0; }
        .chat-messages { flex: 1; padding: .9rem; overflow-y: auto; background: #F2EEE7; display: flex;
                         flex-direction: column; gap: .6rem; }
        .chat-bubble { max-width: 85%; padding: .65rem .8rem; border-radius: 4px; line-height: 1.45;
                       white-space: pre-line; font-size: .92rem; }
        .chat-bubble.user { align-self: flex-end; background: var(--ink-soft); color: #FCFAF6; }
        .chat-bubble.assistant { align-self: flex-start; background: #FCFAF6; color: var(--ink); border: 1px solid var(--line); }
        .chat-bubble.error { align-self: flex-start; background: #FBF1F1; color: #8F2F2F; border: 1px solid #E8CDCD; }
        .chat-bubble.confirm { border-color: #E3D2A6; background: #FBF6EA; }
        .chat-actions { display: flex; gap: .5rem; margin-top: .6rem; }
        .chat-actions button { padding: .35rem .7rem; font-size: .85rem; }
        .chat-actions .btn-secondary { background: transparent; color: var(--muted); border-color: var(--line); }
        .chat-form { display: flex; gap: .5rem; padding: .75rem; border-top: 1px solid var(--line); background: #FCFAF6; }
        .chat-form input { flex: 1; min-width: 0; }
        .chat-form button { border-radius: var(--radius); }
        .chat-hint { font-size: .78rem; color: var(--muted); padding: 0 .75rem .7rem; background: #FCFAF6; }
    </style>
</head>
<body>
<header>
    <nav class="nav-left">
        <a href="{{ route('books.index') }}" class="brand-link" aria-label="Bookshelf home">
            <svg class="brand-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
                <path d="M5 4.5C5 3.67157 5.67157 3 6.5 3H19V17H6.5C5.67157 17 5 16.3284 5 15.5V4.5Z" stroke="#F1E3BF" stroke-width="1.5"/>
                <path d="M5 15.5C5 14.6716 5.67157 14 6.5 14H19V20H6.5C5.67157 20 5 19.3284 5 18.5V15.5Z" stroke="#F1E3BF" stroke-width="1.5"/>
                <path d="M8.5 7H15.5" stroke="#F1E3BF" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
            <span>Bookshelf</span>
        </a>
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
            const askUrl = @json(route('assistant.ask', absolute: false));
            const confirmUrl = @json(route('assistant.confirm', absolute: false));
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
