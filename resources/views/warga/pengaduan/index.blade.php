<x-app-layout :title="'Riwayat Pengaduan Saya'" activeNav="pengaduan">
    <x-section-wrapper bgVariant="mist">
        <div class="space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-desa-dark tracking-tight">Riwayat Pengaduan Saya</h1>
                </div>
                <x-button variant="primary" href="{{ route('pengaduan.index') }}">+ Buat Pengaduan</x-button>
            </div>

            @if (session('sukses'))
                <div class="rounded-xl border border-emerald-500 bg-emerald-50 p-4 text-emerald-950 text-sm font-semibold" role="status">
                    {{ session('sukses') }}
                </div>
            @endif

            @if ($pengaduans->isEmpty())
                <x-ui-state
                    type="empty"
                    title="Belum ada riwayat pengaduan"
                    message="Pengaduan yang Anda kirim saat masuk ke akun warga akan tampil di halaman ini."
                    actionLabel="Buat Pengaduan"
                    :actionHref="route('pengaduan.index')"
                />
            @else
                <div class="space-y-3 md:hidden">
                    @foreach ($pengaduans as $pengaduan)
                        @php
                            $statusInfo = match ($pengaduan->status) {
                                'diproses' => ['label' => 'Diproses', 'class' => 'bg-desa-soft text-desa-dark border-desa-action'],
                                'selesai' => ['label' => 'Selesai', 'class' => 'bg-emerald-100 text-emerald-950 border-emerald-700'],
                                'ditolak' => ['label' => 'Ditolak', 'class' => 'bg-red-100 text-red-950 border-red-700'],
                                default => ['label' => 'Menunggu', 'class' => 'bg-amber-100 text-amber-950 border-amber-700'],
                            };
                        @endphp
                        <article class="bg-white rounded-2xl border border-desa-bright p-4 shadow-xs space-y-2.5">
                            <div class="flex items-start justify-between gap-2">
                                <span class="font-mono text-xs font-bold text-desa-action">{{ $pengaduan->kode_pengaduan }}</span>
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $statusInfo['class'] }}">
                                    {{ $statusInfo['label'] }}
                                </span>
                            </div>
                            <div>
                                <h2 class="text-sm font-extrabold text-desa-dark">{{ $pengaduan->judul_pengaduan }}</h2>
                                <p class="text-xs text-desa-muted mt-0.5">
                                    {{ $pengaduan->kategori }} &bull; {{ $pengaduan->created_at?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                </p>
                            </div>
                            <div class="rounded-lg bg-desa-mist border border-desa-soft p-3 text-xs text-desa-dark">
                                @if ($pengaduan->tanggapan)
                                    <p class="font-bold text-desa-dark mb-1">Tanggapan Desa:</p>
                                    <p class="whitespace-pre-line">{{ $pengaduan->tanggapan }}</p>
                                    @if ($pengaduan->tanggal_tanggapan)
                                        <p class="text-desa-muted mt-1">{{ $pengaduan->tanggal_tanggapan->locale('id')->translatedFormat('d M Y, H:i') }} WIB</p>
                                    @endif
                                @else
                                    <span class="text-desa-muted">Belum ada tanggapan dari perangkat desa.</span>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="hidden md:block bg-white rounded-2xl border border-desa-bright overflow-hidden shadow-xs">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-desa-soft border-b border-desa-bright text-xs font-extrabold text-desa-dark">
                                    <th scope="col" class="py-3.5 px-4">Tanggal</th>
                                    <th scope="col" class="py-3.5 px-4">Kode Tiket</th>
                                    <th scope="col" class="py-3.5 px-4">Pengaduan</th>
                                    <th scope="col" class="py-3.5 px-4">Status</th>
                                    <th scope="col" class="py-3.5 px-4">Tanggapan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-desa-soft text-sm">
                                @foreach ($pengaduans as $pengaduan)
                                    @php
                                        $statusInfo = match ($pengaduan->status) {
                                            'diproses' => ['label' => 'Diproses', 'class' => 'bg-desa-soft text-desa-dark border-desa-action'],
                                            'selesai' => ['label' => 'Selesai', 'class' => 'bg-emerald-100 text-emerald-950 border-emerald-700'],
                                            'ditolak' => ['label' => 'Ditolak', 'class' => 'bg-red-100 text-red-950 border-red-700'],
                                            default => ['label' => 'Menunggu', 'class' => 'bg-amber-100 text-amber-950 border-amber-700'],
                                        };
                                    @endphp
                                    <tr class="hover:bg-desa-mist/70 transition-colors">
                                        <td class="py-3.5 px-4 whitespace-nowrap text-desa-muted">
                                            {{ $pengaduan->created_at?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                        </td>
                                        <td class="py-3.5 px-4 font-mono font-bold text-desa-dark whitespace-nowrap">
                                            {{ $pengaduan->kode_pengaduan }}
                                        </td>
                                        <td class="py-3.5 px-4 min-w-56">
                                            <p class="font-bold text-desa-dark">{{ $pengaduan->judul_pengaduan }}</p>
                                            <p class="text-xs text-desa-muted mt-1">{{ $pengaduan->kategori }}</p>
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            <span class="inline-flex min-h-[32px] items-center px-3 py-1 rounded-full text-xs font-bold border {{ $statusInfo['class'] }}">
                                                {{ $statusInfo['label'] }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4 min-w-56 text-desa-dark">
                                            @if ($pengaduan->tanggapan)
                                                <p class="whitespace-pre-line">{{ $pengaduan->tanggapan }}</p>
                                                @if ($pengaduan->tanggal_tanggapan)
                                                    <p class="text-xs text-desa-muted mt-1">{{ $pengaduan->tanggal_tanggapan->locale('id')->translatedFormat('d M Y, H:i') }} WIB</p>
                                                @endif
                                            @else
                                                <span class="text-desa-muted">Belum ada tanggapan</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{ $pengaduans->links() }}
            @endif
        </div>
    </x-section-wrapper>
</x-app-layout>
