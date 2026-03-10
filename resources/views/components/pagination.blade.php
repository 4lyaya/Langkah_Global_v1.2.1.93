@if ($paginator->hasPages())
    <nav aria-label="Pagination" class="px-4 py-3">
        {{-- Mobile: Prev / Info / Next --}}
        <div class="sm:hidden flex items-center justify-between gap-2 text-sm">
            @if ($paginator->onFirstPage())
                <span class="px-3 py-2 rounded-lg border border-gray-300 text-gray-400 bg-gray-50">
                    <i class="fas fa-chevron-left"></i>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                    class="px-3 py-2 rounded-lg border border-gray-300 text-gray-700 bg-white hover:bg-gray-50">
                    <i class="fas fa-chevron-left"></i>
                </a>
            @endif

            <span class="font-medium text-gray-700">
                {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
            </span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                    class="px-3 py-2 rounded-lg border border-gray-300 text-gray-700 bg-white hover:bg-gray-50">
                    <i class="fas fa-chevron-right"></i>
                </a>
            @else
                <span class="px-3 py-2 rounded-lg border border-gray-300 text-gray-400 bg-gray-50">
                    <i class="fas fa-chevron-right"></i>
                </span>
            @endif
        </div>

        {{-- Desktop: full links --}}
        <div class="hidden sm:flex sm:flex-wrap sm:items-center sm:justify-between gap-2">
            {{-- <p class="text-sm text-gray-700">
                Showing <span class="font-semibold">{{ $paginator->firstItem() }}</span>
                to <span class="font-semibold">{{ $paginator->lastItem() }}</span>
                of <span class="font-semibold">{{ $paginator->total() }}</span> results
            </p> --}}

            <span class="inline-flex rounded-lg shadow-sm">
                {{-- Previous --}}
                @if ($paginator->onFirstPage())
                    <span class="px-3 py-2 rounded-l-lg border border-gray-300 text-gray-400 bg-gray-50">
                        <i class="fas fa-chevron-left"></i>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}"
                        class="px-3 py-2 rounded-l-lg border border-gray-300 text-gray-700 bg-white hover:bg-gray-50">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                @endif

                {{-- Page numbers --}}
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="px-3 py-2 border border-gray-300 text-gray-500 bg-white">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span
                                    class="px-3 py-2 border border-primary-600 bg-primary-600 text-white">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}"
                                    class="px-3 py-2 border border-gray-300 text-gray-700 bg-white hover:bg-gray-50">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next --}}
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}"
                        class="px-3 py-2 rounded-r-lg border border-gray-300 text-gray-700 bg-white hover:bg-gray-50">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                @else
                    <span class="px-3 py-2 rounded-r-lg border border-gray-300 text-gray-400 bg-gray-50">
                        <i class="fas fa-chevron-right"></i>
                    </span>
                @endif
            </span>
        </div>
    </nav>
@endif
