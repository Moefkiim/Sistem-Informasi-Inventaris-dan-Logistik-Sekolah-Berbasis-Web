<?php

namespace Database\Seeders;

use App\Models\KibA;
use App\Models\KibB;
use App\Models\KibC;
use App\Models\KibD;
use App\Models\KibE;
use App\Models\KibF;
use App\Models\NonInventaris;
use Illuminate\Database\Seeder;

class KibDummySeeder extends Seeder
{
    public function run(): void
    {
        $kibARecords = $this->seedKibA();
        $this->seedKibB();
        $this->seedKibC($kibARecords);
        $this->seedKibD($kibARecords);
        $this->seedKibE();
        $this->seedKibF($kibARecords);
        $this->seedNonInventaris();
    }

    /**
     * @return array<int, KibA>
     */
    private function seedKibA(): array
    {
        $names = [
            'Tanah Gedung Utama Sekolah', 'Tanah Bengkel TKRO', 'Tanah Bengkel TBSM',
            'Tanah Gedung Lab RPL', 'Tanah Gedung Lab TKJ', 'Tanah Lapangan Upacara',
            'Tanah Lapangan Olahraga Basket', 'Tanah Area Parkir Guru', 'Tanah Area Parkir Siswa',
            'Tanah Gedung Perpustakaan', 'Tanah Masjid Sekolah', 'Tanah Kantin Sehat',
            'Tanah Kebun Praktik Pertanian', 'Tanah Greenhouse Sekolah', 'Tanah Ruang Kelas Blok A',
            'Tanah Ruang Kelas Blok B', 'Tanah Ruang Kelas Blok C', 'Tanah Gedung Aula Serbaguna',
            'Tanah Pos Keamanan Depan', 'Tanah Gudang Sarpras', 'Tanah Lab AKL & OTKP',
            'Tanah Taman Literasi', 'Tanah Area Biopori & Kompos', 'Tanah Rumah Penjaga Sekolah',
            'Tanah Ruang OSIS & Ekskul', 'Tanah Unit Produksi Sekolah', 'Tanah Akses Jalan Masuk Timur',
            'Tanah Akses Jalan Masuk Barat', 'Tanah Lahan Cadangan Pengembangan 1', 'Tanah Lahan Cadangan Pengembangan 2',
        ];
        $hakList = ['Hak Pakai', 'Hak Milik', 'Hak Pengelolaan'];
        $asalList = ['Pembelian APBD', 'Hibah Pemerintah Daerah', 'Wakaf Masyarakat', 'Bantuan Provinsi'];
        $records = [];

        foreach ($names as $i => $nama) {
            $num = $i + 1;
            $kode = sprintf('KIB-A-%04d', $num);
            $tahun = 2005 + ($i % 20);

            $records[] = KibA::updateOrCreate(
                ['kode_barang' => $kode, 'nomor_register' => '0001'],
                [
                    'nama_barang' => $nama,
                    'luas_m2' => 250 + ($num * 145.5),
                    'tahun_pengadaan' => $tahun,
                    'letak_alamat' => "Jl. Raya Sukatani Km. ".($num % 5 + 1).", Blok ".chr(65 + ($i % 6)).", Purwakarta",
                    'status_hak' => $hakList[$i % count($hakList)],
                    'sertifikat_tanggal' => sprintf('%04d-%02d-%02d', $tahun, ($i % 12) + 1, ($i % 25) + 1),
                    'sertifikat_nomor' => sprintf('SHP-%04d/SKT/%03d', $tahun, $num),
                    'penggunaan' => 'Sarana Pendidikan SMKN 1 Sukatani',
                    'asal_usul' => $asalList[$i % count($asalList)],
                    'harga' => 150000000 + ($num * 45000000),
                    'keterangan' => "Bidang tanah aset sekolah ke-{$num}",
                ]
            );
        }

        return $records;
    }

