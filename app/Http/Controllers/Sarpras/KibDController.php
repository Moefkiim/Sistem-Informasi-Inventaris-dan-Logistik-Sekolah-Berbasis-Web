<?php

namespace App\Http\Controllers\Sarpras;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sarpras\KibDRequest;
use App\Models\ActivityLog;
use App\Models\KibA;
use App\Models\KibD;
use App\Support\KibCodeGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KibDController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $tahun = $request->query('tahun');

        $query = KibD::query()->with('kibA')->latest('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('kode_barang', 'like', "%{$search}%")
                    ->orWhere('nomor_register', 'like', "%{$search}%")
                    ->orWhere('letak_lokasi', 'like', "%{$search}%")
                    ->orWhere('konstruksi', 'like', "%{$search}%");
            });
        }

        if ($tahun !== null && $tahun !== '') {
            $query->whereYear('dokumen_tanggal', (int) $tahun);
        }

        $totalHarga = (clone $query)->sum('harga');
        $records = $query->paginate(15)->withQueryString();
        $years = KibD::query()
            ->whereNotNull('dokumen_tanggal')
            ->get(['dokumen_tanggal'])
            ->map(fn ($r) => $r->dokumen_tanggal?->year)
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        return view('sarpras.kib.d.index', compact('records', 'search', 'tahun', 'years', 'totalHarga'));
    }

    public function create(): View
    {
        $suggestedKode = KibCodeGenerator::generateKodeBarang('kib_d', KibD::CODE_PREFIX);
        $kibAList = KibA::query()->orderBy('kode_barang')->get(['id', 'kode_barang', 'nama_barang']);

        return view('sarpras.kib.d.create', compact('suggestedKode', 'kibAList'));
    }

    public function store(KibDRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $codes = KibCodeGenerator::resolveCodes('kib_d', KibD::CODE_PREFIX, $data['kode_barang'] ?? null, $data['nomor_register'] ?? null);
        $data['kode_tanah'] = ! empty($data['kib_a_id']) ? KibA::find($data['kib_a_id'])?->kode_barang : null;

        $record = KibD::create(array_merge($data, $codes));

        ActivityLog::log(
            'kib_d_created',
            "Data KIB D ditambahkan: {$record->nama_barang} ({$record->kode_barang} / Reg {$record->nomor_register})",
            $record,
            [],
            $record->only(['kode_barang', 'nama_barang', 'nomor_register', 'harga']),
            $record->kode_barang,
        );

        return redirect()->route('sarpras.kib.d.index')->with('success', "Data KIB D \"{$record->nama_barang}\" berhasil ditambahkan.");
    }

    public function edit(KibD $kibD): View
    {
        $kibAList = KibA::query()->orderBy('kode_barang')->get(['id', 'kode_barang', 'nama_barang']);

        return view('sarpras.kib.d.edit', ['record' => $kibD, 'kibAList' => $kibAList]);
    }

    public function update(KibDRequest $request, KibD $kibD): RedirectResponse
    {
        $data = $request->validated();
        $codes = KibCodeGenerator::resolveCodes(
            'kib_d',
            KibD::CODE_PREFIX,
            $data['kode_barang'] ?? $kibD->kode_barang,
            $data['nomor_register'] ?? $kibD->nomor_register,
        );
        $data['kode_tanah'] = ! empty($data['kib_a_id']) ? KibA::find($data['kib_a_id'])?->kode_barang : null;

        $oldValues = $kibD->only(['kode_barang', 'nama_barang', 'nomor_register', 'harga']);
        $kibD->update(array_merge($data, $codes));

        ActivityLog::log(
            'kib_d_updated',
            "Data KIB D diperbarui: {$kibD->nama_barang} ({$kibD->kode_barang} / Reg {$kibD->nomor_register})",
            $kibD,
            $oldValues,
            $kibD->only(['kode_barang', 'nama_barang', 'nomor_register', 'harga']),
            $kibD->kode_barang,
        );

        return redirect()->route('sarpras.kib.d.index')->with('success', "Data KIB D \"{$kibD->nama_barang}\" berhasil diperbarui.");
    }

    public function destroy(KibD $kibD): RedirectResponse
    {
        ActivityLog::log(
            'kib_d_deleted',
            "Data KIB D dihapus: {$kibD->nama_barang} ({$kibD->kode_barang} / Reg {$kibD->nomor_register})",
            $kibD,
            $kibD->only(['kode_barang', 'nama_barang', 'nomor_register', 'harga']),
            [],
            $kibD->kode_barang,
        );

        $kibD->delete();

        return redirect()->route('sarpras.kib.d.index')->with('success', "Data KIB D \"{$kibD->nama_barang}\" berhasil dihapus.");
    }
}
