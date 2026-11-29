@php
    $arah = [
        ['label' => 'Utara', 'kode' => 'U', 'nilai' => $profil?->batas_utara],
        ['label' => 'Timur', 'kode' => 'T', 'nilai' => $profil?->batas_timur],
        ['label' => 'Selatan', 'kode' => 'S', 'nilai' => $profil?->batas_selatan],
        ['label' => 'Barat', 'kode' => 'B', 'nilai' => $profil?->batas_barat],
    ];
    $petaUrl = $profil?->peta_url;

    $fotoWilayah = collect([
        'images/hero-desa-pabelan.jpg',
        'images/seed/berita-2.jpg',
    ])->first(fn ($p) => file_exists(public_path($p)));

    $ringkasanWilayah = [
        ['label' => 'Luas Wilayah', 'nilai' => $profil?->luas_wilayah, 'icon' => 'M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7'],
        ['label' => 'Kecamatan', 'nilai' => $profil?->kecamatan, 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
        ['label' => 'Kabupaten', 'nilai' => $profil?->kabupaten, 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
        ['label' => 'Provinsi', 'nilai' => $profil?->provinsi, 'icon' => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
    ];
@endphp

<x-app-layout title="Kondisi Geografis dan Wilayah" activeNav="wilayah">
    <x-section-wrapper bgVariant="mist">
        <div class="space-y-6 sm:space-y-8">
            @include('public.about._header', [
                'profil' => $profil,
                'judul' => 'Kondisi Geografis & Wilayah',
                'deskripsi' => 'Letak strategis, batas administratif, dan peta wilayah Desa ' . ($profil->nama_desa ?? 'Pabelan') . '.',
            ])

            @include('public.about._subnav', ['aktif' => 'wilayah'])

            @if (! $profil)
                <x-ui-state type="empty" title="Data wilayah belum ditambahkan" message="Data wilayah desa akan tampil di sini setelah diisi oleh perangkat desa." />
            @else
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                    @foreach ($ringkasanWilayah as $item)
                        <div class="bg-white rounded-2xl border border-desa-bright p-4 sm:p-5 shadow-xs flex items-start gap-3">
                            <div class="w-10 h-10 rounded-xl bg-desa-soft text-desa-action flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-desa-muted">{{ $item['label'] }}</p>
                                <p class="mt-0.5 text-sm sm:text-lg font-extrabold text-desa-dark truncate">{{ $item['nilai'] ?: '-' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if (count($paragrafWilayah) > 0)
                    <section aria-labelledby="judul-gambaran" class="bg-white rounded-2xl border border-desa-bright shadow-xs overflow-hidden">
                        <div class="bg-desa-soft border-b border-desa-bright px-5 sm:px-6 py-3.5 flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-desa-action shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h10" />
                            </svg>
                            <h2 id="judul-gambaran" class="text-base font-extrabold text-desa-dark">Gambaran Wilayah</h2>
                        </div>
                        <div class="p-5 sm:p-6 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                            <div class="{{ $fotoWilayah ? 'lg:col-span-7' : 'lg:col-span-12' }} space-y-4 text-sm sm:text-base text-desa-dark leading-relaxed">
                                @foreach ($paragrafWilayah as $paragraf)
                                    <p>{{ $paragraf }}</p>
                                @endforeach
                            </div>

                            @if ($fotoWilayah)
                                <figure class="lg:col-span-5 rounded-2xl overflow-hidden border border-desa-bright bg-desa-mist shadow-xs">
                                    <img
                                        src="{{ asset($fotoWilayah) }}"
                                        alt="Lingkungan dan Kantor Pemerintah Desa {{ $profil->nama_desa ?? 'Pabelan' }}"
                                        class="w-full h-56 sm:h-64 object-cover"
                                        loading="lazy"
                                    />
                                    <figcaption class="px-4 py-2.5 text-xs font-semibold text-desa-muted border-t border-desa-soft">
                                        Kantor Pemerintah &amp; Kawasan Desa {{ $profil->nama_desa ?? 'Pabelan' }}, Kec. {{ $profil->kecamatan ?? 'Kartasura' }}
                                    </figcaption>
                                </figure>
                            @endif
                        </div>
                    </section>
                @endif

                <section aria-labelledby="judul-batas" class="space-y-3">
                    <h2 id="judul-batas" class="text-lg font-extrabold text-desa-dark">Batas Administratif Wilayah</h2>
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                        @foreach ($arah as $a)
                            <div class="bg-white rounded-2xl border border-desa-bright p-4 shadow-xs flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-desa-dark text-white flex items-center justify-center text-sm font-extrabold shrink-0" aria-hidden="true">
                                    {{ $a['kode'] }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-extrabold text-desa-action">Sebelah {{ $a['label'] }}</p>
                                    <p class="mt-0.5 text-sm sm:text-base font-bold text-desa-dark">{{ $a['nilai'] ?: '-' }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section aria-labelledby="judul-peta" class="bg-white rounded-2xl border border-desa-bright shadow-xs overflow-hidden">
                    <div class="bg-desa-soft border-b border-desa-bright px-5 sm:px-6 py-3 flex flex-wrap items-center justify-between gap-2">
                        <h2 id="judul-peta" class="text-base font-extrabold text-desa-dark">Peta Wilayah Desa</h2>
                        <a
                            href="{{ $profil->peta_tautan }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="min-h-[44px] inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-desa-action text-white text-xs font-bold hover:bg-desa-dark transition-colors shadow-xs"
                        >
                            <span>Buka di Google Maps</span>
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                        </a>
                    </div>

                    @if ($petaUrl)
                        <iframe
                            src="{{ $petaUrl }}"
                            title="Peta interaktif wilayah Desa {{ $profil->nama_desa }}"
                            class="w-full h-80 sm:h-[28rem] border-0"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen
                        ></iframe>
                    @else
                        <div class="p-5">
                            <x-ui-state type="empty" title="Peta belum tersedia" message="Peta wilayah akan tampil di sini setelah tautan peta diisi oleh perangkat desa." />
                        </div>
                    @endif
                </section>
            @endif
        </div>
    </x-section-wrapper>
</x-app-layout>
