@php
    $profilLogin = null;
    try {
        $profilLogin = \App\Models\ProfilDesa::first();
    } catch (\Throwable $e) {
        $profilLogin = null;
    }

    $namaDesaLogin = $profilLogin->nama_desa ?? 'Pabelan';
    $kecamatanLogin = $profilLogin->kecamatan ?? 'Kartasura';
    $kabupatenLogin = $profilLogin->kabupaten ?? 'Sukoharjo';
    $teleponLogin = $profilLogin->telepon_desa ?? '0271-780123';
    $emailLogin = $profilLogin->email_desa ?? 'pemdes@pabelan.desa.id';
    $logoPathLogin = $profilLogin->logo_desa ?? 'images/logo-desa-pabelan.png';
    $logoAdaLogin = file_exists(public_path($logoPathLogin));
@endphp

<x-app-layout title="Masuk" activeNav="beranda">
    <x-section-wrapper bgVariant="mist">
        <div class="max-w-md mx-auto bg-white rounded-2xl border border-desa-bright border-t-4 border-t-desa-action shadow-sm p-6 sm:p-8 space-y-6">
            <div class="space-y-4">
                <div class="flex items-center gap-3 pb-4 border-b border-desa-soft">
                    @if ($logoAdaLogin)
                        <img src="{{ asset($logoPathLogin) }}" alt="Lambang Desa {{ $namaDesaLogin }}" class="w-11 h-11 object-contain shrink-0" />
                    @else
                        <div class="w-11 h-11 rounded-xl bg-desa-dark text-white text-sm font-extrabold flex items-center justify-center shrink-0" aria-hidden="true">
                            DP
                        </div>
                    @endif
                    <div class="leading-tight min-w-0">
                        <p class="text-sm font-extrabold text-desa-dark truncate">Pemerintah Desa {{ $namaDesaLogin }}</p>
                        <p class="text-xs font-semibold text-desa-muted truncate">Kec. {{ $kecamatanLogin }}, Kab. {{ $kabupatenLogin }}</p>
                    </div>
                </div>

                <div class="space-y-1">
                    <h1 class="text-2xl font-extrabold text-desa-dark tracking-tight">
                        Masuk ke SADESA
                    </h1>
                    <p class="text-sm text-desa-muted leading-relaxed">
                        Gunakan akun terdaftar warga atau perangkat desa untuk mengakses layanan.
                    </p>
                </div>
            </div>

            @if ($errors->any())
                <div class="rounded-xl border border-red-400 bg-red-50 p-3.5 text-xs font-semibold text-red-900" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold text-desa-dark mb-1.5">
                        Alamat Email <span class="text-red-600">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-desa-muted pointer-events-none" aria-hidden="true">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </span>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            inputmode="email"
                            autocomplete="email"
                            required
                            autofocus
                            class="w-full min-h-[48px] pl-11 pr-4 py-2.5 rounded-xl bg-desa-mist border border-desa-border/50 text-sm text-desa-dark focus:bg-white focus:outline-none focus:border-2 focus:border-desa-action"
                            placeholder="contoh: budi@warga.id"
                        />
                    </div>
                    @error('email')
                        <p class="text-xs font-bold text-red-700 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-desa-dark mb-1.5">
                        Kata Sandi <span class="text-red-600">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-desa-muted pointer-events-none" aria-hidden="true">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </span>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            autocomplete="current-password"
                            required
                            class="w-full min-h-[48px] pl-11 pr-12 py-2.5 rounded-xl bg-desa-mist border border-desa-border/50 text-sm text-desa-dark focus:bg-white focus:outline-none focus:border-2 focus:border-desa-action"
                            placeholder="Masukkan kata sandi"
                        />
                        <button
                            type="button"
                            id="toggle-password"
                            aria-label="Tampilkan kata sandi"
                            aria-pressed="false"
                            class="absolute inset-y-0 right-0 min-w-[44px] min-h-[44px] px-3 flex items-center justify-center text-desa-muted hover:text-desa-dark rounded-r-xl cursor-pointer"
                        >
                            <svg id="icon-eye-open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg id="icon-eye-closed" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-xs font-bold text-red-700 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <label class="inline-flex items-center gap-2.5 min-h-[44px] text-sm text-desa-dark cursor-pointer">
                    <input type="checkbox" name="ingat" value="1" class="w-4 h-4 accent-desa-action rounded" />
                    <span>Ingat saya di perangkat ini</span>
                </label>

                <button
                    type="submit"
                    class="w-full min-h-[48px] px-5 py-3 rounded-xl bg-desa-action text-white font-bold text-sm hover:bg-desa-dark shadow-xs transition-colors cursor-pointer"
                >
                    Masuk ke Layanan
                </button>
            </form>

            <div class="rounded-xl bg-desa-mist border border-desa-soft p-3.5 space-y-1.5 text-xs text-desa-muted leading-relaxed">
                <p>
                    <strong class="text-desa-dark">Belum punya akun atau lupa kata sandi?</strong>
                    Hubungi petugas di Kantor Desa {{ $namaDesaLogin }} (Senin s.d. Jumat, 08.00 - 15.30 WIB) dengan membawa KTP-el dan KK.
                </p>
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 font-bold text-desa-action">
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $teleponLogin) }}" class="inline-flex items-center min-h-[44px] hover:underline">
                        Telp: {{ $teleponLogin }}
                    </a>
                    <a href="mailto:{{ $emailLogin }}" class="inline-flex items-center min-h-[44px] hover:underline">
                        {{ $emailLogin }}
                    </a>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 text-xs font-bold text-desa-action">
                <a href="{{ route('home') }}" class="inline-flex items-center min-h-[44px] hover:underline">
                    &larr; Kembali ke Beranda
                </a>
                <a href="{{ route('panduan.index') }}" class="inline-flex items-center min-h-[44px] hover:underline">
                    Panduan Layanan
                </a>
            </div>
        </div>
    </x-section-wrapper>

    <script>
        (function () {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.getElementById('toggle-password');
            const eyeOpen = document.getElementById('icon-eye-open');
            const eyeClosed = document.getElementById('icon-eye-closed');

            if (!passwordInput || !toggleButton) return;

            toggleButton.addEventListener('click', function () {
                const show = passwordInput.type === 'password';
                passwordInput.type = show ? 'text' : 'password';
                toggleButton.setAttribute('aria-pressed', show ? 'true' : 'false');
                toggleButton.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');

                if (eyeOpen && eyeClosed) {
                    eyeOpen.classList.toggle('hidden', show);
                    eyeClosed.classList.toggle('hidden', !show);
                }
            });
        })();
    </script>
</x-app-layout>
