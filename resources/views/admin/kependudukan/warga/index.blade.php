@php
    $bolehKelola = auth()->check() && auth()->user()->role === 'admin';
@endphp

<x-admin-layout title="Data Warga" activeMenu="warga">
    <div class="space-y-5">
        @include('admin.kependudukan._tab', ['aktif' => 'warga'])
        @include('admin.kependudukan._pesan')

        <div class="flex flex-wrap items-end justify-between gap-3">
            <form method="GET" action="{{ route('admin.kependudukan.warga.index') }}" class="flex flex-wrap items-end gap-3 grow">
                <div class="grow sm:max-w-md">
                    <label for="cari" class="block text-xs font-bold text-desa-dark mb-1">Cari Warga</label>
                    <input
                        type="text"
                        id="cari"
                        name="cari"
                        value="{{ $cari }}"
                        placeholder="Ketik NIK atau nama lengkap"
                        class="w-full min-h-[44px] px-3.5 py-2 rounded-lg bg-desa-mist border border-desa-border/60 text-sm text-desa-dark focus:outline-none focus:ring-2 focus:ring-desa-action"
                    />
                </div>
                <div>
                    <label for="status" class="block text-xs font-bold text-desa-dark mb-1">Status</label>
                    <select
                        id="status"
                        name="status"
                        class="min-h-[44px] px-3.5 py-2 rounded-lg bg-desa-mist border border-desa-border/60 text-sm text-desa-dark focus:outline-none focus:ring-2 focus:ring-desa-action"
                    >
                        <option value="">Semua Status</option>
                        @foreach (\App\Models\Warga::STATUS_WARGA as $opsi)
                            <option value="{{ $opsi }}" @selected($status === $opsi)>{{ $opsi }}</option>
                        @endforeach
                    </select>
                </div>
                <x-button variant="primary" type="submit">Cari</x-button>
                @if ($cari || $status)
                    <x-button variant="secondary" href="{{ route('admin.kependudukan.warga.index') }}">Atur Ulang</x-button>
                @endif
            </form>

            @if ($bolehKelola)
                <x-button variant="primary" href="{{ route('admin.kependudukan.warga.create') }}">
                    + Tambah Warga
                </x-button>
            @endif
        </div>

        @if ($wargas->isEmpty())
            <x-ui-state
                type="empty"
                title="Data warga tidak ditemukan"
                message="Belum ada data, atau kata kunci dan filter belum cocok."
                :actionLabel="$bolehKelola ? 'Tambah Warga Baru' : null"
                :actionHref="$bolehKelola ? route('admin.kependudukan.warga.create') : null"
            />
        @else
            <div class="bg-white rounded-2xl border border-desa-bright overflow-hidden shadow-xs">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-desa-soft border-b border-desa-bright text-xs font-extrabold text-desa-dark">
                                <th class="py-3.5 px-4">No</th>
                                <th class="py-3.5 px-4">NIK</th>
                                <th class="py-3.5 px-4">Nama Lengkap</th>
                                <th class="py-3.5 px-4">L/P</th>
                                <th class="py-3.5 px-4">Kartu Keluarga</th>
                                <th class="py-3.5 px-4">Status</th>
                                <th class="py-3.5 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-desa-soft text-sm">
                            @foreach ($wargas as $w)
                                @php
                                    $kelasStatus = match ($w->status_warga) {
                                        'Aktif' => 'bg-emerald-100 text-emerald-950 border-emerald-700',
                                        'Pindah' => 'bg-amber-100 text-amber-950 border-amber-700',
                                        default => 'bg-desa-soft text-desa-dark border-desa-bright',
                                    };
                                    $detailWarga = [
                                        'title' => $w->nama_lengkap,
                                        'subtitle' => 'NIK ' . $w->nik,
                                        'badge' => $w->status_warga,
                                        'link' => $bolehKelola ? route('admin.kependudukan.warga.edit', $w) : null,
                                        'linkLabel' => 'Ubah Data Warga',
                                        'sameTab' => true,
                                        'fields' => [
                                            ['label' => 'NIK', 'value' => $w->nik],
                                            ['label' => 'Nama Lengkap', 'value' => $w->nama_lengkap],
                                            ['label' => 'Jenis Kelamin', 'value' => $w->jenis_kelamin],
                                            ['label' => 'Tempat, Tanggal Lahir', 'value' => $w->tempat_lahir . ', ' . $w->tanggal_lahir->format('d/m/Y')],
                                            ['label' => 'Agama', 'value' => $w->agama ?: '-'],
                                            ['label' => 'Pendidikan Terakhir', 'value' => $w->pendidikan_terakhir ?: '-'],
                                            ['label' => 'Pekerjaan', 'value' => $w->pekerjaan ?: '-'],
                                            ['label' => 'Status Perkawinan', 'value' => $w->status_perkawinan ?: '-'],
                                            ['label' => 'Nomor KK', 'value' => $w->kartuKeluarga->no_kk ?? '-'],
                                            ['label' => 'Hubungan Keluarga', 'value' => $w->status_hubungan_keluarga ?: '-'],
                                            ['label' => 'Status Warga', 'value' => $w->status_warga],
                                            ['label' => 'Nomor HP', 'value' => $w->no_hp ?: '-'],
                                        ],
                                    ];
                                @endphp
                                <tr class="hover:bg-desa-mist/70 transition-colors">
                                    <td class="py-3.5 px-4 font-mono">{{ $wargas->firstItem() + $loop->index }}</td>
                                    <td class="py-3.5 px-4 font-mono text-desa-muted">{{ $w->nik }}</td>
                                    <td class="py-3.5 px-4">
                                        <p class="font-bold text-desa-dark">{{ $w->nama_lengkap }}</p>
                                        <p class="text-xs text-desa-muted">
                                            {{ $w->tempat_lahir }}, {{ $w->tanggal_lahir->format('d/m/Y') }}
                                        </p>
                                    </td>
                                    <td class="py-3.5 px-4 text-desa-dark">{{ $w->jenis_kelamin === 'Laki-laki' ? 'L' : 'P' }}</td>
                                    <td class="py-3.5 px-4">
                                        <p class="font-mono text-xs text-desa-muted">{{ $w->kartuKeluarga->no_kk }}</p>
                                        <p class="text-desa-dark">{{ $w->status_hubungan_keluarga }}</p>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold border {{ $kelasStatus }}">
                                            {{ $w->status_warga }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <x-admin-table-actions
                                            :detail="$detailWarga"
                                            :editHref="$bolehKelola ? route('admin.kependudukan.warga.edit', $w) : null"
                                            :deleteAction="$bolehKelola ? route('admin.kependudukan.warga.destroy', $w) : null"
                                            :deleteConfirm="'Hapus data warga ' . $w->nama_lengkap . '? Tindakan ini tidak bisa dibatalkan.'"
                                        />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{ $wargas->links() }}
        @endif
    </div>
</x-admin-layout>