@extends('layouts.app')

@section('title', 'Edit KIB A')
@section('header-title', 'Edit KIB A')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header pt-6">
        <h3 class="fw-bolder">Edit KIB A: {{ $record->nama_barang }}</h3>
        <div class="card-toolbar"><a href="{{ route('sarpras.kib.a.index') }}" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Kembali</a></div>
    </div>
    <form action="{{ route('sarpras.kib.a.update', $record) }}" method="POST" data-disable-on-submit>
        @csrf
        @method('PUT')
        <div class="card-body">@include('sarpras.kib.a._form', ['record' => $record])</div>
        <div class="card-footer d-flex justify-content-end gap-3">
            <a href="{{ route('sarpras.kib.a.index') }}" class="btn btn-light">Batal</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
        </div>
    </form>
</div>
@endsection
