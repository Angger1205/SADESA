@php
    $namaDesa = $profil->nama_desa ?? 'Pabelan';
    $kecamatan = $profil->kecamatan ?? 'Kartasura';
    $kabupaten = $profil->kabupaten ?? 'Sukoharjo';
    $provinsi = $profil->provinsi ?? 'Jawa Tengah';
    $idSuffix = $isAdminPanel ? '_admin' : '';
    $idDash = $isAdminPanel ? '-admin' : '';
    $anggotaKeluarga = $anggotaKeluarga ?? collect();
    $kelasInput = 'w-full min-h-[44px] px-3.5 py-2 rounded-lg bg-desa-mist border border-desa-border/60 text-sm text-desa-dark focus:outline-none focus:border-2 focus:border-desa-action';

    $biodataItems = $warga ? array_filter([
        ['label' => 'Nomor Induk Kependudukan', 'value' => $warga->nik, 'class' => 'text-base font-extrabold font-mono'],
        ['label' => 'Nama Lengkap', 'value' => $warga->nama_lengkap, 'class' => 'text-base font-extrabold'],
        ['label' => 'Tempat & Tanggal Lahir', 'value' => $warga->tempat_lahir . ', ' . ($warga->tanggal_lahir ? $warga->tanggal_lahir->locale('id')->translatedFormat('d F Y') : '-'), 'class' => 'text-sm font-bold'],
        ['label' => 'Jenis Kelamin', 'value' => $warga->jenis_kelamin, 'class' => 'text-sm font-bold'],
        ['label' => 'Agama', 'value' => $warga->agama, 'class' => 'text-sm font-bold'],
        ['label' => 'Status Perkawinan', 'value' => $warga->status_perkawinan, 'class' => 'text-sm font-bold'],
        ! $isAdminPanel ? ['label' => 'Pekerjaan', 'value' => $warga->pekerjaan, 'class' => 'text-sm font-bold'] : null,
        ! $isAdminPanel ? ['label' => 'Pendidikan Terakhir', 'value' => $warga->pendidikan_terakhir, 'class' => 'text-sm font-bold'] : null,
    ]) : [];
@endphp

