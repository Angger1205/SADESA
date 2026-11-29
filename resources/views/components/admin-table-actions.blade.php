@props([
    'detail' => null,
    'editHref' => null,
    'editTitle' => null,
    'deleteAction' => null,
    'deleteConfirm' => 'Hapus data ini secara permanen?',
])

<div class="flex flex-nowrap items-center justify-end gap-1.5 whitespace-nowrap">
    @if ($detail)
        <button
            type="button"
            data-detail-trigger
            data-detail="{{ json_encode($detail) }}"
            class="min-h-[40px] inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white text-desa-dark border border-desa-bright text-xs font-bold hover:border-desa-action hover:bg-desa-soft hover:text-desa-action transition-colors whitespace-nowrap cursor-pointer"
        >
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
            <span>Detail</span>
        </button>
    @endif

    @if ($editHref)
        <a
            href="{{ $editHref }}"
            @if ($editTitle) title="{{ $editTitle }}" @endif
            class="min-h-[40px] inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-desa-action text-white border border-desa-action text-xs font-bold hover:bg-desa-dark hover:border-desa-dark shadow-xs transition-colors whitespace-nowrap"
        >
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
            <span>Ubah</span>
        </a>
    @endif

    {{ $slot }}

    @if ($deleteAction)
        <form
            action="{{ $deleteAction }}"
            method="POST"
            class="inline-flex"
            onsubmit='return confirm({!! json_encode($deleteConfirm, JSON_HEX_APOS | JSON_HEX_TAG | JSON_HEX_AMP) !!})'
        >
            @csrf
            @method('DELETE')
            <button
                type="submit"
                class="min-h-[40px] inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white text-red-700 border border-red-300 text-xs font-bold hover:bg-red-600 hover:text-white hover:border-red-600 transition-colors whitespace-nowrap cursor-pointer"
            >
                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                <span>Hapus</span>
            </button>
        </form>
    @endif
</div>
