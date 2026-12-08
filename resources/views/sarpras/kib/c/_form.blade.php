@php $record = $record ?? null; @endphp

<h5 class="fw-bold text-primary mb-4 border-bottom pb-2">1. Identitas Gedung</h5>
<div class="row g-5 mb-7">
    <div class="col-md-6">
        <label class="form-label fw-bold required" for="nama_barang">Nama Barang</label>
        <input type="text" id="nama_barang" name="nama_barang" class="form-control form-control-solid @error('nama_barang') is-invalid @enderror"
               placeholder="Gedung Ruang Kelas A" value="{{ old('nama_barang', $record?->nama_barang ?? '') }}" required>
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
        <label class="form-label fw-bold required" for="kondisi">Kondisi</label>
        <select id="kondisi" name="kondisi" class="form-select form-select-solid @error('kondisi') is-invalid @enderror" required>
            @foreach(\App\Models\KibC::KONDISI_LABELS as $val => $label)
                <option value="{{ $val }}" {{ old('kondisi', $record?->kondisi ?? 'B') === $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('kondisi')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label fw-bold required" for="bertingkat">Bertingkat</label>
        <select id="bertingkat" name="bertingkat" class="form-select form-select-solid" required>
            <option value="0" {{ (string) old('bertingkat', (int) ($record?->bertingkat ?? 0)) === '0' ? 'selected' : '' }}>Tidak</option>
            <option value="1" {{ (string) old('bertingkat', (int) ($record?->bertingkat ?? 0)) === '1' ? 'selected' : '' }}>Bertingkat</option>
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label fw-bold required" for="beton">Konstruksi Beton</label>
        <select id="beton" name="beton" class="form-select form-select-solid" required>
            <option value="0" {{ (string) old('beton', (int) ($record?->beton ?? 0)) === '0' ? 'selected' : '' }}>Tidak</option>
            <option value="1" {{ (string) old('beton', (int) ($record?->beton ?? 0)) === '1' ? 'selected' : '' }}>Beton</option>
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label fw-bold" for="luas_lantai_m2">Luas Lantai (m²)</label>
        <input type="number" step="0.01" min="0" id="luas_lantai_m2" name="luas_lantai_m2" class="form-control form-control-solid @error('luas_lantai_m2') is-invalid @enderror"
               value="{{ old('luas_lantai_m2', $record?->luas_lantai_m2 ?? '') }}">
        @error('luas_lantai_m2')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label fw-bold" for="letak_alamat">Letak / Alamat</label>
        <textarea id="letak_alamat" name="letak_alamat" rows="2" class="form-control form-control-solid @error('letak_alamat') is-invalid @enderror">{{ old('letak_alamat', $record?->letak_alamat ?? '') }}</textarea>
        @error('letak_alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<h5 class="fw-bold text-primary mb-4 border-bottom pb-2">2. Dokumen, Tanah &amp; Nilai</h5>
<div class="row g-5">
    <div class="col-md-4">
        <label class="form-label fw-bold" for="dokumen_tanggal">Tanggal Dokumen</label>
        <input type="date" id="dokumen_tanggal" name="dokumen_tanggal" class="form-control form-control-solid" value="{{ old('dokumen_tanggal', $record?->dokumen_tanggal?->format('Y-m-d') ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold" for="dokumen_nomor">Nomor Dokumen</label>
        <input type="text" id="dokumen_nomor" name="dokumen_nomor" class="form-control form-control-solid font-monospace" value="{{ old('dokumen_nomor', $record?->dokumen_nomor ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold" for="luas_tanah_m2">Luas Tanah (m²)</label>
        <input type="number" step="0.01" min="0" id="luas_tanah_m2" name="luas_tanah_m2" class="form-control form-control-solid" value="{{ old('luas_tanah_m2', $record?->luas_tanah_m2 ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold" for="status_tanah">Status Tanah</label>
        <input type="text" id="status_tanah" name="status_tanah" class="form-control form-control-solid" value="{{ old('status_tanah', $record?->status_tanah ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold" for="kib_a_id">Nomor Kode Tanah (KIB A)</label>
        <select id="kib_a_id" name="kib_a_id" class="form-select form-select-solid @error('kib_a_id') is-invalid @enderror">
            <option value="">Kosong (Opsional)</option>
            @foreach($kibAList as $tanah)
                <option value="{{ $tanah->id }}" {{ (string) old('kib_a_id', $record?->kib_a_id ?? '') === (string) $tanah->id ? 'selected' : '' }}>
                    {{ $tanah->kode_barang }} — {{ $tanah->nama_barang }}
                </option>
            @endforeach
        </select>
        @error('kib_a_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold" for="asal_usul_tanah">Asal-usul Tanah</label>
        <input type="text" id="asal_usul_tanah" name="asal_usul_tanah" class="form-control form-control-solid" value="{{ old('asal_usul_tanah', $record?->asal_usul_tanah ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold required" for="harga">Harga (Rp)</label>
        <input type="number" min="0" step="1" id="harga" name="harga" class="form-control form-control-solid @error('harga') is-invalid @enderror" value="{{ old('harga', $record?->harga ?? 0) }}" required>
        @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-8">
        <label class="form-label fw-bold" for="keterangan">Keterangan</label>
        <textarea id="keterangan" name="keterangan" rows="2" class="form-control form-control-solid">{{ old('keterangan', $record?->keterangan ?? '') }}</textarea>
    </div>
</div>
