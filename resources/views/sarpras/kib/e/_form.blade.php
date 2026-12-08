@php
    $record = $record ?? null;
    $selectedJenis = old('jenis_aset', $record?->jenis_aset ?? 'buku');
@endphp

<h5 class="fw-bold text-primary mb-4 border-bottom pb-2">1. Identitas Aset</h5>
<div class="row g-5 mb-7">
    <div class="col-md-4">
        <label class="form-label fw-bold required" for="jenis_aset">Kelompok Aset</label>
        <select id="jenis_aset" name="jenis_aset" class="form-select form-select-solid @error('jenis_aset') is-invalid @enderror" required>
            @foreach(\App\Models\KibE::JENIS_ASET_LABELS as $val => $label)
                <option value="{{ $val }}" {{ $selectedJenis === $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('jenis_aset')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-8">
        <label class="form-label fw-bold required" for="nama_barang">Nama Barang</label>
        <input type="text" id="nama_barang" name="nama_barang" class="form-control form-control-solid @error('nama_barang') is-invalid @enderror"
               placeholder="Buku Paket / Gamelan / Tanaman Hias" value="{{ old('nama_barang', $record?->nama_barang ?? '') }}" required>
        @error('nama_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold" for="kode_barang">Kode Barang</label>
        <input type="text" id="kode_barang" name="kode_barang" class="form-control form-control-solid font-monospace @error('kode_barang') is-invalid @enderror"
               placeholder="{{ $suggestedKode ?? 'Otomatis jika kosong' }}" value="{{ old('kode_barang', $record?->kode_barang ?? '') }}">
        @error('kode_barang')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold" for="nomor_register">Nomor Register</label>
        <input type="text" id="nomor_register" name="nomor_register" class="form-control form-control-solid font-monospace @error('nomor_register') is-invalid @enderror"
               placeholder="0001" value="{{ old('nomor_register', $record?->nomor_register ?? '') }}">
        @error('nomor_register')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold required" for="jumlah">Jumlah</label>
        <input type="number" min="1" id="jumlah" name="jumlah" class="form-control form-control-solid @error('jumlah') is-invalid @enderror"
               value="{{ old('jumlah', $record?->jumlah ?? 1) }}" required>
        @error('jumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

{{-- Kelompok Dinamis berdasarkan jenis_aset --}}
<div id="group_buku" class="kib-e-group mb-7 {{ $selectedJenis === 'buku' ? '' : 'd-none' }}">
    <h5 class="fw-bold text-primary mb-4 border-bottom pb-2">2. Detail Buku / Perpustakaan</h5>
    <div class="row g-5">
        <div class="col-md-6">
            <label class="form-label fw-bold" for="buku_judul_pencipta">Judul / Pencipta</label>
            <input type="text" id="buku_judul_pencipta" name="buku_judul_pencipta" class="form-control form-control-solid" value="{{ old('buku_judul_pencipta', $record?->buku_judul_pencipta ?? '') }}">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-bold" for="buku_spesifikasi">Spesifikasi</label>
            <input type="text" id="buku_spesifikasi" name="buku_spesifikasi" class="form-control form-control-solid" value="{{ old('buku_spesifikasi', $record?->buku_spesifikasi ?? '') }}">
        </div>
    </div>
</div>

<div id="group_kesenian" class="kib-e-group mb-7 {{ $selectedJenis === 'kesenian' ? '' : 'd-none' }}">
    <h5 class="fw-bold text-primary mb-4 border-bottom pb-2">2. Detail Kesenian / Kebudayaan</h5>
    <div class="row g-5">
        <div class="col-md-4">
            <label class="form-label fw-bold" for="kesenian_asal_daerah">Asal Daerah</label>
            <input type="text" id="kesenian_asal_daerah" name="kesenian_asal_daerah" class="form-control form-control-solid" value="{{ old('kesenian_asal_daerah', $record?->kesenian_asal_daerah ?? '') }}">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-bold" for="kesenian_pencipta">Pencipta</label>
            <input type="text" id="kesenian_pencipta" name="kesenian_pencipta" class="form-control form-control-solid" value="{{ old('kesenian_pencipta', $record?->kesenian_pencipta ?? '') }}">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-bold" for="kesenian_bahan">Bahan</label>
            <input type="text" id="kesenian_bahan" name="kesenian_bahan" class="form-control form-control-solid" value="{{ old('kesenian_bahan', $record?->kesenian_bahan ?? '') }}">
        </div>
    </div>
</div>

<div id="group_hewan_tumbuhan" class="kib-e-group mb-7 {{ $selectedJenis === 'hewan_tumbuhan' ? '' : 'd-none' }}">
    <h5 class="fw-bold text-primary mb-4 border-bottom pb-2">2. Detail Hewan / Ternak &amp; Tumbuhan</h5>
    <div class="row g-5">
        <div class="col-md-6">
            <label class="form-label fw-bold" for="hewan_tumbuhan_jenis">Jenis</label>
            <input type="text" id="hewan_tumbuhan_jenis" name="hewan_tumbuhan_jenis" class="form-control form-control-solid" value="{{ old('hewan_tumbuhan_jenis', $record?->hewan_tumbuhan_jenis ?? '') }}">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-bold" for="hewan_tumbuhan_ukuran">Ukuran</label>
            <input type="text" id="hewan_tumbuhan_ukuran" name="hewan_tumbuhan_ukuran" class="form-control form-control-solid" value="{{ old('hewan_tumbuhan_ukuran', $record?->hewan_tumbuhan_ukuran ?? '') }}">
        </div>
    </div>
</div>

<h5 class="fw-bold text-primary mb-4 border-bottom pb-2">3. Perolehan &amp; Nilai</h5>
<div class="row g-5">
    <div class="col-md-3">
        <label class="form-label fw-bold" for="tahun_cetak_pembelian">Tahun Cetak / Beli</label>
        <input type="number" min="1901" max="2155" id="tahun_cetak_pembelian" name="tahun_cetak_pembelian" class="form-control form-control-solid"
               placeholder="{{ date('Y') }}" value="{{ old('tahun_cetak_pembelian', $record?->tahun_cetak_pembelian ?? '') }}">
    </div>
    <div class="col-md-5">
        <label class="form-label fw-bold" for="asal_usul">Asal-usul</label>
        <input type="text" id="asal_usul" name="asal_usul" class="form-control form-control-solid" value="{{ old('asal_usul', $record?->asal_usul ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label fw-bold required" for="harga">Harga (Rp)</label>
        <input type="number" min="0" step="1" id="harga" name="harga" class="form-control form-control-solid @error('harga') is-invalid @enderror" value="{{ old('harga', $record?->harga ?? 0) }}" required>
        @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label fw-bold" for="keterangan">Keterangan</label>
        <textarea id="keterangan" name="keterangan" rows="2" class="form-control form-control-solid">{{ old('keterangan', $record?->keterangan ?? '') }}</textarea>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const select = document.getElementById('jenis_aset');
        if (!select) return;
        const toggleGroups = () => {
            document.querySelectorAll('.kib-e-group').forEach(el => el.classList.add('d-none'));
            const active = document.getElementById('group_' + select.value);
            if (active) active.classList.remove('d-none');
        };
        select.addEventListener('change', toggleGroups);
        toggleGroups();
    });
</script>
@endpush
