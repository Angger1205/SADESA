<x-app-layout :title="'Profil Saya - Desa ' . ($profil->nama_desa ?? 'Pabelan')" activeNav="profil-saya">
    <x-section-wrapper bgVariant="mist">
        @include('partials.profil-akun', [
            'updateRoute' => route('warga.profil.update'),
            'isAdminPanel' => false,
            'profil' => $profil,
            'user' => $user,
            'warga' => $warga,
            'kartuKeluarga' => $kartuKeluarga,
            'anggotaKeluarga' => $anggotaKeluarga,
        ])
    </x-section-wrapper>
</x-app-layout>
