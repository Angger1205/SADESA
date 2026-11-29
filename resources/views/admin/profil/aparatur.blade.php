@php
    $kelasInput = 'w-full min-h-[44px] px-3.5 py-2 rounded-lg bg-desa-mist border border-desa-border/60 text-sm text-desa-dark focus:outline-none focus:ring-2 focus:ring-desa-action';
    $mode = $sedangDiubah ? 'ubah' : 'tambah';
    $namaKelompok = \App\Models\Aparatur::KELOMPOK;

    // Saat validasi gagal, hormati pilihan terakhir pengguna; jika tidak, pakai data tersimpan.
    $aktif = old() ? (string) old('status_aktif') === '1' : (bool) ($sedangDiubah?->status_aktif ?? true);
@endphp

<x-admin-layout title="Struktur Aparatur Desa" activeMenu="aparatur">
    <div class="space-y-6">
        <x-form-alert />

        <section id="form-aparatur" aria-labelledby="judul-form" class="bg-white rounded-2xl border border-desa-bright shadow-xs overflow-hidden">
            <h2 id="judul-form" class="bg-desa-soft border-b border-desa-bright px-5 py-3 text-base font-extrabold text-desa-dark">
                {{ $mode === 'ubah' ? 'Ubah data aparatur' : 'Tambah aparatur desa' }}
            </h2>

            <form
                action="{{ $mode === 'ubah' ? route('admin.profil.aparatur.update', $sedangDiubah->id) : route('admin.profil.aparatur.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5"
            >
                @csrf
                @if ($mode === 'ubah')
                    @method('PUT')
                    <input type="hidden" name="halaman" value="{{ request('page') }}">
                @endif

                <div class="sm:col-span-2">
                    <label for="nama" class="block text-xs font-bold text-desa-dark mb-1">Nama lengkap beserta gelar <span class="text-red-600">*</span></label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $sedangDiubah?->nama) }}" required maxlength="100" class="{{ $kelasInput }}" placeholder="Contoh: Bambang Irawan, S.Kom." />
                    @error('nama') <p class="text-xs font-bold text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="jabatan" class="block text-xs font-bold text-desa-dark mb-1">Jabatan <span class="text-red-600">*</span></label>
                    <div class="relative" id="combobox-jabatan">
                        <input
                            type="text"
                            id="jabatan"
                            name="jabatan"
                            value="{{ old('jabatan', $sedangDiubah?->jabatan) }}"
                            required
                            maxlength="100"
                            autocomplete="off"
                            aria-expanded="false"
                            aria-controls="dropdown-jabatan"
                            class="{{ $kelasInput }} pr-11 transition-colors focus:bg-white"
                            placeholder="Contoh: Kepala Seksi Pelayanan"
                        />
                        <button
                            type="button"
                            id="btn-toggle-jabatan"
                            aria-label="Pilih daftar saran jabatan"
                            aria-expanded="false"
                            aria-controls="dropdown-jabatan"
                            class="absolute inset-y-0 right-0 min-w-[44px] min-h-[44px] px-3 flex items-center justify-center text-desa-action hover:text-desa-dark rounded-r-lg cursor-pointer"
                        >
                            <svg id="icon-chevron-jabatan" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div
                            id="dropdown-jabatan"
                            role="listbox"
                            aria-label="Saran Jabatan Aparatur"
                            class="sadesa-select-menu"
                        >
                            @foreach (\App\Models\Aparatur::SARAN_JABATAN as $saran)
                                <button
                                    type="button"
                                    role="option"
                                    aria-selected="false"
                                    data-jabatan-opsi="{{ $saran }}"
                                    class="sadesa-select-option"
                                >
                                    <span>{{ $saran }}</span>
                                    <svg data-check-icon class="w-4 h-4 shrink-0 text-desa-action hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                    </svg>
                                </button>
                            @endforeach
                            <p id="jabatan-kosong" class="hidden px-3.5 py-2.5 text-xs font-semibold text-desa-muted">
                                Tidak ada saran cocok, ketik jabatan khusus secara manual.
                            </p>
                        </div>
                    </div>
                    <p class="text-xs text-desa-muted mt-1">Awali dengan Kepala Desa, Sekretaris Desa, Kepala Seksi, Kepala Urusan, atau Kepala Dusun agar tampil pada tingkat bagan yang tepat.</p>
                    @error('jabatan') <p class="text-xs font-bold text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="nip_niap" class="block text-xs font-bold text-desa-dark mb-1">NIP/NIAP</label>
                    <input type="text" id="nip_niap" name="nip_niap" value="{{ old('nip_niap', $sedangDiubah?->nip_niap) }}" maxlength="50" class="{{ $kelasInput }}" />
                    @error('nip_niap') <p class="text-xs font-bold text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="no_sk" class="block text-xs font-bold text-desa-dark mb-1">Nomor SK pengangkatan</label>
                    <input type="text" id="no_sk" name="no_sk" value="{{ old('no_sk', $sedangDiubah?->no_sk) }}" maxlength="100" class="{{ $kelasInput }}" placeholder="Contoh: 141/05/SK/2021" />
                    @error('no_sk') <p class="text-xs font-bold text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="tempat_lahir" class="block text-xs font-bold text-desa-dark mb-1">Tempat lahir</label>
                    <input type="text" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $sedangDiubah?->tempat_lahir) }}" maxlength="50" class="{{ $kelasInput }}" />
                    @error('tempat_lahir') <p class="text-xs font-bold text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="tanggal_lahir" class="block text-xs font-bold text-desa-dark mb-1">Tanggal lahir</label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $sedangDiubah?->tanggal_lahir?->toDateString()) }}" class="{{ $kelasInput }}" />
                    @error('tanggal_lahir') <p class="text-xs font-bold text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="pendidikan_terakhir" class="block text-xs font-bold text-desa-dark mb-1">Pendidikan terakhir</label>
                    <input type="text" id="pendidikan_terakhir" name="pendidikan_terakhir" value="{{ old('pendidikan_terakhir', $sedangDiubah?->pendidikan_terakhir) }}" maxlength="50" class="{{ $kelasInput }}" placeholder="Contoh: S1 Teknik Informatika" />
                    @error('pendidikan_terakhir') <p class="text-xs font-bold text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="urutan" class="block text-xs font-bold text-desa-dark mb-1">Nomor urutan pada bagan <span class="text-red-600">*</span></label>
                    <input type="number" id="urutan" name="urutan" min="1" max="999" value="{{ old('urutan', $sedangDiubah?->urutan ?? $urutanBerikut) }}" required class="{{ $kelasInput }}" />
                    <p class="text-xs text-desa-muted mt-1">Angka kecil tampil lebih dahulu.</p>
                    @error('urutan') <p class="text-xs font-bold text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2 lg:col-span-4">
                    <label for="tupoksi" class="block text-xs font-bold text-desa-dark mb-1">Tugas pokok dan fungsi (tupoksi)</label>
                    <textarea id="tupoksi" name="tupoksi" rows="4" maxlength="3000" class="{{ $kelasInput }}" placeholder="Jelaskan tugas pokok dan fungsi jabatan ini">{{ old('tupoksi', $sedangDiubah?->tupoksi) }}</textarea>
                    @error('tupoksi') <p class="text-xs font-bold text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2 lg:col-span-4">
                    <label for="foto" class="block text-xs font-bold text-desa-dark mb-1">Foto</label>
                    <input type="file" id="foto" name="foto" accept="image/png,image/jpeg,image/webp" class="w-full text-sm text-desa-dark file:mr-3 file:min-h-[44px] file:px-4 file:rounded-lg file:border file:border-desa-bright file:bg-desa-soft file:text-desa-dark file:font-semibold file:cursor-pointer" />
                    <p class="text-xs text-desa-muted mt-1">Format JPG, PNG, atau WebP. Maksimal 2 MB. Foto berukuran portrait (3:4) paling pas pada bagan.</p>
                    @error('foto') <p class="text-xs font-bold text-red-600 mt-1">{{ $message }}</p> @enderror

                    @if ($sedangDiubah?->foto_url)
                        <div class="mt-3 flex items-center gap-3">
                            <img src="{{ $sedangDiubah->foto_url }}" alt="Foto {{ $sedangDiubah->nama }} saat ini" class="w-16 h-20 object-cover rounded-lg border border-desa-bright" />
                            <label class="inline-flex items-center gap-2 min-h-[44px] text-sm font-semibold text-desa-dark cursor-pointer">
                                <input type="checkbox" name="hapus_foto" value="1" class="w-5 h-5 accent-desa-action" />
                                Hapus foto ini
                            </label>
                        </div>
                    @endif
                </div>

                <div class="sm:col-span-2 lg:col-span-4">
                    <input type="hidden" name="status_aktif" value="0">
                    <label class="inline-flex items-center gap-2 min-h-[44px] text-sm font-semibold text-desa-dark cursor-pointer">
                        <input type="checkbox" name="status_aktif" value="1" @checked($aktif) class="w-5 h-5 accent-desa-action" />
                        Aktif (tampil pada bagan struktur organisasi publik)
                    </label>
                </div>

                <div class="sm:col-span-2 lg:col-span-4 flex flex-wrap gap-2">
                    <x-button variant="primary" type="submit">{{ $mode === 'ubah' ? 'Simpan perubahan' : 'Simpan aparatur' }}</x-button>
                    @if ($mode === 'ubah')
                        <x-button variant="secondary" href="{{ route('admin.profil.aparatur.index', array_filter(['page' => request('page')])) }}">Batal</x-button>
                    @endif
                </div>
            </form>
        </section>

        <section aria-labelledby="judul-daftar" class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
                <h2 id="judul-daftar" class="text-lg font-extrabold text-desa-dark">Daftar aparatur desa</h2>
                <form action="{{ route('admin.profil.aparatur.index') }}" method="GET" class="flex gap-2">
                    <label for="cari" class="sr-only">Cari nama atau jabatan</label>
                    <input type="search" id="cari" name="q" value="{{ $kataKunci }}" placeholder="Cari nama atau jabatan" class="{{ $kelasInput }} sm:w-64" />
                    <x-button variant="secondary" type="submit">Cari</x-button>
                </form>
            </div>

            @if ($aparaturs->isEmpty())
                <x-ui-state type="empty" title="Belum ada data aparatur" message="Tambahkan perangkat desa baru melalui formulir di atas." />
            @else
                <div class="bg-white rounded-2xl border border-desa-bright overflow-hidden shadow-xs">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-desa-soft border-b border-desa-bright text-xs font-extrabold text-desa-dark">
                                    <th scope="col" class="py-3.5 px-4">Urutan</th>
                                    <th scope="col" class="py-3.5 px-4">Aparatur</th>
                                    <th scope="col" class="py-3.5 px-4">Jabatan</th>
                                    <th scope="col" class="py-3.5 px-4">No. SK</th>
                                    <th scope="col" class="py-3.5 px-4">Status</th>
                                    <th scope="col" class="py-3.5 px-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-desa-soft text-sm">
                                @foreach ($aparaturs as $a)
                                    <tr class="hover:bg-desa-mist/70 transition-colors {{ $sedangDiubah?->id === $a->id ? 'bg-desa-soft/60' : '' }}">
                                        <td class="py-3.5 px-4 font-mono font-bold text-desa-dark">{{ $a->urutan }}</td>
                                        <td class="py-3.5 px-4 min-w-56">
                                            <div class="flex items-center gap-3">
                                                @if ($a->foto_url)
                                                    <img src="{{ $a->foto_url }}" alt="" class="w-10 h-12 object-cover rounded-lg border border-desa-bright shrink-0" />
                                                @else
                                                    <div class="w-10 h-12 rounded-lg bg-desa-soft text-desa-dark border border-desa-bright shrink-0 flex items-center justify-center text-sm font-extrabold" aria-hidden="true">{{ $a->inisial }}</div>
                                                @endif
                                                <div>
                                                    <p class="font-bold text-desa-dark">{{ $a->nama }}</p>
                                                    @if ($a->nip_niap)
                                                        <p class="text-xs font-mono text-desa-muted">{{ $a->nip_niap }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4 min-w-44">
                                            <p class="font-semibold text-desa-dark">{{ $a->jabatan }}</p>
                                            <p class="text-xs text-desa-muted">{{ $namaKelompok[$a->kelompok] }}</p>
                                        </td>
                                        <td class="py-3.5 px-4 text-desa-muted">{{ $a->no_sk ?: '-' }}</td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            @if ($a->status_aktif)
                                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-950 border border-emerald-700">Aktif</span>
                                            @else
                                                <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-desa-soft text-desa-dark border border-desa-bright">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            @php
                                                $detailAparatur = [
                                                    'title' => $a->nama,
                                                    'subtitle' => $a->jabatan,
                                                    'badge' => $a->status_aktif ? 'Aktif' : 'Nonaktif',
                                                    'image' => $a->foto_url,
                                                    'link' => route('admin.profil.aparatur.index', array_filter(['ubah' => $a->id, 'page' => request('page'), 'q' => $kataKunci])) . '#form-aparatur',
                                                    'linkLabel' => 'Ubah Data Aparatur',
                                                    'sameTab' => true,
                                                    'fields' => [
                                                        ['label' => 'Jabatan', 'value' => $a->jabatan],
                                                        ['label' => 'Kelompok Bagan', 'value' => $namaKelompok[$a->kelompok] ?? '-'],
                                                        ['label' => 'NIP / NIAP', 'value' => $a->nip_niap ?: '-'],
                                                        ['label' => 'Nomor SK', 'value' => $a->no_sk ?: '-'],
                                                        ['label' => 'Tempat, Tanggal Lahir', 'value' => ($a->tempat_lahir ?: '-') . ($a->tanggal_lahir ? ', ' . $a->tanggal_lahir->locale('id')->translatedFormat('d F Y') : '')],
                                                        ['label' => 'Pendidikan Terakhir', 'value' => $a->pendidikan_terakhir ?: '-'],
                                                        ['label' => 'Urutan Bagan', 'value' => (string) $a->urutan],
                                                        ['label' => 'Status', 'value' => $a->status_aktif ? 'Aktif' : 'Nonaktif'],
                                                        ['label' => 'Tugas Pokok & Fungsi', 'value' => $a->tupoksi ?: '-', 'full' => true],
                                                    ],
                                                ];
                                            @endphp
                                            <x-admin-table-actions
                                                :detail="$detailAparatur"
                                                :editHref="route('admin.profil.aparatur.index', array_filter(['ubah' => $a->id, 'page' => request('page'), 'q' => $kataKunci])) . '#form-aparatur'"
                                                :deleteAction="route('admin.profil.aparatur.destroy', $a->id)"
                                                deleteConfirm="Hapus data aparatur ini? Bila sudah tercatat pada surat, data hanya dinonaktifkan."
                                            />
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{ $aparaturs->links() }}
            @endif
        </section>
    </div>

    <script>
        (function () {
            const container = document.getElementById('combobox-jabatan');
            const input = document.getElementById('jabatan');
            const toggleBtn = document.getElementById('btn-toggle-jabatan');
            const chevron = document.getElementById('icon-chevron-jabatan');
            const dropdown = document.getElementById('dropdown-jabatan');
            const emptyState = document.getElementById('jabatan-kosong');
            if (!container || !input || !dropdown) return;

            document.body.appendChild(dropdown);

            const options = Array.from(dropdown.querySelectorAll('[data-jabatan-opsi]'));
            let activeIdx = -1;
            let isOpen = false;

            function syncSelectedState() {
                const current = input.value.trim().toLowerCase();
                options.forEach(function (opt) {
                    const value = (opt.getAttribute('data-jabatan-opsi') || '').trim().toLowerCase();
                    const selected = current !== '' && value === current;
                    opt.classList.toggle('is-selected', selected);
                    opt.setAttribute('aria-selected', selected ? 'true' : 'false');
                    const check = opt.querySelector('[data-check-icon]');
                    if (check) {
                        check.classList.toggle('hidden', !selected);
                    }
                });
            }

            function getVisibleOptions() {
                return options.filter(function (opt) {
                    return opt.style.display !== 'none';
                });
            }

            function filterOptions() {
                const keyword = input.value.trim().toLowerCase();
                let visibleCount = 0;

                options.forEach(function (opt) {
                    const text = (opt.getAttribute('data-jabatan-opsi') || '').toLowerCase();
                    const matches = keyword === '' || text.includes(keyword);
                    opt.style.display = matches ? '' : 'none';
                    if (matches) visibleCount++;
                });

                if (emptyState) {
                    emptyState.classList.toggle('hidden', visibleCount > 0);
                }
                activeIdx = -1;
            }

            function positionDropdown() {
                const rect = input.getBoundingClientRect();
                const spaceBelow = window.innerHeight - rect.bottom;
                const spaceAbove = rect.top;
                const maxMenuHeight = 248;
                const flipUp = spaceBelow < maxMenuHeight && spaceAbove > spaceBelow;

                dropdown.style.width = rect.width + 'px';
                dropdown.style.left = rect.left + 'px';

                if (flipUp) {
                    dropdown.classList.add('is-flipped');
                    dropdown.style.top = 'auto';
                    dropdown.style.bottom = (window.innerHeight - rect.top + 6) + 'px';
                    dropdown.style.maxHeight = Math.max(120, Math.min(maxMenuHeight, spaceAbove - 12)) + 'px';
                } else {
                    dropdown.classList.remove('is-flipped');
                    dropdown.style.bottom = 'auto';
                    dropdown.style.top = (rect.bottom + 6) + 'px';
                    dropdown.style.maxHeight = Math.max(120, Math.min(maxMenuHeight, spaceBelow - 12)) + 'px';
                }
            }

            function setInputOpenStyle(open) {
                input.classList.toggle('bg-white', open);
                input.classList.toggle('border-desa-action', open);
                input.classList.toggle('ring-2', open);
                input.classList.toggle('ring-desa-action/25', open);
            }

            function openDropdown(showAll) {
                if (showAll) {
                    options.forEach(function (opt) { opt.style.display = ''; });
                    if (emptyState) emptyState.classList.add('hidden');
                } else {
                    filterOptions();
                }

                syncSelectedState();
                positionDropdown();

                isOpen = true;
                dropdown.classList.add('is-open');
                setInputOpenStyle(true);
                input.setAttribute('aria-expanded', 'true');
                if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'true');
                if (chevron) chevron.classList.add('rotate-180');
            }

            function closeDropdown() {
                isOpen = false;
                dropdown.classList.remove('is-open');
                setInputOpenStyle(false);
                input.setAttribute('aria-expanded', 'false');
                if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'false');
                if (chevron) chevron.classList.remove('rotate-180');
                activeIdx = -1;
            }

            input.addEventListener('focus', function () {
                openDropdown(false);
            });

            input.addEventListener('click', function () {
                openDropdown(false);
            });

            input.addEventListener('input', function () {
                openDropdown(false);
            });

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    if (isOpen) {
                        closeDropdown();
                    } else {
                        openDropdown(true);
                        input.focus();
                    }
                });
            }

            options.forEach(function (opt) {
                opt.addEventListener('click', function () {
                    input.value = opt.getAttribute('data-jabatan-opsi') || '';
                    syncSelectedState();
                    closeDropdown();
                    input.focus();
                });
            });

            function handleKeydown(e) {
                const visible = getVisibleOptions();
                if (e.key === 'Escape') {
                    closeDropdown();
                    input.focus();
                    return;
                }
                if (visible.length === 0) return;

                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    if (!isOpen) {
                        openDropdown(false);
                    }
                    activeIdx = (activeIdx + 1) % visible.length;
                    visible[activeIdx].focus();
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    if (activeIdx <= 0) {
                        activeIdx = -1;
                        input.focus();
                    } else {
                        activeIdx--;
                        visible[activeIdx].focus();
                    }
                } else if (e.key === 'Enter' && document.activeElement !== input && activeIdx >= 0) {
                    e.preventDefault();
                    visible[activeIdx].click();
                }
            }

            container.addEventListener('keydown', handleKeydown);
            dropdown.addEventListener('keydown', handleKeydown);

            document.addEventListener('click', function (e) {
                if (!container.contains(e.target) && !dropdown.contains(e.target)) {
                    closeDropdown();
                }
            });

            window.addEventListener('resize', function () {
                if (isOpen) closeDropdown();
            });

            window.addEventListener('scroll', function (e) {
                if (!isOpen) return;
                if (e.target && dropdown.contains(e.target)) return;
                positionDropdown();
            }, true);
        })();
    </script>
</x-admin-layout>
