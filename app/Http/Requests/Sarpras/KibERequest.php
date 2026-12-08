<?php

namespace App\Http\Requests\Sarpras;

use App\Models\KibE;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KibERequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'jenis_aset' => ['required', Rule::in(array_keys(KibE::JENIS_ASET_LABELS))],
            'nama_barang' => ['required', 'string', 'max:255'],
            'kode_barang' => ['nullable', 'string', 'max:100'],
            'nomor_register' => ['nullable', 'string', 'max:50'],
            'buku_judul_pencipta' => ['nullable', 'string', 'max:255'],
            'buku_spesifikasi' => ['nullable', 'string', 'max:255'],
            'kesenian_asal_daerah' => ['nullable', 'string', 'max:150'],
            'kesenian_pencipta' => ['nullable', 'string', 'max:150'],
            'kesenian_bahan' => ['nullable', 'string', 'max:150'],
            'hewan_tumbuhan_jenis' => ['nullable', 'string', 'max:150'],
            'hewan_tumbuhan_ukuran' => ['nullable', 'string', 'max:150'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tahun_cetak_pembelian' => ['nullable', 'integer', 'min:1901', 'max:2155'],
            'asal_usul' => ['nullable', 'string', 'max:150'],
            'harga' => ['required', 'integer', 'min:0'],
            'keterangan' => ['nullable', 'string'],
        ];
    }
}
