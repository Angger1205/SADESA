@php
    $tabProfil = [
        'sejarah' => [
            'label' => 'Sejarah Desa',
            'route' => 'profil.sejarah',
            'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
        'visi-misi' => [
            'label' => 'Visi & Misi',
            'route' => 'profil.visi-misi',
            'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
        'aparatur' => [
            'label' => 'Struktur Aparatur',
            'route' => 'profil.aparatur',
            'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
        ],
        'wilayah' => [
            'label' => 'Wilayah & Peta',
            'route' => 'profil.wilayah',
            'icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z',
        ],
    ];
@endphp

<nav aria-label="Menu Tentang Desa" class="bg-white p-1.5 rounded-2xl border border-desa-bright shadow-xs inline-flex flex-wrap gap-1.5">
    @foreach ($tabProfil as $kunci => $tab)
        <a
            href="{{ route($tab['route']) }}"
            @if ($aktif === $kunci) aria-current="page" @endif
            class="inline-flex items-center gap-2 min-h-[44px] px-4 py-2 rounded-xl text-sm font-bold transition-colors {{ $aktif === $kunci ? 'bg-desa-action text-white shadow-xs' : 'text-desa-dark hover:bg-desa-soft hover:text-desa-action' }}"
        >
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $tab['icon'] }}" />
            </svg>
            <span>{{ $tab['label'] }}</span>
        </a>
    @endforeach
</nav>
