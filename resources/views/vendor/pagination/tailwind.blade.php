@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi Halaman" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-1">
        {{-- Tampilan Seluler --}}
        <div class="flex items-center justify-between gap-2 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="min-h-[44px] inline-flex items-center justify-center px-4 py-2 rounded-xl bg-desa-mist border border-desa-soft text-sm font-bold text-desa-bright cursor-not-allowed">
                    Sebelumnya
                </span>
            @else
                <a
                    href="{{ $paginator->previousPageUrl() }}"
                    rel="prev"
                    class="min-h-[44px] inline-flex items-center justify-center px-4 py-2 rounded-xl bg-white border border-desa-bright text-sm font-bold text-desa-dark hover:bg-desa-soft hover:border-desa-action hover:text-desa-action transition-colors"
                >
                    Sebelumnya
                </a>
            @endif

            <span class="text-xs font-bold text-desa-muted tabular-nums">
                Hal. {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
            </span>

            @if ($paginator->hasMorePages())
                <a
                    href="{{ $paginator->nextPageUrl() }}"
                    rel="next"
                    class="min-h-[44px] inline-flex items-center justify-center px-4 py-2 rounded-xl bg-white border border-desa-bright text-sm font-bold text-desa-dark hover:bg-desa-soft hover:border-desa-action hover:text-desa-action transition-colors"
                >
                    Berikutnya
                </a>
            @else
                <span class="min-h-[44px] inline-flex items-center justify-center px-4 py-2 rounded-xl bg-desa-mist border border-desa-soft text-sm font-bold text-desa-bright cursor-not-allowed">
                    Berikutnya
                </span>
            @endif
        </div>

        {{-- Tampilan Desktop --}}
        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between gap-4">
            <p class="text-xs sm:text-sm text-desa-muted leading-relaxed">
                Menampilkan
                <strong class="font-extrabold text-desa-dark tabular-nums">{{ $paginator->firstItem() }}</strong>
                sampai
                <strong class="font-extrabold text-desa-dark tabular-nums">{{ $paginator->lastItem() }}</strong>
                dari
                <strong class="font-extrabold text-desa-dark tabular-nums">{{ $paginator->total() }}</strong>
                data
            </p>

            <div class="inline-flex items-center gap-1.5" aria-label="Daftar nomor halaman">
                {{-- Tombol Sebelumnya --}}
                @if ($paginator->onFirstPage())
                    <span
                        aria-disabled="true"
                        aria-label="Halaman sebelumnya"
                        class="min-w-[40px] min-h-[40px] inline-flex items-center justify-center px-2.5 rounded-xl bg-desa-mist border border-desa-soft text-desa-bright cursor-not-allowed"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                        </svg>
                    </span>
                @else
                    <a
                        href="{{ $paginator->previousPageUrl() }}"
                        rel="prev"
                        aria-label="Halaman sebelumnya"
                        class="min-w-[40px] min-h-[40px] inline-flex items-center justify-center px-2.5 rounded-xl bg-white border border-desa-bright text-sm font-bold text-desa-dark hover:bg-desa-soft hover:border-desa-action hover:text-desa-action transition-colors"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>
                @endif

                {{-- Nomor Halaman --}}
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span
                            aria-disabled="true"
                            class="min-w-[40px] min-h-[40px] inline-flex items-center justify-center px-2 rounded-xl text-sm font-bold text-desa-muted"
                        >
                            {{ $element }}
                        </span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span
                                    aria-current="page"
                                    class="min-w-[40px] min-h-[40px] inline-flex items-center justify-center px-3 rounded-xl bg-desa-action border border-desa-action text-sm font-extrabold text-white shadow-xs tabular-nums"
                                >
                                    {{ $page }}
                                </span>
                            @else
                                <a
                                    href="{{ $url }}"
                                    aria-label="Halaman {{ $page }}"
                                    class="min-w-[40px] min-h-[40px] inline-flex items-center justify-center px-3 rounded-xl bg-white border border-desa-bright text-sm font-bold text-desa-dark hover:bg-desa-soft hover:border-desa-action hover:text-desa-action transition-colors tabular-nums"
                                >
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Tombol Berikutnya --}}
                @if ($paginator->hasMorePages())
                    <a
                        href="{{ $paginator->nextPageUrl() }}"
                        rel="next"
                        aria-label="Halaman berikutnya"
                        class="min-w-[40px] min-h-[40px] inline-flex items-center justify-center px-2.5 rounded-xl bg-white border border-desa-bright text-sm font-bold text-desa-dark hover:bg-desa-soft hover:border-desa-action hover:text-desa-action transition-colors"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                @else
                    <span
                        aria-disabled="true"
                        aria-label="Halaman berikutnya"
                        class="min-w-[40px] min-h-[40px] inline-flex items-center justify-center px-2.5 rounded-xl bg-desa-mist border border-desa-soft text-desa-bright cursor-not-allowed"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                        </svg>
                    </span>
                @endif
            </div>
        </div>
    </nav>
@endif
