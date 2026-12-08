<?php

namespace App\Http\Requests\Sarpras;

use App\Models\NonInventaris;
use Illuminate\Foundation\Http\FormRequest;

class NonInventarisRequest extends FormRequest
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
            'kode_barang' => ['nullable', 'string', 'max:100'],
            'nama_barang' => ['required', 'string', 'max:255'],
            'nomor_register' => ['nullable', 'string', 'max:50'],
            'merk_type' => ['nullable', 'string', 'max:255'],
            'ukuran_cc' => ['nullable', 'string', 'max:100'],
            'bahan' => ['nullable', 'string', 'max:100'],
            'tahun_pembelian' => ['nullable', 'integer', 'min:1901', 'max:2155'],
            'no_pabrik' => ['nullable', 'string', 'max:100'],
            'no_rangka' => ['nullable', 'string', 'max:100'],
            'no_mesin' => ['nullable', 'string', 'max:100'],
            'no_polisi' => ['nullable', 'string', 'max:50'],
            'no_bpkb' => ['nullable', 'string', 'max:100'],
            'asal_usul' => ['nullable', 'string', 'max:150'],
            'harga' => ['required', 'integer', 'min:0', 'max:'.NonInventaris::MAX_PRICE],
            'keterangan' => ['nullable', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'harga.max' => 'Harga Non Inventaris harus di bawah Rp 300.000. Barang Rp 300.000 ke atas dicatat pada KIB B.',
        ];
    }
}
