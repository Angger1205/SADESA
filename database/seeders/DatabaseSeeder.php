<?php

namespace Database\Seeders;

use App\Models\Aparatur;
use App\Models\KartuKeluarga;
use App\Models\KategoriInformasi;
use App\Models\Panduan;
use App\Models\ProfilDesa;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Profil Desa (idempoten dan menjaga unggahan logo/foto bila sudah diubah admin)
        $profilEksisting = ProfilDesa::where('kode_desa', '33.11.12.2005')->first() ?? ProfilDesa::first();

        ProfilDesa::updateOrCreate(
            ['kode_desa' => '33.11.12.2005'],
            [
                'nama_desa' => 'Pabelan',
                'kecamatan' => 'Kartasura',
                'kabupaten' => 'Sukoharjo',
                'provinsi' => 'Jawa Tengah',
                'kode_pos' => '57169',
                'alamat_kantor' => 'Jl. Ahmad Yani No. 12, Desa Pabelan, Kec. Kartasura',
                'email_desa' => 'pemdes@pabelan.desa.id',
                'telepon_desa' => '0271-780123',
                'website_url' => 'https://pabelan.desa.id',
                'logo_desa' => $profilEksisting?->logo_desa ?: 'images/logo-desa-pabelan.png',
                'lambang_daerah' => $profilEksisting?->lambang_daerah ?: 'images/lambang-kab-sukoharjo.png',
                'foto_kades' => $profilEksisting?->foto_kades ?: 'images/seed/aparatur-dummy.jpg',
                'nama_kepala_desa' => 'Sujatno, S.Sos.',
                'nip_kepala_desa' => '19750512 200212 1 003',
                'sambutan_kades' => 'Selamat datang di Sistem Administrasi dan Informasi Desa (SADESA) Pemerintah Desa Pabelan. Layanan ini hadir untuk memberikan kemudahan pengurusan surat pengantar secara mandiri, penyampaian aspirasi warga, serta keterbukaan informasi pembangunan dan agenda kegiatan masyarakat Desa Pabelan.',
                'sejarah' => "Desa Pabelan merupakan salah satu desa strategis di Kecamatan Kartasura, Kabupaten Sukoharjo, Provinsi Jawa Tengah yang berbatasan langsung dengan Kota Surakarta. Pada masa awal pembentukannya, kehidupan masyarakat bertumpu pada sektor pertanian lahan subur serta perdagangan hasil bumi di sepanjang jalur penghubung Surakarta menuju Kartasura dan Boyolali.\n\nMemasuki era perkembangan kawasan pendidikan tinggi di Solo Raya, wajah Desa Pabelan mengalami transformasi pesat. Kehadiran kawasan kampus, pemukiman baru, serta tumbuhnya usaha mikro, kecil, dan menengah (UMKM) menjadikan Desa Pabelan berkembang sebagai pusat hunian mahasiswa, perdagangan, jasa, dan ekonomi kreatif yang dinamis.\n\nMeskipun terus bertumbuh mengikuti perkembangan wilayah perkotaan penyangga, Pemerintah Desa bersama tokoh masyarakat tetap menjaga nilai gotong royong, kerukunan antarwarga, serta pelestarian tradisi lokal di setiap dusun dan lingkungan RW.\n\nKini Pemerintah Desa Pabelan berkomitmen menghadirkan pelayanan publik berbasis digital melalui portal SADESA agar administrasi kependudukan, penerbitan surat pengantar ber-QR Code, dan pengaduan warga berjalan cepat, akuntabel, dan mudah diakses dari mana saja.",
                'visi' => 'Terwujudnya tata kelola pemerintahan Desa Pabelan yang transparan, akuntabel, dan pelayanan masyarakat berbasis digital menuju desa yang mandiri dan sejahtera.',
                'misi' => "1. Meningkatkan kualitas pelayanan administrasi publik yang cepat, tepat, ramah, dan transparan.\n2. Mengembangkan sarana prasarana lingkungan, drainase, dan jalan desa berbasis musyawarah kebutuhan warga.\n3. Memberdayakan ekonomi masyarakat, koperasi, dan UMKM lokal di kawasan pendidikan dan perdagangan.\n4. Memperkuat ketahanan sosial, layanan kesehatan posyandu, serta partisipasi pemuda dan karang taruna.\n5. Menjaga ketertiban umum, kebersihan lingkungan, serta pengelolaan sampah terpadu tingkat dusun.",
                'gambaran_wilayah' => "Desa Pabelan terletak pada koridor utama Jalan Ahmad Yani di wilayah Kecamatan Kartasura, Kabupaten Sukoharjo dengan akses transportasi yang menghubungkan Kota Surakarta dan kawasan Kartasura. Kondisi topografi wilayah relatif datar sehingga mendukung tata guna lahan untuk permukiman warga, kawasan pendidikan, pusat pertokoan, dan fasilitas pelayanan umum.\n\nSecara administratif kewilayahan, Desa Pabelan terbagi ke dalam beberapa dusun dan lingkungan permukiman antara lain Dusun Pabelan, Dusun Mendungan, Dusun Tegalsari, Dusun Banaran, Dusun Gumpang Baru, serta Dusun Karangwuni. Sinergi antarperangkat dusun, ketua RT/RW, dan lembaga kemasyarakatan menjadi fondasi utama penyelenggaraan pemerintahan dan pelayanan warga sehari-hari.",
                'batas_utara' => 'Desa Gonilan',
                'batas_selatan' => 'Desa Makamhaji',
                'batas_timur' => 'Kota Surakarta',
                'batas_barat' => 'Desa Gumpang',
                'luas_wilayah' => '218,4 Hektar',
                'peta_embed' => 'https://www.google.com/maps?q=Pabelan,+Kartasura,+Sukoharjo&output=embed',
            ]
        );

        // 2. Aparatur Pemerintahan Desa (lengkap di setiap tingkat bagan organisasi)
        $daftarAparatur = [
            [
                'nama' => 'Sujatno, S.Sos.',
                'jabatan' => 'Kepala Desa',
                'nip_niap' => '19750512 200212 1 003',
                'tempat_lahir' => 'Sukoharjo',
                'tanggal_lahir' => '1975-05-12',
                'pendidikan_terakhir' => 'S1 Ilmu Administrasi Negara',
                'no_sk' => '141/05/SK/2021',
                'tupoksi' => 'Memimpin penyelenggaraan pemerintahan desa, pelaksanaan pembangunan, pembinaan kemasyarakatan, serta pengesahan dokumen resmi desa.',
                'urutan' => 1,
            ],
            [
                'nama' => 'Bambang Irawan, S.Kom.',
                'jabatan' => 'Sekretaris Desa',
                'nip_niap' => '19820815 200903 1 005',
                'tempat_lahir' => 'Surakarta',
                'tanggal_lahir' => '1982-08-15',
                'pendidikan_terakhir' => 'S1 Teknik Informatika',
                'no_sk' => '141/08/SK/2021',
                'tupoksi' => 'Membantu Kepala Desa dalam bidang administrasi pemerintahan, penyusunan RKPDes/APBDes, koordinasi perangkat, dan pelayanan surat-menyurat.',
                'urutan' => 2,
            ],
            [
                'nama' => 'Siti Nurhaliza, S.E.',
                'jabatan' => 'Kepala Seksi Pemerintahan',
                'nip_niap' => '19870418 201402 2 001',
                'tempat_lahir' => 'Sukoharjo',
                'tanggal_lahir' => '1987-04-18',
                'pendidikan_terakhir' => 'S1 Ekonomi',
                'no_sk' => '141/09/SK/2021',
                'tupoksi' => 'Melaksanakan manajemen tata praja pemerintahan, administrasi kependudukan dan pertanahan, serta pembinaan ketenteraman dan ketertiban.',
                'urutan' => 3,
            ],
            [
                'nama' => 'Agus Prasetyo, S.Pd.',
                'jabatan' => 'Kepala Seksi Kesejahteraan',
                'nip_niap' => '19861103 201503 1 004',
                'tempat_lahir' => 'Klaten',
                'tanggal_lahir' => '1986-11-03',
                'pendidikan_terakhir' => 'S1 Pendidikan',
                'no_sk' => '141/10/SK/2021',
                'tupoksi' => 'Melaksanakan pembangunan sarana prasarana perdesaan, pemberdayaan ekonomi warga, serta koordinasi pelayanan sosial, kesehatan, dan pendidikan.',
                'urutan' => 4,
            ],
            [
                'nama' => 'Dwi Lestari',
                'jabatan' => 'Kepala Seksi Pelayanan',
                'nip_niap' => '19910224 201801 2 002',
                'tempat_lahir' => 'Sukoharjo',
                'tanggal_lahir' => '1991-02-24',
                'pendidikan_terakhir' => 'D3 Administrasi Publik',
                'no_sk' => '141/11/SK/2021',
                'tupoksi' => 'Melaksanakan verifikasi berkas layanan masyarakat, pengurusan surat pengantar warga, dan penindaklanjutan pengaduan publik.',
                'urutan' => 5,
            ],
            [
                'nama' => 'Rina Kusumawati, S.E.',
                'jabatan' => 'Kepala Urusan Keuangan',
                'nip_niap' => '19890710 201605 2 003',
                'tempat_lahir' => 'Karanganyar',
                'tanggal_lahir' => '1989-07-10',
                'pendidikan_terakhir' => 'S1 Akuntansi',
                'no_sk' => '141/12/SK/2021',
                'tupoksi' => 'Melaksanakan pengelolaan keuangan desa meliputi penganggaran, penatausahaan, pembukuan, dan penyusunan laporan realisasi APBDes.',
                'urutan' => 6,
            ],
            [
                'nama' => 'Eko Wahyudi',
                'jabatan' => 'Kepala Urusan Tata Usaha dan Umum',
                'nip_niap' => '19850921 201204 1 002',
                'tempat_lahir' => 'Sukoharjo',
                'tanggal_lahir' => '1985-09-21',
                'pendidikan_terakhir' => 'D3 Administrasi',
                'no_sk' => '141/13/SK/2021',
                'tupoksi' => 'Melaksanakan ketatausahaan, penomoran dan pengarsipan surat resmi, serta pengelolaan aset dan inventaris kantor desa.',
                'urutan' => 7,
            ],
            [
                'nama' => 'Hendra Kusuma, S.T.',
                'jabatan' => 'Kepala Urusan Perencanaan',
                'nip_niap' => '19900614 201902 1 006',
                'tempat_lahir' => 'Boyolali',
                'tanggal_lahir' => '1990-06-14',
                'pendidikan_terakhir' => 'S1 Teknik Sipil',
                'no_sk' => '141/16/SK/2021',
                'tupoksi' => 'Menyusun rencana program pembangunan desa, RKPDes, rancangan anggaran biaya kegiatan fisik, serta monitoring evaluasi pelaksanaan program.',
                'urutan' => 8,
            ],
            [
                'nama' => 'Slamet Riyadi',
                'jabatan' => 'Kepala Dusun I',
                'nip_niap' => null,
                'tempat_lahir' => 'Sukoharjo',
                'tanggal_lahir' => '1979-03-08',
                'pendidikan_terakhir' => 'SMA/Sederajat',
                'no_sk' => '141/14/SK/2021',
                'tupoksi' => 'Membantu Kepala Desa melaksanakan tugas pemerintahan dan pembinaan warga di wilayah Dusun I (Pabelan dan sekitarnya) bersama ketua RT/RW.',
                'urutan' => 9,
            ],
            [
                'nama' => 'Joko Susilo',
                'jabatan' => 'Kepala Dusun II',
                'nip_niap' => null,
                'tempat_lahir' => 'Sukoharjo',
                'tanggal_lahir' => '1981-10-19',
                'pendidikan_terakhir' => 'SMA/Sederajat',
                'no_sk' => '141/15/SK/2021',
                'tupoksi' => 'Membantu Kepala Desa melaksanakan tugas pemerintahan, ketertiban, dan pendataan penduduk di wilayah Dusun II (Mendungan dan Tegalsari).',
                'urutan' => 10,
            ],
            [
                'nama' => 'Wahyu Hidayat',
                'jabatan' => 'Kepala Dusun III',
                'nip_niap' => null,
                'tempat_lahir' => 'Sukoharjo',
                'tanggal_lahir' => '1984-12-02',
                'pendidikan_terakhir' => 'D3 Manajemen',
                'no_sk' => '141/17/SK/2021',
                'tupoksi' => 'Membantu Kepala Desa melaksanakan tugas pemerintahan, koordinasi kebersihan lingkungan, dan kegiatan kemasyarakatan di wilayah Dusun III (Banaran dan Gumpang Baru).',
                'urutan' => 11,
            ],
        ];

        foreach ($daftarAparatur as $ap) {
            $apEksisting = Aparatur::where('nama', $ap['nama'])->first();

            Aparatur::updateOrCreate(
                ['nama' => $ap['nama']],
                [
                    'jabatan' => $ap['jabatan'],
                    'nip_niap' => $ap['nip_niap'],
                    'tempat_lahir' => $ap['tempat_lahir'],
                    'tanggal_lahir' => $ap['tanggal_lahir'],
                    'pendidikan_terakhir' => $ap['pendidikan_terakhir'],
                    'no_sk' => $ap['no_sk'],
                    'tupoksi' => $ap['tupoksi'],
                    'foto' => $apEksisting?->foto ?: 'images/seed/aparatur-dummy.jpg',
                    'urutan' => $ap['urutan'],
                    'status_aktif' => true,
                ]
            );
        }

        // 3. Master Kartu Keluarga & Data Warga Desa Pabelan (7 KK, 19 Warga)
        $kkBudi = KartuKeluarga::firstOrCreate(['no_kk' => '3311121505080001'], [
            'kepala_keluarga' => 'Budi Santoso',
            'alamat' => 'Jl. Ahmad Yani RT 02 RW 01 Dusun Pabelan',
            'dusun' => 'Dusun Pabelan',
            'rt' => '02',
            'rw' => '01',
            'kode_pos' => '57169',
        ]);

        $kkHeri = KartuKeluarga::firstOrCreate(['no_kk' => '3311122108110002'], [
            'kepala_keluarga' => 'Heri Supriyanto',
            'alamat' => 'Jl. Garuda Mas RT 01 RW 02 Dusun Mendungan',
            'dusun' => 'Dusun Mendungan',
            'rt' => '01',
            'rw' => '02',
            'kode_pos' => '57169',
        ]);

        $kkSlamet = KartuKeluarga::firstOrCreate(['no_kk' => '3311120403140003'], [
            'kepala_keluarga' => 'Slamet Widodo',
            'alamat' => 'Jl. Melati No. 18 RT 03 RW 02 Dusun Tegalsari',
            'dusun' => 'Dusun Tegalsari',
            'rt' => '03',
            'rw' => '02',
            'kode_pos' => '57169',
        ]);

        $kkAhmad = KartuKeluarga::firstOrCreate(['no_kk' => '3311121911090004'], [
            'kepala_keluarga' => 'Ahmad Fauzi',
            'alamat' => 'Jl. Flamboyan RT 04 RW 03 Dusun Banaran',
            'dusun' => 'Dusun Banaran',
            'rt' => '04',
            'rw' => '03',
            'kode_pos' => '57169',
        ]);

        $kkMulyono = KartuKeluarga::firstOrCreate(['no_kk' => '3311120706160005'], [
            'kepala_keluarga' => 'Mulyono',
            'alamat' => 'Jl. Kenanga RT 01 RW 04 Dusun Gumpang Baru',
            'dusun' => 'Dusun Gumpang Baru',
            'rt' => '01',
            'rw' => '04',
            'kode_pos' => '57169',
        ]);

        $kkYuni = KartuKeluarga::firstOrCreate(['no_kk' => '3311122802180006'], [
            'kepala_keluarga' => 'Yuni Kartika',
            'alamat' => 'Jl. Merpati RT 05 RW 01 Dusun Pabelan',
            'dusun' => 'Dusun Pabelan',
            'rt' => '05',
            'rw' => '01',
            'kode_pos' => '57169',
        ]);

        $kkDarmawan = KartuKeluarga::firstOrCreate(['no_kk' => '3311121209150007'], [
            'kepala_keluarga' => 'Darmawan Putra',
            'alamat' => 'Jl. Anggrek RT 02 RW 03 Dusun Karangwuni',
            'dusun' => 'Dusun Karangwuni',
            'rt' => '02',
            'rw' => '03',
            'kode_pos' => '57169',
        ]);

        // Keluarga Budi Santoso
        $wargaBudi = Warga::firstOrCreate(['nik' => '3311121505850001'], [
            'kartu_keluarga_id' => $kkBudi->id,
            'nama_lengkap' => 'Budi Santoso',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Sukoharjo',
            'tanggal_lahir' => '1985-05-15',
            'agama' => 'Islam',
            'pendidikan_terakhir' => 'SMA/Sederajat',
            'pekerjaan' => 'Wiraswasta',
            'status_perkawinan' => 'Kawin',
            'status_hubungan_keluarga' => 'Kepala Keluarga',
            'status_warga' => 'Aktif',
            'no_hp' => '081234567890',
        ]);

        Warga::firstOrCreate(['nik' => '3311125408870002'], [
            'kartu_keluarga_id' => $kkBudi->id,
            'nama_lengkap' => 'Sri Wahyuni',
            'jenis_kelamin' => 'Perempuan',
            'tempat_lahir' => 'Surakarta',
            'tanggal_lahir' => '1987-08-14',
            'agama' => 'Islam',
            'pendidikan_terakhir' => 'D1/D2/D3',
            'pekerjaan' => 'Pedagang',
            'status_perkawinan' => 'Kawin',
            'status_hubungan_keluarga' => 'Istri',
            'status_warga' => 'Aktif',
            'no_hp' => '081234567891',
        ]);

        Warga::firstOrCreate(['nik' => '3311121004050003'], [
            'kartu_keluarga_id' => $kkBudi->id,
            'nama_lengkap' => 'Dimas Pratama',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Sukoharjo',
            'tanggal_lahir' => '2005-04-10',
            'agama' => 'Islam',
            'pendidikan_terakhir' => 'SMA/Sederajat',
            'pekerjaan' => 'Mahasiswa',
            'status_perkawinan' => 'Belum Kawin',
            'status_hubungan_keluarga' => 'Anak',
            'status_warga' => 'Aktif',
            'no_hp' => '085647112233',
        ]);

        Warga::firstOrCreate(['nik' => '3311126209120004'], [
            'kartu_keluarga_id' => $kkBudi->id,
            'nama_lengkap' => 'Nadia Putri Santoso',
            'jenis_kelamin' => 'Perempuan',
            'tempat_lahir' => 'Sukoharjo',
            'tanggal_lahir' => '2012-09-22',
            'agama' => 'Islam',
            'pendidikan_terakhir' => 'SMP/Sederajat',
            'pekerjaan' => 'Pelajar',
            'status_perkawinan' => 'Belum Kawin',
            'status_hubungan_keluarga' => 'Anak',
            'status_warga' => 'Aktif',
            'no_hp' => null,
        ]);

        // Keluarga Heri Supriyanto
        $wargaHeri = Warga::firstOrCreate(['nik' => '3311121803830005'], [
            'kartu_keluarga_id' => $kkHeri->id,
            'nama_lengkap' => 'Heri Supriyanto',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Sukoharjo',
            'tanggal_lahir' => '1983-03-18',
            'agama' => 'Islam',
            'pendidikan_terakhir' => 'S1',
            'pekerjaan' => 'Karyawan Swasta',
            'status_perkawinan' => 'Kawin',
            'status_hubungan_keluarga' => 'Kepala Keluarga',
            'status_warga' => 'Aktif',
            'no_hp' => '081329004411',
        ]);

        Warga::firstOrCreate(['nik' => '3311124911850006'], [
            'kartu_keluarga_id' => $kkHeri->id,
            'nama_lengkap' => 'Endang Sulistyowati',
            'jenis_kelamin' => 'Perempuan',
            'tempat_lahir' => 'Karanganyar',
            'tanggal_lahir' => '1985-11-09',
            'agama' => 'Islam',
            'pendidikan_terakhir' => 'S1',
            'pekerjaan' => 'Guru',
            'status_perkawinan' => 'Kawin',
            'status_hubungan_keluarga' => 'Istri',
            'status_warga' => 'Aktif',
            'no_hp' => '081329004412',
        ]);

        Warga::firstOrCreate(['nik' => '3311120506060007'], [
            'kartu_keluarga_id' => $kkHeri->id,
            'nama_lengkap' => 'Rizky Ramadhan',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Surakarta',
            'tanggal_lahir' => '2006-06-05',
            'agama' => 'Islam',
            'pendidikan_terakhir' => 'SMA/Sederajat',
            'pekerjaan' => 'Mahasiswa',
            'status_perkawinan' => 'Belum Kawin',
            'status_hubungan_keluarga' => 'Anak',
            'status_warga' => 'Aktif',
            'no_hp' => '085725334455',
        ]);

        // Keluarga Slamet Widodo
        $wargaSlamet = Warga::firstOrCreate(['nik' => '3311121107780008'], [
            'kartu_keluarga_id' => $kkSlamet->id,
            'nama_lengkap' => 'Slamet Widodo',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Sukoharjo',
            'tanggal_lahir' => '1978-07-11',
            'agama' => 'Islam',
            'pendidikan_terakhir' => 'SMA/Sederajat',
            'pekerjaan' => 'Pedagang Sembako',
            'status_perkawinan' => 'Kawin',
            'status_hubungan_keluarga' => 'Kepala Keluarga',
            'status_warga' => 'Aktif',
            'no_hp' => '082136778899',
        ]);

        Warga::firstOrCreate(['nik' => '3311125202820009'], [
            'kartu_keluarga_id' => $kkSlamet->id,
            'nama_lengkap' => 'Siti Aminah',
            'jenis_kelamin' => 'Perempuan',
            'tempat_lahir' => 'Boyolali',
            'tanggal_lahir' => '1982-02-12',
            'agama' => 'Islam',
            'pendidikan_terakhir' => 'SMP/Sederajat',
            'pekerjaan' => 'Ibu Rumah Tangga',
            'status_perkawinan' => 'Kawin',
            'status_hubungan_keluarga' => 'Istri',
            'status_warga' => 'Aktif',
            'no_hp' => '082136778800',
        ]);

        Warga::firstOrCreate(['nik' => '3311121412090010'], [
            'kartu_keluarga_id' => $kkSlamet->id,
            'nama_lengkap' => 'Fajar Nugroho',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Sukoharjo',
            'tanggal_lahir' => '2009-12-14',
            'agama' => 'Islam',
            'pendidikan_terakhir' => 'SMA/Sederajat',
            'pekerjaan' => 'Pelajar',
            'status_perkawinan' => 'Belum Kawin',
            'status_hubungan_keluarga' => 'Anak',
            'status_warga' => 'Aktif',
            'no_hp' => null,
        ]);

        // Keluarga Ahmad Fauzi
        Warga::firstOrCreate(['nik' => '3311122309890011'], [
            'kartu_keluarga_id' => $kkAhmad->id,
            'nama_lengkap' => 'Ahmad Fauzi',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Klaten',
            'tanggal_lahir' => '1989-09-23',
            'agama' => 'Islam',
            'pendidikan_terakhir' => 'SMA/Sederajat',
            'pekerjaan' => 'Teknisi Listrik',
            'status_perkawinan' => 'Kawin',
            'status_hubungan_keluarga' => 'Kepala Keluarga',
            'status_warga' => 'Aktif',
            'no_hp' => '085293114422',
        ]);

        Warga::firstOrCreate(['nik' => '3311124505920012'], [
            'kartu_keluarga_id' => $kkAhmad->id,
            'nama_lengkap' => 'Lina Marlina',
            'jenis_kelamin' => 'Perempuan',
            'tempat_lahir' => 'Sukoharjo',
            'tanggal_lahir' => '1992-05-05',
            'agama' => 'Islam',
            'pendidikan_terakhir' => 'SMA/Sederajat',
            'pekerjaan' => 'Penjahit',
            'status_perkawinan' => 'Kawin',
            'status_hubungan_keluarga' => 'Istri',
            'status_warga' => 'Aktif',
            'no_hp' => '085293114423',
        ]);

        Warga::firstOrCreate(['nik' => '3311125701160013'], [
            'kartu_keluarga_id' => $kkAhmad->id,
            'nama_lengkap' => 'Aisyah Rahma',
            'jenis_kelamin' => 'Perempuan',
            'tempat_lahir' => 'Sukoharjo',
            'tanggal_lahir' => '2016-01-17',
            'agama' => 'Islam',
            'pendidikan_terakhir' => 'SD/Sederajat',
            'pekerjaan' => 'Pelajar',
            'status_perkawinan' => 'Belum Kawin',
            'status_hubungan_keluarga' => 'Anak',
            'status_warga' => 'Aktif',
            'no_hp' => null,
        ]);

        // Keluarga Mulyono (termasuk anggota dengan status Meninggal)
        Warga::firstOrCreate(['nik' => '3311120304640014'], [
            'kartu_keluarga_id' => $kkMulyono->id,
            'nama_lengkap' => 'Mulyono',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Sukoharjo',
            'tanggal_lahir' => '1964-04-03',
            'agama' => 'Kristen',
            'pendidikan_terakhir' => 'S1',
            'pekerjaan' => 'Pensiunan PNS',
            'status_perkawinan' => 'Kawin',
            'status_hubungan_keluarga' => 'Kepala Keluarga',
            'status_warga' => 'Aktif',
            'no_hp' => '081567890123',
        ]);

        Warga::firstOrCreate(['nik' => '3311125810670015'], [
            'kartu_keluarga_id' => $kkMulyono->id,
            'nama_lengkap' => 'Sumarni',
            'jenis_kelamin' => 'Perempuan',
            'tempat_lahir' => 'Wonogiri',
            'tanggal_lahir' => '1967-10-18',
            'agama' => 'Kristen',
            'pendidikan_terakhir' => 'SMA/Sederajat',
            'pekerjaan' => 'Ibu Rumah Tangga',
            'status_perkawinan' => 'Kawin',
            'status_hubungan_keluarga' => 'Istri',
            'status_warga' => 'Aktif',
            'no_hp' => '081567890124',
        ]);

        Warga::firstOrCreate(['nik' => '3311121101420016'], [
            'kartu_keluarga_id' => $kkMulyono->id,
            'nama_lengkap' => 'Harto Prawiro',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Sukoharjo',
            'tanggal_lahir' => '1942-01-11',
            'agama' => 'Kristen',
            'pendidikan_terakhir' => 'SD/Sederajat',
            'pekerjaan' => 'Pensiunan',
            'status_perkawinan' => 'Cerai Mati',
            'status_hubungan_keluarga' => 'Orang Tua',
            'status_warga' => 'Meninggal',
            'no_hp' => null,
        ]);

        // Keluarga Yuni Kartika
        $wargaYuni = Warga::firstOrCreate(['nik' => '3311124607800017'], [
            'kartu_keluarga_id' => $kkYuni->id,
            'nama_lengkap' => 'Yuni Kartika',
            'jenis_kelamin' => 'Perempuan',
            'tempat_lahir' => 'Surakarta',
            'tanggal_lahir' => '1980-07-06',
            'agama' => 'Islam',
            'pendidikan_terakhir' => 'D1/D2/D3',
            'pekerjaan' => 'Pengusaha Katering',
            'status_perkawinan' => 'Cerai Mati',
            'status_hubungan_keluarga' => 'Kepala Keluarga',
            'status_warga' => 'Aktif',
            'no_hp' => '081904556677',
        ]);

        Warga::firstOrCreate(['nik' => '3311122011020018'], [
            'kartu_keluarga_id' => $kkYuni->id,
            'nama_lengkap' => 'Bagus Setiawan',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Sukoharjo',
            'tanggal_lahir' => '2002-11-20',
            'agama' => 'Islam',
            'pendidikan_terakhir' => 'S1',
            'pekerjaan' => 'Karyawan Swasta',
            'status_perkawinan' => 'Belum Kawin',
            'status_hubungan_keluarga' => 'Anak',
            'status_warga' => 'Aktif',
            'no_hp' => '081904556678',
        ]);

        // Keluarga Darmawan Putra (Status Pindah)
        Warga::firstOrCreate(['nik' => '3311120808910019'], [
            'kartu_keluarga_id' => $kkDarmawan->id,
            'nama_lengkap' => 'Darmawan Putra',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Semarang',
            'tanggal_lahir' => '1991-08-08',
            'agama' => 'Katolik',
            'pendidikan_terakhir' => 'S1',
            'pekerjaan' => 'Arsitek',
            'status_perkawinan' => 'Belum Kawin',
            'status_hubungan_keluarga' => 'Kepala Keluarga',
            'status_warga' => 'Pindah',
            'no_hp' => '081778899001',
        ]);

        // 4. Akun Pengguna (password bawaan: password)
        User::firstOrCreate(['email' => 'admin@sadesa.id'], [
            'name' => 'Administrator Desa',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::firstOrCreate(['email' => 'kades@sadesa.id'], [
            'name' => 'Sujatno, S.Sos. (Kades)',
            'password' => Hash::make('password'),
            'role' => 'kades',
        ]);

        User::firstOrCreate(['email' => 'budi@warga.id'], [
            'warga_id' => $wargaBudi->id,
            'name' => 'Budi Santoso',
            'password' => Hash::make('password'),
            'role' => 'warga',
        ]);

        User::firstOrCreate(['email' => 'heri@warga.id'], [
            'warga_id' => $wargaHeri->id,
            'name' => 'Heri Supriyanto',
            'password' => Hash::make('password'),
            'role' => 'warga',
        ]);

        User::firstOrCreate(['email' => 'slamet@warga.id'], [
            'warga_id' => $wargaSlamet->id,
            'name' => 'Slamet Widodo',
            'password' => Hash::make('password'),
            'role' => 'warga',
        ]);

        User::firstOrCreate(['email' => 'yuni@warga.id'], [
            'warga_id' => $wargaYuni->id,
            'name' => 'Yuni Kartika',
            'password' => Hash::make('password'),
            'role' => 'warga',
        ]);

        // 5. Master Jenis Surat
        $this->call(JenisSuratSeeder::class);

        // 6. Master Kategori Informasi
        KategoriInformasi::firstOrCreate(
            ['slug' => 'berita-desa'],
            ['nama_kategori' => 'Berita Desa']
        );

        KategoriInformasi::firstOrCreate(
            ['slug' => 'pengumuman'],
            ['nama_kategori' => 'Pengumuman Resmi']
        );

        KategoriInformasi::firstOrCreate(
            ['slug' => 'pembangunan'],
            ['nama_kategori' => 'Transparansi Pembangunan']
        );

        KategoriInformasi::firstOrCreate(
            ['slug' => 'kegiatan-warga'],
            ['nama_kategori' => 'Kegiatan Warga & Pemuda']
        );

        // 7. Modul Panduan & Tutorial (6 panduan mencakup semua kategori)
        $daftarPanduan = [
            [
                'slug' => 'panduan-pengajuan-surat-online',
                'judul' => 'Panduan Alur Pengajuan Surat Pengantar Online',
                'kategori' => 'pengajuan_surat',
                'ringkasan' => 'Langkah praktis mengajukan 14 jenis surat pengantar resmi secara mandiri tanpa harus antre lama di kantor desa.',
                'konten' => "1. Pastikan Anda telah memiliki akun warga yang tertaut dengan NIK dan Kartu Keluarga di Desa Pabelan.\n\n2. Masuk (Login) ke Portal SADESA menggunakan email dan kata sandi akun warga Anda.\n\n3. Buka menu Layanan E-Surat lalu pilih Ajukan Surat Pengantar.\n\n4. Pilih jenis surat yang dibutuhkan (misalnya Domisili, SKU, SKTM, atau Pengantar SKCK), kemudian isi kolom keperluan dan data isian tambahan sesuai petunjuk.\n\n5. Unggah berkas persyaratan (KTP-el, Kartu Keluarga, serta dokumen pendukung khusus bila diwajibkan) dalam format JPG, PNG, atau PDF dengan ukuran maksimal 10 MB per berkas.\n\n6. Klik Kirim Permohonan Surat. Pantau progres verifikasi perangkat desa dan pengesahan Kepala Desa di menu Riwayat & Status Permohonan.\n\n7. Setelah status berubah menjadi Disetujui, dokumen ber-Kop Resmi dan QR Code verifikasi siap dicetak atau diunduh.",
                'urutan' => 1,
                'is_aktif' => true,
            ],
            [
                'slug' => 'panduan-verifikasi-qr-code-surat-digital',
                'judul' => 'Cara Memeriksa Keaslian Surat Digital via QR Code',
                'kategori' => 'pengajuan_surat',
                'ringkasan' => 'Penjelasan mengenai tanda tangan elektronik berbasis QR Code dan cara instansi penerima memvalidasi keabsahan surat.',
                'konten' => "Setiap surat yang disahkan menggunakan metode QR Code Elektronik oleh Kepala Desa Pabelan dilengkapi kode QR unik di bagian kanan bawah dokumen.\n\n1. Arahkan kamera ponsel atau aplikasi pemindai QR ke kotak QR Code pada lembar surat cetak.\n\n2. Buka tautan verifikasi resmi yang muncul (mengarah ke halaman /verifikasi-surat/{token} di portal SADESA).\n\n3. Sistem akan menampilkan status dokumen sah, nomor surat resmi, jenis surat, nama pemohon dan NIK yang disensor demi privasi, serta nama pejabat penandatangan.\n\n4. Bila token tidak cocok atau surat belum disahkan, sistem akan menandainya sebagai dokumen tidak terdaftar.",
                'urutan' => 2,
                'is_aktif' => true,
            ],
            [
                'slug' => 'panduan-sampaikan-pengaduan-aspirasi',
                'judul' => 'Panduan Menyampaikan Pengaduan & Aspirasi Warga',
                'kategori' => 'pengaduan',
                'ringkasan' => 'Tata cara melaporkan keluhan infrastruktur, layanan publik, lingkungan, hingga opsi pengiriman laporan secara anonim.',
                'konten' => "1. Masuk terlebih dahulu menggunakan akun SADESA Anda sebelum membuka menu Pengaduan Warga.\n\n2. Apabila ingin identitas tidak ditampilkan kepada admin desa maupun publik, centang opsi Kirim sebagai pengaduan anonim di bagian atas formulir. Sistem akan otomatis menyembunyikan nama dan nomor HP Anda sebagai Pelapor Anonim.\n\n3. Pilih kategori pengaduan yang sesuai (Pelayanan, Infrastruktur, Keamanan, Bansos, Lingkungan, atau Lainnya).\n\n4. Tandai titik lokasi kejadian pada peta interaktif atau tulis alamat secara jelas, lalu jelaskan kronologi dan waktu kejadian.\n\n5. Lampirkan foto bukti pendukung (JPG, JPEG, PNG, atau WEBP maksimal 5 MB) bila tersedia, kemudian kirim laporan dan simpan Kode Tiket yang diberikan.",
                'urutan' => 3,
                'is_aktif' => true,
            ],
            [
                'slug' => 'panduan-lacak-tiket-pengaduan',
                'judul' => 'Cara Melacak Tiket & Tanggapan Pengaduan',
                'kategori' => 'pengaduan',
                'ringkasan' => 'Langkah memeriksa perkembangan status tindak lanjut aduan menggunakan kode tiket atau halaman riwayat warga.',
                'konten' => "1. Catat kode tiket yang Anda peroleh sesaat setelah mengirim laporan (contoh format: ADU-202611-001).\n\n2. Buka menu Pengaduan Warga lalu pilih Lacak Tiket Aduan Warga, kemudian masukkan kode tiket tersebut.\n\n3. Sistem menampilkan status terbaru laporan (Menunggu, Diproses, Selesai, atau Ditolak) beserta tanggapan resmi dari perangkat desa.\n\n4. Sebagai alternatif, warga yang login juga dapat memantau seluruh laporan yang pernah dikirim melalui menu Riwayat Pengaduan Saya atau Dashboard Warga, termasuk laporan yang dikirim secara anonim.",
                'urutan' => 4,
                'is_aktif' => true,
            ],
            [
                'slug' => 'panduan-pembaruan-data-kk-biodata',
                'judul' => 'Prosedur Pembaruan Data Kartu Keluarga & Biodata Warga',
                'kategori' => 'kependudukan',
                'ringkasan' => 'Informasi dokumen yang harus disiapkan warga saat memperbarui data pekerjaan, alamat, atau anggota keluarga di kantor desa.',
                'konten' => "Data kependudukan dasar pada Portal SADESA (NIK, Nomor KK, nama lengkap, tanggal lahir, dan susunan keluarga) dikelola terpusat oleh Administrator Desa agar selaras dengan dokumen Dukcapil.\n\n1. Periksa kesesuaian biodata dan daftar anggota keluarga Anda di halaman Profil Saya.\n\n2. Jika terdapat perubahan data seperti pindah datang, kelahiran anak, perubahan status perkawinan, atau pembaruan pekerjaan, siapkan dokumen pendukung berupa KK asli, KTP-el, serta akta terkait.\n\n3. Datang ke loket pelayanan Kantor Pemerintah Desa Pabelan pada jam kerja (Senin sampai Jumat pukul 08.00 - 15.30 WIB) agar petugas dapat memperbarui data master kependudukan Anda.\n\n4. Untuk pembaruan email akun, nomor WhatsApp, foto profil, dan kata sandi akun SADESA, Anda dapat mengubahnya langsung secara mandiri di halaman Profil Saya.",
                'urutan' => 5,
                'is_aktif' => true,
            ],
            [
                'slug' => 'panduan-keamanan-akun-jam-layanan',
                'judul' => 'Informasi Jam Pelayanan Kantor & Keamanan Akun Warga',
                'kategori' => 'umum',
                'ringkasan' => 'Jadwal operasional kantor Pemerintah Desa Pabelan, kontak resmi pelayanan, dan tips menjaga keamanan akun SADESA.',
                'konten' => "1. Jam Pelayanan Tatap Muka Kantor Pemerintah Desa Pabelan berlangsung pada hari Senin hingga Jumat pukul 08.00 - 15.30 WIB (istirahat pukul 12.00 - 13.00 WIB).\n\n2. Pengajuan surat dan pengiriman pengaduan melalui Portal SADESA dapat diakses selama 24 jam, dan akan diverifikasi petugas pada jam kerja aktif.\n\n3. Demi keamanan data pribadi dan NIK Anda, segera ubah kata sandi bawaan akun pada menu Profil Saya -> Keamanan & Kata Sandi setelah login pertama kali.\n\n4. Jangan membagikan kata sandi atau tautan verifikasi surat pribadi kepada pihak yang tidak berkepentingan.",
                'urutan' => 6,
                'is_aktif' => true,
            ],
        ];

        foreach ($daftarPanduan as $panduan) {
            Panduan::updateOrCreate(
                ['slug' => $panduan['slug']],
                $panduan
            );
        }

        // 8. Menjalankan InformasiSeeder & DemoLayananSeeder
        $this->call(InformasiSeeder::class);
        $this->call(DemoLayananSeeder::class);
    }
}
