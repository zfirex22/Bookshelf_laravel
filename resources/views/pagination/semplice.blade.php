{{-- Paginazione in HTML semplice, senza Tailwind ne' Bootstrap.
     Mostra al massimo 5 numeri di pagina con frecce. --}}
@if ($paginator->hasPages())
    <nav class="paginazione" aria-label="Paginazione">
        @if ($paginator->onFirstPage())
            <span class="page-btn disabled" aria-disabled="true">&lsaquo;</span>
        @else
            <a class="page-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Pagina precedente">&lsaquo;</a>
        @endif

        @php
            $last = method_exists($paginator, 'lastPage') ? $paginator->lastPage() : $paginator->currentPage();
            $current = $paginator->currentPage();
            $start = max(1, $current - 2);
            $end = min($last, $start + 4);
            $start = max(1, $end - 4);
        @endphp

        @foreach (range($start, $end) as $page)
            @if ($page == $current)
                <span class="page-btn active" aria-current="page">{{ $page }}</span>
            @else
                <a class="page-btn" href="{{ $paginator->url($page) }}">{{ $page }}</a>
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="page-btn" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Pagina successiva">&rsaquo;</a>
        @else
            <span class="page-btn disabled" aria-disabled="true">&rsaquo;</span>
        @endif
    </nav>
@endif
