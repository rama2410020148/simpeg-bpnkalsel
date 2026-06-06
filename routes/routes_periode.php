<?php
/**
 * TAMBAHKAN di routes/web.php
 * di dalam group middleware('auth')
 *
 * Tambahkan use statement di bagian atas:
 * use App\Http\Controllers\PeriodeKegiatanController;
 */

// ── Periode Kegiatan (Admin Kanwil) ───────────────────────────
Route::middleware('role:admin_kanwil')
     ->prefix('periode')
     ->name('periode.')
     ->group(function () {
    Route::get('/',                    [PeriodeKegiatanController::class, 'index'])->name('index');
    Route::get('/buat',                [PeriodeKegiatanController::class, 'create'])->name('create');
    Route::post('/',                   [PeriodeKegiatanController::class, 'store'])->name('store');
    Route::get('/{periode}',           [PeriodeKegiatanController::class, 'show'])->name('show');
    Route::get('/{periode}/edit',      [PeriodeKegiatanController::class, 'edit'])->name('edit');
    Route::put('/{periode}',           [PeriodeKegiatanController::class, 'update'])->name('update');
    Route::patch('/{periode}/aktifkan',[PeriodeKegiatanController::class, 'aktifkan'])->name('aktifkan');
    Route::patch('/{periode}/tutup',   [PeriodeKegiatanController::class, 'tutup'])->name('tutup');
    Route::delete('/{periode}',        [PeriodeKegiatanController::class, 'destroy'])->name('destroy');
});

// ── API cek periode aktif (semua role terautentikasi) ─────────
Route::get('/api/periode-aktif/{idJenisUsulan}',
    [PeriodeKegiatanController::class, 'cekAktif'])
    ->name('periode.cek-aktif')
    ->middleware('auth');

    // Rekap usulan per periode
    Route::get('/{periode}/usulan', [PeriodeKegiatanController::class, 'rekapUsulan'])
         ->name('usulan');
