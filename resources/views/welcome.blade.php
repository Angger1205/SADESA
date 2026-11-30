@php
    $namaDesa = $profil->nama_desa ?? 'Pabelan';
    $kecamatan = $profil->kecamatan ?? 'Kartasura';
    $kabupaten = $profil->kabupaten ?? 'Sukoharjo';

    $heroFotoPath = collect([
        'images/hero-desa-pabelan.jpg',
        'images/hero-desa-pabelan.png',
        'images/hero-desa-pabelan.webp',
    ])->first(fn ($p) => file_exists(public_path($p)));
@endphp

<x-app-layout :title="'Beranda'" activeNav="beranda">

    {{-- HERO SECTION --}}
    <section class="relative overflow-hidden bg-desa-dark text-white">
        @if ($heroFotoPath)
            <img
                src="{{ asset($heroFotoPath) }}"
                alt="Kantor Pemerintah Desa {{ $namaDesa }}, Kecamatan {{ $kecamatan }}, Kabupaten {{ $kabupaten }}"
                class="absolute inset-0 w-full h-full object-cover object-center"
            />
            <div class="absolute inset-0 bg-gradient-to-r from-[#172554]/92 via-[#172554]/78 to-[#172554]/45" aria-hidden="true"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#172554]/85 via-[#172554]/25 to-[#172554]/35" aria-hidden="true"></div>
        @endif

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 md:py-24">
            <div class="max-w-3xl">
                <span class="inline-flex items-center px-3.5 sm:px-4 py-2 rounded-full bg-white/15 backdrop-blur-xs border border-white/25 text-white text-xs sm:text-sm font-bold mb-5 sm:mb-6">
                    Sistem Administrasi dan Informasi Desa
                </span>

                <h1 class="text-3xl sm:text-5xl md:text-6xl font-extrabold text-white leading-tight mb-5 sm:mb-6">
                    Selamat Datang di
                    <span class="text-desa-bright">SADESA</span>
                </h1>

                <p class="text-sm sm:text-base md:text-lg text-desa-soft leading-relaxed mb-7 sm:mb-8 max-w-2xl">
                    Platform digital pelayanan dan informasi desa yang
                    memudahkan masyarakat dalam mengakses layanan
                    administrasi, memperoleh informasi, serta
                    menyampaikan aspirasi secara lebih mudah dan transparan.
                </p>

                <div class="flex flex-col sm:flex-row gap-3">
                    <a
                        href="{{ route('profil.sejarah') }}"
                        class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center px-6 py-3 rounded-xl bg-white text-desa-dark font-bold hover:bg-desa-soft transition-colors"
                    >
                        Mengenal Desa
                    </a>

                    <a
                        href="{{ route('panduan.index') }}"
                        class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center px-6 py-3 rounded-xl bg-desa-dark/70 text-white border border-desa-bright/70 font-bold hover:bg-desa-action hover:border-white transition-colors"
                    >
                        Lihat Panduan
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- PENGENALAN SADESA --}}
    <section class="py-12 sm:py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl mx-auto text-center">
                <span class="text-sm font-bold text-desa-action">
                    Tentang SADESA
                </span>

                <h2 class="text-2xl sm:text-3xl font-extrabold text-desa-dark mt-2.5 sm:mt-3 mb-4 sm:mb-5">
                    Pelayanan Desa dalam Satu Platform
                </h2>

                <p class="text-sm sm:text-base text-desa-muted leading-relaxed">
                    SADESA (Sistem Administrasi dan Informasi Desa)
                    merupakan platform digital yang menyediakan berbagai
                    layanan administrasi dan informasi bagi masyarakat.
                    Melalui SADESA, masyarakat dapat memperoleh informasi
                    desa, mengakses layanan mandiri, serta menyampaikan
                    pengaduan dan aspirasi.
                </p>
            </div>
        </div>
    </section>

    {{-- LAYANAN DESA --}}
    <section class="py-12 sm:py-16 bg-desa-mist">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-8 sm:mb-10">
                <span class="text-sm font-bold text-desa-action">
                    Layanan Publik
                </span>

                <h2 class="text-2xl sm:text-3xl font-extrabold text-desa-dark mt-2.5 sm:mt-3">
                    Layanan untuk Masyarakat
                </h2>

                <p class="text-sm sm:text-base text-desa-muted mt-2.5 sm:mt-3">
                    Akses berbagai layanan desa melalui SADESA.
                </p>
            </div>

            @php
                $isAdminUser = auth()->check() && auth()->user()->isAdmin();
                $daftarLayanan = [
                    [
                        'judul' => 'Layanan E-Surat',
                        'deskripsi' => 'Ajukan surat pengantar secara mandiri dan pantau status permohonan melalui sistem.',
                        'href' => auth()->check() ? ($isAdminUser ? route('admin.surat.index') : route('warga.surat.index')) : route('login'),
                        'cta' => $isAdminUser ? 'Kelola Antrean E-Surat' : 'Akses Layanan',
                        'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5l7 7v9a2 2 0 01-2 2z',
                    ],
                    [
                        'judul' => 'Pengaduan Warga',
                        'deskripsi' => 'Sampaikan keluhan, masukan, dan aspirasi untuk membantu meningkatkan pelayanan desa.',
                        'href' => auth()->check() ? ($isAdminUser ? route('admin.pengaduan.index') : route('pengaduan.index')) : route('login'),
                        'cta' => $isAdminUser ? 'Monitoring Pengaduan' : 'Buat Pengaduan',
                        'icon' => 'M8 10h8m-8 4h5m-9 5l3-3h10a3 3 0 003-3V6a3 3 0 00-3-3H6a3 3 0 00-3 3v13z',
                    ],
                    [
                        'judul' => 'Lacak Pengaduan',
                        'deskripsi' => 'Periksa perkembangan dan status tiket pengaduan yang telah disampaikan.',
                        'href' => route('pengaduan.lacak'),
                        'cta' => 'Lacak Tiket',
                        'icon' => 'M21 21l-5-5m2-5a7 7 0 11-14 0 7 7 0 0114 0z',
                    ],
                    [
                        'judul' => 'Berita Desa',
                        'deskripsi' => 'Dapatkan informasi, berita, dan pengumuman terbaru mengenai kegiatan desa.',
                        'href' => route('informasi.berita.index'),
                        'cta' => 'Baca Informasi',
                        'icon' => 'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v12a2 2 0 01-2 2zM7 8h10M7 12h10M7 16h6',
                    ],
                    [
                        'judul' => 'Agenda Desa',
                        'deskripsi' => 'Lihat jadwal kegiatan dan agenda yang diselenggarakan oleh pemerintah desa.',
                        'href' => route('informasi.agenda.index'),
                        'cta' => 'Lihat Agenda',
                        'icon' => 'M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1z',
                    ],
                    [
                        'judul' => 'Panduan Layanan',
                        'deskripsi' => 'Pelajari cara menggunakan fitur dan layanan yang tersedia di dalam SADESA.',
                        'href' => route('panduan.index'),
                        'cta' => 'Buka Panduan',
                        'icon' => 'M12 6.5C10.5 5.5 8.5 5 5 5v14c3.5 0 5.5.5 7 1.5m0-14C13.5 5.5 15.5 5 19 5v14c-3.5 0-5.5.5-7 1.5m0-14v14',
                    ],
                ];
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                @foreach ($daftarLayanan as $layanan)
                    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-desa-bright shadow-xs hover:shadow-md transition-shadow flex flex-col justify-between">
                        <div>
                            <div class="w-12 h-12 rounded-xl bg-desa-soft flex items-center justify-center text-desa-action mb-4 sm:mb-5">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $layanan['icon'] }}" />
                                </svg>
                            </div>

                            <h3 class="text-lg sm:text-xl font-bold text-desa-dark mb-2">
                                {{ $layanan['judul'] }}
                            </h3>

                            <p class="text-sm text-desa-muted leading-relaxed mb-4">
                                {{ $layanan['deskripsi'] }}
                            </p>
                        </div>

                        <a
                            href="{{ $layanan['href'] }}"
                            class="min-h-[44px] inline-flex items-center gap-1.5 font-bold text-sm text-desa-action hover:underline"
                        >
                            <span>{{ $layanan['cta'] }}</span>
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- PROFIL DESA --}}
    <section class="py-12 sm:py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="sadesa-civic-banner rounded-2xl sm:rounded-3xl p-6 sm:p-10 md:p-12 shadow-sm">
                <div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-white/15 border border-white/25 text-white font-bold text-xs">
                        Kenali Desa Kami
                    </span>

                    <h2 class="text-2xl sm:text-3xl font-extrabold mt-2.5 sm:mt-3 mb-3 sm:mb-4">
                        Mengenal Lebih Dekat Profil Desa
                    </h2>

                    <p class="text-sm sm:text-base text-desa-soft leading-relaxed mb-6 sm:mb-7">
                        Temukan informasi mengenai sejarah, visi dan misi,
                        wilayah, serta struktur organisasi dan aparatur desa.
                    </p>

                    <a
                        href="{{ route('profil.sejarah') }}"
                        class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-white text-desa-dark font-bold hover:bg-desa-soft transition-colors"
                    >
                        <span>Jelajahi Profil Desa</span>
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

</x-app-layout>
