<header class="sticky top-0 z-40 bg-desa-soft border-b border-desa-bright shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between min-h-[64px] sm:min-h-[76px] py-1.5 sm:py-2 gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 rounded-lg p-1 min-h-[44px] min-w-0 shrink" aria-label="Beranda Pemerintah Desa {{ $namaDesa }}">
                @if ($logoAda)
                    <img src="{{ asset($logoPath) }}" alt="Lambang Desa {{ $namaDesa }}" class="w-10 h-10 sm:w-11 sm:h-11 object-contain shrink-0" />
                @else
                    <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-lg bg-desa-dark text-white text-sm font-extrabold tracking-tight flex items-center justify-center shrink-0" aria-hidden="true">
                        DP
                    </div>
                @endif
                <div class="leading-tight min-w-0">
                    <span class="block text-sm sm:text-base font-extrabold text-desa-dark truncate">Desa {{ $namaDesa }}</span>
                    <span class="block text-xs font-semibold text-desa-muted truncate">Kabupaten {{ $kabupaten }}</span>
                </div>
            </a>

            <nav class="hidden lg:flex items-center justify-center {{ $isAdminNav ? 'gap-1 xl:gap-2.5' : 'gap-0.5 xl:gap-1' }}" aria-label="Navigasi Utama">
                @foreach ($navItems as $item)
                    @php
                        $padClass = $isAdminNav ? 'px-2.5 xl:px-3' : 'px-2.5';
                    @endphp
                    @if ($item['type'] === 'link')
                        <a
                            href="{{ $item['href'] }}"
                            @if ($item['active']) aria-current="page" @endif
                            class="{{ $padClass }} py-2 min-h-[44px] inline-flex items-center rounded-lg text-sm font-bold transition-colors {{ $item['active'] ? 'text-desa-action font-extrabold underline decoration-2 underline-offset-8' : 'text-desa-dark hover:text-desa-action' }}"
                        >
                            {{ $item['label'] }}
                        </a>
                    @else
                        <div class="relative" data-nav-dropdown>
                            <button
                                type="button"
                                aria-expanded="false"
                                aria-haspopup="true"
                                data-dropdown-btn
                                class="{{ $padClass }} py-2 min-h-[44px] inline-flex items-center gap-1 rounded-lg text-sm font-bold transition-colors cursor-pointer {{ $item['active'] ? 'text-desa-action font-extrabold underline decoration-2 underline-offset-8' : 'text-desa-dark hover:text-desa-action' }}"
                            >
                                <span>{{ $item['label'] }}</span>
                                <svg class="w-4 h-4 text-desa-action transition-transform duration-150" data-dropdown-chevron fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div data-dropdown-menu class="opacity-0 -translate-y-2 pointer-events-none invisible transition-all duration-150 ease-out origin-top absolute left-0 mt-1 {{ $item['width'] ?? 'w-60' }} rounded-xl bg-white border border-desa-bright shadow-lg py-2 z-50">
                                @foreach ($item['children'] as $child)
                                    @if ($child['desktop'] ?? true)
                                        <a href="{{ $child['href'] }}" class="flex items-center min-h-[44px] px-4 py-2 text-sm font-semibold text-desa-dark hover:bg-desa-soft">
                                            {{ $child['label'] }}
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach
            </nav>

            <div class="flex items-center gap-2 shrink-0">
                @auth
                    <div class="relative" data-nav-dropdown>
                        <button
                            type="button"
                            aria-expanded="false"
                            aria-haspopup="true"
                            data-dropdown-btn
                            class="inline-flex items-center justify-center min-h-[44px] min-w-[44px] w-11 h-11 rounded-full bg-desa-dark text-white hover:bg-desa-action border-2 transition-colors cursor-pointer shadow-xs overflow-hidden {{ in_array($activeNav, ['profil', 'profil-saya']) ? 'border-desa-action ring-4 ring-desa-action/30' : 'border-desa-bright' }}"
                            title="Menu Akun: {{ auth()->user()->name }}"
                            aria-label="Menu Akun: {{ auth()->user()->name }}"
                        >
                            @if (auth()->user()->avatar && file_exists(public_path(auth()->user()->avatar)))
                                <img src="{{ asset(auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover rounded-full" />
                            @else
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            @endif
                        </button>
                        <div
                            data-dropdown-menu
                            class="opacity-0 -translate-y-2 pointer-events-none invisible transition-all duration-150 ease-out origin-top absolute right-0 mt-2 w-60 rounded-2xl bg-white border border-desa-bright shadow-xl p-2 z-50 space-y-1"
                        >
                            <div class="px-3 py-2 rounded-xl bg-desa-mist border border-desa-soft">
                                <p class="text-sm font-extrabold text-desa-dark truncate">{{ auth()->user()->name }}</p>
                                <p class="text-xs font-semibold text-desa-muted">{{ $peranLabel }}</p>
                            </div>

                            <a
                                href="{{ $profilUrlAkun }}"
                                class="flex items-center gap-2.5 px-3 py-2 text-sm font-bold rounded-xl transition-colors min-h-[44px] {{ in_array($activeNav, ['profil', 'profil-saya']) ? 'bg-desa-action text-white font-extrabold' : 'text-desa-dark hover:bg-desa-soft' }}"
                            >
                                <svg class="w-4 h-4 {{ in_array($activeNav, ['profil', 'profil-saya']) ? 'text-white' : 'text-desa-action' }} shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span>Profil Saya</span>
                            </a>

                            @if (Route::has('logout'))
                                <form action="{{ route('logout') }}" method="POST" class="w-full pt-1">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="w-full flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 rounded-xl bg-red-600 text-white font-extrabold text-xs hover:bg-red-700 transition-colors cursor-pointer shadow-xs"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                        </svg>
                                        <span>Keluar</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @else
                    <a
                        href="{{ Route::has('login') ? route('login') : '#' }}"
                        class="hidden lg:inline-flex items-center justify-center min-h-[44px] px-4 sm:px-5 py-1.5 rounded-full border border-desa-dark text-desa-dark font-bold text-sm hover:bg-desa-action hover:text-white hover:border-desa-action transition-colors"
                    >
                        Masuk
                    </a>
                @endauth

                <button
                    type="button"
                    id="mobile-menu-toggle"
                    aria-expanded="false"
                    aria-controls="mobile-nav-menu"
                    aria-label="Buka menu navigasi"
                    class="lg:hidden inline-flex items-center justify-center min-h-[44px] min-w-[44px] w-11 h-11 rounded-xl bg-white text-desa-dark border border-desa-bright hover:bg-desa-bright transition-colors cursor-pointer"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</header>
