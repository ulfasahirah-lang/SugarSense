<div>
    @if ($paginator->hasPages())
    <div class="flex items-center justify-between">
        <div class="text-sm" style="color:var(--text-dim)">
            Menampilkan {{ $paginator->firstItem() }} – {{ $paginator->lastItem() }} dari {{ $paginator->total() }} hasil
        </div>
        <div class="flex gap-1">
            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <span class="px-3 py-1.5 rounded-lg text-sm" style="background:var(--surface2);color:var(--text-dim)">←</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="px-3 py-1.5 rounded-lg text-sm btn-outline">←</a>
            @endif

            {{-- Pages --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-3 py-1.5 rounded-lg text-sm" style="color:var(--text-dim)">{{ $element }}</span>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="px-3 py-1.5 rounded-lg text-sm font-bold" style="background:var(--green);color:#0a0f0d">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="px-3 py-1.5 rounded-lg text-sm btn-outline">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="px-3 py-1.5 rounded-lg text-sm btn-outline">→</a>
            @else
                <span class="px-3 py-1.5 rounded-lg text-sm" style="background:var(--surface2);color:var(--text-dim)">→</span>
            @endif
        </div>
    </div>
    @endif
</div>
