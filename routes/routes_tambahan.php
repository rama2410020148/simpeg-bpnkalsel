<?php
/**
 * TAMBAHKAN blok route ini ke dalam routes/web.php
 * di dalam group middleware('role:admin_kanwil')
 * yang sudah ada, tepat setelah route laporan.
 */

// Manajemen Pengguna (khusus Admin Kanwil)
Route::middleware('role:admin_kanwil')
     ->prefix('pengguna')
     ->name('pengguna.')
     ->group(function () {

    Route::get('/',                        [PenggunaController::class, 'index'])
         ->name('index');

    Route::get('/tambah',                  [PenggunaController::class, 'create'])
         ->name('create');

    Route::post('/',                       [PenggunaController::class, 'store'])
         ->name('store');

    Route::get('/{pengguna}',              [PenggunaController::class, 'show'])
         ->name('show');

    Route::get('/{pengguna}/edit',         [PenggunaController::class, 'edit'])
         ->name('edit');

    Route::put('/{pengguna}',              [PenggunaController::class, 'update'])
         ->name('update');

    Route::post('/{pengguna}/reset-password', [PenggunaController::class, 'resetPassword'])
         ->name('reset-password');

    Route::patch('/{pengguna}/toggle-status', [PenggunaController::class, 'toggleStatus'])
         ->name('toggle-status');

    Route::delete('/{pengguna}',           [PenggunaController::class, 'destroy'])
         ->name('destroy');
});

/**
 * TAMBAHKAN juga use statement di bagian atas routes/web.php:
 * use App\Http\Controllers\PenggunaController;
 */
