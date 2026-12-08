# Rencana Revisi Modul KIB & Penyederhanaan UI

## 1. Ringkasan Keputusan (Hasil Grill Me)
- **Arsitektur KIB B**: Buat tabel & modul baru `kib_b` terpisah dari `items`/logistik agar fitur lama & 422 test tetap utuh. Belum ada data KIB B lama di DB.
- **Hak Akses (Ikuti README & AGENTS.md)**: Revisi "dipusatkan ke Kajur" diabaikan. Seluruh modul KIB A–F dan Non Inventaris khusus dikelola **Sarpras** (full CRUD + Export `.xlsx`). Peran Kajur, Kepala Sekolah, dan alur pengajuan tidak berubah.
- **Non Inventaris**: Tabel terpisah `non_inventaris` (16 kolom sama dengan KIB B), validasi `harga < 300000`; `kib_b` validasi `harga >= 300000`.
- **Relasi Nomor Kode Tanah (C, D, F → KIB A)**: Foreign key `kib_a_id` nullable (`nullOnDelete`) + `kode_tanah` nullable; opsional, default kosong di form.
- **KIB E Kolom 10–11 (Hewan/Tumbuhan)**: Ubah ke format baku Permendagri: **Jenis** (`hewan_tumbuhan_jenis`, string) dan **Ukuran** (`hewan_tumbuhan_ukuran`, string). Header sheet KIB E di Excel ikut disesuaikan saat export.
- **Kode Barang & Nomor Register**: Keduanya otomatis di-generate sistem bila dikosongkan (mis. `KIB-A-0001` & `0001` per `kode_barang`), tetap bisa diisi/diubah manual. (KIB F tanpa dua kolom ini.)
- **Export Excel (`phpoffice/phpspreadsheet`)**: Muat template `storage/app/templates/Format_KIB.xlsx`, keluarkan hanya sheet yang diminta, sisipkan baris sebelum `Jumlah Harga`, pertahankan border/merge/TTD. Filter **Tahun** (opsional) + default Nama/NIP Kepala SKPD, Pengurus Barang, dan Kota di `config/siils.php` (`.env`) yang bisa diedit di modal sebelum export (tanggal default hari ini).
- **Cakupan Fitur KIB**: CRUD Form + Export Excel `.xlsx` saja (tanpa Impor Excel KIB).
- **Bahasa & Logo Login**: `login.blade.php` sudah mendukung `public/images/logo-sekolah.png` (PR #13). Terapkan 6 penyederhanaan istilah tampilan tersisa (`Telaah` → `Catatan/Diperiksa`, `reviewed_sarpras` → `Diperiksa Sarpras`, `Audit Trail` → `Riwayat Aktivitas/Perubahan`, `Mutasi Lokasi` → `Pindah Lokasi`, `Laporan & Monitoring`/`Monitoring` → `Laporan`/`Pantauan`, `Distribusi / Penyaluran` → `Penyaluran`); `Dashboard` & `Realisasi Pengajuan` dipertahankan.

## 2. Prasyarat File Sebelum Eksekusi Terkait
- `public/images/logo-sekolah.png` (untuk tampilnya logo di halaman login — Langkah 2).
- `storage/app/templates/Format_KIB.xlsx` (wajib ada sebelum Langkah 9a Export Excel).

## 3. Rencana Kerja Bertahap (Eksekusi Setelah Konfirmasi "mulai")
Tiap langkah: kerjakan → berhenti → laporkan singkat (maks 6 baris) → tunggu `"lanjut"`.

1. **Spesifikasi + KIB B + Pola Acuan**
   Tulis `docs/kib-spec.md` (disesuaikan keputusan KIB E & relasi). Bangun modul `kib_b` (migration, model, FormRequest, controller, route, `RouteAccessMatrix`, views index/create/edit, accordion sidebar KIB, test CRUD & akses), lalu rangkum polanya ke `docs/kib-b-pattern.md` (maks 50 baris).
2. **Logo Login & Penyederhanaan Bahasa**
   Verifikasi tampilan `public/images/logo-sekolah.png` di login dan terapkan 6 penyederhanaan istilah di views (tanpa ubah route/variabel/kolom) + pastikan test lulus.
3. **KIB A (Tanah)**
   Bangun `kib_a` (14 kolom) mengikuti `docs/kib-b-pattern.md` + test CRUD & akses.
4. **KIB C (Bangunan & Gedung)**
   Bangun `kib_c` (17 kolom, `kib_a_id`/`kode_tanah` opsional default kosong) + test.
5. **KIB D (Jalan, Irigasi & Jaringan)**
   Bangun `kib_d` (17 kolom, `kib_a_id`/`kode_tanah` opsional, Harga sebelum Kondisi) + test.
6. **KIB F (Konstruksi Dalam Pengerjaan)**
   Bangun `kib_f` (15 kolom, tanpa kode barang/register, `nilai_kontrak` ribuan Rp, `kib_a_id`/`kode_tanah` opsional) + test.
7. **KIB E (Aset Tetap Lainnya)**
   Bangun `kib_e` (16 kolom + `jenis_aset`, form dinamis `buku`/`kesenian`/`hewan_tumbuhan`, kolom 10–11 `hewan_tumbuhan_jenis` & `hewan_tumbuhan_ukuran`) + test.
8. **Non Inventaris (< Rp300.000)**
   Bangun `non_inventaris` (16 kolom sama dengan KIB B, validasi `harga < 300000`) + test.
9. **Export Excel — Tahap 1: KIB B**
   Tambah config penandatangan di `config/siils.php` & `.env.example`, modal filter Tahun + override TTD, dan service export template untuk **KIB B** saja. **Berhenti dan minta konfirmasi hasil file Excel KIB B.**
10. **Export Excel — Tahap 2: KIB A, C, D, E, F & Non Inventaris**
    Setelah KIB B dikonfirmasi, lengkapi export 6 sheet lainnya (termasuk penyesuaian header kolom 10–11 KIB E menjadi `Jenis` & `Ukuran`) + test export.

## 4. Aturan Teknis & Keamanan
- Hanya jalankan `php artisan migrate` (dilarang `migrate:fresh`, seed ulang, atau install paket baru tanpa izin).
- Library Excel: pakai `phpoffice/phpspreadsheet` v5.10 yang sudah terpasang.
- Daftarkan setiap rute baru di `RouteAccessMatrix` agar `RouteAuthorizationMatrixTest` tetap hijau.
