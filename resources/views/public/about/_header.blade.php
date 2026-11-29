@php
    $namaDesaHeader = $profil->nama_desa ?? 'Pabelan';
    $kecamatanHeader = $profil->kecamatan ?? 'Kartasura';
    $kabupatenHeader = $profil->kabupaten ?? 'Sukoharjo';
    $provinsiHeader = $profil->provinsi ?? 'Jawa Tengah';
    $logoPathHeader = $profil->logo_desa ?? 'images/logo-desa-pabelan.png';
    $logoAdaHeader = file_exists(public_path($logoPathHeader));
@endphp

<header class="rounded-2xl sm:rounded-3xl bg-gradient-to-br from-desa-dark via-desa-muted to-desa-action text-white p-6 sm:p-8 shadow-sm relative overflow-hidden">
    <div class="hidden sm:block absolute -top-12 -right-12 w-48 h-48 rounded-full bg-white/10" aria-hidden="true"></div>
    <div class="hidden sm:block absolute -bottom-16 right-20 w-36 h-36 rounded-full bg-white/5" aria-hidden="true"></div>

    <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-5">
        <div class="space-y-2.5">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 border border-white/25 text-xs font-bold text-white">
                <span>Pemerintah Desa {{ $namaDesaHeader }}</span>
                <span aria-hidden="true">&bull;</span>
                <span>Kec. {{ $kecamatanHeader }}, Kab. {{ $kabupatenHeader }}</span>
            </span>

            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold leading-tight tracking-tight text-white">
                {{ $judul }}
            </h1>

            <p class="text-sm sm:text-base text-desa-soft leading-relaxed">
                {{ $deskripsi }}
            </p>
        </div>

        <div class="hidden sm:flex shrink-0 items-center justify-center w-20 h-20 rounded-2xl bg-white/15 border border-white/25 p-2.5">
            @if ($logoAdaHeader)
                <img src="{{ asset($logoPathHeader) }}" alt="Lambang Desa {{ $namaDesaHeader }}" class="w-full h-full object-contain" />
            @else
                <span class="text-2xl font-extrabold text-white" aria-hidden="true">DP</span>
            @endif
        </div>
    </div>
</header>
