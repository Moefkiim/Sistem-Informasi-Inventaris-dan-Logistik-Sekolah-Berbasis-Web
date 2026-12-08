@php $record = $record ?? null; @endphp

<h5 class="fw-bold text-primary mb-4 border-bottom pb-2">1. Identitas Barang</h5>
<div class="row g-5 mb-7">
    <div class="col-md-3">
        <label class="form-label fw-bold" for="kode_barang">Kode Barang</label>
        <input type="text" id="kode_barang" name="kode_barang" class="form-control form-control-solid font-monospace @error('kode_barang') is-invalid @enderror"
               placeholder="{{ $suggestedKode ?? 'Otomatis jika kosong' }}" value="{{ old('kode_barang', $record?->kode_barang ?? '') }}">
        @error('kode_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-bold required" for="nama_barang">Nama Barang</label>
        <input type="text" id="nama_barang" name="nama_barang" class="form-control form-control-solid @error('nama_barang') is-invalid @enderror"
               placeholder="Mouse, Flashdisk, Sapu, Alat Tulis..." value="{{ old('nama_barang', $record?->nama_barang ?? '') }}" required>
        @error('nama_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label fw-bold" for="nomor_register">Nomor Register</label>
        <input type="text" id="nomor_register" name="nomor_register" class="form-control form-control-solid font-monospace @error('nomor_register') is-invalid @enderror"
               placeholder="0001" value="{{ old('nomor_register', $record?->nomor_register ?? '') }}">
        @error('nomor_register')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<h5 class="fw-bold text-primary mb-4 border-bottom pb-2">2. Spesifikasi &amp; Perolehan</h5>
<div class="row g-5 mb-7">
    <div class="col-md-4">
        <label class="form-label fw-bold" for="merk_type">Merk / Type</label>
        <input type="text" id="merk_type" name="merk_type" class="form-control form-control-solid" value="{{ old('merk_type', $record?->merk_type ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold" for="ukuran_cc">Ukuran / CC</label>
        <input type="text" id="ukuran_cc" name="ukuran_cc" class="form-control form-control-solid" value="{{ old('ukuran_cc', $record?->ukuran_cc ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold" for="bahan">Bahan</label>
        <input type="text" id="bahan" name="bahan" class="form-control form-control-solid" value="{{ old('bahan', $record?->bahan ?? '') }}">
    </div>
    <div class="col-md-3">
        <label class="form-label fw-bold" for="tahun_pembelian">Tahun Pembelian</label>
        <input type="number" min="1901" max="2155" id="tahun_pembelian" name="tahun_pembelian" class="form-control form-control-solid" placeholder="{{ date('Y') }}" value="{{ old('tahun_pembelian', $record?->tahun_pembelian ?? '') }}">
    </div>
    <div class="col-md-5">
        <label class="form-label fw-bold" for="asal_usul">Asal-usul</label>
        <input type="text" id="asal_usul" name="asal_usul" class="form-control form-control-solid" value="{{ old('asal_usul', $record?->asal_usul ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold required" for="harga">Harga (Rp)</label>
        <input type="number" min="0" max="{{ \App\Models\NonInventaris::MAX_PRICE }}" step="1" id="harga" name="harga"
               class="form-control form-control-solid @error('harga') is-invalid @enderror"
               placeholder="Di bawah 300000" value="{{ old('harga', $record?->harga ?? '') }}" required>
        <div class="form-text fs-8 text-muted">Maksimal Rp 299.999 (barang Rp 300.000+ masuk KIB B).</div>
        @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<h5 class="fw-bold text-primary mb-4 border-bottom pb-2">3. Nomor Teknis (Opsional)</h5>
<div class="row g-5 mb-7">
    <div class="col-md-4"><label class="form-label fw-bold" for="no_pabrik">No. Pabrik</label><input type="text" id="no_pabrik" name="no_pabrik" class="form-control form-control-solid font-monospace" value="{{ old('no_pabrik', $record?->no_pabrik ?? '') }}"></div>
    <div class="col-md-4"><label class="form-label fw-bold" for="no_rangka">No. Rangka</label><input type="text" id="no_rangka" name="no_rangka" class="form-control form-control-solid font-monospace" value="{{ old('no_rangka', $record?->no_rangka ?? '') }}"></div>
    <div class="col-md-4"><label class="form-label fw-bold" for="no_mesin">No. Mesin</label><input type="text" id="no_mesin" name="no_mesin" class="form-control form-control-solid font-monospace" value="{{ old('no_mesin', $record?->no_mesin ?? '') }}"></div>
    <div class="col-md-4"><label class="form-label fw-bold" for="no_polisi">No. Polisi</label><input type="text" id="no_polisi" name="no_polisi" class="form-control form-control-solid font-monospace" value="{{ old('no_polisi', $record?->no_polisi ?? '') }}"></div>
    <div class="col-md-4"><label class="form-label fw-bold" for="no_bpkb">No. BPKB</label><input type="text" id="no_bpkb" name="no_bpkb" class="form-control form-control-solid font-monospace" value="{{ old('no_bpkb', $record?->no_bpkb ?? '') }}"></div>
</div>

<div class="row g-5">
    <div class="col-12">
        <label class="form-label fw-bold" for="keterangan">Keterangan</label>
        <textarea id="keterangan" name="keterangan" rows="2" class="form-control form-control-solid">{{ old('keterangan', $record?->keterangan ?? '') }}</textarea>
    </div>
</div>
