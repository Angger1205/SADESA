@php
    $step2Selesai = in_array($surat->status, ['diproses', 'disetujui', 'selesai']);
    $step2Aktif = $surat->status === 'pending';
    $step3Selesai = in_array($surat->status, ['disetujui', 'selesai']);
    $step3Aktif = $surat->status === 'diproses';
@endphp

<div class="bg-white rounded-2xl border border-desa-bright p-4 sm:p-5 shadow-xs">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
        <div class="p-3.5 rounded-xl border flex items-center gap-3 bg-emerald-50 border-emerald-500 text-emerald-950">
            <div class="w-8 h-8 rounded-full bg-emerald-700 text-white flex items-center justify-center font-bold text-xs shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            </div>
            <div>
                <span class="text-xs font-bold text-emerald-800">Tahap 1 &bull; Selesai</span>
                <h4 class="text-xs font-extrabold">Pengajuan Mandiri Warga</h4>
            </div>
        </div>

        <div class="p-3.5 rounded-xl border flex items-center gap-3 {{ $step2Selesai ? 'bg-emerald-50 border-emerald-500 text-emerald-950' : ($step2Aktif ? 'bg-amber-50 border-amber-500 text-amber-950' : 'bg-desa-mist border-desa-bright text-desa-muted') }}">
            <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs shrink-0 {{ $step2Selesai ? 'bg-emerald-700 text-white' : ($step2Aktif ? 'bg-amber-600 text-white' : 'bg-desa-soft text-desa-dark') }}">
                @if ($step2Selesai)
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                @else
                    2
                @endif
            </div>
            <div>
                <span class="text-xs font-bold {{ $step2Selesai ? 'text-emerald-800' : ($step2Aktif ? 'text-amber-800' : 'text-desa-muted') }}">
                    {{ $step2Selesai ? 'Tahap 2 • Terverifikasi' : ($step2Aktif ? 'Tahap 2 • Sedang Diperiksa' : 'Tahap 2') }}
                </span>
                <h4 class="text-xs font-extrabold">Verifikasi Berkas</h4>
            </div>
        </div>

        <div class="p-3.5 rounded-xl border flex items-center gap-3 {{ $step3Selesai ? 'bg-emerald-50 border-emerald-500 text-emerald-950' : ($step3Aktif ? 'bg-desa-soft border-desa-action text-desa-dark ring-2 ring-desa-action/20' : 'bg-desa-mist border-desa-bright text-desa-muted') }}">
            <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs shrink-0 {{ $step3Selesai ? 'bg-emerald-700 text-white' : ($step3Aktif ? 'bg-desa-action text-white' : 'bg-desa-soft text-desa-dark') }}">
                @if ($step3Selesai)
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                @else
                    3
                @endif
            </div>
            <div>
                <span class="text-xs font-bold {{ $step3Selesai ? 'text-emerald-800' : ($step3Aktif ? 'text-desa-action' : 'text-desa-muted') }}">
                    {{ $step3Selesai ? 'Tahap 3 • Disahkan' : ($step3Aktif ? 'Tahap 3 • Siap Disahkan' : 'Tahap 3') }}
                </span>
                <h4 class="text-xs font-extrabold">Pengesahan Kades</h4>
            </div>
        </div>
    </div>
</div>
