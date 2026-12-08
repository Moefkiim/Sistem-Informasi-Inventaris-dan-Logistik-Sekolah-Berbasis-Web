@php
    $record = $record ?? null;
@endphp

{{-- Bagian 1: Identitas Barang --}}
<h5 class="fw-bold text-primary mb-4 border-bottom pb-2">1. Identitas Barang</h5>
<div class="row g-5 mb-7">
    <div class="col-md-3">
        <label class="form-label fw-bold" for="kode_barang">Kode Barang</label>
        <input type="text" id="kode_barang" name="kode_barang"
               class="form-control form-control-solid font-monospace @error('kode_barang') is-invalid @enderror"
               placeholder="{{ $suggestedKode ?? 'Otomatis jika kosong' }}"
               value="{{ old('kode_barang', $record?->kode_barang ?? '') }}">
        <div class="form-text fs-8 text-muted">Kosongkan untuk generate otomatis (mis. {{ $suggestedKode ?? 'KIB-B-0001' }}).</div>
        @error('kode_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-bold required" for="nama_barang">Jenis Barang / Nama Barang</label>
        <input type="text" id="nama_barang" name="nama_barang"
               class="form-control form-control-solid @error('nama_barang') is-invalid @enderror"
               placeholder="Contoh: Komputer PC, Proyektor LCD, Mesin Bubut..."
               value="{{ old('nama_barang', $record?->nama_barang ?? '') }}" required>
        @error('nama_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label fw-bold" for="nomor_register">Nomor Register</label>
        <input type="text" id="nomor_register" name="nomor_register"
               class="form-control form-control-solid font-monospace @error('nomor_register') is-invalid @enderror"
               placeholder="0001"
               value="{{ old('nomor_register', $record?->nomor_register ?? '') }}">
        <div class="form-text fs-8 text-muted">Kosongkan untuk nomor urut otomatis.</div>
        @error('nomor_register')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

{{-- Bagian 2: Spesifikasi & Pembelian --}}
<h5 class="fw-bold text-primary mb-4 border-bottom pb-2">2. Spesifikasi & Perolehan</h5>
<div class="row g-5 mb-7">
    <div class="col-md-4">
        <label class="form-label fw-bold" for="merk_type">Merk / Type</label>
        <input type="text" id="merk_type" name="merk_type"
               class="form-control form-control-solid @error('merk_type') is-invalid @enderror"
               placeholder="Contoh: Lenovo ThinkCentre, Epson EB-X500"
               value="{{ old('merk_type', $record?->merk_type ?? '') }}">
        @error('merk_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold" for="ukuran_cc">Ukuran / CC</label>
        <input type="text" id="ukuran_cc" name="ukuran_cc"
               class="form-control form-control-solid @error('ukuran_cc') is-invalid @enderror"
               placeholder="Contoh: 14 inch, 150 CC"
               value="{{ old('ukuran_cc', $record?->ukuran_cc ?? '') }}">
        @error('ukuran_cc')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold" for="bahan">Bahan</label>
        <input type="text" id="bahan" name="bahan"
               class="form-control form-control-solid @error('bahan') is-invalid @enderror"
               placeholder="Contoh: Besi, Plastik, Kayu"
               value="{{ old('bahan', $record?->bahan ?? '') }}">
        @error('bahan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label fw-bold" for="tahun_pembelian">Tahun Pembelian</label>
        <input type="number" id="tahun_pembelian" name="tahun_pembelian"
               class="form-control form-control-solid @error('tahun_pembelian') is-invalid @enderror"
               min="1901" max="2155" placeholder="{{ date('Y') }}"
               value="{{ old('tahun_pembelian', $record?->tahun_pembelian ?? '') }}">
        @error('tahun_pembelian')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-5">
        <label class="form-label fw-bold" for="asal_usul">Asal-usul Cara Perolehan</label>
        <input type="text" id="asal_usul" name="asal_usul"
               class="form-control form-control-solid @error('asal_usul') is-invalid @enderror"
               placeholder="Contoh: Pembelian BOS, Bantuan Pemerintah, Hibah"
               value="{{ old('asal_usul', $record?->asal_usul ?? '') }}">
        @error('asal_usul')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold required" for="harga">Harga (Rp.)</label>
        <input type="number" id="harga" name="harga"
               class="form-control form-control-solid @error('harga') is-invalid @enderror"
               min="{{ \App\Models\KibB::MIN_PRICE }}" step="1"
               placeholder="Minimal 300000"
               value="{{ old('harga', $record?->harga ?? '') }}" required>
        <div class="form-text fs-8 text-muted">Minimal Rp 300.000 (barang di bawah Rp 300.000 masuk Non Inventaris).</div>
        @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

{{-- Bagian 3: Nomor Identitas Teknis --}}
<h5 class="fw-bold text-primary mb-4 border-bottom pb-2">3. Nomor Pabrik / Kendaraan (Opsional)</h5>
<div class="row g-5 mb-7">
    <div class="col-md-4">
        <label class="form-label fw-bold" for="no_pabrik">Nomor Pabrik</label>
        <input type="text" id="no_pabrik" name="no_pabrik"
               class="form-control form-control-solid font-monospace @error('no_pabrik') is-invalid @enderror"
               value="{{ old('no_pabrik', $record?->no_pabrik ?? '') }}">
        @error('no_pabrik')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold" for="no_rangka">Nomor Rangka</label>
        <input type="text" id="no_rangka" name="no_rangka"
               class="form-control form-control-solid font-monospace @error('no_rangka') is-invalid @enderror"
               value="{{ old('no_rangka', $record?->no_rangka ?? '') }}">
        @error('no_rangka')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold" for="no_mesin">Nomor Mesin</label>
        <input type="text" id="no_mesin" name="no_mesin"
               class="form-control form-control-solid font-monospace @error('no_mesin') is-invalid @enderror"
               value="{{ old('no_mesin', $record?->no_mesin ?? '') }}">
        @error('no_mesin')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold" for="no_polisi">Nomor Polisi</label>
        <input type="text" id="no_polisi" name="no_polisi"
               class="form-control form-control-solid font-monospace @error('no_polisi') is-invalid @enderror"
               value="{{ old('no_polisi', $record?->no_polisi ?? '') }}">
        @error('no_polisi')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold" for="no_bpkb">Nomor BPKB</label>
        <input type="text" id="no_bpkb" name="no_bpkb"
               class="form-control form-control-solid font-monospace @error('no_bpkb') is-invalid @enderror"
               value="{{ old('no_bpkb', $record?->no_bpkb ?? '') }}">
        @error('no_bpkb')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

{{-- Bagian 4: Keterangan --}}
<div class="row g-5">
    <div class="col-12">
        <label class="form-label fw-bold" for="keterangan">Keterangan</label>
        <textarea id="keterangan" name="keterangan" rows="3"
                  class="form-control form-control-solid @error('keterangan') is-invalid @enderror"
                  placeholder="Catatan tambahan (opsional)">{{ old('keterangan', $record?->keterangan ?? '') }}</textarea>
        @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
