@if ($paginator->hasPages())
    <nav>
        <ul class="pagination flex gap-2">
            <li><p class="text-neutral-500">Page</p></li>

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="disabled" aria-disabled="true"><span>{{ $element }}</span></li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="bg-blue-600 px-2" aria-current="page"><span class="text-white font-semibold">{{ $page }}</span></li>
                        @else
                            <li class=""><a href="{{ $url }}" class="text-neutral-500 hover:text-blue-600 hover:underline">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

        </ul>
    </nav>
@endif
