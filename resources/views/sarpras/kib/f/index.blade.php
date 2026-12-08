@extends('layouts.app')

@section('title', 'KIB F - Konstruksi Dalam Pengerjaan')
@section('header-title', 'KIB F · Konstruksi')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header border-0 pt-6">
        <div class="card-title flex-column align-items-start">
            <h3 class="fw-bolder mb-1">KIB F · Konstruksi Dalam Pengerjaan</h3>
            <span class="badge badge-light-primary fs-7 fw-bold">Total Kontrak: Rp {{ number_format($totalNilaiKontrak, 0, ',', '.') }} (ribuan)</span>
        </div>
        <div class="card-toolbar">
            <a href="{{ route('sarpras.kib.f.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Tambah</a>
        </div>
    </div>
    <div class="card-body pt-0">
        <form action="{{ route('sarpras.kib.f.index') }}" method="GET" class="card bg-light p-5 border-0 mb-6">
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label fs-7 fw-bold text-gray-700" for="search">Pencarian</label>
                    <input type="text" id="search" name="search" class="form-control form-control-solid form-control-sm" placeholder="Nama proyek, lokasi, dokumen, pembiayaan..." value="{{ $search }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label fs-7 fw-bold text-gray-700" for="tahun">Tahun Mulai</label>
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
                        <a href="{{ route('sarpras.kib.f.index') }}" class="btn btn-sm btn-light">Reset</a>
                    @endif
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-row-bordered table-row-gray-200 align-middle gs-0 gy-3">
                <thead>
                    <tr class="fw-bolder text-muted bg-light text-uppercase fs-8">
                        <th class="ps-4 rounded-start">No</th>
                        <th>Nama Proyek</th>
                        <th>Bangunan</th>
                        <th>Tgl Mulai</th>
                        <th>Kode Tanah</th>
                        <th class="text-end">Nilai Kontrak (ribuan Rp)</th>
                        <th class="text-end pe-4 rounded-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $index => $record)
                        <tr>
                            <td class="ps-4 text-muted">{{ $records->firstItem() + $index }}</td>
                            <td class="fw-bold text-gray-800">{{ $record->nama_barang }}</td>
                            <td><span class="badge badge-light-info">{{ $record->jenis_bangunan }}</span></td>
                            <td>{{ $record->tanggal_mulai?->format('d/m/Y') ?: '-' }}</td>
                            <td class="font-monospace">{{ $record->kibA?->kode_barang ?: ($record->kode_tanah ?: '-') }}</td>
                            <td class="text-end fw-bold">{{ number_format($record->nilai_kontrak, 0, ',', '.') }}</td>
                            <td class="text-end pe-4 text-nowrap">
                                <a href="{{ route('sarpras.kib.f.edit', $record) }}" class="btn btn-sm btn-light-primary me-1"><i class="bi bi-pencil-square me-1"></i> Edit</a>
                                <form action="{{ route('sarpras.kib.f.destroy', $record) }}" method="POST" class="d-inline" data-disable-on-submit>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light-danger" data-confirm-delete="Hapus data KIB F '{{ $record->nama_barang }}'?"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-10 text-muted">Belum ada data KIB F.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $records->links() }}</div>
    </div>
</div>
@endsection
