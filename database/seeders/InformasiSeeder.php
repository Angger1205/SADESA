<?php

namespace Database\Seeders;

use App\Models\Agenda;
use App\Models\Galeri;
use App\Models\GaleriFoto;
use App\Models\Informasi;
use App\Models\KategoriInformasi;
use App\Models\User;
use Illuminate\Database\Seeder;

class InformasiSeeder extends Seeder
{
    public function run(): void
    {
        $penulis = User::where('email', 'admin@sadesa.id')->first() ?? User::where('role', 'admin')->first();

        if (! $penulis) {
            $this->command?->warn('Akun admin belum ada. Jalankan php artisan db:seed terlebih dahulu.');

            return;
        }

        $kategori = [
            'berita-desa' => KategoriInformasi::firstOrCreate(['slug' => 'berita-desa'], ['nama_kategori' => 'Berita Desa']),
            'pengumuman' => KategoriInformasi::firstOrCreate(['slug' => 'pengumuman'], ['nama_kategori' => 'Pengumuman Resmi']),
            'pembangunan' => KategoriInformasi::firstOrCreate(['slug' => 'pembangunan'], ['nama_kategori' => 'Transparansi Pembangunan']),
            'kegiatan-warga' => KategoriInformasi::firstOrCreate(['slug' => 'kegiatan-warga'], ['nama_kategori' => 'Kegiatan Warga & Pemuda']),
        ];

        $waktu = now('Asia/Jakarta');

        // 12 Berita & Pengumuman (10 Terbit, 1 Terjadwal, 1 Draf)
        $berita = [
            [
                'slug' => 'pelayanan-surat-pengantar-kini-dapat-diajukan-online',
                'k' => 'pengumuman',
                'hari' => 2,
                'is_published' => true,
                'views_count' => 342,
                'gambar' => 'images/seed/berita-1.jpg',
                'judul' => 'Pelayanan Surat Pengantar Kini Dapat Diajukan Secara Online',
                'ringkasan' => 'Warga Desa Pabelan kini dapat mengajukan 14 jenis surat pengantar melalui SADESA lengkap dengan pelacakan status dan QR Code resmi.',
                'konten' => "Pemerintah Desa Pabelan resmi membuka layanan pengajuan surat pengantar secara daring melalui portal Sistem Administrasi dan Informasi Desa (SADESA). Layanan ini mencakup surat keterangan domisili, surat keterangan usaha, surat keterangan tidak mampu, pengantar SKCK, hingga surat pengantar nikah.\n\nWarga cukup masuk menggunakan akun terdaftar, memilih jenis surat yang diperlukan, mengisi data tambahan, serta mengunggah foto atau pindaian berkas persyaratan seperti KTP-el dan Kartu Keluarga. Proses verifikasi berkas oleh perangkat desa dan pengesahan Kepala Desa dapat dipantau secara langsung dari halaman riwayat warga.\n\nSetiap dokumen yang telah disahkan akan memuat tanda tangan elektronik berbasis QR Code dan nomor surat resmi desa sehingga instansi penerima dapat memeriksa keaslian surat secara cepat dan akurat.",
            ],
            [
                'slug' => 'perbaikan-jalan-lingkungan-rw-02-tahap-pertama-selesai',
                'k' => 'pembangunan',
                'hari' => 5,
                'is_published' => true,
                'views_count' => 278,
                'gambar' => 'images/seed/berita-2.jpg',
                'judul' => 'Perbaikan Jalan Lingkungan RW 02 Tahap Pertama Selesai',
                'ringkasan' => 'Pengerasan jalan lingkungan dan penataan tepi drainase sepanjang 320 meter di wilayah Dusun Mendungan RW 02 telah rampung dikerjakan.',
                'konten' => "Pekerjaan pengerasan jalan lingkungan di wilayah RW 02 Dusun Mendungan tahap pertama telah selesai dikerjakan sesuai jadwal yang disepakati dalam musyawarah desa. Ruas sepanjang 320 meter yang sebelumnya mengalami pengelupasan permukaan kini telah rata dan aman dilalui kendaraan roda dua maupun roda empat.\n\nPembiayaan pembangunan bersumber dari Dana Desa tahun anggaran berjalan dengan pelibatan tenaga kerja warga setempat melalui skema padat karya. Selama pengerjaan berlangsung, tim pelaksana kegiatan desa juga melakukan perapihan tali air di sisi barat jalan guna mencegah genangan saat hujan deras.\n\nPemerintah Desa Pabelan menyampaikan terima kasih kepada pengurus RT, RW, dan seluruh warga yang turut mengawasi serta menjaga kelancaran pekerjaan di lapangan. Tahap lanjutan untuk sambungan gang timur akan masuk dalam prioritas triwulan berikutnya.",
            ],
            [
                'slug' => 'kerja-bakti-bersama-membersihkan-saluran-air',
                'k' => 'kegiatan-warga',
                'hari' => 8,
                'is_published' => true,
                'views_count' => 195,
                'gambar' => 'images/seed/berita-3.jpg',
                'judul' => 'Kerja Bakti Bersama Membersihkan Saluran Air Lingkungan',
                'ringkasan' => 'Puluhan warga bersama anggota karang taruna membersihkan sedimentasi saluran air dan memangkas dahan pohon menjelang puncak musim hujan.',
                'konten' => "Warga dari RT 01 hingga RT 05 Dusun Pabelan bersama pengurus karang taruna melaksanakan kegiatan kerja bakti serentak pada Minggu pagi. Fokus kegiatan diarahkan pada pengerukan endapan lumpur serta pembersihan sampah plastik di sepanjang saluran drainase menuju jalan utama.\n\nSelain membersihkan saluran air, tim relawan lingkungan juga memangkas dahan pohon peneduh yang mulai mendekati kabel penerangan jalan umum agar tidak membahayakan pengguna jalan saat terjadi angin kencang.\n\nKepala Dusun I mengapresiasi antusiasme warga yang hadir membawa peralatan masing-masing dan berharap kebiasaan menjaga kebersihan selokan depan rumah tetap terjaga setiap pekan.",
            ],
            [
                'slug' => 'jadwal-posyandu-balita-dan-lansia-bulan-ini',
                'k' => 'pengumuman',
                'hari' => 11,
                'is_published' => true,
                'views_count' => 410,
                'gambar' => 'images/seed/berita-4.jpg',
                'judul' => 'Jadwal Posyandu Balita dan Lansia Bulan Ini',
                'ringkasan' => 'Pelayanan penimbangan balita, imunisasi, pemberian makanan tambahan, dan pemeriksaan kesehatan lansia digelar bergilir di enam pos dusun.',
                'konten' => "Pemerintah Desa Pabelan bersama kader Posyandu dan bidan desa menginformasikan bahwa kegiatan Posyandu Balita dan Posyandu Lansia bulan ini kembali dilaksanakan secara bergilir mulai pekan pertama hingga pekan ketiga.\n\nUntuk pelayanan balita, orang tua dimohon membawa buku KIA dan kartu imunisasi guna pencatatan tinggi badan, berat badan, serta pembagian makanan tambahan bergizi. Sementara bagi peserta Posyandu Lansia tersedia layanan cek tekanan darah, pemeriksaan gula darah berkala, dan konsultasi gizi.\n\nJadwal lengkap per RT dan dusun juga telah dicantumkan pada halaman Agenda Kegiatan Desa sehingga warga dapat menyesuaikan waktu kehadiran.",
            ],
            [
                'slug' => 'pelatihan-digitalisasi-pembukuan-umkm-desa-pabelan',
                'k' => 'berita-desa',
                'hari' => 14,
                'is_published' => true,
                'views_count' => 231,
                'gambar' => 'images/seed/berita-5.jpg',
                'judul' => 'Pelatihan Digitalisasi Pembukuan dan Pemasaran UMKM Desa Pabelan',
                'ringkasan' => 'Sebanyak 45 pelaku usaha kuliner, katering, dan toko kelontong di Desa Pabelan mengikuti pendampingan pencatatan keuangan digital dan foto produk.',
                'konten' => "Bertempat di Aula Balai Desa Pabelan, Seksi Kesejahteraan Desa menyelenggarakan pelatihan peningkatan kapasitas bagi 45 pelaku UMKM lokal dari Dusun Pabelan, Tegalsari, dan Banaran. Peserta berasal dari usaha warung makan, katering rumah tangga, penjahit, hingga pedagang kebutuhan pokok.\n\nMateri pelatihan berfokus pada pemisahan keuangan pribadi dan usaha, penggunaan aplikasi kasir sederhana di ponsel, serta teknik memotret produk dengan pencahayaan alami untuk keperluan katalog daring dan pengurusan Nomor Induk Berusaha (NIB).\n\nMelalui kegiatan ini, Pemerintah Desa mendorong pelaku usaha kecil yang membutuhkan legalitas usaha untuk memanfaatkan layanan Surat Keterangan Usaha (SKU) secara online di portal SADESA.",
            ],
            [
                'slug' => 'penyaluran-blt-dana-desa-tahap-berjalan-lancar',
                'k' => 'pembangunan',
                'hari' => 18,
                'is_published' => true,
                'views_count' => 389,
                'gambar' => 'images/seed/berita-6.jpg',
                'judul' => 'Penyaluran BLT Dana Desa Berjalan Tertib untuk Keluarga Penerima Manfaat',
                'ringkasan' => 'Penyaluran Bantuan Langsung Tunai Dana Desa dilakukan secara transparan di Balai Desa Pabelan dengan pendampingan BPD dan Bhabinkamtibmas.',
                'konten' => "Pemerintah Desa Pabelan telah menyelesaikan penyaluran Bantuan Langsung Tunai (BLT) yang bersumber dari Dana Desa kepada keluarga penerima manfaat hasil validasi Musyawarah Desa Khusus.\n\nProses penyerahan dilaksanakan secara langsung di Balai Desa dengan sistem antrean terjadwal per dusun guna menghindari penumpukan warga. Bagi penerima lanjut usia atau warga dengan keterbatasan mobilitas, perangkat dusun bersama kader desa menyalurkan bantuan langsung ke kediaman masing-masing.\n\nLaporan daftar realisasi dan dokumentasi kegiatan disusun terbuka sebagai wujud akuntabilitas penggunaan anggaran desa kepada masyarakat.",
            ],
            [
                'slug' => 'bank-sampah-dusun-mendungan-tambah-nasabah-aktif',
                'k' => 'kegiatan-warga',
                'hari' => 22,
                'is_published' => true,
                'views_count' => 164,
                'gambar' => 'images/seed/berita-7.jpg',
                'judul' => 'Bank Sampah Berseri Dusun Mendungan Tambah 35 Nasabah Baru',
                'ringkasan' => 'Gerakan pemilahan sampah rumah tangga di Dusun Mendungan mencatat peningkatan partisipasi warga dan memperluas jadwal penimbangan.',
                'konten' => "Pengurus Bank Sampah Berseri di Dusun Mendungan mencatat penambahan 35 kepala keluarga nasabah baru sepanjang bulan ini. Warga secara rutin memilah sampah anorganik seperti botol plastik, kardus, kertas arsip, dan logam ringan sebelum dibawa ke titik timbang setiap Sabtu pagi.\n\nHasil tabungan sampah dapat dicairkan menjelang kebutuhan sekolah anak atau digunakan sebagai tabungan iuran kebersihan lingkungan. Selain mengurangi volume sampah ke tempat pembuangan akhir, kegiatan ini mempererat komunikasi antarwarga lintas RT.\n\nKarang Taruna Desa Pabelan berencana mendampingi replikasi pola pengelolaan serupa di wilayah Dusun Tegalsari pada awal bulan depan.",
            ],
            [
                'slug' => 'jadwal-layanan-keliling-perekaman-ktp-el-pemula',
                'k' => 'pengumuman',
                'hari' => -3,
                'is_published' => true,
                'views_count' => 0,
                'gambar' => 'images/seed/berita-8.jpg',
                'judul' => 'Pengumuman Layanan Keliling Perekaman KTP-el Pemula di Balai Desa',
                'ringkasan' => 'Warga berusia 17 tahun diimbau mengikuti perekaman KTP-el dan aktivasi Identitas Kependudukan Digital bersama tim Disdukcapil Sukoharjo.',
                'konten' => "Diberitahukan kepada seluruh warga Desa Pabelan bahwa tim jemput bola Dinas Kependudukan dan Pencatatan Sipil Kabupaten Sukoharjo akan membuka layanan perekaman KTP-el pemula di Pendopo Balai Desa Pabelan pekan depan.\n\nCalon pemohon wajib membawa fotokopi Kartu Keluarga terbaru serta berpakaian rapi dan sopan. Selain perekaman KTP-el, petugas juga melayani aktivasi Identitas Kependudukan Digital (IKD) bagi warga yang telah memiliki ponsel pintar.\n\nKetua RT dimohon meneruskan informasi ini kepada keluarga yang anggotanya sudah menginjak usia 17 tahun.",
            ],
            [
                'slug' => 'draf-rancangan-program-padat-karya-tunai-semester-mendatang',
                'k' => 'pembangunan',
                'hari' => null,
                'is_published' => false,
                'views_count' => 0,
                'gambar' => 'images/seed/berita-9.jpg',
                'judul' => 'Rancangan Program Padat Karya Tunai Desa Semester Mendatang',
                'ringkasan' => 'Draf bahan koordinasi internal perangkat desa terkait pemetaan titik normalisasi saluran dan perbaikan fasilitas umum semester depan.',
                'konten' => "Dokumen ini merupakan rancangan awal usulan titik pekerjaan padat karya tunai desa untuk dibahas lebih lanjut dalam rapat koordinasi perangkat dan Badan Permusyawaratan Desa (BPD).\n\nFokus usulan meliputi pembersihan saluran tersier di Dusun Banaran, perbaikan lantai pos ronda RW 03, serta pengecatan ulang marka penyeberangan di dekat sekolah dasar.",
            ],
            [
                'slug' => 'aksi-donor-darah-sukarela-balai-desa-pabelan',
                'k' => 'kegiatan-warga',
                'hari' => 25,
                'is_published' => true,
                'views_count' => 178,
                'gambar' => 'images/seed/berita-10.jpg',
                'judul' => 'Aksi Donor Darah Sukarela di Pendopo Balai Desa Diikuti 52 Pendonor',
                'ringkasan' => 'Pemerintah Desa Pabelan bersama PMI Kabupaten Sukoharjo menghimpun 52 kantong darah dalam bakti sosial kemanusiaan triwulanan.',
                'konten' => "Kegiatan donor darah sukarela yang digelar di Pendopo Balai Desa Pabelan diikuti antusias oleh perangkat desa, mahasiswa, serta warga lintas dusun. Dari total pendaftar, sebanyak 52 peserta dinyatakan memenuhi syarat kesehatan dan mendonorkan darahnya.\n\nSelain pemeriksaan tekanan darah dan kadar hemoglobin oleh tim medis PMI Sukoharjo, panitia juga menyediakan layanan konsultasi kesehatan ringan serta makanan tambahan bagi pendonor.\n\nPemerintah Desa menjadwalkan aksi sosial serupa secara berkala setiap tiga bulan sebagai bentuk kepedulian warga Pabelan terhadap ketersediaan stok darah daerah.",
            ],
            [
                'slug' => 'perbaikan-saluran-irigasi-pertanian-dusun-banaran',
                'k' => 'pembangunan',
                'hari' => 29,
                'is_published' => true,
                'views_count' => 204,
                'gambar' => 'images/seed/berita-11.jpg',
                'judul' => 'Perbaikan Pintu Air dan Saluran Irigasi Pertanian Dusun Banaran',
                'ringkasan' => 'Normalisasi jaringan irigasi tersier dan penguatan dam kecil di Dusun Banaran membantu kelancaran pengairan lahan pertanian warga.',
                'konten' => "Tim pelaksana kegiatan bersama kelompok tani Dusun Banaran merampungkan perbaikan konstruksi pintu pembagi air serta pembersihan endapan di saluran irigasi tersier. Langkah ini dilakukan untuk memastikan aliran air menuju petak sawah tetap lancar dan merata.\n\nPengerjaan meliputi penguatan dinding pasangan batu pada titik rawan gerusan serta pemasangan saringan sampah agar aliran dari hulu tidak tersumbat ranting maupun plastik.\n\nKetua kelompok tani setempat menyampaikan bahwa perbaikan ini berdampak langsung pada efisiensi pembagian giliran air bagi petani selama masa tanam.",
            ],
            [
                'slug' => 'pojok-baca-ramah-anak-dibuka-di-balai-desa-pabelan',
                'k' => 'berita-desa',
                'hari' => 34,
                'is_published' => true,
                'views_count' => 152,
                'gambar' => 'images/seed/berita-12.jpg',
                'judul' => 'Pojok Baca Ramah Anak Resmi Dibuka di Lingkungan Balai Desa Pabelan',
                'ringkasan' => 'Fasilitas ruang baca terbuka dilengkapi koleksi buku cerita anak, pengetahuan umum, dan keterampilan keluarga yang dapat diakses gratis warga.',
                'konten' => "Pemerintah Desa Pabelan bersama TP PKK meresmikan Pojok Baca Ramah Anak yang berlokasi di sisi utara halaman Balai Desa Pabelan. Fasilitas ini terbuka bagi pelajar sekolah dasar, orang tua pendamping layanan loket, serta masyarakat umum pada hari kerja.\n\nKoleksi awal terdiri atas lebih dari 350 judul buku bacaan anak, literasi keuangan keluarga, pertanian terpadu, hingga buku cerita rakyat Nusantara hasil hibah dinas perpustakaan dan swadaya warga.\n\nSetiap Sabtu pagi, kader PKK dan relawan mahasiswa juga mengadakan sesi membaca bersama untuk menumbuhkan minat baca anak-anak di Desa Pabelan.",
            ],
        ];

        foreach ($berita as $b) {
            $eksisting = Informasi::where('slug', $b['slug'])->first();

            $tanggalPublish = $b['hari'] === null
                ? null
                : ($b['hari'] >= 0 ? $waktu->copy()->subDays($b['hari']) : $waktu->copy()->addDays(abs($b['hari'])));

            Informasi::updateOrCreate(
                ['slug' => $b['slug']],
                [
                    'kategori_informasi_id' => $kategori[$b['k']]->id,
                    'user_id' => $penulis->id,
                    'judul' => $b['judul'],
                    'ringkasan' => $b['ringkasan'],
                    'konten' => $b['konten'],
                    'gambar_thumbnail' => $eksisting?->gambar_thumbnail ?: $b['gambar'],
                    'is_published' => $b['is_published'],
                    'tanggal_publish' => $tanggalPublish,
                    'views_count' => max($eksisting?->views_count ?? 0, $b['views_count']),
                ]
            );
        }

        $hariIni = $waktu->copy()->startOfDay();

        // 11 Agenda Kegiatan (9 di bulan berjalan agar paginasi 6 + 3 aktif, 2 di bulan berikutnya)
        $agenda = [
            [
                'slug' => 'pelayanan-jemput-bola-aktivasi-ikd-balai-desa',
                'judul' => 'Pelayanan Aktivasi Identitas Kependudukan Digital (IKD)',
                'hari_ini' => true,
                'durasi' => 0,
                'jam' => ['08:30', '14:00'],
                'lokasi' => 'Pendopo Balai Desa Pabelan',
                'pj' => 'Kasi Pelayanan (Dwi Lestari)',
                'poster' => 'images/seed/agenda-1.jpg',
                'deskripsi' => 'Pendampingan aktivasi aplikasi IKD dan pengecekan kesesuaian data Kartu Keluarga warga Desa Pabelan.',
            ],
            [
                'slug' => 'kerja-bakti-saluran-dusun-tegalsari',
                'judul' => 'Kerja Bakti Normalisasi Drainase Dusun Tegalsari',
                'bulan_geser' => 0,
                'tanggal' => 2,
                'durasi' => 0,
                'jam' => ['07:00', '10:30'],
                'lokasi' => 'Lingkungan RW 02 Dusun Tegalsari',
                'pj' => 'Kepala Dusun II (Joko Susilo)',
                'poster' => 'images/seed/agenda-7.jpg',
                'deskripsi' => 'Pembersihan sedimentasi saluran air dan pengangkutan sampah dahan pohon bersama warga serta karang taruna.',
            ],
            [
                'slug' => 'rapat-koordinasi-warga-rw-01',
                'judul' => 'Rapat Koordinasi Ketua RT & Pengurus RW 01',
                'bulan_geser' => 0,
                'tanggal' => 5,
                'durasi' => 0,
                'jam' => ['19:30', '21:15'],
                'lokasi' => 'Balai Desa Pabelan',
                'pj' => 'Kepala Dusun I (Slamet Riyadi)',
                'poster' => 'images/seed/agenda-2.jpg',
                'deskripsi' => 'Pembahasan jadwal ronda lingkungan, pemutakhiran data warga pendatang/kos, serta persiapan kerja bakti bulanan.',
            ],
            [
                'slug' => 'posyandu-balita-dusun-pabelan',
                'judul' => 'Posyandu Balita & Pemberian Vitamin Dusun Pabelan',
                'bulan_geser' => 0,
                'tanggal' => 8,
                'durasi' => 0,
                'jam' => ['08:00', '11:00'],
                'lokasi' => 'Pos Posyandu Melati RW 01',
                'pj' => 'Kader Posyandu & Bidan Desa',
                'poster' => 'images/seed/agenda-3.jpg',
                'deskripsi' => 'Penimbangan berat badan, pengukuran tinggi badan balita, imunisasi terjadwal, dan pemberian makanan tambahan.',
            ],
            [
                'slug' => 'senam-sehat-lansia-cek-tensi-gratis',
                'judul' => 'Senam Sehat Lansia & Pemeriksaan Kesehatan Berkala',
                'bulan_geser' => 0,
                'tanggal' => 11,
                'durasi' => 0,
                'jam' => ['06:30', '09:30'],
                'lokasi' => 'Halaman Kantor Desa Pabelan',
                'pj' => 'Kasi Kesejahteraan (Agus Prasetyo)',
                'poster' => 'images/seed/agenda-4.jpg',
                'deskripsi' => 'Senam kebugaran lansia dilanjutkan pemeriksaan tekanan darah, gula darah, dan konsultasi kesehatan bersama Puskesmas Kartasura.',
            ],
            [
                'slug' => 'musyawarah-perencanaan-pembangunan-desa',
                'judul' => 'Musyawarah Perencanaan Pembangunan Desa (Musrenbangdes)',
                'bulan_geser' => 0,
                'tanggal' => 15,
                'durasi' => 1,
                'jam' => ['09:00', '14:30'],
                'lokasi' => 'Aula Kantor Desa Pabelan',
                'pj' => 'Sekretaris Desa (Bambang Irawan)',
                'poster' => 'images/seed/agenda-5.jpg',
                'deskripsi' => 'Penetapan skala prioritas usulan infrastruktur, sanitasi, dan pemberdayaan ekonomi warga bersama perwakilan RT/RW dan BPD.',
            ],
            [
                'slug' => 'peringatan-hari-besar-nasional-tingkat-desa',
                'judul' => 'Peringatan Hari Besar Nasional & Tirakatan Warga',
                'bulan_geser' => 0,
                'tanggal' => 18,
                'durasi' => 0,
                'jam' => ['07:00', '10:00'],
                'lokasi' => 'Lapangan Desa Pabelan',
                'pj' => 'Panitia Peringatan Desa',
                'poster' => 'images/seed/agenda-8.jpg',
                'deskripsi' => 'Upacara bendera, doa bersama, dan sarasehan warga bersama perangkat desa, tokoh agama, dan pemuda.',
            ],
            [
                'slug' => 'bazar-umkm-dan-pasar-murah-desa-pabelan',
                'judul' => 'Bazar Produk UMKM & Pasar Murah Warga Desa Pabelan',
                'bulan_geser' => 0,
                'tanggal' => 22,
                'durasi' => 0,
                'jam' => ['07:30', '13:00'],
                'lokasi' => 'Halaman Pendopo Balai Desa Pabelan',
                'pj' => 'Kasi Kesejahteraan (Agus Prasetyo)',
                'poster' => 'images/seed/agenda-9.jpg',
                'deskripsi' => 'Pameran produk kuliner, kerajinan rumah tangga, serta penjualan sembako bersubsidi bagi warga Desa Pabelan.',
            ],
            [
                'slug' => 'gerakan-pemberantasan-sarang-nyamuk-serentak',
                'judul' => 'Gerakan Pemberantasan Sarang Nyamuk & Kerja Bakti RW 03',
                'bulan_geser' => 0,
                'tanggal' => 25,
                'durasi' => 0,
                'jam' => ['07:00', '10:30'],
                'lokasi' => 'Lingkungan RW 03 Dusun Mendungan',
                'pj' => 'Kader Jumantik & Ketua RW 03',
                'poster' => 'images/seed/agenda-10.jpg',
                'deskripsi' => 'Pemeriksaan jentik berkala, pembersihan pekarangan rumah warga, serta sosialisasi pencegahan demam berdarah.',
            ],
            [
                'slug' => 'pelatihan-keamanan-pangan-umkm-pabelan',
                'judul' => 'Sosialisasi Sertifikasi Halal & Kemasan Produk UMKM',
                'bulan_geser' => 1,
                'tanggal' => 5,
                'durasi' => 0,
                'jam' => ['09:00', '12:30'],
                'lokasi' => 'Aula Kantor Desa Pabelan',
                'pj' => 'Kaur Perencanaan (Hendra Kusuma)',
                'poster' => 'images/seed/agenda-6.jpg',
                'deskripsi' => 'Pendampingan pengurusan NIB dan sertifikasi produk bagi pelaku usaha kuliner dan katering warga Desa Pabelan.',
            ],
            [
                'slug' => 'turnamen-persahabatan-karang-taruna-pabelan',
                'judul' => 'Pelatihan Kepemimpinan & Laga Persahabatan Karang Taruna',
                'bulan_geser' => 1,
                'tanggal' => 13,
                'durasi' => 0,
                'jam' => ['15:00', '18:00'],
                'lokasi' => 'Lapangan Olahraga Desa Pabelan',
                'pj' => 'Pengurus Karang Taruna Desa',
                'poster' => 'images/seed/agenda-11.jpg',
                'deskripsi' => 'Pembinaan organisasi pemuda desa dilanjutkan pertandingan persahabatan antardusun se-Desa Pabelan.',
            ],
        ];

        foreach ($agenda as $a) {
            $eksisting = Agenda::where('slug', $a['slug'])->first();

            if (! empty($a['hari_ini'])) {
                $mulai = $hariIni->copy();
            } else {
                $basisBulan = $hariIni->copy()->startOfMonth()->addMonthsNoOverflow($a['bulan_geser'] ?? 0);
                $mulai = $basisBulan->copy()->day(min($a['tanggal'], $basisBulan->daysInMonth));
            }

            $selesai = $a['durasi'] ? $mulai->copy()->addDays($a['durasi']) : null;
            $posterSimpan = ($eksisting?->poster && file_exists(public_path($eksisting->poster)))
                ? $eksisting->poster
                : $a['poster'];

            Agenda::updateOrCreate(
                ['slug' => $a['slug']],
                [
                    'judul_agenda' => $a['judul'],
                    'deskripsi' => $a['deskripsi'],
                    'tanggal_mulai' => $mulai->toDateString(),
                    'tanggal_selesai' => $selesai?->toDateString(),
                    'jam_mulai' => $a['jam'][0],
                    'jam_selesai' => $a['jam'][1],
                    'lokasi' => $a['lokasi'],
                    'koordinator' => $a['pj'],
                    'poster' => $posterSimpan,
                    'status' => Agenda::hitungStatus($mulai, $selesai),
                ]
            );
        }

        // 6 Album Galeri Dokumentasi mencakup seluruh 6 kategori (Kegiatan, Pembangunan, Pemerintahan, Budaya, Olahraga, Lainnya)
        $galeri = [
            [
                'slug' => 'kerja-bakti-bersih-desa',
                'judul' => 'Kerja Bakti Bersih Desa',
                'kategori' => 'Kegiatan',
                'hari' => 8,
                'lokasi' => 'Dusun Pabelan & Mendungan',
                'cover' => 'images/seed/galeri-1.jpg',
                'deskripsi' => 'Dokumentasi gotong royong warga bersama karang taruna membersihkan saluran air dan area fasilitas umum menjelang musim hujan.',
                'fotos' => [
                    ['path' => 'images/seed/galeri-1.jpg', 'caption' => 'Warga bergotong royong membersihkan bahu jalan dan saluran air desa'],
                    ['path' => 'images/seed/berita-3.jpg', 'caption' => 'Pembersihan rumput liar dan tumpukan daun di lingkungan permukiman'],
                    ['path' => 'images/seed/agenda-10.jpg', 'caption' => 'Kegiatan kebersihan serentak ibu-ibu dan kader lingkungan RW'],
                ],
            ],
            [
                'slug' => 'pembangunan-jalan-lingkungan',
                'judul' => 'Pembangunan Jalan Lingkungan RW 02',
                'kategori' => 'Pembangunan',
                'hari' => 15,
                'lokasi' => 'Dusun Mendungan RW 02',
                'cover' => 'images/seed/galeri-2.jpg',
                'deskripsi' => 'Tahapan pengerasan jalan lingkungan dan perapihan tepi drainase sepanjang 320 meter dari anggaran Dana Desa.',
                'fotos' => [
                    ['path' => 'images/seed/galeri-2.jpg', 'caption' => 'Akses jalan lingkungan permukiman yang sudah dirapikan'],
                    ['path' => 'images/seed/berita-2.jpg', 'caption' => 'Pekerjaan peningkatan ruas jalan lingkungan RW 02 Dusun Mendungan'],
                    ['path' => 'images/seed/berita-11.jpg', 'caption' => 'Normalisasi saluran irigasi dan tepian pengairan desa'],
                ],
            ],
            [
                'slug' => 'musyawarah-desa-penetapan-rkpdes',
                'judul' => 'Musyawarah Desa Penetapan RKPDes',
                'kategori' => 'Pemerintahan',
                'hari' => 24,
                'lokasi' => 'Aula Kantor Desa Pabelan',
                'cover' => 'images/seed/galeri-3.jpg',
                'deskripsi' => 'Suasana musyawarah perencanaan pembangunan bersama Kepala Desa, BPD, perangkat dusun, dan perwakilan tokoh masyarakat.',
                'fotos' => [
                    ['path' => 'images/seed/galeri-3.jpg', 'caption' => 'Suasana musyawarah dan koordinasi bersama perangkat serta tokoh warga'],
                    ['path' => 'images/seed/agenda-5.jpg', 'caption' => 'Penyampaian usulan prioritas pembangunan di aula desa'],
                    ['path' => 'images/seed/agenda-2.jpg', 'caption' => 'Rapat koordinasi Ketua RT dan pengurus RW Desa Pabelan'],
                ],
            ],
            [
                'slug' => 'kirab-budaya-bersih-dusun-pabelan',
                'judul' => 'Kirab Budaya dan Pengajian Akbar Desa Pabelan',
                'kategori' => 'Budaya',
                'hari' => 33,
                'lokasi' => 'Jl. Ahmad Yani - Lapangan Desa Pabelan',
                'cover' => 'images/seed/galeri-4.jpg',
                'deskripsi' => 'Pawai budaya masyarakat antar-RW dengan kesenian karawitan, gunungan hasil bumi, dan doa bersama keselamatan desa.',
                'fotos' => [
                    ['path' => 'images/seed/galeri-4.jpg', 'caption' => 'Penampilan kesenian tradisional Jawa pada acara kebudayaan desa'],
                    ['path' => 'images/seed/agenda-9.jpg', 'caption' => 'Pentas karawitan dan bazar rakyat memeriahkan kegiatan warga'],
                    ['path' => 'images/seed/agenda-8.jpg', 'caption' => 'Peringatan hari besar dan sarasehan warga di lapangan desa'],
                ],
            ],
            [
                'slug' => 'turnamen-bola-voli-antar-rw-pabelan',
                'judul' => 'Turnamen Bola Voli Antar-RW Pabelan Cup',
                'kategori' => 'Olahraga',
                'hari' => 41,
                'lokasi' => 'Lapangan Voli Dusun Tegalsari',
                'cover' => 'images/seed/galeri-5.jpg',
                'deskripsi' => 'Kompetisi olahraga persahabatan antarpemuda RW se-Desa Pabelan yang diinisiasi oleh Karang Taruna.',
                'fotos' => [
                    ['path' => 'images/seed/galeri-5.jpg', 'caption' => 'Pertandingan olahraga persahabatan antarpemuda dusun'],
                    ['path' => 'images/seed/agenda-11.jpg', 'caption' => 'Suasana lapangan olahraga desa saat turnamen berlangsung'],
                    ['path' => 'images/seed/agenda-4.jpg', 'caption' => 'Kegiatan senam pagi bersama warga di halaman balai desa'],
                ],
            ],
            [
                'slug' => 'bakti-sosial-donor-darah-balai-desa',
                'judul' => 'Bakti Sosial Donor Darah Bersama PMI Sukoharjo',
                'kategori' => 'Lainnya',
                'hari' => 49,
                'lokasi' => 'Pendopo Balai Desa Pabelan',
                'cover' => 'images/seed/galeri-6.jpg',
                'deskripsi' => 'Kegiatan donor darah sukarela dan cek golongan darah yang diikuti perangkat desa, mahasiswa, dan warga sekitar.',
                'fotos' => [
                    ['path' => 'images/seed/galeri-6.jpg', 'caption' => 'Pelayanan kesehatan dan donor darah sukarela bersama tim medis'],
                    ['path' => 'images/seed/berita-10.jpg', 'caption' => 'Warga antre tertib mengikuti aksi donor darah di balai desa'],
                    ['path' => 'images/seed/berita-4.jpg', 'caption' => 'Pemeriksaan kesehatan berkala kader posyandu dan warga'],
                ],
            ],
        ];

        foreach ($galeri as $g) {
            $eksisting = Galeri::where('slug', $g['slug'])->first();
            $coverSimpan = ($eksisting?->cover_image && file_exists(public_path($eksisting->cover_image)))
                ? $eksisting->cover_image
                : $g['cover'];

            $album = Galeri::updateOrCreate(
                ['slug' => $g['slug']],
                [
                    'judul' => $g['judul'],
                    'kategori' => $g['kategori'],
                    'tanggal_kegiatan' => $hariIni->copy()->subDays($g['hari'])->toDateString(),
                    'lokasi' => $g['lokasi'],
                    'cover_image' => $coverSimpan,
                    'deskripsi' => $g['deskripsi'],
                ]
            );

            foreach ($g['fotos'] as $fotoData) {
                GaleriFoto::updateOrCreate(
                    ['galeri_id' => $album->id, 'file_path' => $fotoData['path']],
                    ['caption' => $fotoData['caption']]
                );
            }
        }
    }
}
