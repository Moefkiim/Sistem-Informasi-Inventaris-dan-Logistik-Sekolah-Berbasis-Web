<?php

namespace App\Support;

use App\Models\KibA;
use App\Models\KibB;
use App\Models\KibC;
use App\Models\KibD;
use App\Models\KibE;
use App\Models\KibF;
use App\Models\NonInventaris;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Definisi tunggal skema tabel, filter, dan format ekspor untuk seluruh KIB A–F & Non Inventaris.
 */
class KibReportSchema
{
    public const DEFAULT_KIB = 'kib_b';

    /**
     * @var array<string, string>
     */
    private const OPTIONS = [
        'kib_a' => 'KIB A · Tanah',
        'kib_b' => 'KIB B · Peralatan & Mesin',
        'kib_c' => 'KIB C · Bangunan & Gedung',
        'kib_d' => 'KIB D · Jalan, Irigasi & Jaringan',
        'kib_e' => 'KIB E · Aset Tetap Lainnya',
        'kib_f' => 'KIB F · Konstruksi Dalam Pengerjaan',
        'non_inventaris' => 'Non Inventaris (< Rp 300.000)',
    ];

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return self::OPTIONS;
    }

    public static function resolve(?string $kib): string
    {
        return ($kib && array_key_exists($kib, self::OPTIONS)) ? $kib : self::DEFAULT_KIB;
    }

    public static function isValid(?string $kib): bool
    {
        return $kib !== null && array_key_exists($kib, self::OPTIONS);
    }

    public static function label(string $kib): string
    {
        return self::OPTIONS[$kib] ?? self::OPTIONS[self::DEFAULT_KIB];
    }

    public static function officialTitle(string $kib): string
    {
        return match ($kib) {
            'kib_a' => 'KARTU INVENTARIS BARANG (KIB A) — TANAH',
            'kib_b' => 'KARTU INVENTARIS BARANG (KIB B) — PERALATAN DAN MESIN',
            'kib_c' => 'KARTU INVENTARIS BARANG (KIB C) — BANGUNAN DAN GEDUNG',
            'kib_d' => 'KARTU INVENTARIS BARANG (KIB D) — JALAN, IRIGASI, DAN JARINGAN',
            'kib_e' => 'KARTU INVENTARIS BARANG (KIB E) — ASET TETAP LAINNYA',
            'kib_f' => 'KARTU INVENTARIS BARANG (KIB F) — KONSTRUKSI DALAM PENGERJAAN',
            'non_inventaris' => 'DAFTAR BELANJA BARANG YANG TIDAK DIKAPITALISASI (< Rp. 300.000,00)',
            default => 'KARTU INVENTARIS BARANG',
        };
    }

    public static function sheetName(string $kib): string
    {
        return match ($kib) {
            'kib_a' => 'KIB A',
            'kib_b' => 'KIB B',
            'kib_c' => 'KIB C',
            'kib_d' => 'KIB D',
            'kib_e' => 'KIB E',
            'kib_f' => 'KIB F',
            'non_inventaris' => 'NON INVENTARIS',
            default => 'KIB',
        };
    }

    public static function totalField(string $kib): string
    {
        return $kib === 'kib_f' ? 'nilai_kontrak' : 'harga';
    }

    public static function totalLabel(string $kib): string
    {
        return $kib === 'kib_f' ? 'Jumlah Nilai Kontrak (ribuan Rp)' : 'Jumlah Harga (Rp)';
    }

    /**
     * Urutan kolom persis sesuai docs/kib-spec.md (kolom 1 = No).
     *
     * @return array<int, string>
     */
    public static function columns(string $kib): array
    {
        return match ($kib) {
            'kib_a' => [
                'No', 'Jenis / Nama Barang', 'Kode Barang', 'Register', 'Luas (m²)',
                'Tahun Pengadaan', 'Letak / Alamat', 'Status Hak', 'Tgl Sertifikat',
                'No. Sertifikat', 'Penggunaan', 'Asal-usul', 'Harga (Rp)', 'Keterangan',
            ],
            'kib_b', 'non_inventaris' => [
                'No', 'Kode Barang', 'Jenis / Nama Barang', 'Register', 'Merk / Type',
                'Ukuran / CC', 'Bahan', 'Tahun Beli', 'No. Pabrik', 'No. Rangka',
                'No. Mesin', 'No. Polisi', 'No. BPKB', 'Asal-usul', 'Harga (Rp)', 'Keterangan',
            ],
            'kib_c' => [
                'No', 'Jenis / Nama Barang', 'Kode Barang', 'Register', 'Kondisi',
                'Bertingkat', 'Beton', 'Luas Lantai (m²)', 'Letak / Alamat', 'Tgl Dokumen',
                'No. Dokumen', 'Luas Tanah (m²)', 'Status Tanah', 'Kode Tanah',
                'Asal-usul Tanah', 'Harga (Rp)', 'Keterangan',
            ],
            'kib_d' => [
                'No', 'Jenis / Nama Barang', 'Kode Barang', 'Register', 'Konstruksi',
                'Panjang (Km)', 'Lebar (m)', 'Luas (m²)', 'Letak / Lokasi', 'Tgl Dokumen',
                'No. Dokumen', 'Status Tanah', 'Kode Tanah', 'Asal-usul Tanah',
                'Harga (Rp)', 'Kondisi', 'Keterangan',
            ],
            'kib_e' => [
                'No', 'Jenis / Nama Barang', 'Kode Barang', 'Register',
                'Buku: Judul/Pencipta', 'Buku: Spesifikasi',
                'Seni: Asal Daerah', 'Seni: Pencipta', 'Seni: Bahan',
                'Hewan/Tumbuhan: Jenis', 'Hewan/Tumbuhan: Ukuran',
                'Jumlah', 'Tahun', 'Asal-usul', 'Harga (Rp)', 'Keterangan',
            ],
            'kib_f' => [
                'No', 'Jenis / Nama Barang', 'Bangunan (P/SP/D)', 'Bertingkat', 'Beton',
                'Luas (m²)', 'Letak / Lokasi', 'Tgl Dokumen', 'No. Dokumen', 'Tgl Mulai',
                'Status Tanah', 'Kode Tanah', 'Asal Pembiayaan', 'Nilai Kontrak (ribuan Rp)', 'Keterangan',
            ],
            default => [],
        };
    }

    /**
     * Indeks kolom (0-based) yang berisi nilai numerik rata kanan.
     *
     * @return array<int, int>
     */
    public static function numericIndexes(string $kib): array
    {
        return match ($kib) {
            'kib_a' => [4, 12],
            'kib_b', 'non_inventaris' => [14],
            'kib_c' => [7, 11, 15],
            'kib_d' => [5, 6, 7, 14],
            'kib_e' => [11, 14],
            'kib_f' => [5, 13],
            default => [],
        };
    }

    /**
     * Indeks kolom (0-based) untuk baris total Jumlah Harga / Nilai Kontrak.
     */
    public static function priceColumnIndex(string $kib): int
    {
        return match ($kib) {
            'kib_a' => 12,
            'kib_b', 'non_inventaris' => 14,
            'kib_c' => 15,
            'kib_d' => 14,
            'kib_e' => 14,
            'kib_f' => 13,
            default => 1,
        };
    }

    /**
     * Konversi satu baris model KIB ke array nilai sesuai columns($kib).
     *
     * @return array<int, mixed>
     */
    public static function rowValues(string $kib, object $r, int $rowNo, bool $formatted = true): array
    {
        $fmtMoney = fn ($v) => $formatted ? number_format((int) $v, 0, ',', '.') : (int) $v;
        $fmtDec = fn ($v, int $d = 2) => $v === null ? ($formatted ? '-' : '') : ($formatted ? number_format((float) $v, $d, ',', '.') : (float) $v);
        $fmtDate = fn ($v) => $v ? $v->format('d/m/Y') : ($formatted ? '-' : '');
        $dash = $formatted ? '-' : '';

        return match ($kib) {
            'kib_a' => [
                $rowNo,
                $r->nama_barang,
                $r->kode_barang,
                $r->nomor_register,
                $fmtDec($r->luas_m2),
                $r->tahun_pengadaan ?: $dash,
                $r->letak_alamat ?: $dash,
                $r->status_hak ?: $dash,
                $fmtDate($r->sertifikat_tanggal),
                $r->sertifikat_nomor ?: $dash,
                $r->penggunaan ?: $dash,
                $r->asal_usul ?: $dash,
                $fmtMoney($r->harga),
                $r->keterangan ?: $dash,
            ],
            'kib_b', 'non_inventaris' => [
                $rowNo,
                $r->kode_barang,
                $r->nama_barang,
                $r->nomor_register,
                $r->merk_type ?: $dash,
                $r->ukuran_cc ?: $dash,
                $r->bahan ?: $dash,
                $r->tahun_pembelian ?: $dash,
                $r->no_pabrik ?: $dash,
                $r->no_rangka ?: $dash,
                $r->no_mesin ?: $dash,
                $r->no_polisi ?: $dash,
                $r->no_bpkb ?: $dash,
                $r->asal_usul ?: $dash,
                $fmtMoney($r->harga),
                $r->keterangan ?: $dash,
            ],
            'kib_c' => [
                $rowNo,
                $r->nama_barang,
                $r->kode_barang,
                $r->nomor_register,
                $r->kondisi,
                $r->bertingkat ? 'Bertingkat' : 'Tidak',
                $r->beton ? 'Beton' : 'Tidak',
                $fmtDec($r->luas_lantai_m2),
                $r->letak_alamat ?: $dash,
                $fmtDate($r->dokumen_tanggal),
                $r->dokumen_nomor ?: $dash,
                $fmtDec($r->luas_tanah_m2),
                $r->status_tanah ?: $dash,
                $r->kibA?->kode_barang ?: ($r->kode_tanah ?: $dash),
                $r->asal_usul_tanah ?: $dash,
                $fmtMoney($r->harga),
                $r->keterangan ?: $dash,
            ],
            'kib_d' => [
                $rowNo,
                $r->nama_barang,
                $r->kode_barang,
                $r->nomor_register,
                $r->konstruksi ?: $dash,
                $fmtDec($r->panjang_km, 3),
                $fmtDec($r->lebar_m),
                $fmtDec($r->luas_m2),
                $r->letak_lokasi ?: $dash,
                $fmtDate($r->dokumen_tanggal),
                $r->dokumen_nomor ?: $dash,
                $r->status_tanah ?: $dash,
                $r->kibA?->kode_barang ?: ($r->kode_tanah ?: $dash),
                $r->asal_usul_tanah ?: $dash,
                $fmtMoney($r->harga),
                $r->kondisi,
                $r->keterangan ?: $dash,
            ],
            'kib_e' => [
                $rowNo,
                $r->nama_barang,
                $r->kode_barang,
                $r->nomor_register,
                $r->buku_judul_pencipta ?: $dash,
                $r->buku_spesifikasi ?: $dash,
                $r->kesenian_asal_daerah ?: $dash,
                $r->kesenian_pencipta ?: $dash,
                $r->kesenian_bahan ?: $dash,
                $r->hewan_tumbuhan_jenis ?: $dash,
                $r->hewan_tumbuhan_ukuran ?: $dash,
                (int) $r->jumlah,
                $r->tahun_cetak_pembelian ?: $dash,
                $r->asal_usul ?: $dash,
                $fmtMoney($r->harga),
                $r->keterangan ?: $dash,
            ],
            'kib_f' => [
                $rowNo,
                $r->nama_barang,
                $r->jenis_bangunan,
                $r->bertingkat ? 'Bertingkat' : 'Tidak',
                $r->beton ? 'Beton' : 'Tidak',
                $fmtDec($r->luas_m2),
                $r->letak_lokasi ?: $dash,
                $fmtDate($r->dokumen_tanggal),
                $r->dokumen_nomor ?: $dash,
                $fmtDate($r->tanggal_mulai),
                $r->status_tanah ?: $dash,
                $r->kibA?->kode_barang ?: ($r->kode_tanah ?: $dash),
                $r->asal_usul_pembiayaan ?: $dash,
                $fmtMoney($r->nilai_kontrak),
                $r->keterangan ?: $dash,
            ],
            default => [],
        };
    }

    public static function query(string $kib, ?int $tahun = null, ?string $search = null, ?string $jenisAset = null): Builder
    {
        $search = $search !== null ? trim($search) : '';

        return match ($kib) {
            'kib_a' => KibA::query()
                ->when($tahun, fn ($q) => $q->where('tahun_pengadaan', $tahun))
                ->when($search !== '', fn ($q) => $q->where(fn ($s) => $s
                    ->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('kode_barang', 'like', "%{$search}%")
                    ->orWhere('letak_alamat', 'like', "%{$search}%")))
                ->orderBy('kode_barang')->orderBy('nomor_register'),

            'kib_b' => KibB::query()
                ->when($tahun, fn ($q) => $q->where('tahun_pembelian', $tahun))
                ->when($search !== '', fn ($q) => $q->where(fn ($s) => $s
                    ->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('kode_barang', 'like', "%{$search}%")
                    ->orWhere('merk_type', 'like', "%{$search}%")))
                ->orderBy('kode_barang')->orderBy('nomor_register'),

            'kib_c' => KibC::query()->with('kibA')
                ->when($tahun, fn ($q) => $q->whereYear('dokumen_tanggal', $tahun))
                ->when($search !== '', fn ($q) => $q->where(fn ($s) => $s
                    ->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('kode_barang', 'like', "%{$search}%")
                    ->orWhere('letak_alamat', 'like', "%{$search}%")))
                ->orderBy('kode_barang')->orderBy('nomor_register'),

            'kib_d' => KibD::query()->with('kibA')
                ->when($tahun, fn ($q) => $q->whereYear('dokumen_tanggal', $tahun))
                ->when($search !== '', fn ($q) => $q->where(fn ($s) => $s
                    ->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('kode_barang', 'like', "%{$search}%")
                    ->orWhere('konstruksi', 'like', "%{$search}%")))
                ->orderBy('kode_barang')->orderBy('nomor_register'),

            'kib_e' => KibE::query()
                ->when($tahun, fn ($q) => $q->where('tahun_cetak_pembelian', $tahun))
                ->when($jenisAset && array_key_exists($jenisAset, KibE::JENIS_ASET_LABELS), fn ($q) => $q->where('jenis_aset', $jenisAset))
                ->when($search !== '', fn ($q) => $q->where(fn ($s) => $s
                    ->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('kode_barang', 'like', "%{$search}%")
                    ->orWhere('buku_judul_pencipta', 'like', "%{$search}%")
                    ->orWhere('kesenian_pencipta', 'like', "%{$search}%")
                    ->orWhere('hewan_tumbuhan_jenis', 'like', "%{$search}%")))
                ->orderBy('kode_barang')->orderBy('nomor_register'),

            'kib_f' => KibF::query()->with('kibA')
                ->when($tahun, fn ($q) => $q->whereYear('tanggal_mulai', $tahun))
                ->when($search !== '', fn ($q) => $q->where(fn ($s) => $s
                    ->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('letak_lokasi', 'like', "%{$search}%")
                    ->orWhere('dokumen_nomor', 'like', "%{$search}%")))
                ->orderBy('id'),

            'non_inventaris' => NonInventaris::query()
                ->when($tahun, fn ($q) => $q->where('tahun_pembelian', $tahun))
                ->when($search !== '', fn ($q) => $q->where(fn ($s) => $s
                    ->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('kode_barang', 'like', "%{$search}%")
                    ->orWhere('merk_type', 'like', "%{$search}%")))
                ->orderBy('kode_barang')->orderBy('nomor_register'),

            default => KibB::query()->orderBy('kode_barang'),
        };
    }

    /**
     * @return Collection<int, int>
     */
    public static function availableYears(string $kib): Collection
    {
        return match ($kib) {
            'kib_a' => KibA::query()->whereNotNull('tahun_pengadaan')->distinct()->orderByDesc('tahun_pengadaan')->pluck('tahun_pengadaan'),
            'kib_b' => KibB::query()->whereNotNull('tahun_pembelian')->distinct()->orderByDesc('tahun_pembelian')->pluck('tahun_pembelian'),
            'kib_c' => KibC::query()->whereNotNull('dokumen_tanggal')->get(['dokumen_tanggal'])->map(fn ($r) => $r->dokumen_tanggal?->year)->filter()->unique()->sortDesc()->values(),
            'kib_d' => KibD::query()->whereNotNull('dokumen_tanggal')->get(['dokumen_tanggal'])->map(fn ($r) => $r->dokumen_tanggal?->year)->filter()->unique()->sortDesc()->values(),
            'kib_e' => KibE::query()->whereNotNull('tahun_cetak_pembelian')->distinct()->orderByDesc('tahun_cetak_pembelian')->pluck('tahun_cetak_pembelian'),
            'kib_f' => KibF::query()->whereNotNull('tanggal_mulai')->get(['tanggal_mulai'])->map(fn ($r) => $r->tanggal_mulai?->year)->filter()->unique()->sortDesc()->values(),
            'non_inventaris' => NonInventaris::query()->whereNotNull('tahun_pembelian')->distinct()->orderByDesc('tahun_pembelian')->pluck('tahun_pembelian'),
            default => collect(),
        };
    }
}