    private function seedKibB(): void
    {
        $items = [
            ['Komputer PC Lab RPL', 'Lenovo ThinkCentre M70q', 'Core i5 / 16GB', 'Logam & Plastik', 8500000],
            ['Laptop Inventaris Guru', 'ASUS ExpertBook B1', '14 Inch', 'Aluminium', 9200000],
            ['Proyektor LCD Ruang Kelas', 'Epson EB-X500', '3600 Lumens', 'Plastik', 6800000],
            ['Printer Laser Multifungsi', 'HP LaserJet Pro MFP', 'A4 Monochrome', 'Plastik', 4200000],
            ['AC Split Lab Komputer', 'Daikin FTC25NV14', '1 PK', 'Plastik & Logam', 5100000],
            ['Router Core Jaringan', 'MikroTik RB4011iGS+', '10 Port Gigabit', 'Besi', 3900000],
            ['Switch Managed 24 Port', 'TP-Link TL-SG3428', '24 Port + 4 SFP', 'Besi', 3400000],
            ['UPS Server Rackmount', 'APC Smart-UPS 1500VA', '1500 VA', 'Besi', 7500000],
            ['Mesin Bubut Praktik', 'Krisbow KW15-486', '750 Watt', 'Baja Cor', 28500000],
            ['Mesin Las Inverter', 'Lakoni Falcon 160e', '160 Ampere', 'Besi', 2100000],
            ['Kompresor Angin Bengkel', 'Swan SVU-202', '2 HP / 85 Liter', 'Besi', 6400000],
            ['Dongkrak Buaya Hidrolik', 'Tekiro 3 Ton', '3 Ton', 'Baja', 1850000],
            ['Scanner OBD2 Diagnostik', 'Launch X431 Pro', '10 Inch Tablet', 'Plastik', 14500000],
            ['Sepeda Motor Praktik TBSM', 'Honda Supra X 125', '125 CC', 'Baja & Plastik', 19500000],
            ['Mobil Unit Praktik TKRO', 'Toyota Avanza 1.3', '1329 CC', 'Baja', 165000000],
            ['Oscilloscope Digital Lab', 'Rigol DS1054Z', '50 MHz 4 Ch', 'Plastik', 6200000],
            ['Sound System Aula', 'Yamaha Stagepas 600BT', '680 Watt', 'Kayu & Plastik', 13800000],
            ['Kamera DSLR Dokumentasi', 'Canon EOS 200D II', '24.1 MP', 'Polikarbonat', 9800000],
            ['Televisi Smart Display', 'Samsung Crystal UHD', '55 Inch', 'Plastik & Kaca', 7900000],
            ['Mesin Fotokopi TU', 'Canon imageRUNNER 2206N', 'A3/A4', 'Plastik & Besi', 24500000],
            ['Meja Guru Kayu Jati', 'Lokal Pengrajin', '120x60x75 cm', 'Kayu Jati', 1450000],
            ['Kursi Kerja Ergonomis', 'Chitose Caesar', 'Standar Kantor', 'Besi & Kain', 950000],
            ['Lemari Arsip Besi 2 Pintu', 'Brother B-204', '185x90x45 cm', 'Plat Besi', 2350000],
            ['Brankas Dokumen Sekolah', 'Ichiban HS-40A', '50 Kg', 'Baja Tahan Api', 4800000],
            ['Generator Set Cadangan', 'Honda EU30is', '3000 Watt', 'Besi', 22000000],
            ['Mesin Pemotong Rumput', 'Honda UMR435N', '35 CC', 'Besi & Plastik', 3600000],
            ['Dispenser Galon Bawah', 'Sharp SWD-72EHL', 'Hot & Cold', 'Plastik & Baja', 2400000],
            ['CCTV NVR 16 Channel', 'Hikvision DS-7616NI', '16 Channel 4TB', 'Besi', 6700000],
            ['Papan Tulis Interaktif', 'BenQ RP6503', '65 Inch 4K', 'Aluminium & Kaca', 42000000],
            ['Mesin Absensi Sidik Jari', 'Solution X100-C', 'TCP/IP & USB', 'Plastik', 1650000],
        ];
        $asalList = ['Pembelian BOS', 'Bantuan DAK', 'Pembelian APBD', 'Hibah DUDI'];

        foreach ($items as $i => [$nama, $merk, $ukuran, $bahan, $harga]) {
            $num = $i + 1;
            $kode = sprintf('KIB-B-%04d', $num);
            $isVehicle = str_contains($nama, 'Motor') || str_contains($nama, 'Mobil');

            KibB::updateOrCreate(
                ['kode_barang' => $kode, 'nomor_register' => '0001'],
                [
                    'nama_barang' => $nama,
                    'merk_type' => $merk,
                    'ukuran_cc' => $ukuran,
                    'bahan' => $bahan,
                    'tahun_pembelian' => 2020 + ($i % 7),
                    'no_pabrik' => sprintf('PAB-202%d-%04d', $i % 7, $num),
                    'no_rangka' => $isVehicle ? sprintf('MH1JB911%06d', $num * 137) : null,
                    'no_mesin' => $isVehicle ? sprintf('JB91E%07d', $num * 251) : null,
                    'no_polisi' => $isVehicle ? sprintf('T %04d SK', 4100 + $num) : null,
                    'no_bpkb' => $isVehicle ? sprintf('BPKB-%06d', 880000 + $num) : null,
                    'asal_usul' => $asalList[$i % count($asalList)],
                    'harga' => $harga,
                    'keterangan' => "Unit inventaris peralatan sekolah ke-{$num}",
                ]
            );
        }
    }

