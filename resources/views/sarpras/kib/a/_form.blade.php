@php $record = $record ?? null; @endphp

<h5 class="fw-bold text-primary mb-4 border-bottom pb-2">1. Identitas Tanah</h5>
<div class="row g-5 mb-7">
    <div class="col-md-6">
        <label class="form-label fw-bold required" for="nama_barang">Nama Barang</label>
        <input type="text" id="nama_barang" name="nama_barang" class="form-control form-control-solid @error('nama_barang') is-invalid @enderror"
               placeholder="Tanah Bangunan Sekolah" value="{{ old('nama_barang', $record?->nama_barang ?? '') }}" required>
        @error('nama_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label fw-bold" for="kode_barang">Kode Barang</label>
        <input type="text" id="kode_barang" name="kode_barang" class="form-control form-control-solid font-monospace @error('kode_barang') is-invalid @enderror"
               placeholder="{{ $suggestedKode ?? 'Otomatis jika kosong' }}" value="{{ old('kode_barang', $record?->kode_barang ?? '') }}">
        @error('kode_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label fw-bold" for="nomor_register">Nomor Register</label>
        <input type="text" id="nomor_register" name="nomor_register" class="form-control form-control-solid font-monospace @error('nomor_register') is-invalid @enderror"
               placeholder="0001" value="{{ old('nomor_register', $record?->nomor_register ?? '') }}">
        @error('nomor_register')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label fw-bold" for="luas_m2">Luas (m²)</label>
        <input type="number" step="0.01" min="0" id="luas_m2" name="luas_m2" class="form-control form-control-solid @error('luas_m2') is-invalid @enderror"
               value="{{ old('luas_m2', $record?->luas_m2 ?? '') }}">
        @error('luas_m2')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label fw-bold" for="tahun_pengadaan">Tahun Pengadaan</label>
        <input type="number" min="1901" max="2155" id="tahun_pengadaan" name="tahun_pengadaan" class="form-control form-control-solid @error('tahun_pengadaan') is-invalid @enderror"
               placeholder="{{ date('Y') }}" value="{{ old('tahun_pengadaan', $record?->tahun_pengadaan ?? '') }}">
        @error('tahun_pengadaan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-bold" for="penggunaan">Penggunaan</label>
        <input type="text" id="penggunaan" name="penggunaan" class="form-control form-control-solid @error('penggunaan') is-invalid @enderror"
               placeholder="Gedung Sekolah / Lapangan" value="{{ old('penggunaan', $record?->penggunaan ?? '') }}">
        @error('penggunaan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label fw-bold" for="letak_alamat">Letak / Alamat</label>
        <textarea id="letak_alamat" name="letak_alamat" rows="2" class="form-control form-control-solid @error('letak_alamat') is-invalid @enderror">{{ old('letak_alamat', $record?->letak_alamat ?? '') }}</textarea>
        @error('letak_alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<h5 class="fw-bold text-primary mb-4 border-bottom pb-2">2. Status Tanah &amp; Nilai</h5>
<div class="row g-5 mb-7">
    <div class="col-md-4">
        <label class="form-label fw-bold" for="status_hak">Status Hak</label>
        <input type="text" id="status_hak" name="status_hak" class="form-control form-control-solid @error('status_hak') is-invalid @enderror"
               placeholder="Hak Pakai / Hak Milik" value="{{ old('status_hak', $record?->status_hak ?? '') }}">
        @error('status_hak')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold" for="sertifikat_tanggal">Tanggal Sertifikat</label>
        <input type="date" id="sertifikat_tanggal" name="sertifikat_tanggal" class="form-control form-control-solid @error('sertifikat_tanggal') is-invalid @enderror"
               value="{{ old('sertifikat_tanggal', $record?->sertifikat_tanggal?->format('Y-m-d') ?? '') }}">
        @error('sertifikat_tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold" for="sertifikat_nomor">Nomor Sertifikat</label>
        <input type="text" id="sertifikat_nomor" name="sertifikat_nomor" class="form-control form-control-solid font-monospace @error('sertifikat_nomor') is-invalid @enderror"
               value="{{ old('sertifikat_nomor', $record?->sertifikat_nomor ?? '') }}">
        @error('sertifikat_nomor')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-bold" for="asal_usul">Asal-usul</label>
        <input type="text" id="asal_usul" name="asal_usul" class="form-control form-control-solid @error('asal_usul') is-invalid @enderror"
               placeholder="Pembelian / Hibah" value="{{ old('asal_usul', $record?->asal_usul ?? '') }}">
        @error('asal_usul')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-bold required" for="harga">Harga (Rp)</label>
        <input type="number" min="0" step="1" id="harga" name="harga" class="form-control form-control-solid @error('harga') is-invalid @enderror"
               value="{{ old('harga', $record?->harga ?? 0) }}" required>
        @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label fw-bold" for="keterangan">Keterangan</label>
        <textarea id="keterangan" name="keterangan" rows="2" class="form-control form-control-solid @error('keterangan') is-invalid @enderror">{{ old('keterangan', $record?->keterangan ?? '') }}</textarea>
        @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