<div class="space-y-6">
    @if (! $isAdminPanel)
        <div class="bg-white rounded-2xl border border-desa-bright p-6 shadow-xs">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-desa-dark tracking-tight">
                Profil Saya
            </h1>
        </div>
    @endif

    <x-form-alert errorMode="list" errorHeading="Terdapat kendala pada pengisian formulir:" />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-white rounded-2xl border border-desa-bright p-6 shadow-xs text-center">
                <div class="relative inline-block mx-auto mb-4">
                    @if ($user->avatar && file_exists(public_path($user->avatar)))
                        <img
                            id="avatar-preview-img{{ $idDash }}"
                            src="{{ asset($user->avatar) }}"
                            alt="Foto Profil {{ $user->name }}"
                            class="w-32 h-32 rounded-full object-cover border-2 border-desa-bright shadow-md mx-auto"
                        />
                    @else
                        <div
                            id="avatar-fallback{{ $idDash }}"
                            class="w-32 h-32 rounded-full bg-desa-dark text-white font-extrabold text-3xl flex items-center justify-center border-2 border-desa-bright shadow-md mx-auto"
                        >
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                        <img
                            id="avatar-preview-img{{ $idDash }}"
                            src=""
                            alt="Foto Profil Baru"
                            class="w-32 h-32 rounded-full object-cover border-2 border-desa-bright shadow-md mx-auto hidden"
                        />
                    @endif

                    <span
                        class="absolute bottom-1 right-1 w-6 h-6 rounded-full {{ $isAdminPanel ? 'bg-desa-action' : 'bg-emerald-600' }} border-2 border-white flex items-center justify-center text-white"
                        title="{{ $isAdminPanel ? 'Akun Aparatur / Admin' : 'Akun Terverifikasi' }}"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            @if ($isAdminPanel)
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            @else
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            @endif
                        </svg>
                    </span>
                </div>

                <h2 class="text-xl font-extrabold text-desa-dark">{{ $warga ? $warga->nama_lengkap : $user->name }}</h2>
                <p class="text-xs font-mono text-desa-muted mt-0.5">{{ $user->email }}</p>

                <div class="mt-3 flex flex-wrap items-center justify-center gap-1.5">
                    @if ($isAdminPanel)
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-desa-dark text-white">
                            Hak Akses: {{ strtoupper($user->role) }}
                        </span>
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold {{ $warga ? 'bg-emerald-100 text-emerald-950 border border-emerald-700' : 'bg-desa-soft text-desa-dark border border-desa-bright' }}">
                            {{ $warga ? 'Terhubung Data Warga' : 'Akun Sistem' }}
                        </span>
                    @else
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-desa-soft text-desa-dark border border-desa-bright">
                            Peran: Warga Desa
                        </span>
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold {{ $warga ? 'bg-emerald-100 text-emerald-950 border border-emerald-700' : 'bg-amber-100 text-amber-950 border border-amber-700' }}">
                            {{ $warga ? 'Status: Terintegrasi' : 'Belum Ditautkan' }}
                        </span>
                    @endif
                </div>

                <form action="{{ $updateRoute }}" method="POST" enctype="multipart/form-data" class="mt-6 text-left border-t border-desa-soft pt-5 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="avatar{{ $idSuffix }}" class="block text-xs font-bold text-desa-dark mb-1">
                            Pilih Foto Profil Baru
                        </label>
                        <input
                            type="file"
                            id="avatar{{ $idSuffix }}"
                            name="avatar"
                            accept="image/png, image/jpeg, image/jpg, image/webp"
                            class="w-full min-h-[44px] text-xs text-desa-dark file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border file:border-desa-bright file:text-xs file:font-bold file:bg-desa-soft file:text-desa-dark hover:file:bg-desa-bright cursor-pointer"
                        />
                    </div>

                    @if ($user->avatar && file_exists(public_path($user->avatar)))
                        <div class="flex items-center gap-2 min-h-[44px] pt-1">
                            <input
                                type="checkbox"
                                id="hapus_avatar{{ $idSuffix }}"
                                name="hapus_avatar"
                                value="1"
                                class="w-4 h-4 rounded accent-desa-action text-desa-action border border-desa-border/60 focus:ring-desa-action"
                            />
                            <label for="hapus_avatar{{ $idSuffix }}" class="text-xs font-bold text-red-600 cursor-pointer">
                                Hapus foto profil saat ini
                            </label>
                        </div>
                    @endif

                    <div>
                        <label for="email{{ $idSuffix }}" class="block text-xs font-bold text-desa-dark mb-1">
                            Alamat Email Akun <span class="text-red-600">*</span>
                        </label>
                        <input
                            type="email"
                            id="email{{ $idSuffix }}"
                            name="email"
                            value="{{ old('email', $user->email) }}"
                            required
                            class="{{ $kelasInput }}"
                        />
                    </div>

                    @if ($warga)
                        <div>
                            <label for="no_hp{{ $idSuffix }}" class="block text-xs font-bold text-desa-dark mb-1">
                                Nomor Telepon / WhatsApp
                            </label>
                            <input
                                type="text"
                                id="no_hp{{ $idSuffix }}"
                                name="no_hp"
                                value="{{ old('no_hp', $warga->no_hp) }}"
                                placeholder="Contoh: 081234567890"
                                class="{{ $kelasInput }}"
                            />
                        </div>
                    @endif

                    <div class="pt-2">
                        <x-button variant="primary" type="submit" class="w-full">
                            Simpan Perubahan Profil
                        </x-button>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-2xl border border-desa-bright p-6 shadow-xs">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-9 h-9 rounded-lg bg-desa-soft border border-desa-bright flex items-center justify-center text-desa-action shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <h2 class="text-sm font-extrabold text-desa-dark">
                        {{ $isAdminPanel ? 'Keamanan Kata Sandi' : 'Keamanan & Kata Sandi' }}
                    </h2>
                </div>

                <form action="{{ $updateRoute }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="aksi_sandi" value="1" />

                    @foreach ([
                        ['id' => 'password_lama' . $idSuffix, 'name' => 'password_lama', 'label' => 'Kata Sandi Saat Ini', 'placeholder' => 'Masukkan kata sandi lama', 'min' => null],
                        ['id' => 'password_baru' . $idSuffix, 'name' => 'password_baru', 'label' => 'Kata Sandi Baru', 'placeholder' => 'Minimal 8 karakter', 'min' => 8],
                        ['id' => 'password_baru_confirmation' . $idSuffix, 'name' => 'password_baru_confirmation', 'label' => 'Ulangi Kata Sandi Baru', 'placeholder' => 'Ketik ulang kata sandi baru', 'min' => 8],
                    ] as $sandiField)
                        <div>
                            <label for="{{ $sandiField['id'] }}" class="block text-xs font-bold text-desa-dark mb-1">
                                {{ $sandiField['label'] }} <span class="text-red-600">*</span>
                            </label>
                            <input
                                type="password"
                                id="{{ $sandiField['id'] }}"
                                name="{{ $sandiField['name'] }}"
                                required
                                @if ($sandiField['min']) minlength="{{ $sandiField['min'] }}" @endif
                                class="{{ $kelasInput }}"
                                placeholder="{{ $sandiField['placeholder'] }}"
                            />
                        </div>
                    @endforeach

                    <div class="pt-2">
                        <x-button variant="secondary" type="submit" class="w-full">
                            Perbarui Kata Sandi
                        </x-button>
                    </div>
                </form>
            </div>
        </div>

        <div class="lg:col-span-8 space-y-6">
            @if ($warga)
                <div class="bg-white rounded-2xl border border-desa-bright p-6 shadow-xs">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-desa-soft pb-4 mb-5">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-desa-soft border border-desa-bright flex items-center justify-center text-desa-action shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                                </svg>
                            </div>
                            <h2 class="text-lg font-extrabold text-desa-dark">
                                {{ $isAdminPanel ? 'Biodata Kependudukan' : 'Biodata Dasar Penduduk' }}
                            </h2>
                        </div>
                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-950 border border-emerald-700">
                            Status: {{ $warga->status_warga ?? 'Aktif' }}
                        </span>
                    </div>

                    <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach ($biodataItems as $item)
                            <div class="p-3.5 rounded-xl bg-desa-mist border border-desa-bright">
                                <dt class="text-xs font-bold text-desa-muted">{{ $item['label'] }}</dt>
                                <dd class="{{ $item['class'] }} text-desa-dark mt-0.5">{{ $item['value'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                @if ($kartuKeluarga)
                    <div class="bg-white rounded-2xl border border-desa-bright p-6 shadow-xs">
                        <div class="flex items-center gap-3 border-b border-desa-soft pb-4 mb-5">
                            <div class="w-10 h-10 rounded-xl bg-desa-soft border border-desa-bright flex items-center justify-center text-desa-action shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                            </div>
                            <h2 class="text-lg font-extrabold text-desa-dark">Data Kartu Keluarga &amp; Domisili</h2>
                        </div>

                        <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="p-3.5 rounded-xl bg-desa-mist border border-desa-bright">
                                <dt class="text-xs font-bold text-desa-muted">Nomor Kartu Keluarga</dt>
                                <dd class="text-base font-extrabold font-mono text-desa-dark mt-0.5">{{ $kartuKeluarga->no_kk }}</dd>
                            </div>

                            <div class="p-3.5 rounded-xl bg-desa-mist border border-desa-bright">
                                <dt class="text-xs font-bold text-desa-muted">Kepala Keluarga</dt>
                                <dd class="text-base font-extrabold text-desa-dark mt-0.5">{{ $kartuKeluarga->kepala_keluarga }}</dd>
                            </div>

                            @if (! $isAdminPanel)
                                <div class="p-3.5 rounded-xl bg-desa-mist border border-desa-bright">
                                    <dt class="text-xs font-bold text-desa-muted">Hubungan Dalam Keluarga</dt>
                                    <dd class="text-sm font-bold text-desa-action mt-0.5">{{ $warga->status_hubungan_keluarga }}</dd>
                                </div>

                                <div class="p-3.5 rounded-xl bg-desa-mist border border-desa-bright">
                                    <dt class="text-xs font-bold text-desa-muted">RT / RW &amp; Dusun</dt>
                                    <dd class="text-sm font-bold text-desa-dark mt-0.5">
                                        RT {{ $kartuKeluarga->rt }} / RW {{ $kartuKeluarga->rw }} &bull; {{ $kartuKeluarga->dusun }}
                                    </dd>
                                </div>
                            @endif

                            <div class="p-3.5 rounded-xl bg-desa-mist border border-desa-bright md:col-span-2">
                                <dt class="text-xs font-bold text-desa-muted">Alamat Lengkap Domisili</dt>
                                <dd class="text-sm font-bold text-desa-dark mt-0.5">
                                    @if ($isAdminPanel)
                                        {{ $kartuKeluarga->alamat }}, RT {{ $kartuKeluarga->rt }}/RW {{ $kartuKeluarga->rw }}, {{ $kartuKeluarga->dusun }}, Desa {{ $namaDesa }}, Kec. {{ $kecamatan }}, Kab. {{ $kabupaten }}
                                    @else
                                        {{ $kartuKeluarga->alamat }}, Desa {{ $namaDesa }}, Kec. {{ $kecamatan }}, Kab. {{ $kabupaten }}, {{ $provinsi }} {{ $kartuKeluarga->kode_pos ?? '57169' }}
                                    @endif
                                </dd>
                            </div>
                        </dl>

                        @if (! $isAdminPanel && $anggotaKeluarga->isNotEmpty())
                            <div class="mt-6 border-t border-desa-soft pt-5">
                                <h3 class="text-sm font-extrabold text-desa-dark mb-3">
                                    Daftar Anggota Keluarga dalam KK No. {{ $kartuKeluarga->no_kk }}
                                </h3>
                                <div class="overflow-x-auto rounded-xl border border-desa-bright">
                                    <table class="w-full text-left border-collapse">
                                        <thead>
                                            <tr class="bg-desa-soft border-b border-desa-bright text-xs font-extrabold text-desa-dark">
                                                <th class="py-2.5 px-3">No</th>
                                                <th class="py-2.5 px-3">Nama Lengkap</th>
                                                <th class="py-2.5 px-3">NIK</th>
                                                <th class="py-2.5 px-3">Hubungan</th>
                                                <th class="py-2.5 px-3">Jenis Kelamin</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-desa-soft text-xs">
                                            @foreach ($anggotaKeluarga as $idx => $anggota)
                                                <tr class="hover:bg-desa-mist/70 transition-colors {{ $anggota->id === $warga->id ? 'bg-desa-soft/60 font-bold' : '' }}">
                                                    <td class="py-2.5 px-3 font-mono">{{ $idx + 1 }}</td>
                                                    <td class="py-2.5 px-3 text-desa-dark">{{ $anggota->nama_lengkap }}</td>
                                                    <td class="py-2.5 px-3 font-mono text-desa-muted">{{ $anggota->nik }}</td>
                                                    <td class="py-2.5 px-3">{{ $anggota->status_hubungan_keluarga }}</td>
                                                    <td class="py-2.5 px-3">{{ $anggota->jenis_kelamin }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            @else
                <div class="bg-white rounded-2xl border border-desa-bright p-8 shadow-xs text-center space-y-4">
                    @if ($isAdminPanel)
                        <div class="w-16 h-16 rounded-full bg-desa-soft text-desa-action flex items-center justify-center mx-auto border border-desa-bright">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h2 class="text-xl font-extrabold text-desa-dark">
                            {{ auth()->user()->role === 'kades' ? 'Akun Kepala Desa' : 'Akun Administrator Sistem' }}
                        </h2>
                        <div class="pt-2">
                            @if (auth()->user()->role === 'admin')
                                <x-button variant="secondary" href="{{ route('admin.kependudukan.user.index') }}">
                                    Buka Pengaturan Akun Pengguna
                                </x-button>
                            @else
                                <x-button variant="secondary" href="{{ route('admin.surat.index', ['status' => 'diproses']) }}">
                                    Buka Antrean Pengesahan E-Surat
                                </x-button>
                            @endif
                        </div>
                    @else
                        <div class="w-16 h-16 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center mx-auto border border-amber-300">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <h2 class="text-xl font-extrabold text-desa-dark">Akun Belum Terhubung dengan Data Warga</h2>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const avatarInput = document.getElementById('avatar{{ $idSuffix }}');
        const previewImg = document.getElementById('avatar-preview-img{{ $idDash }}');
        const fallbackAvatar = document.getElementById('avatar-fallback{{ $idDash }}');

        if (avatarInput && previewImg) {
            avatarInput.addEventListener('change', function () {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        previewImg.src = e.target.result;
                        previewImg.classList.remove('hidden');
                        if (fallbackAvatar) {
                            fallbackAvatar.classList.add('hidden');
                        }
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    });
</script>
