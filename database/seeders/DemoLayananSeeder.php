<?php

namespace Database\Seeders;

use App\Models\Aparatur;
use App\Models\JenisSurat;
use App\Models\Pengaduan;
use App\Models\SuratPengantar;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Database\Seeder;

class DemoLayananSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $kadesUser = User::where('role', 'kades')->first();
        $kadesAparatur = Aparatur::where('jabatan', 'like', '%Kepala Desa%')->orderBy('urutan')->first()
            ?? Aparatur::orderBy('urutan')->first();
        $sekdesAparatur = Aparatur::where('jabatan', 'like', '%Sekretaris Desa%')->orderBy('urutan')->first()
            ?? $kadesAparatur;

        $wargaBudi = Warga::where('nik', '3311121505850001')->first() ?? Warga::first();
        $wargaHeri = Warga::where('nik', '3311121803830005')->first() ?? $wargaBudi;
        $wargaSlamet = Warga::where('nik', '3311121107780008')->first() ?? $wargaBudi;
        $wargaAhmad = Warga::where('nik', '3311122309890011')->first() ?? $wargaBudi;
        $wargaYuni = Warga::where('nik', '3311124607800017')->first() ?? $wargaBudi;

        // =========================================================================
        // 1. DATA DEMO PERMOHONAN E-SURAT (Melengkapi semua status antrean)
        // =========================================================================
        if ($wargaBudi) {
            $jenis = JenisSurat::all()->keyBy('kode_surat');

            $daftarPermohonan = [
                [
                    'kode' => '470',
                    'warga' => $wargaHeri,
                    'status' => 'disetujui',
                    'nomor_surat' => '470/002/DS-PBL/XI/2026',
                    'qr_token' => 'pabelan-domisili-2026-002-valid-token',
                    'keperluan' => 'Persyaratan Administrasi Mutasi Sekolah Anak di Kartasura',
                    'data_tambahan' => [
                        'status_tempat_tinggal' => 'Milik Sendiri',
                        'alamat_domisili_sekarang' => 'Jl. Garuda Mas RT 01 RW 02 Dusun Mendungan, Desa Pabelan',
                        'sejak_tanggal' => '2011-08-21',
                    ],
                    'aparatur_id' => $kadesAparatur?->id,
                    'diproses_oleh' => $kadesUser?->id ?? $admin?->id,
                    'catatan_admin' => 'Berkas KTP, KK, dan surat keterangan RT telah diverifikasi dan disahkan Kepala Desa.',
                    'hari_aju' => 5,
                    'hari_selesai' => 4,
                ],
                [
                    'kode' => '503',
                    'warga' => $wargaYuni,
                    'status' => 'disetujui',
                    'nomor_surat' => '503/003/DS-PBL/XI/2026',
                    'qr_token' => 'pabelan-sku-2026-003-valid-token',
                    'keperluan' => 'Pengajuan Sertifikasi Halal dan Perluasan Modal Usaha Katering',
                    'data_tambahan' => [
                        'nama_usaha' => 'Dapur Katering Kartika Rasa',
                        'jenis_bidang_usaha' => 'Kuliner & Jasa Boga',
                        'alamat_lokasi_usaha' => 'Jl. Merpati RT 05 RW 01 Dusun Pabelan, Desa Pabelan',
                        'lama_usaha_berdiri' => '7 Tahun (Sejak 2019)',
                    ],
                    'aparatur_id' => $kadesAparatur?->id,
                    'diproses_oleh' => $kadesUser?->id ?? $admin?->id,
                    'catatan_admin' => 'Usaha aktif di wilayah Dusun Pabelan, surat diterbitkan dengan QR Code elektronik.',
                    'hari_aju' => 6,
                    'hari_selesai' => 5,
                ],
                [
                    'kode' => '401',
                    'warga' => $wargaSlamet,
                    'status' => 'diproses',
                    'nomor_surat' => '401/004/DS-PBL/XI/2026',
                    'qr_token' => null,
                    'keperluan' => 'Pengajuan Keringanan Biaya Pendidikan SMA Putra di Sukoharjo',
                    'data_tambahan' => [
                        'peruntukan_sktm' => 'Beasiswa Pendidikan / KIP Kuliah',
                        'nama_tujuan_instansi' => 'SMA Negeri 1 Kartasura',
                        'penghasilan_rata_rata' => 'Rp 1.450.000',
                    ],
                    'aparatur_id' => $kadesAparatur?->id,
                    'diproses_oleh' => $admin?->id,
                    'catatan_admin' => 'Berkas pernyataan RT/RW dan foto rumah sudah diverifikasi staf pelayanan. Menunggu pengesahan Kepala Desa.',
                    'hari_aju' => 1,
                    'hari_selesai' => null,
                ],
                [
                    'kode' => '474.21',
                    'warga' => $wargaBudi,
                    'status' => 'diproses',
                    'nomor_surat' => '474.21/005/DS-PBL/XI/2026',
                    'qr_token' => null,
                    'keperluan' => 'Persyaratan Pemberkasan Seleksi Pegawai Bank Daerah atas nama Dimas Pratama',
                    'data_tambahan' => [
                        'keperluan_surat' => 'Persyaratan Melamar Kerja di Bank Jateng',
                    ],
                    'aparatur_id' => $sekdesAparatur?->id,
                    'diproses_oleh' => $admin?->id,
                    'catatan_admin' => 'Berkas syarat umum dan pernyataan saksi lengkap. Diteruskan ke antrean pengesahan.',
                    'hari_aju' => 2,
                    'hari_selesai' => null,
                ],
                [
                    'kode' => '300',
                    'warga' => $wargaAhmad,
                    'status' => 'pending',
                    'nomor_surat' => null,
                    'qr_token' => null,
                    'keperluan' => 'Pengantar Izin Keramaian Khitanan Anak dan Pengajian Keluarga',
                    'data_tambahan' => [
                        'nama_jenis_acara' => 'Walimatul Khitan & Pengajian Warga',
                        'tanggal_acara' => now('Asia/Jakarta')->addDays(18)->toDateString(),
                        'waktu_acara' => '09.00 s.d. 15.00 WIB',
                        'lokasi_acara' => 'Jl. Flamboyan RT 04 RW 03 Dusun Banaran, Desa Pabelan',
                        'estimasi_jumlah_hadirin' => '150',
                        'hiburan_yang_didatangkan' => 'Hadroh & Pengajian Umum',
                    ],
                    'aparatur_id' => null,
                    'diproses_oleh' => null,
                    'catatan_admin' => null,
                    'hari_aju' => 0,
                    'hari_selesai' => null,
                ],
            ];

            foreach ($daftarPermohonan as $item) {
                $jenisSurat = $jenis->get($item['kode']);
                if (! $jenisSurat || ! $item['warga']) {
                    continue;
                }

                $waktuAju = now('Asia/Jakarta')->subDays($item['hari_aju']);
                $waktuSelesai = $item['hari_selesai'] !== null ? now('Asia/Jakarta')->subDays($item['hari_selesai']) : null;

                $payload = [
                    'warga_id' => $item['warga']->id,
                    'jenis_surat_id' => $jenisSurat->id,
                    'aparatur_id' => $item['aparatur_id'],
                    'ttd_aparatur_id' => $item['aparatur_id'],
                    'diproses_oleh' => $item['diproses_oleh'],
                    'keperluan' => $item['keperluan'],
                    'data_tambahan' => $item['data_tambahan'],
                    'data_isian' => $item['data_tambahan'],
                    'status' => $item['status'],
                    'tipe_ttd' => 'qrcode',
                    'qr_token' => $item['qr_token'],
                    'catatan_admin' => $item['catatan_admin'],
                    'tanggal_pengajuan' => $waktuAju,
                    'tanggal_disetujui' => $item['status'] === 'disetujui' ? $waktuSelesai : null,
                    'tanggal_selesai' => $waktuSelesai,
                ];

                if ($item['nomor_surat']) {
                    SuratPengantar::updateOrCreate(
                        ['nomor_surat' => $item['nomor_surat']],
                        $payload
                    );
                } else {
                    SuratPengantar::firstOrCreate(
                        [
                            'warga_id' => $item['warga']->id,
                            'jenis_surat_id' => $jenisSurat->id,
                            'keperluan' => $item['keperluan'],
                        ],
                        $payload
                    );
                }
            }
        }

        // =========================================================================
        // 2. DATA DEMO PENGADUAN WARGA (8 Pengaduan mencakup semua kategori & status)
        // =========================================================================
        $daftarPengaduan = [
            [
                'kode_pengaduan' => 'ADU-202611-001',
                'warga_id' => $wargaBudi?->id,
                'nama_pelapor' => 'Budi Santoso',
                'no_hp' => '081234567890',
                'kategori' => 'Infrastruktur',
                'judul_pengaduan' => 'Lampu Penerangan Jalan Umum Mati di Pertigaan Jl. Ahmad Yani',
                'isi_pengaduan' => 'Sudah tiga malam terakhir dua titik lampu PJU di pertigaan masuk gang Dusun Pabelan padam total. Kondisi jalan menjadi gelap saat malam hari dan rawan bagi pengendara motor maupun pejalan kaki.',
                'lokasi' => 'Lat: -7.558940, Lng: 110.757410 - Jl. Ahmad Yani RT 02 RW 01, Dusun Pabelan, Kec. Kartasura',
                'status' => 'selesai',
                'tanggapan' => 'Terima kasih atas laporannya. Tim teknisi desa bersama petugas dinas terkait telah mengganti komponen MCB dan lampu LED yang rusak pada 2 hari lalu. PJU sudah menyala normal kembali.',
                'ditanggapi_oleh' => $admin?->id,
                'hari_lapor' => 9,
                'hari_tanggapan' => 7,
                'is_anonim' => false,
            ],
            [
                'kode_pengaduan' => 'ADU-202611-002',
                'warga_id' => $wargaBudi?->id,
                'nama_pelapor' => 'Pelapor Anonim',
                'no_hp' => '-',
                'kategori' => 'Lingkungan',
                'judul_pengaduan' => 'Saluran Air Tersumbat Tumpukan Sampah Plastik Dekat Jembatan Kecil',
                'isi_pengaduan' => 'Terdapat tumpukan sampah plastik dan ranting yang menyumbat gorong-gorong di perbatasan RW 01 dan RW 02. Bila turun hujan deras, air mulai meluap ke bahu jalan.',
                'lokasi' => 'Lat: -7.560120, Lng: 110.754820 - Saluran Air Perbatasan RW 01/02, Pabelan, Kartasura',
                'status' => 'diproses',
                'tanggapan' => 'Laporan sudah kami teruskan kepada Kepala Dusun I dan tim kebersihan lingkungan. Pembersihan dan pengangkutan sedimentasi dijadwalkan berlangsung pekan ini.',
                'ditanggapi_oleh' => $admin?->id,
                'hari_lapor' => 4,
                'hari_tanggapan' => 3,
                'is_anonim' => true,
            ],
            [
                'kode_pengaduan' => 'ADU-202611-003',
                'warga_id' => $wargaHeri?->id,
                'nama_pelapor' => 'Heri Supriyanto',
                'no_hp' => '081329004411',
                'kategori' => 'Infrastruktur',
                'judul_pengaduan' => 'Penutup Gorong-Gorong Beton Retak di Jl. Garuda Mas RW 02',
                'isi_pengaduan' => 'Salah satu pelat beton penutup saluran di sisi utara Jl. Garuda Mas mengalami retak cukup lebar sehingga berisiko amblas saat dilintasi mobil pengangkut barang.',
                'lokasi' => 'Lat: -7.556850, Lng: 110.752340 - Jl. Garuda Mas RT 01 RW 02 Dusun Mendungan, Pabelan',
                'status' => 'menunggu',
                'tanggapan' => null,
                'ditanggapi_oleh' => null,
                'hari_lapor' => 1,
                'hari_tanggapan' => null,
                'is_anonim' => false,
            ],
            [
                'kode_pengaduan' => 'ADU-202611-004',
                'warga_id' => $wargaSlamet?->id,
                'nama_pelapor' => 'Slamet Widodo',
                'no_hp' => '082136778899',
                'kategori' => 'Bansos',
                'judul_pengaduan' => 'Konfirmasi Pemutakhiran Data DTKS dan Penerima Bantuan Pangan',
                'isi_pengaduan' => 'Mohon informasi mengenai jadwal pemutakhiran data keluarga penerima bantuan pangan di Dusun Tegalsari agar warga lansia yang baru pindah KK bisa ikut didata ulang.',
                'lokasi' => 'Jl. Melati No. 18 RT 03 RW 02 Dusun Tegalsari, Pabelan',
                'status' => 'selesai',
                'tanggapan' => 'Pemutakhiran data DTKS dibuka setiap tanggal 10 sampai 20 tiap bulan melalui Seksi Kesejahteraan di Balai Desa. Silakan membawa fotokopi KK terbaru dan KTP-el untuk diusulkan dalam Musyawarah Desa.',
                'ditanggapi_oleh' => $kadesUser?->id ?? $admin?->id,
                'hari_lapor' => 12,
                'hari_tanggapan' => 10,
                'is_anonim' => false,
            ],
            [
                'kode_pengaduan' => 'ADU-202611-005',
                'warga_id' => $wargaYuni?->id,
                'nama_pelapor' => 'Yuni Kartika',
                'no_hp' => '081904556677',
                'kategori' => 'Pelayanan',
                'judul_pengaduan' => 'Usulan Penambahan Papan Petunjuk Alur Loket di Pendopo Balai Desa',
                'isi_pengaduan' => 'Bagi warga lansia yang datang langsung ke kantor desa, akan sangat membantu apabila tersedia papan informasi besar berisi alur loket layanan surat dan pengaduan di depan pintu masuk.',
                'lokasi' => 'Kantor Pemerintah Desa Pabelan, Jl. Ahmad Yani No. 12',
                'status' => 'diproses',
                'tanggapan' => 'Terima kasih atas masukan yang sangat membangun. Seksi Pelayanan bersama Kaur Umum sedang menyiapkan desain papan informasi alur loket untuk dipasang bulan ini.',
                'ditanggapi_oleh' => $admin?->id,
                'hari_lapor' => 3,
                'hari_tanggapan' => 2,
                'is_anonim' => false,
            ],
            [
                'kode_pengaduan' => 'ADU-202611-006',
                'warga_id' => $wargaBudi?->id,
                'nama_pelapor' => 'Pelapor Anonim',
                'no_hp' => '-',
                'kategori' => 'Keamanan',
                'judul_pengaduan' => 'Parkir Kendaraan Liar di Tikungan Gang Sempit Pada Jam Pulang Kuliah',
                'isi_pengaduan' => 'Pada sore hari sekitar pukul 16.00 - 18.00 WIB, beberapa kendaraan sering diparkir tepat di tikungan jalan gang sehingga menyulitkan warga yang melintas.',
                'lokasi' => 'Lat: -7.557910, Lng: 110.759120 - Kawasan Gang Timur Dusun Pabelan, Kartasura',
                'status' => 'menunggu',
                'tanggapan' => null,
                'ditanggapi_oleh' => null,
                'hari_lapor' => 0,
                'hari_tanggapan' => null,
                'is_anonim' => true,
            ],
            [
                'kode_pengaduan' => 'ADU-202611-007',
                'warga_id' => $wargaAhmad?->id,
                'nama_pelapor' => 'Ahmad Fauzi',
                'no_hp' => '085293114422',
                'kategori' => 'Keamanan',
                'judul_pengaduan' => 'Permintaan Pemasangan Cermin Cembung di Persimpangan Gang Banaran',
                'isi_pengaduan' => 'Sudut pandang pengendara dari arah selatan menuju Jalan Flamboyan terhalang tembok pagar rumah. Kami mengusulkan pemasangan cermin cembung lalu lintas untuk mencegah tabrakan.',
                'lokasi' => 'Lat: -7.562450, Lng: 110.751900 - Simpang Jl. Flamboyan RT 04 RW 03 Dusun Banaran',
                'status' => 'diproses',
                'tanggapan' => 'Kepala Dusun III dan Kaur Perencanaan telah meninjau titik persimpangan tersebut. Pengadaan satu unit cermin cembung dimasukkan ke daftar pemeliharaan fasilitas jalan lingkungan.',
                'ditanggapi_oleh' => $kadesUser?->id ?? $admin?->id,
                'hari_lapor' => 6,
                'hari_tanggapan' => 4,
                'is_anonim' => false,
            ],
            [
                'kode_pengaduan' => 'ADU-202611-008',
                'warga_id' => $wargaHeri?->id,
                'nama_pelapor' => 'Heri Supriyanto',
                'no_hp' => '081329004411',
                'kategori' => 'Lainnya',
                'judul_pengaduan' => 'Permohonan Penebangan Pohon di Halaman Rumah Warga Pribadi',
                'isi_pengaduan' => 'Mohon bantuan perangkat desa untuk menebang pohon mangga tinggi yang berada di dalam halaman pekarangan rumah pribadi di sebelah barat balai RW.',
                'lokasi' => 'Dusun Mendungan RT 02 RW 02, Pabelan',
                'status' => 'ditolak',
                'tanggapan' => 'Sesuai ketentuan desa, pemeliharaan atau penebangan pohon yang tumbuh di dalam pekarangan milik pribadi menjadi tanggung jawab pemilik lahan. Desa hanya menangani pohon peneduh di bahu jalan dan fasilitas umum.',
                'ditanggapi_oleh' => $admin?->id,
                'hari_lapor' => 14,
                'hari_tanggapan' => 13,
                'is_anonim' => false,
            ],
        ];

        foreach ($daftarPengaduan as $aduan) {
            Pengaduan::updateOrCreate(
                ['kode_pengaduan' => $aduan['kode_pengaduan']],
                [
                    'warga_id' => $aduan['warga_id'],
                    'nama_pelapor' => $aduan['nama_pelapor'],
                    'no_hp' => $aduan['no_hp'],
                    'kategori' => $aduan['kategori'],
                    'judul_pengaduan' => $aduan['judul_pengaduan'],
                    'isi_pengaduan' => $aduan['isi_pengaduan'],
                    'lokasi' => $aduan['lokasi'],
                    'status' => $aduan['status'],
                    'tanggapan' => $aduan['tanggapan'],
                    'ditanggapi_oleh' => $aduan['ditanggapi_oleh'],
                    'tanggal_tanggapan' => $aduan['hari_tanggapan'] !== null
                        ? now('Asia/Jakarta')->subDays($aduan['hari_tanggapan'])
                        : null,
                    'is_anonim' => $aduan['is_anonim'],
                    'created_at' => now('Asia/Jakarta')->subDays($aduan['hari_lapor']),
                ]
            );
        }
    }
}
