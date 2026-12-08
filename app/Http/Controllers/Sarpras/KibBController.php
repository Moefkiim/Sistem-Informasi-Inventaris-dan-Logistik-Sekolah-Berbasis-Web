<?php

namespace App\Http\Controllers\Sarpras;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sarpras\KibBRequest;
use App\Models\ActivityLog;
use App\Models\KibB;
use App\Support\KibCodeGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KibBController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $tahun = $request->query('tahun');

        $query = KibB::query()->latest('id');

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
        $years = KibB::query()
            ->whereNotNull('tahun_pembelian')
            ->distinct()
            ->orderByDesc('tahun_pembelian')
            ->pluck('tahun_pembelian');

        return view('sarpras.kib.b.index', compact('records', 'search', 'tahun', 'years', 'totalHarga'));
    }

    public function create(): View
    {
        $suggestedKode = KibCodeGenerator::generateKodeBarang('kib_b', KibB::CODE_PREFIX);

        return view('sarpras.kib.b.create', compact('suggestedKode'));
    }

    public function store(KibBRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $codes = KibCodeGenerator::resolveCodes(
            'kib_b',
            KibB::CODE_PREFIX,
            $data['kode_barang'] ?? null,
            $data['nomor_register'] ?? null,
        );

        $record = KibB::create(array_merge($data, $codes));

        ActivityLog::log(
            'kib_b_created',
            "Data KIB B ditambahkan: {$record->nama_barang} ({$record->kode_barang} / Reg {$record->nomor_register})",
            $record,
            [],
            $record->only(['kode_barang', 'nama_barang', 'nomor_register', 'harga']),
            $record->kode_barang,
        );

        return redirect()
            ->route('sarpras.kib.b.index')
            ->with('success', "Data KIB B \"{$record->nama_barang}\" berhasil ditambahkan.");
    }

    public function edit(KibB $kibB): View
    {
        return view('sarpras.kib.b.edit', ['record' => $kibB]);
    }

    public function update(KibBRequest $request, KibB $kibB): RedirectResponse
    {
        $data = $request->validated();
        $codes = KibCodeGenerator::resolveCodes(
            'kib_b',
            KibB::CODE_PREFIX,
            $data['kode_barang'] ?? $kibB->kode_barang,
            $data['nomor_register'] ?? $kibB->nomor_register,
        );

        $oldValues = $kibB->only(['kode_barang', 'nama_barang', 'nomor_register', 'harga']);
        $kibB->update(array_merge($data, $codes));

        ActivityLog::log(
            'kib_b_updated',
            "Data KIB B diperbarui: {$kibB->nama_barang} ({$kibB->kode_barang} / Reg {$kibB->nomor_register})",
            $kibB,
            $oldValues,
            $kibB->only(['kode_barang', 'nama_barang', 'nomor_register', 'harga']),
            $kibB->kode_barang,
        );

        return redirect()
            ->route('sarpras.kib.b.index')
            ->with('success', "Data KIB B \"{$kibB->nama_barang}\" berhasil diperbarui.");
    }

    public function destroy(KibB $kibB): RedirectResponse
    {
        ActivityLog::log(
            'kib_b_deleted',
            "Data KIB B dihapus: {$kibB->nama_barang} ({$kibB->kode_barang} / Reg {$kibB->nomor_register})",
            $kibB,
            $kibB->only(['kode_barang', 'nama_barang', 'nomor_register', 'harga']),
            [],
            $kibB->kode_barang,
        );

        $kibB->delete();

        return redirect()
            ->route('sarpras.kib.b.index')
            ->with('success', "Data KIB B \"{$kibB->nama_barang}\" berhasil dihapus.");
    }
}
