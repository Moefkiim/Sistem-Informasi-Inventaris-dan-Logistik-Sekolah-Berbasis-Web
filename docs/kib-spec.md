# SPESIFIKASI KIB (sumber: Format_KIB.xlsx)

Template Excel asli disimpan di `storage/app/templates/Format_KIB.xlsx`.

## Aturan umum
- Satu tabel per KIB (`kib_a`, `kib_b`, `kib_c`, `kib_d`, `kib_e`, `kib_f`) + satu tabel `non_inventaris`.
- Hak akses: seluruh modul KIB A–F & Non Inventaris khusus dikelola role **Sarpras** (CRUD + Export `.xlsx`).
- Urutan kolom di laporan = urutan di tabel bawah (kolom `#` = nomor kolom di template).
- Kolom `No` di laporan = nomor urut baris, tidak disimpan.
- `harga` = bigInteger (Rupiah). KIB B: `>= 300.000`; Non Inventaris: `< 300.000`.
- `kondisi` = enum `B`, `KB`, `RB`.
- `kode_barang` & `nomor_register`: otomatis di-generate sistem bila dikosongkan (`KIB-X-0001` & `0001` per `kode_barang`), tetap bisa diisi/diubah manual. (KIB F tidak memiliki dua kolom ini.)
- `kode_tanah` di C, D, F = relasi nullable ke KIB A (`kib_a_id` nullable `nullOnDelete` + `kode_tanah` nullable, opsional & default kosong).
- Semua tabel punya `keterangan` (text, nullable) dan `softDeletes`.

## Layout laporan (semua sheet sama)
1. Judul: `KARTU INVENTARIS BARANG` + nama KIB (mis. `A. TANAH`)
2. Header kolom 2 tingkat (ada sel merge)
3. Baris nomor kolom (1, 2, 3, ...)
4. Baris data
5. Baris `Jumlah Harga` (jumlah kolom harga)
6. `....., ...... 20....` (tempat dan tanggal)
7. `Mengetahui Kepala SKPD` (kiri) dan `Pengurus Barang` (kanan), masing-masing nama + `NIP`

## KIB A. TANAH (14 kolom)
| # | Header di template | Field | Tipe |
|---|---|---|---|
| 2 | Jenis Barang/Nama Barang | nama_barang | string |
| 3 | Nomor: Kode Barang | kode_barang | string |
| 4 | Nomor: Register | nomor_register | string |
| 5 | Luas (m2) | luas_m2 | decimal |
| 6 | Tahun Pengadaan | tahun_pengadaan | year |
| 7 | Letak/Alamat | letak_alamat | text |
| 8 | Status Tanah: Hak | status_hak | string |
| 9 | Status Tanah: Sertifikat Tanggal | sertifikat_tanggal | date |
| 10 | Status Tanah: Sertifikat Nomor | sertifikat_nomor | string |
| 11 | Penggunaan | penggunaan | string |
| 12 | Asal-usul | asal_usul | string |
| 13 | Harga (Rp.) | harga | bigInteger |
| 14 | Keterangan | keterangan | text |

## KIB B. PERALATAN DAN MESIN (16 kolom)
| # | Header di template | Field | Tipe |
|---|---|---|---|
| 2 | Kode Barang | kode_barang | string |
| 3 | Jenis Barang/Nama Barang | nama_barang | string |
| 4 | Nomor Register | nomor_register | string |
| 5 | Merk/Type | merk_type | string |
| 6 | Ukuran/CC | ukuran_cc | string |
| 7 | Bahan | bahan | string |
| 8 | Tahun Pembelian | tahun_pembelian | year |
| 9-13 | Nomor: Pabrik, Rangka, Mesin, Polisi, BPKB | no_pabrik, no_rangka, no_mesin, no_polisi, no_bpkb | string |
| 14 | Asal-usul Cara Perolehan | asal_usul | string |
| 15 | Harga (Rp.) | harga | bigInteger |
| 16 | Keterangan | keterangan | text |

Catatan: urutan kolom B beda dari yang lain (Kode Barang ada SEBELUM Nama Barang).

## KIB C. BANGUNAN DAN GEDUNG (17 kolom)
| # | Header di template | Field | Tipe |
|---|---|---|---|
| 2 | Jenis Barang/Nama Barang | nama_barang | string |
| 3 | Nomor: Kode Barang | kode_barang | string |
| 4 | Nomor: Register | nomor_register | string |
| 5 | Kondisi Bangunan (B, KB, RB) | kondisi | enum |
| 6 | Konstruksi: Bertingkat/Tidak | bertingkat | boolean |
| 7 | Konstruksi: Beton/Tidak | beton | boolean |
| 8 | Luas Lantai (m2) | luas_lantai_m2 | decimal |
| 9 | Letak/Alamat | letak_alamat | text |
| 10 | Dokumen Gedung: Tanggal | dokumen_tanggal | date |
| 11 | Dokumen Gedung: Nomor | dokumen_nomor | string |
| 12 | Luas Tanah (m2) | luas_tanah_m2 | decimal |
| 13 | Status Tanah | status_tanah | string |
| 14 | Nomor Kode Tanah | kode_tanah (`kib_a_id`) | relasi KIB A (nullable) |
| 15 | Asal-usul Tanah | asal_usul_tanah | string |
| 16 | Harga (Rp.) | harga | bigInteger |
| 17 | Keterangan | keterangan | text |