    /**
     * @param  array<int, KibA>  $kibARecords
     */
    private function seedKibC(array $kibARecords): void
    {
        $names = [
            'Gedung Ruang Kelas X RPL', 'Gedung Ruang Kelas XI RPL', 'Gedung Ruang Kelas XII RPL',
            'Gedung Ruang Kelas X TKJ', 'Gedung Ruang Kelas XI TKJ', 'Gedung Ruang Kelas XII TKJ',
            'Gedung Lab Komputer RPL 1', 'Gedung Lab Komputer RPL 2', 'Gedung Lab Jaringan TKJ 1',
            'Gedung Lab Jaringan TKJ 2', 'Bengkel Praktik TKRO', 'Bengkel Praktik TBSM',
            'Lab Akuntansi AKL', 'Lab Perkantoran OTKP', 'Gedung Tata Usaha & Pimpinan',
            'Gedung Ruang Guru Utama', 'Gedung Perpustakaan Sekolah', 'Gedung Aula Serbaguna',
            'Masjid Al-Ilmu Sekolah', 'Gedung Kantin Sehat Siswa', 'Gedung UKS & Bimbingan Konseling',
            'Gedung Koperasi Siswa', 'Gudang Logistik & Sarpras', 'Toilet Siswa Blok Utara',
            'Toilet Siswa Blok Selatan', 'Toilet Guru & Tamu', 'Pos Satpam Gerbang Utama',
            'Gedung Ruang OSIS & Pramuka', 'Gedung Unit Produksi Jasa', 'Selasar Penghubung Blok A-B',
        ];
        $kondisiList = ['B', 'B', 'B', 'KB', 'RB'];
        $asalList = ['APBD Provinsi', 'DAK Fisik', 'Hibah Komite', 'APBN'];

        foreach ($names as $i => $nama) {
            $num = $i + 1;
            $kode = sprintf('KIB-C-%04d', $num);
            $tanah = ($i % 3 !== 2) ? ($kibARecords[$i % count($kibARecords)] ?? null) : null;
            $tahun = 2012 + ($i % 14);

            KibC::updateOrCreate(
                ['kode_barang' => $kode, 'nomor_register' => '0001'],
                [
                    'nama_barang' => $nama,
                    'kondisi' => $kondisiList[$i % count($kondisiList)],
                    'bertingkat' => $i % 3 === 0,
                    'beton' => $i % 5 !== 4,
                    'luas_lantai_m2' => 64 + ($num * 18.5),
                    'letak_alamat' => 'Komplek SMKN 1 Sukatani, Blok '.chr(65 + ($i % 6)),
                    'dokumen_tanggal' => sprintf('%04d-%02d-15', $tahun, ($i % 12) + 1),
                    'dokumen_nomor' => sprintf('IMB-%04d/%03d', $tahun, $num),
                    'luas_tanah_m2' => 100 + ($num * 25),
                    'status_tanah' => 'Tanah Milik Pemda',
                    'kib_a_id' => $tanah?->id,
                    'kode_tanah' => $tanah?->kode_barang,
                    'asal_usul_tanah' => $asalList[$i % count($asalList)],
                    'harga' => 125000000 + ($num * 32000000),
                    'keterangan' => "Bangunan gedung sekolah ke-{$num}",
                ]
            );
        }
    }

