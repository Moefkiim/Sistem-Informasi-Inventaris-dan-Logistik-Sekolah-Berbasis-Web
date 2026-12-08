@extends('layouts.app')

@section('title', 'KIB B - Peralatan dan Mesin')
@section('header-title', 'KIB B — Peralatan dan Mesin')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header border-0 pt-6">
        <div class="card-title flex-column align-items-start">
            <h3 class="fw-bolder mb-1">KIB B · Peralatan &amp; Mesin</h3>
            <span class="badge badge-light-primary fs-7 fw-bold">Total: Rp {{ number_format($totalHarga, 0, ',', '.') }}</span>
        </div>
        <div class="card-toolbar">
            <a href="{{ route('sarpras.kib.b.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Tambah
            </a>
        </div>
    </div>
    <div class="card-body pt-0">
        @if(session('success'))
            <div class="alert alert-success d-flex align-items-center p-4 mb-5">
                <i class="bi bi-check-circle fs-2 text-success me-3"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        <form action="{{ route('sarpras.kib.b.index') }}" method="GET" class="card bg-light p-5 border-0 mb-6">
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label fs-7 fw-bold text-gray-700" for="search">Pencarian</label>
                    <div class="position-relative">
                        <i class="bi bi-search position-absolute top-50 translate-middle-y ms-3 text-gray-500"></i>
                        <input type="text" id="search" name="search" class="form-control form-control-solid ps-10 form-control-sm"
                               placeholder="Nama barang, kode, register, merk, asal-usul..." value="{{ $search }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label fs-7 fw-bold text-gray-700" for="tahun">Tahun Pembelian</label>
                    <select id="tahun" name="tahun" class="form-select form-select-solid form-select-sm">
                        <option value="">Semua Tahun</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}" {{ (string) $tahun === (string) $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                    @if($search !== '' || ($tahun !== null && $tahun !== ''))
                        <a href="{{ route('sarpras.kib.b.index') }}" class="btn btn-sm btn-light">Reset</a>
                    @endif
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-row-bordered table-row-gray-200 align-middle gs-0 gy-3">
                <thead>
                    <tr class="fw-bolder text-muted bg-light text-uppercase fs-8">
                        <th class="ps-4 rounded-start">No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Register</th>
                        <th>Merk / Type</th>
                        <th>Tahun</th>
                        <th>Asal-usul</th>
                        <th class="text-end">Harga (Rp)</th>
                        <th class="text-end pe-4 rounded-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $index => $record)
                        <tr>
                            <td class="ps-4 text-muted">{{ $records->firstItem() + $index }}</td>
                            <td class="font-monospace fw-bold text-dark">{{ $record->kode_barang }}</td>
                            <td class="fw-bold text-gray-800">{{ $record->nama_barang }}</td>
                            <td class="font-monospace">{{ $record->nomor_register }}</td>
                            <td>{{ $record->merk_type ?: '-' }}</td>
                            <td>{{ $record->tahun_pembelian ?: '-' }}</td>
                            <td>{{ $record->asal_usul ?: '-' }}</td>
                            <td class="text-end fw-bold">{{ number_format($record->harga, 0, ',', '.') }}</td>
                            <td class="text-end pe-4 text-nowrap">
                                <a href="{{ route('sarpras.kib.b.edit', $record) }}" class="btn btn-sm btn-light-primary me-1">
                                    <i class="bi bi-pencil-square me-1"></i> Edit
                                </a>
                                <form action="{{ route('sarpras.kib.b.destroy', $record) }}" method="POST" class="d-inline" data-disable-on-submit>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light-danger"
                                            data-confirm-delete="Hapus data KIB B '{{ $record->nama_barang }}' ({{ $record->kode_barang }})?">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-10 text-muted">
                                Belum ada data KIB B. Klik <strong>Tambah KIB B</strong> untuk mencatat aset peralatan &amp; mesin.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $records->links() }}
        </div>
    </div>
</div>
@endsection
