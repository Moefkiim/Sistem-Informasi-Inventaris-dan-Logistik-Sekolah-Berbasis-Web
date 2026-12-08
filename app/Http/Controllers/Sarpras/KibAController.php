<?php

namespace App\Http\Controllers\Sarpras;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sarpras\KibARequest;
use App\Models\ActivityLog;
use App\Models\KibA;
use App\Support\KibCodeGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KibAController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $tahun = $request->query('tahun');

        $query = KibA::query()->latest('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('kode_barang', 'like', "%{$search}%")
                    ->orWhere('nomor_register', 'like', "%{$search}%")
                    ->orWhere('letak_alamat', 'like', "%{$search}%")
                    ->orWhere('sertifikat_nomor', 'like', "%{$search}%");
            });
        }

        if ($tahun !== null && $tahun !== '') {
            $query->where('tahun_pengadaan', (int) $tahun);
        }

        $totalHarga = (clone $query)->sum('harga');
        $records = $query->paginate(15)->withQueryString();
        $years = KibA::query()
            ->whereNotNull('tahun_pengadaan')
            ->distinct()
            ->orderByDesc('tahun_pengadaan')
            ->pluck('tahun_pengadaan');

        return view('sarpras.kib.a.index', compact('records', 'search', 'tahun', 'years', 'totalHarga'));
    }

    public function create(): View
    {
        $suggestedKode = KibCodeGenerator::generateKodeBarang('kib_a', KibA::CODE_PREFIX);

        return view('sarpras.kib.a.create', compact('suggestedKode'));
    }

    public function store(KibARequest $request): RedirectResponse
    {
        $data = $request->validated();
        $codes = KibCodeGenerator::resolveCodes('kib_a', KibA::CODE_PREFIX, $data['kode_barang'] ?? null, $data['nomor_register'] ?? null);

        $record = KibA::create(array_merge($data, $codes));

        ActivityLog::log(
            'kib_a_created',
            "Data KIB A ditambahkan: {$record->nama_barang} ({$record->kode_barang} / Reg {$record->nomor_register})",
            $record,
            [],
            $record->only(['kode_barang', 'nama_barang', 'nomor_register', 'harga']),
            $record->kode_barang,
        );

        return redirect()->route('sarpras.kib.a.index')->with('success', "Data KIB A \"{$record->nama_barang}\" berhasil ditambahkan.");
    }

    public function edit(KibA $kibA): View
    {
        return view('sarpras.kib.a.edit', ['record' => $kibA]);
    }

    public function update(KibARequest $request, KibA $kibA): RedirectResponse
    {
        $data = $request->validated();
        $codes = KibCodeGenerator::resolveCodes(
            'kib_a',
            KibA::CODE_PREFIX,
            $data['kode_barang'] ?? $kibA->kode_barang,
            $data['nomor_register'] ?? $kibA->nomor_register,
        );

        $oldValues = $kibA->only(['kode_barang', 'nama_barang', 'nomor_register', 'harga']);
        $kibA->update(array_merge($data, $codes));

        ActivityLog::log(
            'kib_a_updated',
            "Data KIB A diperbarui: {$kibA->nama_barang} ({$kibA->kode_barang} / Reg {$kibA->nomor_register})",
            $kibA,
            $oldValues,
            $kibA->only(['kode_barang', 'nama_barang', 'nomor_register', 'harga']),
            $kibA->kode_barang,
        );

        return redirect()->route('sarpras.kib.a.index')->with('success', "Data KIB A \"{$kibA->nama_barang}\" berhasil diperbarui.");
    }

    public function destroy(KibA $kibA): RedirectResponse
    {
        ActivityLog::log(
            'kib_a_deleted',
            "Data KIB A dihapus: {$kibA->nama_barang} ({$kibA->kode_barang} / Reg {$kibA->nomor_register})",
            $kibA,
            $kibA->only(['kode_barang', 'nama_barang', 'nomor_register', 'harga']),
            [],
            $kibA->kode_barang,
        );

        $kibA->delete();

        return redirect()->route('sarpras.kib.a.index')->with('success', "Data KIB A \"{$kibA->nama_barang}\" berhasil dihapus.");
    }
}
