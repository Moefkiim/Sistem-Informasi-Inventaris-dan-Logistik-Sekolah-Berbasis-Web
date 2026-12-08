<?php

namespace App\Http\Requests\Sarpras;

use App\Models\KibD;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KibDRequest extends FormRequest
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
            'konstruksi' => ['nullable', 'string', 'max:150'],
            'panjang_km' => ['nullable', 'numeric', 'min:0'],
            'lebar_m' => ['nullable', 'numeric', 'min:0'],
            'luas_m2' => ['nullable', 'numeric', 'min:0'],
            'letak_lokasi' => ['nullable', 'string'],
            'dokumen_tanggal' => ['nullable', 'date'],
            'dokumen_nomor' => ['nullable', 'string', 'max:150'],
            'status_tanah' => ['nullable', 'string', 'max:150'],
            'kib_a_id' => ['nullable', 'integer', 'exists:kib_a,id'],
            'asal_usul_tanah' => ['nullable', 'string', 'max:150'],
            'harga' => ['required', 'integer', 'min:0'],
            'kondisi' => ['required', Rule::in(array_keys(KibD::KONDISI_LABELS))],
            'keterangan' => ['nullable', 'string'],
        ];
    }
}
