<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KibE extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kib_e';

    public const CODE_PREFIX = 'KIB-E';

    public const JENIS_ASET_LABELS = [
        'buku' => 'Buku / Perpustakaan',
        'kesenian' => 'Kesenian / Kebudayaan',
        'hewan_tumbuhan' => 'Hewan / Ternak & Tumbuhan',
    ];

    protected $fillable = [
        'jenis_aset',
        'nama_barang',
        'kode_barang',
        'nomor_register',
        'buku_judul_pencipta',
        'buku_spesifikasi',
        'kesenian_asal_daerah',
        'kesenian_pencipta',
        'kesenian_bahan',
        'hewan_tumbuhan_jenis',
        'hewan_tumbuhan_ukuran',
        'jumlah',
        'tahun_cetak_pembelian',
        'asal_usul',
        'harga',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'tahun_cetak_pembelian' => 'integer',
            'harga' => 'integer',
        ];
    }
}
