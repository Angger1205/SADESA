<?php

use App\Models\Aparatur;
use App\Models\JenisSurat;
use App\Models\KartuKeluarga;
use App\Models\Pengaduan;
use App\Models\SuratPengantar;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function buatWargaDenganKk(string $nik = '3311121505850001'): array
{
    $kk = KartuKeluarga::create([
        'no_kk' => '3311121505080001',
        'kepala_keluarga' => 'Budi Santoso',
        'alamat' => 'Jl. Ahmad Yani RT 02 RW 01',
        'dusun' => 'Dusun Pabelan',
        'rt' => '02',
        'rw' => '01',
        'kode_pos' => '57169',
    ]);

    $warga = Warga::create([
        'kartu_keluarga_id' => $kk->id,
        'nik' => $nik,
        'nama_lengkap' => 'Budi Santoso',
        'jenis_kelamin' => 'Laki-laki',
        'tempat_lahir' => 'Sukoharjo',
        'tanggal_lahir' => '1985-05-15',
        'agama' => 'Islam',
        'status_perkawinan' => 'Kawin',
        'status_hubungan_keluarga' => 'Kepala Keluarga',
        'status_warga' => 'Aktif',
    ]);

    return [$kk, $warga];
}

test('lacak pengaduan menerima huruf kecil dan spasi berlebih', function () {
    Pengaduan::create([
        'kode_pengaduan' => 'ADU-202611-001',
        'nama_pelapor' => 'Budi Santoso',
        'no_hp' => '081234567890',
        'kategori' => 'Infrastruktur',
        'judul_pengaduan' => 'Lampu Jalan Mati',
        'isi_pengaduan' => 'Mohon perbaikan lampu penerangan jalan.',
        'status' => 'selesai',
        'is_anonim' => false,
    ]);

    $response = $this->get('/pengaduan/lacak?kode=%20adu-202611-001%20');

    $response->assertStatus(200);
    $response->assertSee('ADU-202611-001');
    $response->assertSee('Lampu Jalan Mati');
});

test('pengajuan surat tanpa jenis surat aktif mengembalikan validasi form bukan 404', function () {
    [, $warga] = buatWargaDenganKk();
    $userWarga = User::create([
        'warga_id' => $warga->id,
        'name' => 'Budi Santoso',
        'email' => 'budi@warga.id',
        'password' => 'password',
        'role' => 'warga',
    ]);

    $response = $this->actingAs($userWarga)
        ->from('/warga/surat/buat')
        ->post('/warga/surat/kirim', [
            'jenis_surat_id' => '',
            'keperluan' => 'Persyaratan administrasi bank',
        ]);

    $response->assertRedirect('/warga/surat/buat');
    $response->assertSessionHasErrors(['jenis_surat_id']);
});

test('surat berstatus disetujui menolak perubahan status lewat verifikasi atau tolak', function () {
    [, $warga] = buatWargaDenganKk();
    $admin = User::create([
        'name' => 'Admin Desa',
        'email' => 'admin@sadesa.id',
        'password' => 'password',
        'role' => 'admin',
    ]);

    $jenis = JenisSurat::create([
        'kategori' => 'Kategori A: Kependudukan & Catatan Sipil',
        'kode_surat' => '470',
        'nama_surat' => 'Surat Keterangan Domisili',
        'is_aktif' => true,
    ]);

    $surat = SuratPengantar::create([
        'nomor_surat' => '470/001/DS-PBL/XI/2026',
        'warga_id' => $warga->id,
        'jenis_surat_id' => $jenis->id,
        'keperluan' => 'Administrasi domisili',
        'status' => 'disetujui',
        'tipe_ttd' => 'qrcode',
    ]);

    $this->actingAs($admin)
        ->post("/admin/surat/{$surat->id}/verifikasi", [
            'nomor_surat' => '470/001/DS-PBL/XI/2026',
            'tipe_ttd' => 'qrcode',
        ])
        ->assertSessionHas('gagal');

    $this->actingAs($admin)
        ->post("/admin/surat/{$surat->id}/tolak", [
            'alasan_penolakan' => 'Dibatalkan paksa',
        ])
        ->assertSessionHas('gagal');

    expect($surat->fresh()->status)->toBe('disetujui');
});

test('mengubah peran akun warga menjadi admin otomatis mengosongkan warga_id', function () {
    [, $warga] = buatWargaDenganKk();
    $admin = User::create([
        'name' => 'Admin Utama',
        'email' => 'admin@sadesa.id',
        'password' => 'password',
        'role' => 'admin',
    ]);
    $akun = User::create([
        'warga_id' => $warga->id,
        'name' => 'Budi Santoso',
        'email' => 'budi@warga.id',
        'password' => 'password',
        'role' => 'warga',
    ]);

    $this->actingAs($admin)
        ->put("/admin/kependudukan/pengguna/{$akun->id}", [
            'name' => 'Budi Santoso',
            'email' => 'budi@warga.id',
            'role' => 'admin',
            'warga_id' => $warga->id,
        ])
        ->assertRedirect('/admin/kependudukan/pengguna');

    $akunSegar = $akun->fresh();
    expect($akunSegar->role)->toBe('admin');
    expect($akunSegar->warga_id)->toBeNull();
});