    /**
     * @param  array<int, KibA>  $kibARecords
     */
    private function seedKibD(array $kibARecords): void
    {
        $names = [
            'Jalan Masuk Gerbang Utama', 'Jalan Lingkungan Blok A', 'Jalan Lingkungan Blok B',
            'Jalan Akses Bengkel Otomotif', 'Jalan Paving Area Parkir', 'Saluran Drainase Depan',
            'Saluran Drainase Belakang', 'Saluran Pembuangan Air Hujan Timur', 'Saluran Pembuangan Air Hujan Barat',
            'Sumur Bor & Menara Air 1', 'Sumur Bor & Menara Air 2', 'Jaringan Pipa Air Bersih Blok A',
            'Jaringan Pipa Air Bersih Blok B', 'Jaringan Listrik 3 Phase Utama', 'Jaringan Listrik Bengkel TKRO',
            'Jaringan Listrik Lab Komputer', 'Instalasi Panel Surya Atap', 'Jaringan Fiber Optik Gedung A-B',
            'Jaringan Fiber Optik Lab TKJ', 'Jaringan LAN Gedung Administrasi', 'Instalasi Hydrant Kebakaran',
            'Instalasi Penangkal Petir Gedung A', 'Instalasi Penangkal Petir Bengkel', 'Pagar Keliling Sisi Utara',
            'Pagar Keliling Sisi Selatan', 'Pagar Keliling Sisi Timur', 'Pagar Keliling Sisi Barat',
            'Jembatan Saluran Akses Gerbang', 'Lampu Penerangan Jalan Area Sekolah', 'Septic Tank Komunal & Resapan',
        ];
        $konstruksiList = ['Paving Block', 'Beton Bertulang', 'Aspal Hotmix', 'Pipa PVC & Besi', 'Kabel NYY & FO'];
        $kondisiList = ['B', 'B', 'KB', 'B', 'RB'];

        foreach ($names as $i => $nama) {
            $num = $i + 1;
            $kode = sprintf('KIB-D-%04d', $num);
            $tanah = ($i % 2 === 0) ? ($kibARecords[$i % count($kibARecords)] ?? null) : null;
            $tahun = 2015 + ($i % 11);
            $panjangKm = round(0.05 + ($num * 0.015), 3);
            $lebarM = round(1.5 + ($i % 5) * 0.75, 2);

            KibD::updateOrCreate(
                ['kode_barang' => $kode, 'nomor_register' => '0001'],
                [
                    'nama_barang' => $nama,
                    'konstruksi' => $konstruksiList[$i % count($konstruksiList)],
                    'panjang_km' => $panjangKm,
                    'lebar_m' => $lebarM,
                    'luas_m2' => round($panjangKm * 1000 * $lebarM, 2),
                    'letak_lokasi' => 'Area Komplek SMKN 1 Sukatani Sektor '.(($i % 4) + 1),
                    'dokumen_tanggal' => sprintf('%04d-%02d-10', $tahun, ($i % 12) + 1),
                    'dokumen_nomor' => sprintf('BAST-JIJ-%04d/%03d', $tahun, $num),
                    'status_tanah' => 'Tanah Milik Pemda',
                    'kib_a_id' => $tanah?->id,
                    'kode_tanah' => $tanah?->kode_barang,
                    'asal_usul_tanah' => 'APBD Provinsi',
                    'harga' => 18000000 + ($num * 6500000),
                    'kondisi' => $kondisiList[$i % count($kondisiList)],
                    'keterangan' => "Prasarana jalan/irigasi/jaringan ke-{$num}",
                ]
            );
        }
    }

