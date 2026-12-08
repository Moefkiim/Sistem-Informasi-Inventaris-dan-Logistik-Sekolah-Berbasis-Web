<?php

namespace App\Http\Controllers\Sarpras;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sarpras\KibFRequest;
use App\Models\ActivityLog;
use App\Models\KibA;
use App\Models\KibF;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KibFController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $tahun = $request->query('tahun');

        $query = KibF::query()->with('kibA')->latest('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('letak_lokasi', 'like', "%{$search}%")
                    ->orWhere('dokumen_nomor', 'like', "%{$search}%")
                    ->orWhere('asal_usul_pembiayaan', 'like', "%{$search}%");
            });
        }

        if ($tahun !== null && $tahun !== '') {
            $query->whereYear('tanggal_mulai', (int) $tahun);
        }

        $totalNilaiKontrak = (clone $query)->sum('nilai_kontrak');
        $records = $query->paginate(15)->withQueryString();
        $years = KibF::query()
            ->whereNotNull('tanggal_mulai')
            ->get(['tanggal_mulai'])
            ->map(fn ($r) => $r->tanggal_mulai?->year)
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        return view('sarpras.kib.f.index', compact('records', 'search', 'tahun', 'years', 'totalNilaiKontrak'));
    }

    public function create(): View
    {
        $kibAList = KibA::query()->orderBy('kode_barang')->get(['id', 'kode_barang', 'nama_barang']);

        return view('sarpras.kib.f.create', compact('kibAList'));
    }

    public function store(KibFRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['kode_tanah'] = ! empty($data['kib_a_id']) ? KibA::find($data['kib_a_id'])?->kode_barang : null;

        $record = KibF::create($data);

        ActivityLog::log(
            'kib_f_created',
            "Data KIB F ditambahkan: {$record->nama_barang}",
            $record,
            [],
            $record->only(['nama_barang', 'jenis_bangunan', 'nilai_kontrak']),
            $record->nama_barang,
        );

        return redirect()->route('sarpras.kib.f.index')->with('success', "Data KIB F \"{$record->nama_barang}\" berhasil ditambahkan.");
    }

    public function edit(KibF $kibF): View
    {
        $kibAList = KibA::query()->orderBy('kode_barang')->get(['id', 'kode_barang', 'nama_barang']);

        return view('sarpras.kib.f.edit', ['record' => $kibF, 'kibAList' => $kibAList]);
    }

    public function update(KibFRequest $request, KibF $kibF): RedirectResponse
    {
        $data = $request->validated();
        $data['kode_tanah'] = ! empty($data['kib_a_id']) ? KibA::find($data['kib_a_id'])?->kode_barang : null;

        $oldValues = $kibF->only(['nama_barang', 'jenis_bangunan', 'nilai_kontrak']);
        $kibF->update($data);

        ActivityLog::log(
            'kib_f_updated',
            "Data KIB F diperbarui: {$kibF->nama_barang}",
            $kibF,
            $oldValues,
            $kibF->only(['nama_barang', 'jenis_bangunan', 'nilai_kontrak']),
            $kibF->nama_barang,
        );

        return redirect()->route('sarpras.kib.f.index')->with('success', "Data KIB F \"{$kibF->nama_barang}\" berhasil diperbarui.");
    }

    public function destroy(KibF $kibF): RedirectResponse
    {
        ActivityLog::log(
            'kib_f_deleted',
            "Data KIB F dihapus: {$kibF->nama_barang}",
            $kibF,
            $kibF->only(['nama_barang', 'jenis_bangunan', 'nilai_kontrak']),
            [],
            $kibF->nama_barang,
        );

        $kibF->delete();

        return redirect()->route('sarpras.kib.f.index')->with('success', "Data KIB F \"{$kibF->nama_barang}\" berhasil dihapus.");
    }
}
