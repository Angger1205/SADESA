@props([
    'title' => null,
    'activeNav' => 'beranda',
    'showFooter' => true,
])

@php
    $profilDesa = null;
    try {
        $profilDesa = once(fn () => \App\Models\ProfilDesa::first());
    } catch (\Throwable $e) {
        $profilDesa = null;
    }

    $namaDesa = $profilDesa->nama_desa ?? 'Pabelan';
    $kecamatan = $profilDesa->kecamatan ?? 'Kartasura';
    $kabupaten = $profilDesa->kabupaten ?? 'Sukoharjo';
    $alamatKantor = $profilDesa->alamat_kantor ?? 'Jl. Ahmad Yani No. 12, Desa Pabelan, Kec. Kartasura';
    $kodePos = $profilDesa->kode_pos ?? '57169';
    $teleponDesa = $profilDesa->telepon_desa ?? '0271-780123';
    $emailDesa = $profilDesa->email_desa ?? 'pemdes@pabelan.desa.id';
    $logoPath = $profilDesa->logo_desa ?? 'images/logo-desa-pabelan.png';
    $logoAda = file_exists(public_path($logoPath));

    $userAuth = auth()->user();
    $isAdminNav = $userAuth && $userAuth->isAdmin();
    $peranLabel = null;
    $profilUrlAkun = route('home');
    if ($userAuth) {
        $peranLabel = match ($userAuth->role) {
            'admin' => 'Administrator',
            'kades' => 'Kepala Desa',
            default => 'Warga',
        };
        $profilUrlAkun = $isAdminNav
            ? (Route::has('admin.profil.saya') ? route('admin.profil.saya') : (Route::has('admin.profil.edit') ? route('admin.profil.edit') : route('home')))
            : (Route::has('warga.profil') ? route('warga.profil') : route('home'));
    }

    $grupKependudukanAktif = in_array($activeNav, ['kependudukan', 'kk', 'warga', 'user']);
    $grupSuratAktif = in_array($activeNav, ['surat', 'jenis-surat']);
    $grupInfoAktif = in_array($activeNav, ['berita', 'agenda', 'galeri', 'informasi']);
    $grupProfilAdminAktif = in_array($activeNav, ['profil-desa', 'aparatur']);
    $grupProfilPublikAktif = in_array($activeNav, ['profil-desa', 'sejarah', 'visi-misi', 'aparatur', 'wilayah']);

    if ($isAdminNav) {
        $kependudukanChildren = [
            ['label' => 'Kartu Keluarga', 'href' => route('admin.kependudukan.kk.index'), 'active' => $activeNav === 'kk'],
            ['label' => 'Data Warga', 'href' => route('admin.kependudukan.warga.index'), 'active' => in_array($activeNav, ['warga', 'kependudukan'])],
        ];
        if ($userAuth->role === 'admin') {
            $kependudukanChildren[] = ['label' => 'Akun Pengguna', 'href' => route('admin.kependudukan.user.index'), 'active' => $activeNav === 'user'];
        }

        $suratChildren = [
            [
                'label' => $userAuth->role === 'kades' ? 'Antrean Pengesahan E-Surat' : 'Antrean Verifikasi E-Surat',
                'mobileLabel' => $userAuth->role === 'kades' ? 'Pengesahan E-Surat Kades' : 'Antrean Verifikasi E-Surat',
                'href' => route('admin.surat.index'),
                'active' => $activeNav === 'surat',
            ],
        ];
        if ($userAuth->role === 'admin') {
            $suratChildren[] = ['label' => 'Penambahan Jenis Surat', 'href' => route('admin.surat.jenis'), 'active' => $activeNav === 'jenis-surat'];
        }

        $navItems = [
            ['type' => 'dropdown', 'label' => 'Kependudukan', 'active' => $grupKependudukanAktif, 'width' => 'w-64', 'children' => $kependudukanChildren],
            ['type' => 'dropdown', 'label' => 'E-Surat', 'active' => $grupSuratAktif, 'width' => 'w-64', 'children' => $suratChildren],
            ['type' => 'link', 'label' => 'Pengaduan', 'mobileLabel' => 'Pengaduan Warga', 'href' => route('admin.pengaduan.index'), 'active' => $activeNav === 'pengaduan'],
            [
                'type' => 'dropdown',
                'label' => 'Informasi',
                'mobileLabel' => 'Informasi Desa',
                'active' => $grupInfoAktif,
                'width' => 'w-60',
                'children' => [
                    ['label' => 'Kelola Berita & Pengumuman', 'href' => route('admin.informasi.berita.index'), 'active' => in_array($activeNav, ['berita', 'informasi'])],
                    ['label' => 'Agenda Kegiatan Desa', 'href' => route('admin.informasi.agenda.index'), 'active' => $activeNav === 'agenda'],
                    ['label' => 'Galeri Dokumentasi', 'href' => route('admin.informasi.galeri.index'), 'active' => $activeNav === 'galeri'],
                ],
            ],
            [
                'type' => 'dropdown',
                'label' => 'Profil Desa',
                'active' => $grupProfilAdminAktif,
                'width' => 'w-60',
                'children' => [
                    ['label' => 'Pengaturan Profil Desa', 'href' => route('admin.profil.edit'), 'active' => $activeNav === 'profil-desa'],
                    ['label' => 'Struktur Aparatur Desa', 'href' => route('admin.profil.aparatur.index'), 'active' => $activeNav === 'aparatur'],
                ],
            ],
            ['type' => 'link', 'label' => 'Panduan', 'mobileLabel' => 'Kelola Panduan', 'href' => route('admin.panduan.index'), 'active' => $activeNav === 'panduan'],
        ];
    } else {
        $navItems = [
            ['type' => 'link', 'label' => 'Beranda', 'href' => route('home'), 'active' => $activeNav === 'beranda'],
            [
                'type' => 'dropdown',
                'label' => 'Profil Desa',
                'active' => $grupProfilPublikAktif,
                'width' => 'w-60',
                'children' => [
                    ['label' => 'Sejarah Desa', 'href' => route('profil.sejarah'), 'active' => $activeNav === 'sejarah'],
                    ['label' => 'Visi & Misi Desa', 'href' => route('profil.visi-misi'), 'active' => $activeNav === 'visi-misi'],
                    ['label' => 'Struktur Organisasi & Aparatur', 'href' => route('profil.aparatur'), 'active' => $activeNav === 'aparatur'],
                    ['label' => 'Kondisi Geografis & Wilayah', 'href' => route('profil.wilayah'), 'active' => $activeNav === 'wilayah'],
                ],
            ],
            [
                'type' => 'dropdown',
                'label' => 'Informasi Desa',
                'active' => $grupInfoAktif,
                'width' => 'w-60',
                'children' => [
                    ['label' => 'Berita & Pengumuman Desa', 'href' => route('informasi.berita.index'), 'active' => $activeNav === 'berita'],
                    ['label' => 'Agenda Kegiatan Desa', 'href' => route('informasi.agenda.index'), 'active' => $activeNav === 'agenda'],
                    ['label' => 'Galeri Dokumentasi Kegiatan', 'href' => route('informasi.galeri.index'), 'active' => $activeNav === 'galeri'],
                ],
            ],
            [
                'type' => 'dropdown',
                'label' => 'Layanan E-Surat',
                'active' => $activeNav === 'surat',
                'width' => 'w-64',
                'children' => [
                    ['label' => 'Ajukan Surat Pengantar', 'href' => route('warga.surat.create'), 'active' => false],
                    ['label' => 'Riwayat & Status Permohonan', 'href' => route('warga.surat.index'), 'active' => $activeNav === 'surat'],
                ],
            ],
            [
                'type' => 'dropdown',
                'label' => 'Pengaduan',
                'active' => $activeNav === 'pengaduan',
                'width' => 'w-60',
                'children' => [
                    ['label' => 'Buat Pengaduan & Aspirasi', 'href' => route('pengaduan.index'), 'active' => false],
                    ['label' => 'Lacak Tiket Aduan Warga', 'href' => route('pengaduan.lacak'), 'active' => false],
                    ['label' => 'Riwayat Pengaduan Saya', 'href' => route('warga.pengaduan.index'), 'active' => false, 'mobile' => (bool) ($userAuth && $userAuth->isWarga())],
                ],
            ],
            ['type' => 'link', 'label' => 'Panduan', 'mobileLabel' => 'Panduan Layanan', 'href' => route('panduan.index'), 'active' => $activeNav === 'panduan'],
        ];
    }
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ? $title . ' - ' : '' }}Desa {{ $namaDesa }} | {{ config('app.name', 'SADESA') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-desa-mist text-desa-dark font-sans min-h-screen flex flex-col antialiased selection:bg-desa-bright selection:text-desa-dark">
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:bg-desa-dark focus:text-white focus:px-4 focus:py-2.5 focus:rounded-lg focus:font-semibold"
    >
        Loncat ke konten utama
    </a>

    @include('components.layout._navbar')
    @include('components.layout._mobile-drawer')

    <main id="main-content" class="flex-grow">
        {{ $slot }}
    </main>

    @if ($showFooter)
        @include('components.layout._footer')
    @endif

    <script>
        (function () {
            const toggleBtn = document.getElementById('mobile-menu-toggle');
            const closeBtn = document.getElementById('mobile-menu-close');
            const mobileMenu = document.getElementById('mobile-nav-menu');
            const backdrop = document.getElementById('mobile-drawer-backdrop');
            const dropdownContainers = document.querySelectorAll('[data-nav-dropdown]');

            const closedDropdownClasses = ['opacity-0', '-translate-y-2', 'pointer-events-none', 'invisible'];

            function closeAllDropdowns() {
                dropdownContainers.forEach(function (container) {
                    const btn = container.querySelector('[data-dropdown-btn]');
                    const menu = container.querySelector('[data-dropdown-menu]');
                    const chevron = container.querySelector('[data-dropdown-chevron]');
                    if (btn && menu) {
                        btn.setAttribute('aria-expanded', 'false');
                        closedDropdownClasses.forEach(function (cls) {
                            menu.classList.add(cls);
                        });
                    }
                    if (chevron) {
                        chevron.classList.remove('rotate-180');
                    }
                });
            }

            dropdownContainers.forEach(function (container) {
                const btn = container.querySelector('[data-dropdown-btn]');
                const menu = container.querySelector('[data-dropdown-menu]');
                const chevron = container.querySelector('[data-dropdown-chevron]');
                if (!btn || !menu) return;

                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const isOpen = btn.getAttribute('aria-expanded') === 'true';
                    closeAllDropdowns();
                    if (!isOpen) {
                        btn.setAttribute('aria-expanded', 'true');
                        closedDropdownClasses.forEach(function (cls) {
                            menu.classList.remove(cls);
                        });
                        if (chevron) chevron.classList.add('rotate-180');
                    }
                });
            });

            document.addEventListener('click', function () {
                closeAllDropdowns();
            });

            if (toggleBtn && mobileMenu) {
                function setDrawerState(isOpen) {
                    toggleBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                    mobileMenu.setAttribute('aria-hidden', isOpen ? 'false' : 'true');
                    mobileMenu.classList.toggle('translate-x-full', !isOpen);
                    mobileMenu.classList.toggle('invisible', !isOpen);
                    mobileMenu.classList.toggle('pointer-events-none', !isOpen);

                    if (backdrop) {
                        backdrop.classList.toggle('hidden', !isOpen);
                    }

                    document.body.classList.toggle('overflow-hidden', isOpen);
                }

                toggleBtn.addEventListener('click', function () {
                    const isExpanded = toggleBtn.getAttribute('aria-expanded') === 'true';
                    setDrawerState(!isExpanded);
                    if (!isExpanded && closeBtn) {
                        closeBtn.focus();
                    }
                });

                if (closeBtn) {
                    closeBtn.addEventListener('click', function () {
                        setDrawerState(false);
                        toggleBtn.focus();
                    });
                }

                if (backdrop) {
                    backdrop.addEventListener('click', function () {
                        setDrawerState(false);
                    });
                }

                window.addEventListener('resize', function () {
                    if (window.innerWidth >= 1024 && toggleBtn.getAttribute('aria-expanded') === 'true') {
                        setDrawerState(false);
                    }
                });

                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape') {
                        closeAllDropdowns();
                        if (toggleBtn.getAttribute('aria-expanded') === 'true') {
                            setDrawerState(false);
                            toggleBtn.focus();
                        }
                    }
                });
            }
        })();
    </script>
</body>
</html>
