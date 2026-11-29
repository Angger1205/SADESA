<x-app-layout title="Sejarah Desa" activeNav="sejarah">
    <x-section-wrapper bgVariant="mist">
        <div class="space-y-6 sm:space-y-8">
            @include('public.about._header', [
                'profil' => $profil,
                'judul' => 'Sejarah Desa ' . ($profil->nama_desa ?? 'Pabelan'),
                'deskripsi' => 'Perjalanan terbentuknya desa, dinamika masyarakat, dan perkembangan tata kelola hingga masa kini.',
            ])

            @include('public.about._subnav', ['aktif' => 'sejarah'])

            @if (! $profil || count($paragrafSejarah) === 0)
                <x-ui-state
                    type="empty"
                    title="Sejarah desa belum ditambahkan"
                    message="Narasi sejarah desa akan tampil di sini setelah diisi oleh perangkat desa."
                />
            @else
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                    <article class="lg:col-span-8 bg-white rounded-2xl border border-desa-bright shadow-xs overflow-hidden">
                        <div class="bg-desa-soft border-b border-desa-bright px-5 sm:px-6 py-3.5 flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-desa-action shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            <h2 class="text-base font-extrabold text-desa-dark">
                                Asal-usul &amp; Perkembangan Desa
                            </h2>
                        </div>

                        <div class="p-5 sm:p-7 space-y-5 text-sm sm:text-base text-desa-dark leading-relaxed">
                            @foreach ($paragrafSejarah as $paragraf)
                                @if ($loop->first)
                                    <p class="border-l-4 border-desa-action pl-4 py-1 bg-desa-mist/60 rounded-r-xl font-medium text-desa-dark">
                                        {{ $paragraf }}
                                    </p>
                                @else
                                    <p>{{ $paragraf }}</p>
                                @endif
                            @endforeach
                        </div>
                    </article>

                    <aside aria-labelledby="judul-identitas" class="lg:col-span-4 space-y-4">
                        <div class="bg-white rounded-2xl border border-desa-bright shadow-xs overflow-hidden">
                            <h2 id="judul-identitas" class="bg-desa-soft border-b border-desa-bright px-5 py-3.5 text-base font-extrabold text-desa-dark">
                                Identitas Desa
                            </h2>
                            <dl class="divide-y divide-desa-soft text-sm">
                                @foreach ([
                                    'Nama Desa' => $profil->nama_desa,
                                    'Kode Desa' => $profil->kode_desa,
                                    'Kecamatan' => $profil->kecamatan,
                                    'Kabupaten' => $profil->kabupaten,
                                    'Provinsi' => $profil->provinsi,
                                    'Kode Pos' => $profil->kode_pos,
                                    'Kepala Desa' => $profil->nama_kepala_desa,
                                ] as $label => $nilai)
                                    @if ($nilai)
                                        <div class="px-5 py-3 flex items-center justify-between gap-3">
                                            <dt class="text-xs font-bold text-desa-muted shrink-0">{{ $label }}</dt>
                                            <dd class="font-bold text-desa-dark text-right {{ $label === 'Kode Desa' ? 'font-mono px-2.5 py-0.5 rounded-md bg-desa-soft text-desa-action text-xs' : '' }}">
                                                {{ $nilai }}
                                            </dd>
                                        </div>
                                    @endif
                                @endforeach
                            </dl>
                        </div>

                        <div class="bg-white rounded-2xl border border-desa-bright p-5 space-y-2.5 shadow-xs">
                            <p class="text-xs font-extrabold text-desa-muted">Lihat Bagian Lainnya</p>
                            <div class="grid grid-cols-1 gap-2">
                                <a href="{{ route('profil.visi-misi') }}" class="min-h-[44px] inline-flex items-center justify-between px-3.5 py-2 rounded-xl bg-desa-mist border border-desa-soft text-sm font-bold text-desa-dark hover:bg-desa-soft hover:text-desa-action transition-colors">
                                    <span>Visi &amp; Misi Pembangunan</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                                <a href="{{ route('profil.wilayah') }}" class="min-h-[44px] inline-flex items-center justify-between px-3.5 py-2 rounded-xl bg-desa-mist border border-desa-soft text-sm font-bold text-desa-dark hover:bg-desa-soft hover:text-desa-action transition-colors">
                                    <span>Kondisi Geografis &amp; Peta</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </aside>
                </div>
            @endif
        </div>
    </x-section-wrapper>
</x-app-layout>