    private function seedKibE(): void
    {
        $buku = [
            ['Buku Paket Pemrograman Web', 'Rinaldi Munir / Informatika', 'Cetakan 2024, 420 hal'],
            ['Buku Administrasi Infrastruktur Jaringan', 'Iwan Sofana / Erlangga', 'Kurikulum Merdeka, 360 hal'],
            ['Buku Pemeliharaan Mesin Kendaraan', 'Daryanto / Bumi Aksara', 'Edisi Revisi, 310 hal'],
            ['Buku Teknik Sepeda Motor', 'Jama Jalius / Kemdikbud', 'Jilid 1-3, Full Color'],
            ['Buku Akuntansi Keuangan SMK', 'Harti Dwi / Erlangga', 'Kelas XI-XII, 380 hal'],
            ['Buku Otomatisasi Tata Kelola Perkantoran', 'Endang Sri / Yudhistira', 'Edisi 2024, 290 hal'],
            ['Buku Matematika Terapan SMK', 'Kasmina & Toali / Erlangga', '350 halaman'],
            ['Kamus Besar Bahasa Indonesia', 'Badan Bahasa / Balai Pustaka', 'Edisi V Hardcover'],
            ['Kamus Lengkap Inggris-Indonesia', 'John M. Echols / Gramedia', 'Hardcover 720 hal'],
            ['Ensiklopedia Sains & Teknologi', 'Tim Redaksi / Lentera Abadi', 'Set 8 Jilid'],
        ];
        $kesenian = [
            ['Seperangkat Gamelan Degung', 'Jawa Barat', 'Pengrajin Bogor', 'Perunggu & Kayu'],
            ['Set Angklung Paduan Suara', 'Bandung', 'Saung Angklung Udjo', 'Bambu Hitam'],
            ['Kendang Rampak Tradisional', 'Purwakarta', 'Sanggar Lokal', 'Kayu Nangka & Kulit'],
            ['Suling Bambu Sunda Set', 'Subang', 'Pengrajin Tradisional', 'Bambu Tamiang'],
            ['Lukisan Tokoh Pendidikan Nasional', 'Yogyakarta', 'Seniman Lokal', 'Kanvas & Cat Minyak'],
            ['Patung Lambang Garuda Pancasila', 'Jawa Tengah', 'Pengrajin Ukir', 'Kayu Jati Ukir'],
            ['Set Kostum Tari Jaipong', 'Karawang', 'Sanggar Busana', 'Kain Sutra & Payet'],
            ['Rebana Hadroh Lengkap', 'Jepara', 'Pengrajin Jepara', 'Kayu Mahoni & Kulit'],
            ['Gitar Akustik Ruang Musik', 'Indonesia', 'Yamaha Indonesia', 'Kayu Spruce'],
            ['Keyboard Musik Ekskul', 'Jepang', 'Yamaha PSR-SX600', 'Plastik & Elektronik'],
        ];
        $hewanTumbuhan = [
            ['Pohon Mangga Kebun Sekolah', 'Mangga Harum Manis', 'Tinggi 3,5 m'],
            ['Pohon Jambu Air Halaman', 'Jambu Citra', 'Tinggi 3 m'],
            ['Tanaman Palem Raja Gerbang', 'Roystonea Regia', 'Tinggi 4 m'],
            ['Pohon Ketapang Kencana Taman', 'Terminalia Mantaly', 'Tinggi 4,5 m'],
            ['Tanaman Bougenville Koridor', 'Bougainvillea Spectabilis', 'Tinggi 1,2 m'],
            ['Bibit Pohon Jati Lahan Praktik', 'Tectona Grandis', 'Tinggi 2,5 m'],
            ['Tanaman Pucuk Merah Pembatas', 'Syzygium Myrtifolium', 'Tinggi 1,5 m'],
            ['Kolam Bibit Ikan Lele Praktik', 'Lele Sangkuriang', 'Ukuran 12-15 cm'],
            ['Kolam Bibit Ikan Nila Praktik', 'Nila Nirwana', 'Ukuran 10-12 cm'],
            ['Tanaman Hidroponik Greenhouse', 'Selada & Pakcoy', 'Set 120 Lubang'],
        ];

        $num = 0;
        foreach ($buku as $i => [$nama, $judul, $spek]) {
            $num++;
            KibE::updateOrCreate(
                ['kode_barang' => sprintf('KIB-E-%04d', $num), 'nomor_register' => '0001'],
                [
                    'jenis_aset' => 'buku',
                    'nama_barang' => $nama,
                    'buku_judul_pencipta' => $judul,
                    'buku_spesifikasi' => $spek,
                    'jumlah' => 25 + ($i * 5),
                    'tahun_cetak_pembelian' => 2021 + ($i % 5),
                    'asal_usul' => 'Pembelian BOS',
                    'harga' => 1750000 + ($i * 450000),
                    'keterangan' => 'Koleksi perpustakaan sekolah',
                ]
            );
        }

        foreach ($kesenian as $i => [$nama, $asalDaerah, $pencipta, $bahan]) {
            $num++;
            KibE::updateOrCreate(
                ['kode_barang' => sprintf('KIB-E-%04d', $num), 'nomor_register' => '0001'],
                [
                    'jenis_aset' => 'kesenian',
                    'nama_barang' => $nama,
                    'kesenian_asal_daerah' => $asalDaerah,
                    'kesenian_pencipta' => $pencipta,
                    'kesenian_bahan' => $bahan,
                    'jumlah' => 1 + ($i % 4),
                    'tahun_cetak_pembelian' => 2020 + ($i % 6),
                    'asal_usul' => 'Bantuan Dinas Pendidikan',
                    'harga' => 2200000 + ($i * 1100000),
                    'keterangan' => 'Perlengkapan seni & budaya sekolah',
                ]
            );
        }

        foreach ($hewanTumbuhan as $i => [$nama, $jenis, $ukuran]) {
            $num++;
            KibE::updateOrCreate(
                ['kode_barang' => sprintf('KIB-E-%04d', $num), 'nomor_register' => '0001'],
                [
                    'jenis_aset' => 'hewan_tumbuhan',
                    'nama_barang' => $nama,
                    'hewan_tumbuhan_jenis' => $jenis,
                    'hewan_tumbuhan_ukuran' => $ukuran,
                    'jumlah' => 5 + ($i * 3),
                    'tahun_cetak_pembelian' => 2022 + ($i % 4),
                    'asal_usul' => 'Pengadaan Sekolah',
                    'harga' => 850000 + ($i * 350000),
                    'keterangan' => 'Aset hayati penghijauan & praktik',
                ]
            );
        }
    }

