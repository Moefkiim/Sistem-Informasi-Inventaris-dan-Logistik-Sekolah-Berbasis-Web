@extends('layouts.app')

@section('title', 'Tambah KIB B - Peralatan dan Mesin')
@section('header-title', 'Tambah Data KIB B')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header pt-6">
        <div class="card-title">
            <h3 class="fw-bolder">Tambah Data KIB B — Peralatan dan Mesin</h3>
        </div>
        <div class="card-toolbar">
            <a href="{{ route('sarpras.kib.b.index') }}" class="btn btn-light">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
    <form action="{{ route('sarpras.kib.b.store') }}" method="POST" data-disable-on-submit>
        @csrf
        <div class="card-body">
            @include('sarpras.kib.b._form')
        </div>
        <div class="card-footer d-flex justify-content-end gap-3">
            <a href="{{ route('sarpras.kib.b.index') }}" class="btn btn-light">Batal</a>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i> Simpan
            </button>
        </div>
    </form>
</div>
@endsection