## KIB D. JALAN, IRIGASI, DAN JARINGAN (17 kolom)
| # | Header di template | Field | Tipe |
|---|---|---|---|
| 2 | Jenis Barang/Nama Barang | nama_barang | string |
| 3 | Nomor: Kode Barang | kode_barang | string |
| 4 | Nomor: Register | nomor_register | string |
| 5 | Konstruksi | konstruksi | string |
| 6 | Panjang (Km) | panjang_km | decimal |
| 7 | Lebar (m) | lebar_m | decimal |
| 8 | Luas (m2) | luas_m2 | decimal |
| 9 | Letak/Lokasi | letak_lokasi | text |
| 10 | Dokumen: Tanggal | dokumen_tanggal | date |
| 11 | Dokumen: Nomor | dokumen_nomor | string |
| 12 | Status Tanah | status_tanah | string |
| 13 | Nomor Kode Tanah | kode_tanah (`kib_a_id`) | relasi KIB A (nullable) |
| 14 | Asal-usul Tanah | asal_usul_tanah | string |
| 15 | Harga (Rp.) | harga | bigInteger |
| 16 | Kondisi (B, KB, RB) | kondisi | enum |
| 17 | Keterangan | keterangan | text |

Catatan: di D, Harga (15) ada SEBELUM Kondisi (16).

## KIB E. ASET TETAP LAINNYA (16 kolom)
Satu baris hanya mengisi SATU dari tiga kelompok. Field `jenis_aset` (enum: `buku`, `kesenian`, `hewan_tumbuhan`) mengatur form.

| # | Header di laporan | Field | Tipe |
|---|---|---|---|
| 2 | Jenis Barang/Nama Barang | nama_barang | string |
| 3 | Nomor: Kode Barang | kode_barang | string |
| 4 | Nomor: Register | nomor_register | string |
| 5 | Buku/Perpustakaan: Judul/Pencipta | buku_judul_pencipta | string |
| 6 | Buku/Perpustakaan: Spesifikasi | buku_spesifikasi | string |
| 7 | Kesenian/Kebudayaan: Asal Daerah | kesenian_asal_daerah | string |
| 8 | Kesenian/Kebudayaan: Pencipta | kesenian_pencipta | string |
| 9 | Kesenian/Kebudayaan: Bahan | kesenian_bahan | string |
| 10 | Hewan/Ternak dan Tumbuhan: **Jenis** (disesuaikan ke baku Permendagri) | hewan_tumbuhan_jenis | string |
| 11 | Hewan/Ternak dan Tumbuhan: **Ukuran** (disesuaikan ke baku Permendagri) | hewan_tumbuhan_ukuran | string |
| 12 | Jumlah | jumlah | integer |
| 13 | Tahun Cetak/Pembelian | tahun_cetak_pembelian | year |
| 14 | Asal-usul Cara Perolehan | asal_usul | string |
| 15 | Harga (Rp.) | harga | bigInteger |
| 16 | Keterangan | keterangan | text |

## KIB F. KONSTRUKSI DALAM PENGERJAAN (15 kolom)
Tidak ada kolom Kode Barang / Register.

| # | Header di template | Field | Tipe |
|---|---|---|---|
| 2 | Jenis Barang/Nama Barang | nama_barang | string |
| 3 | Bangunan (P, SP, D) | jenis_bangunan | enum P, SP, D |
| 4 | Konstruksi: Bertingkat/Tidak bertingkat | bertingkat | boolean |
| 5 | Konstruksi: Beton/Tidak | beton | boolean |
| 6 | Luas (m2) | luas_m2 | decimal |
| 7 | Letak/Lokasi Alamat | letak_lokasi | text |
| 8 | Dokumen: Tanggal | dokumen_tanggal | date |
| 9 | Dokumen: Nomor | dokumen_nomor | string |
| 10 | Tgl, bulan, tahun mulai | tanggal_mulai | date |
| 11 | Status Tanah | status_tanah | string |
| 12 | Nomor Kode Tanah | kode_tanah (`kib_a_id`) | relasi KIB A (nullable) |
| 13 | Asal-usul Pembiayaan | asal_usul_pembiayaan | string |
| 14 | Nilai Kontrak (**ribuan Rp**) | nilai_kontrak | bigInteger (satuan ribuan) |
| 15 | Keterangan | keterangan | text |

## NON INVENTARIS
Judul: `DAFTAR BELANJA BARANG YANG TIDAK DIKAPITALISASI (< Rp. 300.000,00)` (tanpa baris "KARTU INVENTARIS BARANG").
Kolom 100% sama dengan KIB B (16 kolom, urutan sama). Tabel: `non_inventaris`.