    /**
     * @param  array<int, KibA>  $kibARecords
     */
    private function seedKibF(array $kibARecords): void
    {
        $projects = [
            'Pembangunan Ruang Praktik Siswa RPL', 'Pembangunan Ruang Praktik Siswa TKJ',
            'Renovasi Atap Bengkel TKRO', 'Perluasan Bengkel Praktik TBSM',
            'Pembangunan Lab Komputer Lantai 2', 'Rehabilitasi Ruang Kelas Blok A',
            'Rehabilitasi Ruang Kelas Blok B', 'Pembangunan Kanopi Parkir Siswa',
            'Pembangunan Kanopi Parkir Guru', 'Renovasi Plafon Perpustakaan',
            'Pembangunan Toilet Siswa Baru', 'Pembangunan Ruang Studio Multimedia',
            'Renovasi Panggung Aula Serbaguna', 'Pembangunan Gudang Arsip Baru',
            'Perluasan Teras Masjid Sekolah', 'Pembangunan Kios Kantin Sehat',
            'Pengerjaan Paving Lapangan Upacara', 'Pembangunan Pos Keamanan Belakang',
            'Pembangunan Ruang Meeting Guru', 'Renovasi Ruang Tata Usaha',
            'Pembangunan Greenhouse Hidroponik', 'Pembangunan Selasar Blok C-D',
            'Rehabilitasi Pagar Depan Sekolah', 'Pembangunan Ruang BKK & Alumni',
            'Pembangunan Ruang Server Terpadu', 'Renovasi Instalasi Listrik Utama',
            'Pembangunan Bak Penampung Air Hujan', 'Pembangunan Taman Baca Outdoor',
            'Renovasi Dinding Penahan Tanah', 'Pembangunan Ruang Praktik AKL Baru',
        ];
        $jenisList = ['P', 'P', 'SP', 'P', 'D'];
        $sumberList = ['APBD Provinsi', 'DAK Fisik', 'APBN', 'Bantuan CSR'];

        foreach ($projects as $i => $nama) {
            $num = $i + 1;
            $tanah = ($i % 3 !== 2) ? ($kibARecords[$i % count($kibARecords)] ?? null) : null;
            $tahun = 2024 + ($i % 3);
            $bulan = ($i % 12) + 1;

            KibF::updateOrCreate(
                ['nama_barang' => $nama],
                [
                    'jenis_bangunan' => $jenisList[$i % count($jenisList)],
                    'bertingkat' => $i % 3 === 0,
                    'beton' => $i % 4 !== 3,
                    'luas_m2' => 45 + ($num * 12.5),
                    'letak_lokasi' => 'Komplek SMKN 1 Sukatani Zona '.chr(65 + ($i % 5)),
                    'dokumen_tanggal' => sprintf('%04d-%02d-05', $tahun, $bulan),
                    'dokumen_nomor' => sprintf('SPK-%04d/KDP/%03d', $tahun, $num),
                    'tanggal_mulai' => sprintf('%04d-%02d-15', $tahun, $bulan),
                    'status_tanah' => 'Tanah Milik Pemda',
                    'kib_a_id' => $tanah?->id,
                    'kode_tanah' => $tanah?->kode_barang,
                    'asal_usul_pembiayaan' => $sumberList[$i % count($sumberList)],
                    'nilai_kontrak' => 45000 + ($num * 28000), // satuan ribuan Rp
                    'keterangan' => "Proyek konstruksi dalam pengerjaan ke-{$num}",
                ]
            );
        }
    }