test('update jenis surat menjaga syarat tambahan saat tidak dikirim dan bisa mengosongkan deskripsi', function () {
    $admin = User::create([
        'name' => 'Admin Desa',
        'email' => 'admin@sadesa.id',
        'password' => 'password',
        'role' => 'admin',
    ]);

    $jenis = JenisSurat::create([
        'kategori' => 'Kategori B: Sosial, Ekonomi & Pekerjaan',
        'kode_surat' => '503',
        'nama_surat' => 'Surat Keterangan Usaha',
        'deskripsi_kegunaan' => 'Deskripsi lama',
        'deskripsi' => 'Deskripsi lama',
        'syarat_tambahan' => [['name' => 'foto_usaha', 'label' => 'Foto Usaha', 'required' => true]],
        'is_aktif' => true,
    ]);

    $this->actingAs($admin)
        ->put("/admin/surat/penambahan-jenis-surat/{$jenis->id}", [
            'kategori' => 'Kategori B: Sosial, Ekonomi & Pekerjaan',
            'kode_surat' => '503',
            'nama_surat' => 'Surat Keterangan Usaha',
            'deskripsi_kegunaan' => '',
            'is_aktif' => '1',
        ])
        ->assertRedirect('/admin/surat/penambahan-jenis-surat');

    $jenisSegar = $jenis->fresh();
    expect($jenisSegar->deskripsi_kegunaan)->toBeNull();
    expect($jenisSegar->syarat_tambahan)->toHaveCount(1);
});

test('hapus aparatur yang terhubung di kolom aparatur_id hanya menonaktifkan tanpa menghapus data', function () {
    [, $warga] = buatWargaDenganKk();
    $admin = User::create([
        'name' => 'Admin Desa',
        'email' => 'admin@sadesa.id',
        'password' => 'password',
        'role' => 'admin',
    ]);
    $aparatur = Aparatur::create([
        'nama' => 'Sujatno, S.Sos.',
        'jabatan' => 'Kepala Desa',
        'urutan' => 1,
        'status_aktif' => true,
    ]);
    $jenis = JenisSurat::create([
        'kategori' => 'Kategori A: Kependudukan & Catatan Sipil',
        'kode_surat' => '470',
        'nama_surat' => 'Surat Domisili',
        'is_aktif' => true,
    ]);

    SuratPengantar::create([
        'warga_id' => $warga->id,
        'jenis_surat_id' => $jenis->id,
        'aparatur_id' => $aparatur->id,
        'ttd_aparatur_id' => null,
        'keperluan' => 'Administrasi',
        'status' => 'disetujui',
        'tipe_ttd' => 'qrcode',
    ]);

    $this->actingAs($admin)
        ->delete("/admin/profil-desa/aparatur/{$aparatur->id}")
        ->assertRedirect('/admin/profil-desa/aparatur');

    $aparaturSegar = $aparatur->fresh();
    expect($aparaturSegar)->not->toBeNull();
    expect($aparaturSegar->status_aktif)->toBeFalse();
});

test('admin pertama tidak dapat diubah atau dihapus tetapi admin kedua bisa', function () {
    $adminPertama = User::create([
        'name' => 'Admin Utama',
        'email' => 'admin1@sadesa.id',
        'password' => 'password',
        'role' => 'admin',
    ]);
    $adminKedua = User::create([
        'name' => 'Admin Kedua',
        'email' => 'admin2@sadesa.id',
        'password' => 'password',
        'role' => 'admin',
    ]);

    $this->actingAs($adminKedua)
        ->get("/admin/kependudukan/pengguna/{$adminPertama->id}/edit")
        ->assertRedirect('/admin/kependudukan/pengguna')
        ->assertSessionHas('gagal');

    $this->actingAs($adminKedua)
        ->put("/admin/kependudukan/pengguna/{$adminPertama->id}", [
            'name' => 'Diretas',
            'email' => 'admin1@sadesa.id',
            'role' => 'warga',
        ])
        ->assertRedirect('/admin/kependudukan/pengguna')
        ->assertSessionHas('gagal');

    $this->actingAs($adminKedua)
        ->delete("/admin/kependudukan/pengguna/{$adminPertama->id}")
        ->assertRedirect('/admin/kependudukan/pengguna')
        ->assertSessionHas('gagal');

    expect($adminPertama->fresh()->name)->toBe('Admin Utama');

    $this->actingAs($adminPertama)
        ->get("/admin/kependudukan/pengguna/{$adminKedua->id}/edit")
        ->assertStatus(200);

    $this->actingAs($adminPertama)
        ->put("/admin/kependudukan/pengguna/{$adminKedua->id}", [
            'name' => 'Admin Kedua Diperbarui',
            'email' => 'admin2@sadesa.id',
            'role' => 'admin',
        ])
        ->assertRedirect('/admin/kependudukan/pengguna')
        ->assertSessionHas('sukses');

    expect($adminKedua->fresh()->name)->toBe('Admin Kedua Diperbarui');
});

test('login admin dan kades langsung diarahkan ke beranda', function () {
    User::create([
        'name' => 'Admin Desa',
        'email' => 'admin@sadesa.id',
        'password' => 'password',
        'role' => 'admin',
    ]);
    User::create([
        'name' => 'Kepala Desa',
        'email' => 'kades@sadesa.id',
        'password' => 'password',
        'role' => 'kades',
    ]);

    $this->post('/login', [
        'email' => 'admin@sadesa.id',
        'password' => 'password',
    ])->assertRedirect('/');

    $this->post('/logout');

    $this->post('/login', [
        'email' => 'kades@sadesa.id',
        'password' => 'password',
    ])->assertRedirect('/');
});
