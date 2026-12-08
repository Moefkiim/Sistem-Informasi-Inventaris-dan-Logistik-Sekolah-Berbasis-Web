<?php

namespace App\Http\Requests\Sarpras;

use App\Models\KibF;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KibFRequest extends FormRequest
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
            'jenis_bangunan' => ['required', Rule::in(array_keys(KibF::JENIS_BANGUNAN_LABELS))],
            'bertingkat' => ['required', 'boolean'],
            'beton' => ['required', 'boolean'],
            'luas_m2' => ['nullable', 'numeric', 'min:0'],
            'letak_lokasi' => ['nullable', 'string'],
            'dokumen_tanggal' => ['nullable', 'date'],
            'dokumen_nomor' => ['nullable', 'string', 'max:150'],
            'tanggal_mulai' => ['nullable', 'date'],
            'status_tanah' => ['nullable', 'string', 'max:150'],
            'kib_a_id' => ['nullable', 'integer', 'exists:kib_a,id'],
            'asal_usul_pembiayaan' => ['nullable', 'string', 'max:150'],
            'nilai_kontrak' => ['required', 'integer', 'min:0'],
            'keterangan' => ['nullable', 'string'],
        ];
    }
}
