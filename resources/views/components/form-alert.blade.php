@props([
    'errorMode' => 'summary',
    'errorHeading' => 'Data belum dapat disimpan. Periksa isian yang ditandai pada formulir di bawah.',
    'showErrors' => true,
])

@php
    $pesanSukses = session('sukses') ?? session('success');
    $pesanGagal = session('gagal') ?? session('error');
@endphp

@if ($pesanSukses)
    <div class="rounded-xl border border-emerald-500 bg-emerald-50 p-4 text-emerald-950 text-sm font-semibold flex items-center gap-3" role="status">
        <svg class="w-5 h-5 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span>{{ $pesanSukses }}</span>
    </div>
@endif

@if ($pesanGagal)
    <div class="rounded-xl border border-red-500 bg-red-50 p-4 text-red-950 text-sm font-semibold" role="alert">
        {{ $pesanGagal }}
    </div>
@endif

@if ($showErrors && $errors->any())
    <div class="rounded-xl border border-red-500 bg-red-50 p-4 text-red-950 text-sm font-semibold" role="alert">
        @if ($errorMode === 'list')
            @if ($errorHeading)
                <p class="font-bold mb-1.5">{{ $errorHeading }}</p>
            @endif
            <ul class="list-disc list-inside text-xs font-semibold space-y-0.5">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        @else
            {{ $errorHeading }}
        @endif
    </div>
@endif
