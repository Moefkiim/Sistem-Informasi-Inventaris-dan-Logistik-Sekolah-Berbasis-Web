<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KibA extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kib_a';

    public const CODE_PREFIX = 'KIB-A';

    protected $fillable = [
        'nama_barang',
        'kode_barang',
        'nomor_register',
        'luas_m2',
        'tahun_pengadaan',
        'letak_alamat',
        'status_hak',
        'sertifikat_tanggal',
        'sertifikat_nomor',
        'penggunaan',
        'asal_usul',
        'harga',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'luas_m2' => 'decimal:2',
            'tahun_pengadaan' => 'integer',
            'sertifikat_tanggal' => 'date',
            'harga' => 'integer',
        ];
    }
}
