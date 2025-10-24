@if ($paginator->hasPages())
    <nav class="flex justify-center mt-10">
        <ul class="inline-flex items-center gap-1 text-sm">

            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="px-3 py-2 text-gray-400 bg-white border rounded cursor-not-allowed">&laquo;</li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}"
                       class="px-3 py-2 text-gray-700 border rounded hover:bg-[#fe5000] hover:text-white transition">
                        &laquo;
                    </a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="px-3 py-2 text-gray-400">{{ $element }}</li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="px-3 py-2 bg-[#fe5000] text-white border rounded font-semibold">
                                {{ $page }}
                            </li>
                        @else
                            <li>
                                <a href="{{ $url }}"
                                   class="px-3 py-2 text-gray-700 border rounded hover:bg-[#fe5000] hover:text-white transition">
                                    {{ $page }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}"
                       class="px-3 py-2 text-gray-700 border rounded hover:bg-[#fe5000] hover:text-white transition">
                        &raquo;
                    </a>
                </li>
            @else
                <li class="px-3 py-2 text-gray-400 bg-white border rounded cursor-not-allowed">&raquo;</li>
            @endif
        </ul>
    </nav>
@endif
