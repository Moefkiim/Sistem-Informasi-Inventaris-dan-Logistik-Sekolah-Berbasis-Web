@extends('layouts.app')

@section('title', 'KIB C - Gedung & Bangunan')
@section('header-title', 'KIB C · Gedung & Bangunan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header border-0 pt-6">
        <div class="card-title flex-column align-items-start">
            <h3 class="fw-bolder mb-1">KIB C · Bangunan &amp; Gedung</h3>
            <span class="badge badge-light-primary fs-7 fw-bold">Total: Rp {{ number_format($totalHarga, 0, ',', '.') }}</span>
        </div>
        <div class="card-toolbar">
            <a href="{{ route('sarpras.kib.c.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah</a>
        </div>
    </div>
    <div class="card-body pt-0">
        <form action="{{ route('sarpras.kib.c.index') }}" method="GET" class="card bg-light p-5 border-0 mb-6">
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label fs-7 fw-bold text-gray-700" for="search">Pencarian</label>
                    <input type="text" id="search" name="search" class="form-control form-control-solid form-control-sm" placeholder="Nama, kode, alamat, kode tanah..." value="{{ $search }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fs-7 fw-bold text-gray-700" for="tahun">Tahun Dokumen</label>
                    <select id="tahun" name="tahun" class="form-select form-select-solid form-select-sm">
                        <option value="">Semua Tahun</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}" {{ (string) $tahun === (string) $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-funnel me-1"></i> Filter</button>
                    @if($search !== '' || ($tahun !== null && $tahun !== ''))
                        <a href="{{ route('sarpras.kib.c.index') }}" class="btn btn-sm btn-light">Reset</a>
                    @endif
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-row-bordered table-row-gray-200 align-middle gs-0 gy-3">
                <thead>
                    <tr class="fw-bolder text-muted bg-light text-uppercase fs-8">
                        <th class="ps-4 rounded-start">No</th>
                        <th>Nama Barang</th>
                        <th>Kode / Reg</th>
                        <th>Kondisi</th>
                        <th>Luas Lantai (m²)</th>
                        <th>Kode Tanah</th>
                        <th class="text-end">Harga (Rp)</th>
                        <th class="text-end pe-4 rounded-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $index => $record)
                        <tr>
                            <td class="ps-4 text-muted">{{ $records->firstItem() + $index }}</td>
                            <td class="fw-bold text-gray-800">{{ $record->nama_barang }}</td>
                            <td class="font-monospace">{{ $record->kode_barang }} <span class="text-muted">/ {{ $record->nomor_register }}</span></td>
                            <td><span class="badge badge-light-{{ $record->kondisi === 'B' ? 'success' : ($record->kondisi === 'KB' ? 'warning' : 'danger') }}">{{ $record->kondisi }}</span></td>
                            <td>{{ $record->luas_lantai_m2 !== null ? number_format((float) $record->luas_lantai_m2, 2, ',', '.') : '-' }}</td>
                            <td class="font-monospace">{{ $record->kibA?->kode_barang ?: ($record->kode_tanah ?: '-') }}</td>
                            <td class="text-end fw-bold">{{ number_format($record->harga, 0, ',', '.') }}</td>
                            <td class="text-end pe-4 text-nowrap">
                                <a href="{{ route('sarpras.kib.c.edit', $record) }}" class="btn btn-sm btn-light-primary me-1"><i class="bi bi-pencil-square me-1"></i> Edit</a>
                                <form action="{{ route('sarpras.kib.c.destroy', $record) }}" method="POST" class="d-inline" data-disable-on-submit>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light-danger" data-confirm-delete="Hapus data KIB C '{{ $record->nama_barang }}'?"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-10 text-muted">Belum ada data KIB C.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $records->links() }}</div>
    </div>
</div>
@endsection
