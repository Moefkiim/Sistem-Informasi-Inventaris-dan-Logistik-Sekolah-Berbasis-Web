@php $record = $record ?? null; @endphp

<h5 class="fw-bold text-primary mb-4 border-bottom pb-2">1. Identitas Konstruksi</h5>
<div class="row g-5 mb-7">
    <div class="col-md-6">
        <label class="form-label fw-bold required" for="nama_barang">Nama Barang / Proyek</label>
        <input type="text" id="nama_barang" name="nama_barang" class="form-control form-control-solid @error('nama_barang') is-invalid @enderror"
               placeholder="Pembangunan Lab Baru" value="{{ old('nama_barang', $record?->nama_barang ?? '') }}" required>
        @error('nama_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label fw-bold required" for="jenis_bangunan">Bangunan (P/SP/D)</label>
        <select id="jenis_bangunan" name="jenis_bangunan" class="form-select form-select-solid @error('jenis_bangunan') is-invalid @enderror" required>
            @foreach(\App\Models\KibF::JENIS_BANGUNAN_LABELS as $val => $label)
                <option value="{{ $val }}" {{ old('jenis_bangunan', $record?->jenis_bangunan ?? 'P') === $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('jenis_bangunan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3">
        <label class="form-label fw-bold" for="luas_m2">Luas (m²)</label>
        <input type="number" step="0.01" min="0" id="luas_m2" name="luas_m2" class="form-control form-control-solid" value="{{ old('luas_m2', $record?->luas_m2 ?? '') }}">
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
    <div class="col-md-6">
        <label class="form-label fw-bold" for="tanggal_mulai">Tanggal Mulai</label>
        <input type="date" id="tanggal_mulai" name="tanggal_mulai" class="form-control form-control-solid" value="{{ old('tanggal_mulai', $record?->tanggal_mulai?->format('Y-m-d') ?? '') }}">
    </div>
    <div class="col-12">
        <label class="form-label fw-bold" for="letak_lokasi">Letak / Lokasi Alamat</label>
        <textarea id="letak_lokasi" name="letak_lokasi" rows="2" class="form-control form-control-solid">{{ old('letak_lokasi', $record?->letak_lokasi ?? '') }}</textarea>
    </div>
</div>

<h5 class="fw-bold text-primary mb-4 border-bottom pb-2">2. Dokumen, Tanah &amp; Nilai Kontrak</h5>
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
        <label class="form-label fw-bold" for="asal_usul_pembiayaan">Asal-usul Pembiayaan</label>
        <input type="text" id="asal_usul_pembiayaan" name="asal_usul_pembiayaan" class="form-control form-control-solid" value="{{ old('asal_usul_pembiayaan', $record?->asal_usul_pembiayaan ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold required" for="nilai_kontrak">Nilai Kontrak (ribuan Rp)</label>
        <input type="number" min="0" step="1" id="nilai_kontrak" name="nilai_kontrak" class="form-control form-control-solid @error('nilai_kontrak') is-invalid @enderror" value="{{ old('nilai_kontrak', $record?->nilai_kontrak ?? 0) }}" required>
        <div class="form-text fs-8 text-muted">Isi dalam satuan ribuan rupiah (mis. 500000 = Rp 500.000.000).</div>
        @error('nilai_kontrak')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label fw-bold" for="keterangan">Keterangan</label>
        <textarea id="keterangan" name="keterangan" rows="2" class="form-control form-control-solid">{{ old('keterangan', $record?->keterangan ?? '') }}</textarea>
    </div>
</div>
