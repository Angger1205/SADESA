<div class="bg-white rounded-2xl border border-desa-bright p-6 space-y-4 shadow-xs">
    <div class="pb-3 border-b border-desa-soft">
        <span class="inline-block px-2.5 py-0.5 rounded bg-red-700 text-white text-xs font-bold mb-1">
            {{ $badge }}
        </span>
        <h3 class="text-base font-extrabold text-desa-dark">
            {{ $heading }}
        </h3>
    </div>

    <form action="{{ route('admin.surat.keputusan', $surat->id) }}" method="POST" class="space-y-4">
        @csrf
        <input type="hidden" name="keputusan" value="tolak" />

        <div>
            <label for="{{ $inputId }}" class="block text-xs font-bold text-desa-dark mb-1">
                {{ $label }} <span class="text-red-700">*</span>
            </label>
            <textarea
                id="{{ $inputId }}"
                name="alasan_penolakan"
                rows="3"
                required
                placeholder="{{ $placeholder }}"
                class="w-full p-3 rounded-lg bg-desa-mist border border-desa-border/60 text-sm text-desa-dark"
            >{{ $defaultValue ?? '' }}</textarea>
        </div>

        <button
            type="submit"
            class="w-full min-h-[44px] px-5 py-2.5 rounded-xl bg-red-700 text-white font-extrabold text-sm hover:bg-red-900 transition-colors cursor-pointer"
        >
            Tolak Permohonan Surat
        </button>
    </form>
</div>
