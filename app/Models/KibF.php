<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class KibF extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kib_f';

    public const JENIS_BANGUNAN_LABELS = [
        'P' => 'Permanen (P)',
        'SP' => 'Semi Permanen (SP)',
        'D' => 'Darurat (D)',
    ];

    protected $fillable = [
        'nama_barang',
        'jenis_bangunan',
        'bertingkat',
        'beton',
        'luas_m2',
        'letak_lokasi',
        'dokumen_tanggal',
        'dokumen_nomor',
        'tanggal_mulai',
        'status_tanah',
        'kib_a_id',
        'kode_tanah',
        'asal_usul_pembiayaan',
        'nilai_kontrak',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'bertingkat' => 'boolean',
            'beton' => 'boolean',
            'luas_m2' => 'decimal:2',
            'dokumen_tanggal' => 'date',
            'tanggal_mulai' => 'date',
            'nilai_kontrak' => 'integer',
        ];
    }

    public function kibA(): BelongsTo
    {
        return $this->belongsTo(KibA::class, 'kib_a_id');
    }
}
