<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Kajur\InventoryController;
use App\Http\Controllers\Kajur\SubmissionController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Principal\ApprovalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RedirectToRouteController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RootRedirectController;
use App\Http\Controllers\Sarpras\ActivityLogController;
use App\Http\Controllers\Sarpras\InventoryImportController;
use App\Http\Controllers\Sarpras\KibAController;
use App\Http\Controllers\Sarpras\KibBController;
use App\Http\Controllers\Sarpras\KibCController;
use App\Http\Controllers\Sarpras\KibDController;
use App\Http\Controllers\Sarpras\KibEController;
use App\Http\Controllers\Sarpras\KibFController;
use App\Http\Controllers\Sarpras\LoanController;
use App\Http\Controllers\Sarpras\LocationController;
use App\Http\Controllers\Sarpras\LogisticsController;
use App\Http\Controllers\Sarpras\NonInventarisController;
use App\Http\Controllers\Sarpras\UserController;
use Illuminate\Support\Facades\Route;

// Redirect root ke halaman login jika guest, atau ke home jika sudah login
Route::get('/', RootRedirectController::class);

// Autentikasi Guest
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

// Autentikasi User (Wajib Login & Status Aktif)
Route::middleware(['auth', 'role', 'password.changed'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Halaman Akun Saya & Ubah Kata Sandi (Semua Role)
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->middleware('throttle:6,1')->name('profile.password');

    // Home / Landing status setelah login
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Modul Notifikasi Dalam Aplikasi (Semua Role)
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/{notification}', [NotificationController::class, 'open'])->name('notifications.open');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read_all');

    // Modul Laporan (Dapat diakses seluruh role dengan filter otomatis sesuai wewenang)
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
    Route::get('/reports/excel', [ReportController::class, 'exportExcel'])->name('reports.excel');

    // Modul Dokumen (Dapat diakses seluruh role sesuai hak akses)
    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

    // ==========================================
    // AREA KAJUR (Kepala Kejuruan)
    // ==========================================
    Route::middleware('role:kajur')->prefix('kajur')->name('kajur.')->group(function () {
        // Pengajuan Barang
        Route::get('/submissions', [SubmissionController::class, 'index'])->name('submissions.index');
        Route::get('/submissions/create', [SubmissionController::class, 'create'])->name('submissions.create');
        Route::post('/submissions', [SubmissionController::class, 'store'])->name('submissions.store');
        Route::get('/submissions/{submission}', [SubmissionController::class, 'show'])->name('submissions.show');
        Route::get('/submissions/{submission}/edit', [SubmissionController::class, 'edit'])->name('submissions.edit');
        Route::put('/submissions/{submission}', [SubmissionController::class, 'update'])->name('submissions.update');
        Route::post('/submissions/{submission}/cancel', [SubmissionController::class, 'cancel'])->name('submissions.cancel');
        Route::post('/submissions/{submission}/submit', [SubmissionController::class, 'submitDraft'])->name('submissions.submitDraft');
        Route::post('/submissions/{submission}/revise', [SubmissionController::class, 'revise'])->name('submissions.revise');

        // Inventaris Jurusan
        Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
        Route::get('/inventory/{item}', [InventoryController::class, 'show'])->name('inventory.show');

        // Alias area untuk backward compatibility
        Route::get('/area', RedirectToRouteController::class)->defaults('to', 'kajur.submissions.index')->name('area');
    });

    // ==========================================
    // AREA SARPRAS (Operator & Logistik)
    // ==========================================
    Route::middleware('role:sarpras')->prefix('sarpras')->name('sarpras.')->group(function () {
        // Master Inventaris & Mutasi
        Route::get('/inventory', [App\Http\Controllers\Sarpras\InventoryController::class, 'index'])->name('inventory.index');
        Route::get('/inventory/create', [App\Http\Controllers\Sarpras\InventoryController::class, 'create'])->name('inventory.create');
        Route::post('/inventory', [App\Http\Controllers\Sarpras\InventoryController::class, 'store'])->name('inventory.store');

        // Impor Inventaris Awal (Excel/CSV) — didaftarkan sebelum rute {item}
        Route::get('/inventory/import', [InventoryImportController::class, 'create'])->name('inventory.import.create');
        Route::get('/inventory/import/template', [InventoryImportController::class, 'template'])->name('inventory.import.template');
        Route::post('/inventory/import/preview', [InventoryImportController::class, 'preview'])->name('inventory.import.preview');
        Route::post('/inventory/import/confirm', [InventoryImportController::class, 'confirm'])->name('inventory.import.confirm');
        Route::get('/inventory/import/errors/{token}', [InventoryImportController::class, 'errors'])->name('inventory.import.errors');

        Route::get('/inventory/{item}', [App\Http\Controllers\Sarpras\InventoryController::class, 'show'])->name('inventory.show');
        Route::get('/inventory/{item}/edit', [App\Http\Controllers\Sarpras\InventoryController::class, 'edit'])->name('inventory.edit');
        Route::put('/inventory/{item}', [App\Http\Controllers\Sarpras\InventoryController::class, 'update'])->name('inventory.update');
        Route::delete('/inventory/{item}', [App\Http\Controllers\Sarpras\InventoryController::class, 'destroy'])->name('inventory.destroy');
        Route::post('/inventory/{id}/restore', [App\Http\Controllers\Sarpras\InventoryController::class, 'restore'])->name('inventory.restore');
        Route::post('/inventory/{item}/location', [App\Http\Controllers\Sarpras\InventoryController::class, 'updateLocation'])->name('inventory.updateLocation');
        Route::post('/inventory/{item}/condition', [App\Http\Controllers\Sarpras\InventoryController::class, 'updateCondition'])->name('inventory.updateCondition');
        Route::post('/inventory/{item}/status', [App\Http\Controllers\Sarpras\InventoryController::class, 'updateStatus'])->name('inventory.updateStatus');

        // Verifikasi & Proses Pengajuan Kajur
        Route::get('/submissions', [App\Http\Controllers\Sarpras\SubmissionController::class, 'index'])->name('submissions.index');
        Route::get('/submissions/{submission}', [App\Http\Controllers\Sarpras\SubmissionController::class, 'show'])->name('submissions.show');
        Route::post('/submissions/{submission}/process', [App\Http\Controllers\Sarpras\SubmissionController::class, 'process'])->name('submissions.process');

        // Realisasi Pengajuan yang Telah Disetujui
        Route::get('/realizations', [App\Http\Controllers\Sarpras\SubmissionController::class, 'ready'])->name('realizations.index');
        Route::get('/submissions/{submission}/realize', [App\Http\Controllers\Sarpras\SubmissionController::class, 'realizeForm'])->name('submissions.realize_form');
        Route::post('/submissions/{submission}/realize', [App\Http\Controllers\Sarpras\SubmissionController::class, 'realize'])->name('submissions.realize');

        // Logistik: Barang Masuk
        Route::get('/logistics/incoming', [LogisticsController::class, 'incomingIndex'])->name('logistics.incoming');
        Route::post('/logistics/incoming', [LogisticsController::class, 'storeIncoming'])->name('logistics.incoming.store');
        Route::post('/logistics/incoming/{incomingItem}/reverse', [LogisticsController::class, 'reverseIncoming'])->name('logistics.incoming.reverse');

        // Logistik: Barang Keluar
        Route::get('/logistics/outgoing', [LogisticsController::class, 'outgoingIndex'])->name('logistics.outgoing');
        Route::post('/logistics/outgoing', [LogisticsController::class, 'storeOutgoing'])->name('logistics.outgoing.store');
        Route::post('/logistics/outgoing/{outgoingItem}/reverse', [LogisticsController::class, 'reverseOutgoing'])->name('logistics.outgoing.reverse');

        // Logistik: Penyaluran / Distribusi
        Route::get('/logistics/distributions', [LogisticsController::class, 'distributionIndex'])->name('logistics.distributions');
        Route::post('/logistics/distributions', [LogisticsController::class, 'storeDistribution'])->name('logistics.distributions.store');

        // Master Data Lokasi
        Route::get('/locations', [LocationController::class, 'index'])->name('locations.index');
        Route::post('/locations', [LocationController::class, 'store'])->name('locations.store');
        Route::put('/locations/{location}', [LocationController::class, 'update'])->name('locations.update');
        Route::delete('/locations/{location}', [LocationController::class, 'destroy'])->name('locations.destroy');
        Route::post('/locations/{id}/restore', [LocationController::class, 'restore'])->name('locations.restore');

        // Manajemen Pengguna
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset_password');
        Route::post('/users/{user}/toggle', [UserController::class, 'toggleStatus'])->name('users.toggle');

        // Modul Peminjaman & Pengembalian
        Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
        Route::get('/loans/create', [LoanController::class, 'create'])->name('loans.create');
        Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
        Route::get('/loans/{loan}', [LoanController::class, 'show'])->name('loans.show');
        Route::post('/loans/{loan}/approve', [LoanController::class, 'approve'])->name('loans.approve');
        Route::post('/loans/{loan}/return', [LoanController::class, 'returnLoan'])->name('loans.return');
        Route::post('/loans/{loan}/reject', [LoanController::class, 'reject'])->name('loans.reject');

        // Audit Trail / Activity Log (Hanya baca, tidak bisa dihapus via UI)
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity_logs.index');

        // Modul Kartu Inventaris Barang (KIB A–F & Non Inventaris)
        Route::prefix('kib')->name('kib.')->group(function () {
            Route::get('/a', [KibAController::class, 'index'])->name('a.index');
            Route::get('/a/create', [KibAController::class, 'create'])->name('a.create');
            Route::post('/a', [KibAController::class, 'store'])->name('a.store');
            Route::get('/a/{kibA}/edit', [KibAController::class, 'edit'])->name('a.edit');
            Route::put('/a/{kibA}', [KibAController::class, 'update'])->name('a.update');
            Route::delete('/a/{kibA}', [KibAController::class, 'destroy'])->name('a.destroy');

            Route::get('/b', [KibBController::class, 'index'])->name('b.index');
            Route::get('/b/create', [KibBController::class, 'create'])->name('b.create');
            Route::post('/b', [KibBController::class, 'store'])->name('b.store');
            Route::get('/b/{kibB}/edit', [KibBController::class, 'edit'])->name('b.edit');
            Route::put('/b/{kibB}', [KibBController::class, 'update'])->name('b.update');
            Route::delete('/b/{kibB}', [KibBController::class, 'destroy'])->name('b.destroy');

            Route::get('/c', [KibCController::class, 'index'])->name('c.index');
            Route::get('/c/create', [KibCController::class, 'create'])->name('c.create');
            Route::post('/c', [KibCController::class, 'store'])->name('c.store');
            Route::get('/c/{kibC}/edit', [KibCController::class, 'edit'])->name('c.edit');
            Route::put('/c/{kibC}', [KibCController::class, 'update'])->name('c.update');
            Route::delete('/c/{kibC}', [KibCController::class, 'destroy'])->name('c.destroy');

            Route::get('/d', [KibDController::class, 'index'])->name('d.index');
            Route::get('/d/create', [KibDController::class, 'create'])->name('d.create');
            Route::post('/d', [KibDController::class, 'store'])->name('d.store');
            Route::get('/d/{kibD}/edit', [KibDController::class, 'edit'])->name('d.edit');
            Route::put('/d/{kibD}', [KibDController::class, 'update'])->name('d.update');
            Route::delete('/d/{kibD}', [KibDController::class, 'destroy'])->name('d.destroy');

            Route::get('/e', [KibEController::class, 'index'])->name('e.index');
            Route::get('/e/create', [KibEController::class, 'create'])->name('e.create');
            Route::post('/e', [KibEController::class, 'store'])->name('e.store');
            Route::get('/e/{kibE}/edit', [KibEController::class, 'edit'])->name('e.edit');
            Route::put('/e/{kibE}', [KibEController::class, 'update'])->name('e.update');
            Route::delete('/e/{kibE}', [KibEController::class, 'destroy'])->name('e.destroy');

            Route::get('/f', [KibFController::class, 'index'])->name('f.index');
            Route::get('/f/create', [KibFController::class, 'create'])->name('f.create');
            Route::post('/f', [KibFController::class, 'store'])->name('f.store');
            Route::get('/f/{kibF}/edit', [KibFController::class, 'edit'])->name('f.edit');
            Route::put('/f/{kibF}', [KibFController::class, 'update'])->name('f.update');
            Route::delete('/f/{kibF}', [KibFController::class, 'destroy'])->name('f.destroy');

            Route::get('/non-inventaris', [NonInventarisController::class, 'index'])->name('non_inventaris.index');
            Route::get('/non-inventaris/create', [NonInventarisController::class, 'create'])->name('non_inventaris.create');
            Route::post('/non-inventaris', [NonInventarisController::class, 'store'])->name('non_inventaris.store');
            Route::get('/non-inventaris/{nonInventaris}/edit', [NonInventarisController::class, 'edit'])->name('non_inventaris.edit');
            Route::put('/non-inventaris/{nonInventaris}', [NonInventarisController::class, 'update'])->name('non_inventaris.update');
            Route::delete('/non-inventaris/{nonInventaris}', [NonInventarisController::class, 'destroy'])->name('non_inventaris.destroy');
        });

        // Alias area untuk backward compatibility
        Route::get('/area', RedirectToRouteController::class)->defaults('to', 'sarpras.inventory.index')->name('area');
    });

    // ==========================================
    // AREA KEPALA SEKOLAH (Approval & Review)
    // ==========================================
    Route::middleware('role:kepala_sekolah')->prefix('kepala-sekolah')->name('kepala_sekolah.')->group(function () {
        Route::get('/approval', [ApprovalController::class, 'index'])->name('approval.index');
        Route::get('/approval/{submission}', [ApprovalController::class, 'show'])->name('approval.show');
        Route::post('/approval/{submission}/decide', [ApprovalController::class, 'decide'])->name('approval.decide');

        // Alias area untuk backward compatibility
        Route::get('/area', RedirectToRouteController::class)->defaults('to', 'kepala_sekolah.approval.index')->name('area');
    });
});
