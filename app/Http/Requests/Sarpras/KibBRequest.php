<?php

namespace App\Http\Requests\Sarpras;

use App\Models\KibB;
use Illuminate\Foundation\Http\FormRequest;

class KibBRequest extends FormRequest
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
            'harga' => ['required', 'integer', 'min:'.KibB::MIN_PRICE],
            'keterangan' => ['nullable', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'harga.min' => 'Harga KIB B minimal Rp '.number_format(KibB::MIN_PRICE, 0, ',', '.').'. Barang di bawah Rp 300.000 dicatat pada Non Inventaris.',
        ];
    }
}
