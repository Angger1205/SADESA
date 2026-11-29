<x-admin-layout title="Monitoring Pengaduan Warga" activeMenu="pengaduan">
    <div class="space-y-6">
        <x-form-alert :showErrors="false" />

        <div class="bg-white rounded-2xl border border-desa-bright p-5 shadow-xs">
            <form action="{{ route('admin.pengaduan.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                <div class="lg:col-span-2">
                    <label for="filter-kategori" class="block text-xs font-bold text-desa-dark mb-1">Kategori</label>
                    <select
                        id="filter-kategori"
                        name="kategori"
                        class="w-full min-h-[44px] px-3.5 py-2 rounded-lg bg-desa-mist border border-desa-border/60 text-sm text-desa-dark focus:outline-none focus:ring-2 focus:ring-desa-action"
                    >
                        <option value="">Semua Kategori</option>
                        @foreach (['Pelayanan', 'Infrastruktur', 'Keamanan', 'Bansos', 'Lingkungan', 'Lainnya'] as $kategori)
                            <option value="{{ $kategori }}" @selected(request('kategori') === $kategori)>{{ $kategori }}</option>
                        @endforeach
                    </select>
                    @error('kategori')
                        <p class="text-xs font-bold text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="lg:col-span-2">
                    <label for="filter-status" class="block text-xs font-bold text-desa-dark mb-1">Status</label>
                    <select
                        id="filter-status"
                        name="status"
                        class="w-full min-h-[44px] px-3.5 py-2 rounded-lg bg-desa-mist border border-desa-border/60 text-sm text-desa-dark focus:outline-none focus:ring-2 focus:ring-desa-action"
                    >
                        <option value="">Semua Status</option>
                        @foreach (['menunggu' => 'Menunggu', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'] as $nilai => $label)
                            <option value="{{ $nilai }}" @selected(request('status') === $nilai)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status')
                        <p class="text-xs font-bold text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap gap-2">
                    <x-button variant="primary" type="submit">Terapkan</x-button>
                    @if (request()->filled('kategori') || request()->filled('status'))
                        <x-button variant="secondary" href="{{ route('admin.pengaduan.index') }}">Atur Ulang</x-button>
                    @endif
                </div>
            </form>
        </div>

        @if ($pengaduans->isEmpty())
            <x-ui-state
                type="empty"
                title="Belum ada pengaduan"
                message="Belum ada pengaduan yang sesuai dengan filter yang dipilih."
            />
        @else
            <div class="bg-white rounded-2xl border border-desa-bright overflow-hidden shadow-xs">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-desa-soft border-b border-desa-bright text-xs font-extrabold text-desa-dark">
                                <th scope="col" class="py-3.5 px-4">Tanggal</th>
                                <th scope="col" class="py-3.5 px-4">Tiket</th>
                                <th scope="col" class="py-3.5 px-4">Pelapor</th>
                                <th scope="col" class="py-3.5 px-4">Kategori &amp; Pengaduan</th>
                                <th scope="col" class="py-3.5 px-4">Status</th>
                                <th scope="col" class="py-3.5 px-4 text-right">Aksi</th>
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
                                        {{ $pengaduan->created_at?->translatedFormat('d M Y, H:i') ?? '-' }}
                                    </td>
                                    <td class="py-3.5 px-4 font-mono font-bold text-desa-dark whitespace-nowrap">
                                        {{ $pengaduan->kode_pengaduan }}
                                    </td>
                                    <td class="py-3.5 px-4 min-w-44">
                                        @if ($pengaduan->is_anonim)
                                            <p class="font-bold text-desa-dark">Pelapor Anonim</p>
                                            <p class="text-xs text-desa-muted">Nomor dirahasiakan</p>
                                            <span class="inline-flex mt-1 px-2 py-0.5 rounded-full bg-desa-soft text-desa-dark border border-desa-bright text-xs font-bold">Anonim</span>
                                        @else
                                            <p class="font-bold text-desa-dark">{{ $pengaduan->nama_pelapor }}</p>
                                            <p class="text-xs text-desa-muted">{{ $pengaduan->no_hp }}</p>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 min-w-56">
                                        <p class="text-xs font-bold text-desa-action">{{ $pengaduan->kategori }}</p>
                                        <p class="font-bold text-desa-dark mt-1">{{ $pengaduan->judul_pengaduan }}</p>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="inline-flex min-h-[32px] items-center px-3 py-1 rounded-full text-xs font-bold border {{ $statusInfo['class'] }}">
                                            {{ $statusInfo['label'] }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                        @php
                                            $detailAduan = [
                                                'title' => $pengaduan->judul_pengaduan,
                                                'subtitle' => 'Tiket ' . $pengaduan->kode_pengaduan,
                                                'badge' => $statusInfo['label'],
                                                'link' => route('admin.pengaduan.tanggapi', $pengaduan->id),
                                                'linkLabel' => 'Buka Halaman Tanggapi',
                                                'sameTab' => true,
                                                'fields' => [
                                                    ['label' => 'Kategori', 'value' => $pengaduan->kategori],
                                                    ['label' => 'Tanggal Masuk', 'value' => $pengaduan->created_at?->locale('id')->translatedFormat('d F Y, H:i') . ' WIB'],
                                                    ['label' => 'Pelapor', 'value' => $pengaduan->is_anonim ? 'Pelapor Anonim (Identitas Dirahasiakan)' : ($pengaduan->nama_pelapor . ($pengaduan->no_hp ? ' (' . $pengaduan->no_hp . ')' : ''))],
                                                    ['label' => 'Status Saat Ini', 'value' => $statusInfo['label']],
                                                    ['label' => 'Isi Pengaduan', 'value' => $pengaduan->isi_pengaduan ?: '-', 'full' => true],
                                                ],
                                            ];
                                        @endphp
                                        <div class="flex flex-nowrap items-center justify-end gap-1.5 whitespace-nowrap">
                                            <button
                                                type="button"
                                                data-detail-trigger
                                                data-detail="{{ json_encode($detailAduan) }}"
                                                class="min-h-[40px] inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white text-desa-dark border border-desa-bright text-xs font-bold hover:border-desa-action hover:bg-desa-soft hover:text-desa-action transition-colors whitespace-nowrap cursor-pointer"
                                            >
                                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                                <span>Detail</span>
                                            </button>
                                            <a
                                                href="{{ route('admin.pengaduan.tanggapi', $pengaduan->id) }}"
                                                class="min-h-[40px] inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-desa-action text-white border border-desa-action text-xs font-bold hover:bg-desa-dark hover:border-desa-dark shadow-xs transition-colors whitespace-nowrap"
                                            >
                                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h8m-8 4h5m-9 5l3-3h10a3 3 0 003-3V6a3 3 0 00-3-3H6a3 3 0 00-3 3v13z" />
                                                </svg>
                                                <span>Tanggapi</span>
                                            </a>
                                        </div>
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
</x-admin-layout>