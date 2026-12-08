<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KibB extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kib_b';

    public const CODE_PREFIX = 'KIB-B';

    public const MIN_PRICE = 300000;

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'nomor_register',
        'merk_type',
        'ukuran_cc',
        'bahan',
        'tahun_pembelian',
        'no_pabrik',
        'no_rangka',
        'no_mesin',
        'no_polisi',
        'no_bpkb',
        'asal_usul',
        'harga',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tahun_pembelian' => 'integer',
            'harga' => 'integer',
        ];
    }
}
