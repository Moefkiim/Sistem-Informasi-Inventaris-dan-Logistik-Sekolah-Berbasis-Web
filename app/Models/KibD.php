<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class KibD extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kib_d';

    public const CODE_PREFIX = 'KIB-D';

    public const KONDISI_LABELS = [
        'B' => 'Baik (B)',
        'KB' => 'Kurang Baik (KB)',
        'RB' => 'Rusak Berat (RB)',
    ];

    protected $fillable = [
        'nama_barang',
        'kode_barang',
        'nomor_register',
        'konstruksi',
        'panjang_km',
        'lebar_m',
        'luas_m2',
        'letak_lokasi',
        'dokumen_tanggal',
        'dokumen_nomor',
        'status_tanah',
        'kib_a_id',
        'kode_tanah',
        'asal_usul_tanah',
        'harga',
        'kondisi',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'panjang_km' => 'decimal:3',
            'lebar_m' => 'decimal:2',
            'luas_m2' => 'decimal:2',
            'dokumen_tanggal' => 'date',
            'harga' => 'integer',
        ];
    }

    public function kibA(): BelongsTo
    {
        return $this->belongsTo(KibA::class, 'kib_a_id');
    }
}
