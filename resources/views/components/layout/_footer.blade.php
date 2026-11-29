<footer class="bg-desa-bright text-desa-dark border-t border-desa-border/50 mt-8 sm:mt-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-12 pb-6 sm:pb-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-12">
            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    @if ($logoAda)
                        <img src="{{ asset($logoPath) }}" alt="Lambang Desa {{ $namaDesa }}" class="w-11 h-11 object-contain shrink-0" />
                    @else
                        <div class="w-10 h-10 rounded-lg bg-desa-dark text-white flex items-center justify-center text-xs font-extrabold shrink-0" aria-hidden="true">
                            DP
                        </div>
                    @endif
                    <div>
                        <span class="block text-lg font-extrabold text-desa-dark leading-tight">
                            Pemerintah Desa {{ $namaDesa }}
                        </span>
                        <span class="text-xs font-semibold text-desa-muted">
                            Sistem Administrasi dan Informasi Desa (SADESA)
                        </span>
                    </div>
                </div>
                <p class="text-sm text-desa-dark leading-relaxed">
                    Platform pelayanan administrasi kependudukan, pengajuan surat pengantar mandiri, transparansi pengaduan, serta publikasi berita dan pengumuman resmi Pemerintah Desa {{ $namaDesa }}.
                </p>
            </div>

            <div>
                <h2 class="text-base font-bold text-desa-dark mb-3 pb-1.5 border-b border-desa-border/60 inline-block">
                    Kantor Pemerintah Desa
                </h2>
                <ul class="space-y-1 text-sm text-desa-dark">
                    <li class="flex items-start gap-2.5 py-1.5">
                        <svg class="w-5 h-5 shrink-0 text-desa-dark mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>{{ $alamatKantor }}, Kode Pos {{ $kodePos }}</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 shrink-0 text-desa-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $teleponDesa) }}" class="inline-flex items-center min-h-[44px] hover:underline font-medium">
                            {{ $teleponDesa }}
                        </a>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 shrink-0 text-desa-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <a href="mailto:{{ $emailDesa }}" class="inline-flex items-center min-h-[44px] hover:underline font-medium">
                            {{ $emailDesa }}
                        </a>
                    </li>
                    <li class="text-xs font-semibold text-desa-muted pt-1">
                        Jam Pelayanan Kantor: Senin s.d. Jumat (08.00 - 15.30 WIB)
                    </li>
                </ul>
            </div>

            <div>
                <h2 class="text-base font-bold text-desa-dark mb-3 pb-1.5 border-b border-desa-border/60 inline-block">
                    Tautan Layanan Publik
                </h2>
                <ul class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-1.5 text-sm font-semibold text-desa-dark">
                    <li>
                        <a href="{{ $isAdminNav ? route('admin.surat.index') : route('warga.surat.index') }}" class="inline-flex items-center min-h-[44px] hover:underline">
                            {{ $isAdminNav ? 'Antrean Layanan E-Surat' : 'Pengajuan Surat Pengantar' }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ $isAdminNav ? route('admin.pengaduan.index') : route('pengaduan.index') }}" class="inline-flex items-center min-h-[44px] hover:underline">
                            {{ $isAdminNav ? 'Monitoring Pengaduan Warga' : 'Buat Pengaduan & Aspirasi' }}
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('pengaduan.lacak') }}" class="inline-flex items-center min-h-[44px] hover:underline">
                            Lacak Tiket Pengaduan
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('profil.aparatur') }}" class="inline-flex items-center min-h-[44px] hover:underline">
                            Struktur Organisasi &amp; Aparatur
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-desa-border/50 mt-8 sm:mt-10 pt-6 text-xs font-semibold text-desa-dark flex flex-col sm:flex-row items-center justify-between gap-3">
            <p>&copy; {{ date('Y') }} Pemerintah Desa {{ $namaDesa }} &bull; SADESA.</p>
            <p>Kecamatan {{ $kecamatan }}, Kabupaten {{ $kabupaten }}</p>
        </div>
    </div>
</footer>
