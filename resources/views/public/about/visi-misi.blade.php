@php
    $butirMisi = $profil?->misi_butir ?? [];
    $fotoKades = ($profil?->foto_kades && file_exists(public_path($profil->foto_kades))) ? asset($profil->foto_kades) : null;
@endphp

<x-app-layout title="Visi dan Misi Desa" activeNav="visi-misi">
    <x-section-wrapper bgVariant="mist">
        <div class="space-y-6 sm:space-y-8">
            @include('public.about._header', [
                'profil' => $profil,
                'judul' => 'Visi dan Misi Pembangunan Desa',
                'deskripsi' => 'Arah kebijakan dan komitmen Pemerintah Desa ' . ($profil->nama_desa ?? 'Pabelan') . ' dalam membangun serta melayani warga.',
            ])

            @include('public.about._subnav', ['aktif' => 'visi-misi'])

            @if (! $profil || (! $profil->visi && count($butirMisi) === 0))
                <x-ui-state
                    type="empty"
                    title="Visi dan misi belum ditambahkan"
                    message="Visi dan misi desa akan tampil di sini setelah diisi oleh perangkat desa."
                />
            @else
                @if ($profil->visi)
                    <section aria-labelledby="judul-visi" class="rounded-2xl bg-desa-dark text-white border border-desa-dark p-6 sm:p-8 shadow-sm relative overflow-hidden">
                        <div class="relative space-y-3">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 border border-white/20 text-xs font-extrabold text-desa-bright">
                                Visi Desa {{ $profil->nama_desa ?? 'Pabelan' }}
                            </span>
                            <h2 id="judul-visi" class="sr-only">Visi</h2>
                            <p class="text-lg sm:text-2xl font-extrabold leading-snug text-white">
                                "{{ $profil->visi }}"
                            </p>
                        </div>
                    </section>
                @endif

                @if (count($butirMisi) > 0)
                    <section aria-labelledby="judul-misi" class="space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <h2 id="judul-misi" class="text-lg sm:text-xl font-extrabold text-desa-dark">
                                Misi Pemerintah Desa
                            </h2>
                            <span class="text-xs font-bold text-desa-muted">{{ count($butirMisi) }} Fokus Utama</span>
                        </div>

                        <ol class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach ($butirMisi as $butir)
                                <li class="bg-white rounded-2xl border border-desa-bright p-5 shadow-xs flex items-start gap-4 hover:border-desa-action transition-colors">
                                    <span class="shrink-0 w-9 h-9 rounded-xl bg-desa-action text-white flex items-center justify-center text-sm font-extrabold shadow-xs tabular-nums" aria-hidden="true">
                                        {{ $loop->iteration }}
                                    </span>
                                    <p class="pt-0.5 text-sm sm:text-base text-desa-dark leading-relaxed">
                                        {{ $butir }}
                                    </p>
                                </li>
                            @endforeach
                        </ol>
                    </section>
                @endif
            @endif

            @if ($profil && $profil->sambutan_kades)
                <section aria-labelledby="judul-sambutan" class="bg-white rounded-2xl border border-desa-bright shadow-xs overflow-hidden">
                    <div class="bg-desa-soft border-b border-desa-bright px-5 sm:px-6 py-3.5 flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-desa-action shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h8m-8 4h5m-9 5l3-3h10a3 3 0 003-3V6a3 3 0 00-3-3H6a3 3 0 00-3 3v13z" />
                        </svg>
                        <h2 id="judul-sambutan" class="text-base font-extrabold text-desa-dark">Sambutan Kepala Desa</h2>
                    </div>
                    <div class="p-5 sm:p-7 flex flex-col sm:flex-row gap-5 sm:gap-6 items-start">
                        @if ($fotoKades)
                            <img src="{{ $fotoKades }}" alt="Foto {{ $profil->nama_kepala_desa }}" class="w-24 h-32 sm:w-28 sm:h-36 object-cover rounded-xl border border-desa-bright shrink-0" />
                        @else
                            <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-desa-soft border border-desa-bright text-desa-dark flex items-center justify-center text-2xl font-extrabold shrink-0" aria-hidden="true">
                                {{ strtoupper(mb_substr($profil->nama_kepala_desa ?: 'K', 0, 1)) }}
                            </div>
                        @endif
                        <div class="flex-1 min-w-0 space-y-4">
                            <p class="border-l-4 border-desa-action pl-4 text-sm sm:text-base text-desa-dark leading-relaxed whitespace-pre-line">{{ $profil->sambutan_kades }}</p>
                            <div>
                                <p class="text-sm font-extrabold text-desa-dark">{{ $profil->nama_kepala_desa }}</p>
                                <p class="text-xs font-semibold text-desa-muted">Kepala Desa {{ $profil->nama_desa }}</p>
                            </div>
                        </div>
                    </div>
                </section>
            @endif
        </div>
    </x-section-wrapper>
</x-app-layout>
