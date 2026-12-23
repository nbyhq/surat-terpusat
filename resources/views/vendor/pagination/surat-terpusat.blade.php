@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation"
         class="flex items-center justify-between gap-3">

        {{-- Informasi halaman --}}
        <div class="hidden sm:block">
            <p class="text-xs text-gray-500">
                Menampilkan
                <span class="font-medium text-gray-700">{{ $paginator->firstItem() ?? 0 }}</span>
                sampai
                <span class="font-medium text-gray-700">{{ $paginator->lastItem() ?? 0 }}</span>
                dari
                <span class="font-medium text-gray-700">{{ $paginator->total() }}</span>
                data
            </p>
        </div>

        <div class="flex items-center gap-1">

            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-md
                             text-gray-300 cursor-not-allowed">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                              d="M12.79 5.23a.75.75 0 0 1-.02 1.06L8.56 10l4.21 3.71a.75.75 0 1 1-.99 1.12l-4.8-4.22a.75.75 0 0 1 0-1.12l4.8-4.22a.75.75 0 0 1 1.01-.04Z"
                              clip-rule="evenodd"/>
                    </svg>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                   rel="prev"
                   aria-label="Previous"
                   class="inline-flex h-8 w-8 items-center justify-center rounded-md
                          text-[#3476F2] transition-colors hover:bg-[#EEF4FF] hover:text-[#2864D8]">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                              d="M12.79 5.23a.75.75 0 0 1-.02 1.06L8.56 10l4.21 3.71a.75.75 0 1 1-.99 1.12l-4.8-4.22a.75.75 0 0 1 0-1.12l4.8-4.22a.75.75 0 0 1 1.01-.04Z"
                              clip-rule="evenodd"/>
                    </svg>
                </a>
            @endif

            {{-- Page numbers --}}
            @foreach ($elements as $element)

                {{-- Ellipsis --}}
                @if (is_string($element))
                    <span class="inline-flex h-8 min-w-6 items-center justify-center
                                 text-xs text-[#718096]">
                        {{ $element }}
                    </span>
                @endif

                {{-- Page links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page"
                                  class="inline-flex h-8 min-w-8 items-center justify-center
                                         rounded-md bg-[#3476F2] px-2 text-xs font-semibold text-white">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                               class="inline-flex h-8 min-w-8 items-center justify-center
                                      rounded-md px-2 text-xs font-medium text-gray-600
                                      transition-colors hover:bg-[#EEF4FF] hover:text-[#3476F2]">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                @endif

            @endforeach

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                   rel="next"
                   aria-label="Next"
                   class="inline-flex h-8 w-8 items-center justify-center rounded-md
                          text-[#3476F2] transition-colors hover:bg-[#EEF4FF] hover:text-[#2864D8]">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                              d="M7.21 14.77a.75.75 0 0 1 .02-1.06L11.44 10 7.23 6.29a.75.75 0 1 1 .99-1.12l4.8 4.22a.75.75 0 0 1 0 1.12l-4.8 4.22a.75.75 0 0 1-1.01.04Z"
                              clip-rule="evenodd"/>
                    </svg>
                </a>
            @else
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-md
                             text-gray-300 cursor-not-allowed">
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                              d="M7.21 14.77a.75.75 0 0 1 .02-1.06L11.44 10 7.23 6.29a.75.75 0 1 1 .99-1.12l4.8 4.22a.75.75 0 0 1 0 1.12l-4.8 4.22a.75.75 0 0 1-1.01.04Z"
                              clip-rule="evenodd"/>
                    </svg>
                </span>
            @endif

        </div>
    </nav>
@endif
