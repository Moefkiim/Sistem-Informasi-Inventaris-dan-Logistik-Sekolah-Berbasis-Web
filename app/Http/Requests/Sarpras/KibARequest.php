<?php

namespace App\Http\Requests\Sarpras;

use Illuminate\Foundation\Http\FormRequest;

class KibARequest extends FormRequest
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
            'nama_barang' => ['required', 'string', 'max:255'],
            'kode_barang' => ['nullable', 'string', 'max:100'],
            'nomor_register' => ['nullable', 'string', 'max:50'],
            'luas_m2' => ['nullable', 'numeric', 'min:0'],
            'tahun_pengadaan' => ['nullable', 'integer', 'min:1901', 'max:2155'],
            'letak_alamat' => ['nullable', 'string'],
            'status_hak' => ['nullable', 'string', 'max:150'],
            'sertifikat_tanggal' => ['nullable', 'date'],
            'sertifikat_nomor' => ['nullable', 'string', 'max:150'],
            'penggunaan' => ['nullable', 'string', 'max:255'],
            'asal_usul' => ['nullable', 'string', 'max:150'],
            'harga' => ['required', 'integer', 'min:0'],
            'keterangan' => ['nullable', 'string'],
        ];
    }
}
