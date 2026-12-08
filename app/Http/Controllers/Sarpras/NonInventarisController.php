<?php

namespace App\Http\Controllers\Sarpras;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sarpras\NonInventarisRequest;
use App\Models\ActivityLog;
use App\Models\NonInventaris;
use App\Support\KibCodeGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NonInventarisController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $tahun = $request->query('tahun');

        $query = NonInventaris::query()->latest('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('kode_barang', 'like', "%{$search}%")
                    ->orWhere('nomor_register', 'like', "%{$search}%")
                    ->orWhere('merk_type', 'like', "%{$search}%")
                    ->orWhere('asal_usul', 'like', "%{$search}%");
            });
        }

        if ($tahun !== null && $tahun !== '') {
            $query->where('tahun_pembelian', (int) $tahun);
        }

        $totalHarga = (clone $query)->sum('harga');
        $records = $query->paginate(15)->withQueryString();
        $years = NonInventaris::query()
            ->whereNotNull('tahun_pembelian')
            ->distinct()
            ->orderByDesc('tahun_pembelian')
            ->pluck('tahun_pembelian');

        return view('sarpras.kib.non_inventaris.index', compact('records', 'search', 'tahun', 'years', 'totalHarga'));
    }

    public function create(): View
    {
        $suggestedKode = KibCodeGenerator::generateKodeBarang('non_inventaris', NonInventaris::CODE_PREFIX);

        return view('sarpras.kib.non_inventaris.create', compact('suggestedKode'));
    }

    public function store(NonInventarisRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $codes = KibCodeGenerator::resolveCodes(
            'non_inventaris',
            NonInventaris::CODE_PREFIX,
            $data['kode_barang'] ?? null,
            $data['nomor_register'] ?? null,
        );

        $record = NonInventaris::create(array_merge($data, $codes));

        ActivityLog::log(
            'non_inventaris_created',
            "Data Non Inventaris ditambahkan: {$record->nama_barang} ({$record->kode_barang} / Reg {$record->nomor_register})",
            $record,
            [],
            $record->only(['kode_barang', 'nama_barang', 'nomor_register', 'harga']),
            $record->kode_barang,
        );

        return redirect()->route('sarpras.kib.non_inventaris.index')->with('success', "Data Non Inventaris \"{$record->nama_barang}\" berhasil ditambahkan.");
    }

    public function edit(NonInventaris $nonInventaris): View
    {
        return view('sarpras.kib.non_inventaris.edit', ['record' => $nonInventaris]);
    }

    public function update(NonInventarisRequest $request, NonInventaris $nonInventaris): RedirectResponse
    {
        $data = $request->validated();
        $codes = KibCodeGenerator::resolveCodes(
            'non_inventaris',
            NonInventaris::CODE_PREFIX,
            $data['kode_barang'] ?? $nonInventaris->kode_barang,
            $data['nomor_register'] ?? $nonInventaris->nomor_register,
        );

        $oldValues = $nonInventaris->only(['kode_barang', 'nama_barang', 'nomor_register', 'harga']);
        $nonInventaris->update(array_merge($data, $codes));

        ActivityLog::log(
            'non_inventaris_updated',
            "Data Non Inventaris diperbarui: {$nonInventaris->nama_barang} ({$nonInventaris->kode_barang} / Reg {$nonInventaris->nomor_register})",
            $nonInventaris,
            $oldValues,
            $nonInventaris->only(['kode_barang', 'nama_barang', 'nomor_register', 'harga']),
            $nonInventaris->kode_barang,
        );

        return redirect()->route('sarpras.kib.non_inventaris.index')->with('success', "Data Non Inventaris \"{$nonInventaris->nama_barang}\" berhasil diperbarui.");
    }

    public function destroy(NonInventaris $nonInventaris): RedirectResponse
    {
        ActivityLog::log(
            'non_inventaris_deleted',
            "Data Non Inventaris dihapus: {$nonInventaris->nama_barang} ({$nonInventaris->kode_barang} / Reg {$nonInventaris->nomor_register})",
            $nonInventaris,
            $nonInventaris->only(['kode_barang', 'nama_barang', 'nomor_register', 'harga']),
            [],
            $nonInventaris->kode_barang,
        );

        $nonInventaris->delete();

        return redirect()->route('sarpras.kib.non_inventaris.index')->with('success', "Data Non Inventaris \"{$nonInventaris->nama_barang}\" berhasil dihapus.");
    }
}
