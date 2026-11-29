@php
    $namaHari = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
    $hariIni = \Illuminate\Support\Carbon::parse(\App\Models\Agenda::hariIni());
    $adalahBulanIni = $bulan->isSameMonth($hariIni);
    $awalKosong = $bulan->copy()->startOfMonth()->dayOfWeekIso - 1;
    $jumlahHari = $bulan->daysInMonth;
    $bulanSebelumnya = $bulan->copy()->subMonthNoOverflow()->format('Y-m');
    $bulanBerikutnya = $bulan->copy()->addMonthNoOverflow()->format('Y-m');

    $kelasStatus = [
        'Akan Datang' => 'bg-desa-soft text-desa-dark border-desa-action',
        'Berlangsung' => 'bg-emerald-100 text-emerald-950 border-emerald-700',
        'Selesai' => 'bg-desa-mist text-desa-muted border-desa-bright',
    ];
@endphp

<x-app-layout title="Agenda Kegiatan Desa" activeNav="agenda">
    <x-section-wrapper bgVariant="mist">
        <div class="space-y-8">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-desa-dark tracking-tight">Agenda Kegiatan Desa</h1>
                <p class="mt-2 text-sm sm:text-base text-desa-muted leading-relaxed">
                    Jadwal rapat warga, posyandu, peringatan hari besar, dan kegiatan desa lainnya, baik yang akan datang maupun yang sudah selesai.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 items-start">
                <section aria-labelledby="judul-kalender" class="lg:col-span-2 bg-white rounded-2xl border border-desa-bright overflow-hidden shadow-xs">
                    <div class="flex items-center justify-between gap-2 bg-desa-soft border-b border-desa-bright px-3 py-2">
                        <a
                            href="{{ route('informasi.agenda.index', ['bulan' => $bulanSebelumnya]) }}"
                            class="inline-flex items-center justify-center min-h-[44px] min-w-[44px] rounded-lg text-sm font-bold text-desa-dark hover:bg-desa-bright"
                            aria-label="Bulan sebelumnya"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                        </a>
                        <h2 id="judul-kalender" class="text-base font-extrabold text-desa-dark text-center">
                            {{ $bulan->locale('id')->translatedFormat('F Y') }}
                        </h2>
                        <a
                            href="{{ route('informasi.agenda.index', ['bulan' => $bulanBerikutnya]) }}"
                            class="inline-flex items-center justify-center min-h-[44px] min-w-[44px] rounded-lg text-sm font-bold text-desa-dark hover:bg-desa-bright"
                            aria-label="Bulan berikutnya"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>

                    <div class="p-3">
                        <div class="grid grid-cols-7 text-center text-xs font-bold text-desa-muted mb-1">
                            @foreach ($namaHari as $hari)
                                <div class="py-1.5">{{ $hari }}</div>
                            @endforeach
                        </div>
                        <div class="grid grid-cols-7 gap-1">
                            @for ($i = 0; $i < $awalKosong; $i++)
                                <div aria-hidden="true"></div>
                            @endfor
                            @for ($hari = 1; $hari <= $jumlahHari; $hari++)
                                @php
                                    $adaAgenda = $penandaKalender[$hari] ?? 0;
                                    $hariIniSel = $adalahBulanIni && $hari === $hariIni->day;
                                @endphp
                                <div
                                    class="relative flex flex-col items-center justify-center min-h-[44px] rounded-lg text-sm font-bold tabular-nums
                                        {{ $hariIniSel ? 'border-2 border-desa-dark' : ($adaAgenda ? 'border border-desa-action' : 'border border-transparent') }}
                                        {{ $adaAgenda ? 'bg-desa-soft text-desa-dark font-extrabold' : 'text-desa-dark' }}"
                                >
                                    <span>{{ $hari }}</span>
                                    @if ($adaAgenda)
                                        <span class="w-1.5 h-1.5 rounded-full bg-desa-action mt-0.5" aria-hidden="true"></span>
                                        <span class="sr-only">, {{ $adaAgenda }} agenda</span>
                                    @endif
                                </div>
                            @endfor
                        </div>
                        <p class="mt-3 text-xs font-semibold text-desa-muted">
                            Tanggal bertitik biru memiliki agenda. Kotak bergaris tebal menandai hari ini.
                        </p>
                    </div>
                </section>

                <div class="lg:col-span-3 space-y-8">
                    <section aria-labelledby="judul-agenda-bulan" class="space-y-4">
                        <h2 id="judul-agenda-bulan" class="text-lg font-extrabold text-desa-dark">
                            Agenda bulan {{ $bulan->locale('id')->translatedFormat('F Y') }}
                        </h2>

                        @if ($agendasBulan->isEmpty())
                            <x-ui-state
                                type="empty"
                                title="Tidak ada agenda pada bulan ini"
                                message="Gunakan tombol panah pada kalender untuk melihat bulan lain."
                            />
                        @else
                            <ol class="space-y-4">
                                @foreach ($agendasBulan as $agenda)
                                    @php $status = $agenda->status_tampil; @endphp
                                    <li class="bg-white rounded-2xl border border-desa-bright shadow-xs overflow-hidden">
                                        <div class="flex flex-col sm:flex-row">
                                            <div class="w-full sm:w-48 md:w-52 shrink-0 relative bg-desa-soft border-b sm:border-b-0 sm:border-r border-desa-bright overflow-hidden">
                                                @if ($agenda->poster_url)
                                                    <button
                                                        type="button"
                                                        data-buka-poster="{{ $agenda->poster_url }}"
                                                        data-judul-poster="{{ $agenda->judul_agenda }}"
                                                        aria-label="Lihat poster penuh: {{ $agenda->judul_agenda }}"
                                                        class="group relative block w-full h-full aspect-video sm:aspect-auto sm:min-h-[190px] cursor-pointer focus:outline-none"
                                                    >
                                                        <img
                                                            src="{{ $agenda->poster_url }}"
                                                            alt="Poster kegiatan {{ $agenda->judul_agenda }}"
                                                            loading="lazy"
                                                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
                                                        />
                                                        <span class="absolute top-3 left-3 inline-flex flex-col items-center px-2.5 py-1.5 rounded-xl bg-white/95 backdrop-blur-xs border border-desa-bright text-desa-dark shadow-xs leading-tight">
                                                            <span class="text-xl font-extrabold leading-none tabular-nums">{{ $agenda->tanggal_mulai->day }}</span>
                                                            <span class="text-xs font-bold">{{ $agenda->tanggal_mulai->locale('id')->translatedFormat('M Y') }}</span>
                                                        </span>
                                                    </button>
                                                @else
                                                    <div class="w-full h-full min-h-[170px] sm:min-h-[190px] flex flex-col items-center justify-center gap-1.5 px-4 text-center text-desa-muted">
                                                        <svg class="w-7 h-7 text-desa-action/75" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                        </svg>
                                                        <span class="text-2xl font-extrabold leading-none tabular-nums text-desa-dark">{{ $agenda->tanggal_mulai->day }}</span>
                                                        <span class="text-xs font-bold">{{ $agenda->tanggal_mulai->locale('id')->translatedFormat('M Y') }}</span>
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="p-5 flex-1 min-w-0 flex flex-col justify-between">
                                                <div>
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold border {{ $kelasStatus[$status] }}">{{ $status }}</span>
                                                        <span class="text-xs font-bold text-desa-muted">
                                                            {{ $agenda->tanggal_mulai->locale('id')->translatedFormat('d F Y') }}
                                                            @if ($agenda->tanggal_selesai && ! $agenda->tanggal_selesai->isSameDay($agenda->tanggal_mulai))
                                                                s.d. {{ $agenda->tanggal_selesai->locale('id')->translatedFormat('d F Y') }}
                                                            @endif
                                                        </span>
                                                    </div>

                                                    <h3 class="mt-2.5 text-lg font-extrabold text-desa-dark leading-snug">{{ $agenda->judul_agenda }}</h3>

                                                    <dl class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-1 text-sm">
                                                        <div class="flex gap-2">
                                                            <dt class="font-bold text-desa-dark">Lokasi:</dt>
                                                            <dd class="text-desa-muted">{{ $agenda->lokasi }}</dd>
                                                        </div>
                                                        @if ($agenda->jam_tampil)
                                                            <div class="flex gap-2">
                                                                <dt class="font-bold text-desa-dark">Waktu:</dt>
                                                                <dd class="text-desa-muted">{{ $agenda->jam_tampil }}</dd>
                                                            </div>
                                                        @endif
                                                        @if ($agenda->koordinator)
                                                            <div class="flex gap-2 sm:col-span-2">
                                                                <dt class="font-bold text-desa-dark">Penanggung jawab:</dt>
                                                                <dd class="text-desa-muted">{{ $agenda->koordinator }}</dd>
                                                            </div>
                                                        @endif
                                                    </dl>

                                                    @if ($agenda->deskripsi)
                                                        <p class="mt-3 text-sm text-desa-dark leading-relaxed">{{ $agenda->deskripsi }}</p>
                                                    @endif
                                                </div>

                                                @if ($agenda->poster_url)
                                                    <div class="mt-3 pt-2 border-t border-desa-soft">
                                                        <button
                                                            type="button"
                                                            data-buka-poster="{{ $agenda->poster_url }}"
                                                            data-judul-poster="{{ $agenda->judul_agenda }}"
                                                            class="inline-flex items-center min-h-[44px] text-sm font-bold text-desa-action hover:underline cursor-pointer"
                                                        >
                                                            Lihat poster penuh
                                                        </button>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ol>

                            {{ $agendasBulan->links() }}
                        @endif
                    </section>

                    @if ($akanDatang->isNotEmpty())
                        <section aria-labelledby="judul-akan-datang" class="bg-white rounded-2xl border border-desa-bright shadow-xs overflow-hidden">
                            <h2 id="judul-akan-datang" class="bg-desa-soft border-b border-desa-bright px-5 py-3 text-base font-extrabold text-desa-dark">
                                Agenda terdekat
                            </h2>
                            <ul class="divide-y divide-desa-soft">
                                @foreach ($akanDatang as $agenda)
                                    <li>
                                        <a
                                            href="{{ route('informasi.agenda.index', ['bulan' => $agenda->tanggal_mulai->format('Y-m')]) }}"
                                            class="px-5 py-3 min-h-[44px] flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1 hover:bg-desa-mist transition-colors"
                                        >
                                            <span class="font-bold text-desa-dark">{{ $agenda->judul_agenda }}</span>
                                            <span class="text-sm font-semibold text-desa-muted">
                                                {{ $agenda->tanggal_mulai->locale('id')->translatedFormat('d F Y') }}
                                                @if ($agenda->jam_mulai) &bull; {{ substr($agenda->jam_mulai, 0, 5) }} WIB @endif
                                            </span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif
                </div>
            </div>
        </div>
    </x-section-wrapper>

    <dialog
        id="modal-poster-agenda"
        aria-labelledby="judul-modal-poster-agenda"
        class="sadesa-modal m-auto w-[min(48rem,94vw)] max-h-[90vh] rounded-2xl border border-desa-bright p-0 text-desa-dark backdrop:bg-desa-dark/50 backdrop:backdrop-blur-[2px]"
    >
        <div class="flex items-center justify-between gap-4 bg-desa-soft border-b border-desa-bright px-5 py-3 sticky top-0">
            <h3 id="judul-modal-poster-agenda" class="text-base sm:text-lg font-extrabold text-desa-dark truncate">
                Poster Kegiatan
            </h3>
            <button
                type="button"
                id="tutup-modal-poster-agenda"
                class="inline-flex items-center justify-center min-h-[44px] px-4 rounded-lg bg-white text-desa-dark border border-desa-bright text-sm font-bold hover:bg-desa-bright cursor-pointer shrink-0"
            >
                Tutup
            </button>
        </div>
        <div class="p-4 sm:p-5 bg-white flex items-center justify-center overflow-y-auto">
            <img id="img-modal-poster-agenda" src="" alt="" class="max-h-[72vh] w-auto rounded-xl border border-desa-bright object-contain" />
        </div>
    </dialog>

    <script>
        (function () {
            const modal = document.getElementById('modal-poster-agenda');
            const modalImg = document.getElementById('img-modal-poster-agenda');
            const modalTitle = document.getElementById('judul-modal-poster-agenda');
            const closeBtn = document.getElementById('tutup-modal-poster-agenda');
            if (!modal || !modalImg || !modalTitle) return;

            document.querySelectorAll('[data-buka-poster]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const src = btn.getAttribute('data-buka-poster');
                    const judul = btn.getAttribute('data-judul-poster') || 'Poster Kegiatan';
                    if (!src) return;
                    modalImg.src = src;
                    modalImg.alt = 'Poster ' + judul;
                    modalTitle.textContent = judul;
                    if (typeof modal.showModal === 'function') {
                        modal.showModal();
                    }
                });
            });

            if (closeBtn) {
                closeBtn.addEventListener('click', function () {
                    modal.close();
                });
            }

            modal.addEventListener('click', function (e) {
                if (e.target === modal) {
                    modal.close();
                }
            });
        })();
    </script>
</x-app-layout>
