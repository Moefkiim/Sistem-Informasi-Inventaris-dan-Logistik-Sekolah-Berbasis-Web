<?php

namespace App\Http\Controllers\Sarpras;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sarpras\KibCRequest;
use App\Models\ActivityLog;
use App\Models\KibA;
use App\Models\KibC;
use App\Support\KibCodeGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KibCController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $tahun = $request->query('tahun');

        $query = KibC::query()->with('kibA')->latest('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('kode_barang', 'like', "%{$search}%")
                    ->orWhere('nomor_register', 'like', "%{$search}%")
                    ->orWhere('letak_alamat', 'like', "%{$search}%")
                    ->orWhere('kode_tanah', 'like', "%{$search}%");
            });
        }

        if ($tahun !== null && $tahun !== '') {
            $query->whereYear('dokumen_tanggal', (int) $tahun);
        }

        $totalHarga = (clone $query)->sum('harga');
        $records = $query->paginate(15)->withQueryString();
        $years = KibC::query()
            ->whereNotNull('dokumen_tanggal')
            ->get(['dokumen_tanggal'])
            ->map(fn ($r) => $r->dokumen_tanggal?->year)
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        return view('sarpras.kib.c.index', compact('records', 'search', 'tahun', 'years', 'totalHarga'));
    }

    public function create(): View
    {
        $suggestedKode = KibCodeGenerator::generateKodeBarang('kib_c', KibC::CODE_PREFIX);
        $kibAList = KibA::query()->orderBy('kode_barang')->get(['id', 'kode_barang', 'nama_barang']);

        return view('sarpras.kib.c.create', compact('suggestedKode', 'kibAList'));
    }

    public function store(KibCRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $codes = KibCodeGenerator::resolveCodes('kib_c', KibC::CODE_PREFIX, $data['kode_barang'] ?? null, $data['nomor_register'] ?? null);
        $data['kode_tanah'] = ! empty($data['kib_a_id']) ? KibA::find($data['kib_a_id'])?->kode_barang : null;

        $record = KibC::create(array_merge($data, $codes));

        ActivityLog::log(
            'kib_c_created',
            "Data KIB C ditambahkan: {$record->nama_barang} ({$record->kode_barang} / Reg {$record->nomor_register})",
            $record,
            [],
            $record->only(['kode_barang', 'nama_barang', 'nomor_register', 'harga']),
            $record->kode_barang,
        );

        return redirect()->route('sarpras.kib.c.index')->with('success', "Data KIB C \"{$record->nama_barang}\" berhasil ditambahkan.");
    }

    public function edit(KibC $kibC): View
    {
        $kibAList = KibA::query()->orderBy('kode_barang')->get(['id', 'kode_barang', 'nama_barang']);

        return view('sarpras.kib.c.edit', ['record' => $kibC, 'kibAList' => $kibAList]);
    }

    public function update(KibCRequest $request, KibC $kibC): RedirectResponse
    {
        $data = $request->validated();
        $codes = KibCodeGenerator::resolveCodes(
            'kib_c',
            KibC::CODE_PREFIX,
            $data['kode_barang'] ?? $kibC->kode_barang,
            $data['nomor_register'] ?? $kibC->nomor_register,
        );
        $data['kode_tanah'] = ! empty($data['kib_a_id']) ? KibA::find($data['kib_a_id'])?->kode_barang : null;

        $oldValues = $kibC->only(['kode_barang', 'nama_barang', 'nomor_register', 'harga']);
        $kibC->update(array_merge($data, $codes));

        ActivityLog::log(
            'kib_c_updated',
            "Data KIB C diperbarui: {$kibC->nama_barang} ({$kibC->kode_barang} / Reg {$kibC->nomor_register})",
            $kibC,
            $oldValues,
            $kibC->only(['kode_barang', 'nama_barang', 'nomor_register', 'harga']),
            $kibC->kode_barang,
        );

        return redirect()->route('sarpras.kib.c.index')->with('success', "Data KIB C \"{$kibC->nama_barang}\" berhasil diperbarui.");
    }

    public function destroy(KibC $kibC): RedirectResponse
    {
        ActivityLog::log(
            'kib_c_deleted',
            "Data KIB C dihapus: {$kibC->nama_barang} ({$kibC->kode_barang} / Reg {$kibC->nomor_register})",
            $kibC,
            $kibC->only(['kode_barang', 'nama_barang', 'nomor_register', 'harga']),
            [],
            $kibC->kode_barang,
        );

        $kibC->delete();

        return redirect()->route('sarpras.kib.c.index')->with('success', "Data KIB C \"{$kibC->nama_barang}\" berhasil dihapus.");
    }
}
