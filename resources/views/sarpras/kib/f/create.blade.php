@extends('layouts.app')

@section('title', 'Tambah KIB F')
@section('header-title', 'Tambah KIB F')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header pt-6">
        <h3 class="fw-bolder">Tambah KIB F · Konstruksi</h3>
        <div class="card-toolbar"><a href="{{ route('sarpras.kib.f.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Kembali</a></div>
    </div>
    <form action="{{ route('sarpras.kib.f.store') }}" method="POST" data-disable-on-submit>
        @csrf
        <div class="card-body">@include('sarpras.kib.f._form')</div>
        <div class="card-footer d-flex justify-content-end gap-3">
            <a href="{{ route('sarpras.kib.f.index') }}" class="btn btn-light">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
        </div>
    </form>
</div>
@endsection