    private function seedNonInventaris(): void
    {
        $items = [
            ['Mouse Optik Kabel USB', 'Logitech B100', 'Standar', 'Plastik', 75000],
            ['Keyboard Kabel USB', 'Logitech K120', 'Full Size', 'Plastik', 145000],
            ['Flashdisk 32GB', 'SanDisk Cruzer Blade', '32 GB', 'Plastik', 65000],
            ['Flashdisk 64GB', 'Kingston DataTraveler', '64 GB', 'Logam', 95000],
            ['Kabel Patchcord LAN 3m', 'Belden Cat6', '3 Meter', 'PVC & Tembaga', 45000],
            ['Konektor RJ45 Pack', 'AMP Commscope', 'Isi 50 Pcs', 'Plastik', 85000],
            ['Stop Kontak 4 Lubang + Saklar', 'Uticon ST-1482SW', '1,5 Meter', 'Plastik & Kuningan', 115000],
            ['Kalkulator Ilmiah', 'Casio FX-350ES', 'Standar', 'Plastik', 210000],
            ['Papan Klip Kayu', 'Bantex Clipboard', 'Folio', 'Kayu & Besi', 28000],
            ['Stapler Besar Kantor', 'Joyko HD-50', 'No. 3', 'Besi & Plastik', 42000],
            ['Pembolong Kertas 2 Lubang', 'Kenko Punch No. 85', 'Sedang', 'Besi', 55000],
            ['Gunting Kertas Stainless', 'Joyko SC-848', '8 Inch', 'Baja Tahan Karat', 22000],
            ['Obeng Set Presisi', 'Tekiro 6 Pcs', 'Plus & Minus', 'Baja Vanadium', 165000],
            ['Tang Kombinasi Bengkel', 'Tekiro 7 Inch', '7 Inch', 'Baja', 95000],
            ['Tang Crimping RJ45', 'Proskit CP-376TR', 'Standar', 'Baja & Karet', 195000],
            ['LAN Cable Tester', 'NetLINE NT-01', 'RJ45 / RJ11', 'Plastik', 85000],
            ['Multimeter Digital Mini', 'Heles UX-838TR', 'Digital', 'Plastik', 135000],
            ['Solder Listrik 40 Watt', 'Dekko 40W', '40 Watt', 'Besi & Plastik', 110000],
            ['Meteran Gulung 5 Meter', 'Stanley PowerLock', '5 Meter', 'Baja & Plastik', 78000],
            ['Penggaris Besi 60 cm', 'Butterfly', '60 cm', 'Stainless Steel', 32000],
            ['Sapu Ijuk Lantai', 'Nagata 306', 'Standar', 'Ijuk & Kayu', 35000],
            ['Kain Pel Lantai Gagang', 'Bolde Super Mop Refill', 'Standar', 'Microfiber & Alum', 125000],
            ['Tempat Sampah Injak', 'Shinpo 15L', '15 Liter', 'Plastik', 98000],
            ['Jam Dinding Kelas', 'Seiko Quartz Lokal', 'Diameter 30 cm', 'Plastik & Kaca', 140000],
            ['Penghapus Whiteboard Magnet', 'Snowman', 'Standar', 'Busa & Plastik', 18000],
            ['Tinta Isi Ulang Printer Hitam', 'Epson 003 Original', '65 ml', 'Cair / Botol', 92000],
            ['Kabel HDMI 3 Meter', 'Vention 4K', '3 Meter', 'PVC & Tembaga', 88000],
            ['Adapter HDMI ke VGA', 'UGREEN', '15 cm', 'Plastik', 120000],
            ['Lampu LED Bohlam 18W', 'Philips TrueForce', '18 Watt', 'Plastik', 58000],
            ['Gembok Pintu Ruang Kelas', 'Solid 50mm', '50 mm', 'Kuningan & Baja', 130000],
        ];
        $asalList = ['Pembelian BOS', 'Kas Operasional', 'Pembelian APBD'];

        foreach ($items as $i => [$nama, $merk, $ukuran, $bahan, $harga]) {
            $num = $i + 1;
            $kode = sprintf('NON-INV-%04d', $num);

            NonInventaris::updateOrCreate(
                ['kode_barang' => $kode, 'nomor_register' => '0001'],
                [
                    'nama_barang' => $nama,
                    'merk_type' => $merk,
                    'ukuran_cc' => $ukuran,
                    'bahan' => $bahan,
                    'tahun_pembelian' => 2023 + ($i % 4),
                    'asal_usul' => $asalList[$i % count($asalList)],
                    'harga' => $harga,
                    'keterangan' => "Barang belanja non kapitalisasi (< Rp 300.000) ke-{$num}",
                ]
            );
        }
    }
}
