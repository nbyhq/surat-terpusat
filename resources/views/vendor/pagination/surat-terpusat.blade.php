@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination"
         class="flex items-center justify-between gap-4">

        <span class="text-xs text-slate-400 whitespace-nowrap">
            {{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }}
            <span class="text-slate-300">dari</span>
            {{ number_format($paginator->total()) }} data
        </span>

        <div class="flex items-center gap-1">

            {{-- Sebelumnya --}}
            @if ($paginator->onFirstPage())
                <span class="flex h-8 w-8 items-center justify-center text-slate-300">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.6">
                        <path d="m15 18-6-6 6-6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                   aria-label="Halaman sebelumnya"
                   class="flex h-8 w-8 items-center justify-center text-slate-500 hover:text-slate-900 transition">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.6">
                        <path d="m15 18-6-6 6-6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            @endif

            @php
                $start = max(1, $paginator->currentPage() - 1);
                $end = min($paginator->lastPage(), $paginator->currentPage() + 1);
            @endphp

            @if ($start > 1)
                <a href="{{ $paginator->url(1) }}"
                   class="flex h-8 min-w-8 items-center justify-center px-2 text-xs text-slate-500 hover:text-slate-900">
                    1
                </a>
                @if ($start > 2)
                    <span class="px-1 text-xs text-slate-300">…</span>
                @endif
            @endif

            @for ($page = $start; $page <= $end; $page++)
                @if ($page == $paginator->currentPage())
                    <span aria-current="page"
                          class="flex h-8 min-w-8 items-center justify-center px-2 text-xs font-semibold text-slate-900 border-b-2 border-slate-800">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $paginator->url($page) }}"
                       class="flex h-8 min-w-8 items-center justify-center px-2 text-xs text-slate-500 hover:text-slate-900 transition">
                        {{ $page }}
                    </a>
                @endif
            @endfor

            @if ($end < $paginator->lastPage())
                @if ($end < $paginator->lastPage() - 1)
                    <span class="px-1 text-xs text-slate-300">…</span>
                @endif
                <a href="{{ $paginator->url($paginator->lastPage()) }}"
                   class="flex h-8 min-w-8 items-center justify-center px-2 text-xs text-slate-500 hover:text-slate-900">
                    {{ $paginator->lastPage() }}
                </a>
            @endif

            {{-- Selanjutnya --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                   aria-label="Halaman selanjutnya"
                   class="flex h-8 w-8 items-center justify-center text-slate-500 hover:text-slate-900 transition">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.6">
                        <path d="m9 18 6-6-6-6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </a>
            @else
                <span class="flex h-8 w-8 items-center justify-center text-slate-300">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.6">
                        <path d="m9 18 6-6-6-6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            @endif
        </div>
    </nav>
@endif
