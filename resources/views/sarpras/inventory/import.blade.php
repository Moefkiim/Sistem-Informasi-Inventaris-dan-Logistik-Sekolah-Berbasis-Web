@extends('layouts.app')

@section('title', 'Impor Excel')
@section('header-title', 'Impor Inventaris')

@section('content')
<div class="row g-5">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header pt-6">
                <h3 class="fw-bolder">Unggah File</h3>
            </div>
            <form action="{{ route('sarpras.inventory.import.preview') }}" method="POST" enctype="multipart/form-data" data-disable-on-submit>
                @csrf
                <div class="card-body">
                    @error('file')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror

                    <div class="mb-5">
                        <label class="form-label fw-bold required">File Inventaris</label>
                        <input type="file" name="file" accept=".xlsx,.csv" class="form-control form-control-solid" required>
                        <div class="form-text text-muted fs-8">Format: .xlsx atau .csv · maks 2 MB · maks 2.000 baris.</div>
                    </div>

                    <div class="d-flex align-items-center gap-2 text-muted fs-7">
                        <span class="badge badge-light-primary">1. Unggah</span>
                        <i class="bi bi-arrow-right fs-8"></i>
                        <span class="badge badge-light-primary">2. Pratinjau</span>
                        <i class="bi bi-arrow-right fs-8"></i>
                        <span class="badge badge-light-success">3. Konfirmasi</span>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('sarpras.inventory.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary">Pratinjau</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header pt-6">
                <h3 class="fw-bolder">Template Resmi</h3>
            </div>
            <div class="card-body">
                <p class="text-muted fs-7 mb-4">Gunakan template resmi agar struktur kolom valid.</p>
                <a href="{{ route('sarpras.inventory.import.template') }}" class="btn btn-light-primary w-100 mb-4">
                    <i class="bi bi-download me-1"></i> Unduh Template
                </a>

                <div class="border border-gray-200 rounded">
                    <div class="d-flex align-items-center justify-content-between p-4 cursor-pointer collapsed"
                         data-bs-toggle="collapse" data-bs-target="#importGuideCollapse" aria-expanded="false">
                        <span class="fw-bold text-gray-700 fs-7">Panduan Format</span>
                        <i class="bi bi-chevron-down fs-8 text-muted"></i>
                    </div>
                    <div id="importGuideCollapse" class="collapse px-4 pb-4">
                        <ul class="text-muted fs-7 mb-0 ps-4">
                            <li>Satu baris untuk satu unit barang individual.</li>
                            <li>Kode Barang sama digabung menjadi beberapa unit.</li>
                            <li>Kode barang dan nomor unit boleh kosong (otomatis).</li>
                            <li>Nomor seri atau unit duplikat ditolak saat pratinjau.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
