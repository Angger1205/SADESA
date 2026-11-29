<article class="bg-white rounded-2xl border {{ $utama ? 'border-desa-action border-t-4 border-t-desa-action' : 'border-desa-bright' }} shadow-xs hover:shadow-md hover:border-desa-action transition-all overflow-hidden">
    <div class="p-4 flex items-center gap-4">
        @if ($a->foto_url)
            <img src="{{ $a->foto_url }}" alt="Foto {{ $a->nama }}" loading="lazy" class="w-16 h-20 object-cover rounded-xl border border-desa-bright shrink-0" />
        @else
            <div class="w-16 h-20 rounded-xl bg-desa-soft text-desa-dark border border-desa-bright shrink-0 flex items-center justify-center text-xl font-extrabold" aria-hidden="true">{{ $a->inisial }}</div>
        @endif

        <div class="min-w-0 space-y-1">
            <span class="inline-block px-2.5 py-0.5 rounded-md bg-desa-soft text-desa-action text-xs font-extrabold">
                {{ $a->jabatan }}
            </span>
            <h3 class="text-base font-extrabold text-desa-dark leading-snug">{{ $a->nama }}</h3>
            @if ($a->nip_niap)
                <p class="text-xs text-desa-muted font-mono">NIP/NIAP {{ $a->nip_niap }}</p>
            @endif
        </div>
    </div>

    @if ($a->tupoksi || $a->pendidikan_terakhir || $a->no_sk)
        <details class="border-t border-desa-soft group">
            <summary class="flex items-center justify-between gap-2 min-h-[44px] px-4 py-2 bg-desa-mist text-sm font-bold text-desa-dark cursor-pointer select-none hover:bg-desa-soft transition-colors">
                <span>Tugas pokok &amp; fungsi</span>
                <svg class="w-4 h-4 text-desa-action transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                </svg>
            </summary>
            <div class="p-4 space-y-3 text-sm text-desa-dark bg-white">
                @if ($a->tupoksi)
                    <p class="leading-relaxed whitespace-pre-line">{{ $a->tupoksi }}</p>
                @endif
                @if ($a->pendidikan_terakhir || $a->no_sk)
                    <dl class="grid grid-cols-1 gap-2 text-xs pt-2 border-t border-desa-soft">
                        @if ($a->pendidikan_terakhir)
                            <div><dt class="font-bold text-desa-muted">Pendidikan terakhir</dt><dd class="font-semibold text-desa-dark">{{ $a->pendidikan_terakhir }}</dd></div>
                        @endif
                        @if ($a->no_sk)
                            <div><dt class="font-bold text-desa-muted">Nomor SK pengangkatan</dt><dd class="font-semibold font-mono text-desa-dark">{{ $a->no_sk }}</dd></div>
                        @endif
                    </dl>
                @endif
            </div>
        </details>
    @endif
</article>
