<x-admin-layout :title="'Profil Saya'" activeMenu="profil-saya">
    @include('partials.profil-akun', [
        'updateRoute' => route('admin.profil.saya.update'),
        'isAdminPanel' => true,
        'profil' => $profil,
        'user' => $user,
        'warga' => $warga,
        'kartuKeluarga' => $kartuKeluarga,
    ])
</x-admin-layout>
