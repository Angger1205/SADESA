@php
    $kelasInput = 'w-full min-h-[44px] px-3.5 py-2 rounded-lg bg-desa-mist border border-desa-border/60 text-sm text-desa-dark focus:outline-none focus:ring-2 focus:ring-desa-action';
    $mode = $sedangDiubah ? 'ubah' : 'tambah';
    $aktif = old() ? (string) old('is_aktif') === '1' : (bool) ($sedangDiubah?->is_aktif ?? true);
@endphp

<x-admin-layout title="Kelola Panduan Layanan" activeMenu="panduan">
    <div class="space-y-6">
        <x-form-alert />

        <section id="form-panduan" aria-labelledby="judul-form" class="bg-white rounded-2xl border border-desa-bright shadow-xs overflow-hidden">
            <h2 id="judul-form" class="bg-desa-soft border-b border-desa-bright px-5 py-3 text-base font-extrabold text-desa-dark">
                {{ $mode === 'ubah' ? 'Ubah panduan layanan' : 'Tambah panduan layanan baru' }}
            </h2>

            <form
                action="{{ $mode === 'ubah' ? route('admin.panduan.update', $sedangDiubah->id) : route('admin.panduan.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="p-5 grid grid-cols-1 lg:grid-cols-4 gap-5"
            >
                @csrf
                @if ($mode === 'ubah') @method('PUT') @endif

                <div class="lg:col-span-2">
                    <label for="judul" class="block text-xs font-bold text-desa-dark mb-1">Judul panduan <span class="text-red-600">*</span></label>
                    <input type="text" id="judul" name="judul" value="{{ old('judul', $sedangDiubah?->judul) }}" required maxlength="150" class="{{ $kelasInput }}" placeholder="Contoh: Panduan Pengajuan Surat Keterangan Usaha" />
                    @error('judul') <p class="text-xs font-bold text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="kategori" class="block text-xs font-bold text-desa-dark mb-1">Kategori <span class="text-red-600">*</span></label>
                    <select id="kategori" name="kategori" required class="{{ $kelasInput }}">
                        @foreach ($daftarKategori as $kode => $label)
                            <option value="{{ $kode }}" @selected(old('kategori', $sedangDiubah?->kategori ?? 'umum') === $kode)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('kategori') <p class="text-xs font-bold text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="urutan" class="block text-xs font-bold text-desa-dark mb-1">Urutan tampil <span class="text-red-600">*</span></label>
                    <input type="number" id="urutan" name="urutan" min="0" max="999" value="{{ old('urutan', $sedangDiubah?->urutan ?? $urutanBerikut) }}" required class="{{ $kelasInput }}" />
                    @error('urutan') <p class="text-xs font-bold text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="lg:col-span-4">
                    <label for="ringkasan" class="block text-xs font-bold text-desa-dark mb-1">Ringkasan singkat</label>
                    <textarea id="ringkasan" name="ringkasan" rows="2" maxlength="500" class="{{ $kelasInput }}" placeholder="Penjelasan singkat yang tampil pada kartu panduan (maksimal 500 karakter)">{{ old('ringkasan', $sedangDiubah?->ringkasan) }}</textarea>
                    @error('ringkasan') <p class="text-xs font-bold text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="lg:col-span-4">
                    <label for="konten" class="block text-xs font-bold text-desa-dark mb-1">Langkah-langkah &amp; isi panduan <span class="text-red-600">*</span></label>
                    <textarea id="konten" name="konten" rows="8" required class="{{ $kelasInput }}" placeholder="Tulis langkah panduan secara berurutan. Pisahkan paragraf dengan satu baris kosong.">{{ old('konten', $sedangDiubah?->konten) }}</textarea>
                    @error('konten') <p class="text-xs font-bold text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="lg:col-span-2">
                    <label for="file_unduhan" class="block text-xs font-bold text-desa-dark mb-1">Lampiran berkas unduhan (opsional)</label>
                    <input type="file" id="file_unduhan" name="file_unduhan" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="w-full text-sm text-desa-dark file:mr-3 file:min-h-[44px] file:px-4 file:rounded-lg file:border file:border-desa-bright file:bg-desa-soft file:text-desa-dark file:font-semibold file:cursor-pointer" />
                    <p class="text-xs text-desa-muted mt-1">Format PDF, DOC, DOCX, JPG, atau PNG. Maksimal 5 MB.</p>
                    @error('file_unduhan') <p class="text-xs font-bold text-red-600 mt-1">{{ $message }}</p> @enderror

                    @if ($sedangDiubah?->file_unduhan)
                        <div class="mt-3 flex flex-wrap items-center gap-3">
                            <a href="{{ \Illuminate\Support\Facades\Storage::url($sedangDiubah->file_unduhan) }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-[44px] items-center text-xs font-bold text-desa-action hover:underline">
                                Lihat lampiran saat ini
                            </a>
                            <label class="inline-flex items-center gap-2 min-h-[44px] text-sm font-semibold text-desa-dark cursor-pointer">
                                <input type="checkbox" name="hapus_file" value="1" class="w-5 h-5 accent-desa-action" />
                                Hapus lampiran ini
                            </label>
                        </div>
                    @endif
                </div>

                <div class="lg:col-span-2 flex items-end">
                    <label class="inline-flex items-center gap-3 min-h-[44px] text-sm font-bold text-desa-dark cursor-pointer">
                        <input type="checkbox" name="is_aktif" value="1" @checked($aktif) class="w-5 h-5 accent-desa-action" />
                        Tampilkan panduan ini ke warga &amp; publik
                    </label>
                </div>

                <div class="lg:col-span-4 flex flex-wrap gap-2 pt-1">
                    <x-button variant="primary" type="submit">{{ $mode === 'ubah' ? 'Simpan perubahan' : 'Simpan panduan' }}</x-button>
                    @if ($mode === 'ubah')
                        <x-button variant="secondary" href="{{ route('admin.panduan.index') }}">Batal</x-button>
                    @endif
                </div>
            </form>
        </section>

        <section aria-labelledby="judul-daftar" class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
                <h2 id="judul-daftar" class="text-lg font-extrabold text-desa-dark">Daftar panduan layanan</h2>
                <form action="{{ route('admin.panduan.index') }}" method="GET" class="flex gap-2">
                    <label for="cari" class="sr-only">Cari panduan</label>
                    <input type="search" id="cari" name="q" value="{{ $kataKunci }}" placeholder="Cari judul panduan" class="{{ $kelasInput }} sm:w-64" />
                    <x-button variant="secondary" type="submit">Cari</x-button>
                </form>
            </div>

            @if ($panduans->isEmpty())
                <x-ui-state type="empty" title="Belum ada panduan" message="Belum ada panduan yang sesuai. Tambahkan panduan baru melalui formulir di atas." />
            @else
                <div class="bg-white rounded-2xl border border-desa-bright overflow-hidden shadow-xs">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-desa-soft border-b border-desa-bright text-xs font-extrabold text-desa-dark">
                                    <th scope="col" class="py-3.5 px-4">Urutan</th>
                                    <th scope="col" class="py-3.5 px-4">Judul &amp; Kategori</th>
                                    <th scope="col" class="py-3.5 px-4">Lampiran</th>
                                    <th scope="col" class="py-3.5 px-4">Status</th>
                                    <th scope="col" class="py-3.5 px-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-desa-soft text-sm">
                                @foreach ($panduans as $panduan)
                                    <tr class="hover:bg-desa-mist/70 transition-colors {{ $sedangDiubah?->id === $panduan->id ? 'bg-desa-soft/60' : '' }}">
                                        <td class="py-3.5 px-4 font-mono font-bold text-desa-dark whitespace-nowrap">
                                            {{ $panduan->urutan }}
                                        </td>
                                        <td class="py-3.5 px-4 min-w-64">
                                            <p class="font-bold text-desa-dark">{{ $panduan->judul }}</p>
                                            <p class="text-xs text-desa-muted mt-0.5">{{ $daftarKategori[$panduan->kategori] ?? $panduan->kategori }}</p>
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            @if ($panduan->file_unduhan)
                                                <a href="{{ \Illuminate\Support\Facades\Storage::url($panduan->file_unduhan) }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-[44px] items-center text-xs font-bold text-desa-action hover:underline">
                                                    Unduh berkas
                                                </a>
                                            @else
                                                <span class="text-xs text-desa-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            <span class="inline-flex min-h-[32px] items-center px-3 py-1 rounded-full text-xs font-bold border {{ $panduan->is_aktif ? 'bg-emerald-100 text-emerald-950 border-emerald-700' : 'bg-amber-100 text-amber-950 border-amber-700' }}">
                                                {{ $panduan->is_aktif ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            @php
                                                $detailPanduan = [
                                                    'title' => $panduan->judul,
                                                    'subtitle' => $daftarKategori[$panduan->kategori] ?? $panduan->kategori,
                                                    'badge' => $panduan->is_aktif ? 'Aktif' : 'Nonaktif',
                                                    'link' => $panduan->is_aktif ? route('panduan.detail', $panduan->slug) : null,
                                                    'linkLabel' => 'Buka di Publik',
                                                    'fields' => [
                                                        ['label' => 'Urutan Tampil', 'value' => (string) $panduan->urutan],
                                                        ['label' => 'Kategori', 'value' => $daftarKategori[$panduan->kategori] ?? $panduan->kategori],
                                                        ['label' => 'Status', 'value' => $panduan->is_aktif ? 'Aktif (Tampil Publik)' : 'Nonaktif'],
                                                        ['label' => 'Slug URL', 'value' => $panduan->slug],
                                                        ['label' => 'Ringkasan', 'value' => $panduan->ringkasan ?: '-', 'full' => true],
                                                        ['label' => 'Cuplikan Isi Panduan', 'value' => \Illuminate\Support\Str::limit(strip_tags($panduan->konten), 350), 'full' => true],
                                                    ],
                                                ];
                                            @endphp
                                            <x-admin-table-actions
                                                :detail="$detailPanduan"
                                                :editHref="route('admin.panduan.index', ['ubah' => $panduan->id, 'page' => request('page')]) . '#form-panduan'"
                                                :deleteAction="route('admin.panduan.destroy', $panduan->id)"
                                                deleteConfirm="Hapus panduan ini secara permanen?"
                                            />
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{ $panduans->links() }}
            @endif
        </section>
    </div>
</x-admin-layout>
