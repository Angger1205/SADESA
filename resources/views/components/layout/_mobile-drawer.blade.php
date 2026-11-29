<div
    id="mobile-drawer-backdrop"
    class="fixed inset-0 z-50 bg-desa-dark/50 backdrop-blur-[2px] hidden lg:hidden"
    aria-hidden="true"
></div>

<aside
    id="mobile-nav-menu"
    role="dialog"
    aria-modal="true"
    aria-label="Menu Navigasi"
    aria-hidden="true"
    class="fixed inset-y-0 right-0 z-50 w-[86vw] max-w-sm bg-white shadow-2xl border-l border-desa-bright flex flex-col translate-x-full invisible pointer-events-none transition-transform duration-200 lg:hidden"
>
    <div class="flex items-center justify-between gap-3 px-4 py-3 border-b border-desa-soft bg-desa-soft/60">
        <div class="flex items-center gap-2.5 min-w-0">
            @if ($logoAda)
                <img src="{{ asset($logoPath) }}" alt="" class="w-9 h-9 object-contain shrink-0" />
            @else
                <div class="w-9 h-9 rounded-lg bg-desa-dark text-white text-xs font-extrabold flex items-center justify-center shrink-0" aria-hidden="true">
                    DP
                </div>
            @endif
            <div class="min-w-0 leading-tight">
                <span class="block text-sm font-extrabold text-desa-dark truncate">Desa {{ $namaDesa }}</span>
                <span class="block text-xs font-semibold text-desa-muted truncate">Kec. {{ $kecamatan }}</span>
            </div>
        </div>

        <button
            type="button"
            id="mobile-menu-close"
            aria-label="Tutup menu navigasi"
            class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-lg bg-white text-desa-dark border border-desa-bright hover:bg-desa-soft transition-colors cursor-pointer"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    @auth
        <div class="mx-4 mt-3 p-3 rounded-xl bg-desa-mist border border-desa-bright flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-desa-dark text-white flex items-center justify-center shrink-0 overflow-hidden">
                @if (auth()->user()->avatar && file_exists(public_path(auth()->user()->avatar)))
                    <img src="{{ asset(auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover" />
                @else
                    <span class="text-sm font-extrabold" aria-hidden="true">
                        {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </span>
                @endif
            </div>
            <div class="min-w-0">
                <p class="text-sm font-extrabold text-desa-dark truncate">{{ auth()->user()->name }}</p>
                <p class="text-xs font-semibold text-desa-action">{{ $peranLabel }}</p>
            </div>
        </div>
    @endauth

    <nav class="flex-1 overflow-y-auto px-4 py-3 space-y-2" aria-label="Navigasi Seluler">
        @foreach ($navItems as $item)
            @if ($item['type'] === 'link')
                <a
                    href="{{ $item['href'] }}"
                    class="flex items-center min-h-[44px] px-3.5 py-2 rounded-xl border border-desa-soft text-sm font-bold {{ $item['active'] ? 'bg-desa-action text-white border-desa-action' : 'bg-desa-mist/40 text-desa-dark hover:bg-desa-soft' }}"
                >
                    {{ $item['mobileLabel'] ?? $item['label'] }}
                </a>
            @else
                <details class="group rounded-xl border border-desa-soft bg-desa-mist/40" @if ($item['active']) open @endif>
                    <summary class="flex items-center justify-between min-h-[44px] px-3.5 py-2 text-sm font-bold text-desa-dark cursor-pointer list-none">
                        <span>{{ $item['mobileLabel'] ?? $item['label'] }}</span>
                        <svg class="w-4 h-4 text-desa-action transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </summary>
                    <div class="px-2 pb-2 space-y-1">
                        @foreach ($item['children'] as $child)
                            @if ($child['mobile'] ?? true)
                                <a
                                    href="{{ $child['href'] }}"
                                    class="flex items-center min-h-[44px] px-3 py-2 rounded-lg text-sm font-semibold {{ ($child['active'] ?? false) ? 'bg-desa-action text-white' : 'text-desa-dark hover:bg-desa-soft' }}"
                                >
                                    {{ $child['mobileLabel'] ?? $child['label'] }}
                                </a>
                            @endif
                        @endforeach
                    </div>
                </details>
            @endif
        @endforeach
    </nav>

    <div class="border-t border-desa-soft p-4 bg-desa-mist/60">
        @auth
            <div class="grid grid-cols-2 gap-2.5">
                <a
                    href="{{ $profilUrlAkun }}"
                    class="flex items-center justify-center gap-1.5 min-h-[44px] px-3 py-2 rounded-xl text-xs font-bold border transition-colors {{ in_array($activeNav, ['profil', 'profil-saya']) ? 'bg-desa-action text-white border-desa-action' : 'bg-white text-desa-dark border-desa-bright hover:bg-desa-soft' }}"
                >
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span>Profil Saya</span>
                </a>

                @if (Route::has('logout'))
                    <form action="{{ route('logout') }}" method="POST" class="w-full">
                        @csrf
                        <button
                            type="submit"
                            class="w-full flex items-center justify-center gap-1.5 min-h-[44px] px-3 py-2 rounded-xl bg-red-600 text-white text-xs font-extrabold hover:bg-red-700 transition-colors cursor-pointer"
                        >
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                @endif
            </div>
        @else
            <a
                href="{{ Route::has('login') ? route('login') : '#' }}"
                class="w-full flex items-center justify-center min-h-[44px] px-4 py-2.5 rounded-xl bg-desa-action text-white text-sm font-bold hover:bg-desa-dark transition-colors"
            >
                Masuk ke SADESA
            </a>
        @endauth
    </div>
</aside>
