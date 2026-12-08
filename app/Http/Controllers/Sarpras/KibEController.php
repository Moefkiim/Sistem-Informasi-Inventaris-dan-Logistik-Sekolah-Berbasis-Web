<?php

namespace App\Http\Controllers\Sarpras;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sarpras\KibERequest;
use App\Models\ActivityLog;
use App\Models\KibE;
use App\Support\KibCodeGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KibEController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $tahun = $request->query('tahun');
        $jenisAset = $request->query('jenis_aset');

        $query = KibE::query()->latest('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('kode_barang', 'like', "%{$search}%")
                    ->orWhere('nomor_register', 'like', "%{$search}%")
                    ->orWhere('buku_judul_pencipta', 'like', "%{$search}%")
                    ->orWhere('kesenian_pencipta', 'like', "%{$search}%")
                    ->orWhere('hewan_tumbuhan_jenis', 'like', "%{$search}%");
            });
        }

        if ($jenisAset !== null && $jenisAset !== '') {
            $query->where('jenis_aset', $jenisAset);
        }

        if ($tahun !== null && $tahun !== '') {
            $query->where('tahun_cetak_pembelian', (int) $tahun);
        }

        $totalHarga = (clone $query)->sum('harga');
        $records = $query->paginate(15)->withQueryString();
        $years = KibE::query()
            ->whereNotNull('tahun_cetak_pembelian')
            ->distinct()
            ->orderByDesc('tahun_cetak_pembelian')
            ->pluck('tahun_cetak_pembelian');

        return view('sarpras.kib.e.index', compact('records', 'search', 'tahun', 'jenisAset', 'years', 'totalHarga'));
    }

    public function create(): View
    {
        $suggestedKode = KibCodeGenerator::generateKodeBarang('kib_e', KibE::CODE_PREFIX);

        return view('sarpras.kib.e.create', compact('suggestedKode'));
    }

    public function store(KibERequest $request): RedirectResponse
    {
        $data = $this->normalizeGroupFields($request->validated());
        $codes = KibCodeGenerator::resolveCodes('kib_e', KibE::CODE_PREFIX, $data['kode_barang'] ?? null, $data['nomor_register'] ?? null);

        $record = KibE::create(array_merge($data, $codes));

        ActivityLog::log(
            'kib_e_created',
            "Data KIB E ditambahkan: {$record->nama_barang} ({$record->kode_barang} / Reg {$record->nomor_register})",
            $record,
            [],
            $record->only(['jenis_aset', 'kode_barang', 'nama_barang', 'harga']),
            $record->kode_barang,
        );

        return redirect()->route('sarpras.kib.e.index')->with('success', "Data KIB E \"{$record->nama_barang}\" berhasil ditambahkan.");
    }

    public function edit(KibE $kibE): View
    {
        return view('sarpras.kib.e.edit', ['record' => $kibE]);
    }

    public function update(KibERequest $request, KibE $kibE): RedirectResponse
    {
        $data = $this->normalizeGroupFields($request->validated());
        $codes = KibCodeGenerator::resolveCodes(
            'kib_e',
            KibE::CODE_PREFIX,
            $data['kode_barang'] ?? $kibE->kode_barang,
            $data['nomor_register'] ?? $kibE->nomor_register,
        );

        $oldValues = $kibE->only(['jenis_aset', 'kode_barang', 'nama_barang', 'harga']);
        $kibE->update(array_merge($data, $codes));

        ActivityLog::log(
            'kib_e_updated',
            "Data KIB E diperbarui: {$kibE->nama_barang} ({$kibE->kode_barang} / Reg {$kibE->nomor_register})",
            $kibE,
            $oldValues,
            $kibE->only(['jenis_aset', 'kode_barang', 'nama_barang', 'harga']),
            $kibE->kode_barang,
        );

        return redirect()->route('sarpras.kib.e.index')->with('success', "Data KIB E \"{$kibE->nama_barang}\" berhasil diperbarui.");
    }

    public function destroy(KibE $kibE): RedirectResponse
    {
        ActivityLog::log(
            'kib_e_deleted',
            "Data KIB E dihapus: {$kibE->nama_barang} ({$kibE->kode_barang} / Reg {$kibE->nomor_register})",
            $kibE,
            $kibE->only(['jenis_aset', 'kode_barang', 'nama_barang', 'harga']),
            [],
            $kibE->kode_barang,
        );

        $kibE->delete();

        return redirect()->route('sarpras.kib.e.index')->with('success', "Data KIB E \"{$kibE->nama_barang}\" berhasil dihapus.");
    }

    /**
     * Pastikan satu baris KIB E hanya mengisi satu kelompok atribut sesuai jenis_aset.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function normalizeGroupFields(array $data): array
    {
        $jenis = $data['jenis_aset'];

        if ($jenis !== 'buku') {
            $data['buku_judul_pencipta'] = null;
            $data['buku_spesifikasi'] = null;
        }
        if ($jenis !== 'kesenian') {
            $data['kesenian_asal_daerah'] = null;
            $data['kesenian_pencipta'] = null;
            $data['kesenian_bahan'] = null;
        }
        if ($jenis !== 'hewan_tumbuhan') {
            $data['hewan_tumbuhan_jenis'] = null;
            $data['hewan_tumbuhan_ukuran'] = null;
        }

        return $data;
    }
}
