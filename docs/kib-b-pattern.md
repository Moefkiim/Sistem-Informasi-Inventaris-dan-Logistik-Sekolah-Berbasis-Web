# Pola Acuan Modul KIB (Acuan dari KIB B)

## 1. Struktur File & Class (ganti `B`/`b` dengan `A`, `C`, `D`, `E`, `F`, atau `NonInventaris`)
- **Migration**: `database/migrations/2026_12_05_000001_create_kib_b_table.php` — tabel `kib_b`, kolom persis urutan `docs/kib-spec.md`, `unsignedBigInteger('harga')`, `timestamps()`, `softDeletes()`.
- **Model**: `app/Models/KibB.php` — `protected $table = 'kib_b'`, `HasFactory`, `SoftDeletes`, `const CODE_PREFIX = 'KIB-B'`, `$fillable` & `casts()`.
- **Generator Kode**: `app/Support/KibCodeGenerator.php` — `resolveCodes($table, $prefix, $kode, $register)` dan `generateKodeBarang($table, $prefix)` (otomatis jika kosong, hormati manual).
- **FormRequest**: `app/Http/Requests/Sarpras/KibBRequest.php` — validasi field sesuai spec (KIB B: `harga >= 300000`; Non Inventaris: `harga < 300000`; KIB lain: `harga >= 0`).
- **Controller**: `app/Http/Controllers/Sarpras/KibBController.php` — `index` (search + filter tahun + `totalHarga` + `paginate(15)`), `create`, `store`, `edit`, `update`, `destroy`; tiap mutasi panggil `ActivityLog::log(...)`.
- **Views**: `resources/views/sarpras/kib/b/` berisi `index.blade.php` (kolom utama saja + total harga), `create.blade.php`, `edit.blade.php` (detail lengkap), `_form.blade.php` (partial form bersama).
- **Test**: `tests/Feature/KibBTest.php` — CRUD, auto-gen kode/register, validasi khusus, filter, dan proteksi 403 Kajur/Kepsek.

## 2. Routing, Role & Matriks Akses
- **Role**: Khusus `sarpras` (di dalam group `role:sarpras`, prefix `sarpras/kib`, nama `sarpras.kib.`).
- **Route names**: `sarpras.kib.b.{index,create,store,edit,update,destroy}` dengan binding `{kibB}`.
- **Matriks Otorisasi**: Wajib daftarkan 6 route baru di `tests/Support/RouteAccessMatrix.php` (`=> ['sarpras']`) agar `RouteAuthorizationMatrixTest` hijau.
- **Sidebar**: Tambahkan submenu di dalam accordion `Kartu Inventaris (KIB)` pada `resources/views/layouts/app.blade.php` (blok Sarpras).

## 3. Konvensi UI & Kode
- Layout `@extends('layouts.app')`, kartu Metronic `card border-0 shadow-sm`, input `form-control form-control-solid`, form `data-disable-on-submit`, tombol hapus `data-confirm-delete`.
- Jangan ubah `items`/logistik/pengajuan. Untuk C, D, F tambahkan FK nullable `kib_a_id` (`nullOnDelete`) + `kode_tanah` (dropdown opsional default kosong).
