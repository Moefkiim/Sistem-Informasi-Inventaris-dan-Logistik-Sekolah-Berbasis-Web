<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class KibC extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'kib_c';

    public const CODE_PREFIX = 'KIB-C';

    public const KONDISI_LABELS = [
        'B' => 'Baik (B)',
        'KB' => 'Kurang Baik (KB)',
        'RB' => 'Rusak Berat (RB)',
    ];

    protected $fillable = [
        'nama_barang',
        'kode_barang',
        'nomor_register',
        'kondisi',
        'bertingkat',
        'beton',
        'luas_lantai_m2',
        'letak_alamat',
        'dokumen_tanggal',
        'dokumen_nomor',
        'luas_tanah_m2',
        'status_tanah',
        'kib_a_id',
        'kode_tanah',
        'asal_usul_tanah',
        'harga',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'bertingkat' => 'boolean',
            'beton' => 'boolean',
            'luas_lantai_m2' => 'decimal:2',
            'luas_tanah_m2' => 'decimal:2',
            'dokumen_tanggal' => 'date',
            'harga' => 'integer',
        ];
    }

    public function kibA(): BelongsTo
    {
        return $this->belongsTo(KibA::class, 'kib_a_id');
    }
}
