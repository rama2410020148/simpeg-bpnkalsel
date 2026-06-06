<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\{DashboardController,UsulanController,VerifikasiController,NotifikasiController,LaporanController};
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\PeriodeKegiatanController;

Route::get('/',fn()=>redirect()->route('login'));
Route::get('/login',[LoginController::class,'showLogin'])->name('login');
Route::post('/login',[LoginController::class,'login'])->name('login.post');

Route::middleware('auth')->group(function(){
    Route::post('/logout',[LoginController::class,'logout'])->name('logout');
    Route::get('/dashboard',[DashboardController::class,'index'])->name('dashboard');
    Route::resource('usulan',UsulanController::class)->only(['index','create','store','show']);
    Route::delete('berkas/{berkas}',[UsulanController::class,'destroyBerkas'])->name('berkas.destroy');

    Route::middleware('role:admin_kantah')->group(function(){
        Route::get('verifikasi/{usulan}/kantah',[VerifikasiController::class,'show'])->name('verifikasi.kantah.show');
        Route::post('verifikasi/{usulan}/kantah',[VerifikasiController::class,'prosesKantah'])->name('verifikasi.kantah.proses');
    });
    Route::middleware('role:admin_kanwil')->group(function(){
        Route::get('verifikasi/{usulan}/kanwil',[VerifikasiController::class,'show'])->name('verifikasi.kanwil.show');
        Route::post('verifikasi/{usulan}/kanwil',[VerifikasiController::class,'prosesKanwil'])->name('verifikasi.kanwil.proses');
    });

    Route::prefix('notifikasi')->name('notifikasi.')->group(function(){
        Route::get('/',[NotifikasiController::class,'index'])->name('index');
        Route::post('{notifikasi}/baca',[NotifikasiController::class,'tandaiBaca'])->name('baca');
        Route::post('baca-semua',[NotifikasiController::class,'tandaiSemuaBaca'])->name('baca.semua');
        Route::get('count',[NotifikasiController::class,'count'])->name('count');
    });

    Route::middleware('role:admin_kantah,admin_kanwil')->prefix('laporan')->name('laporan.')->group(function(){
        Route::get('pegawai',[LaporanController::class,'pegawai'])->name('pegawai');
        Route::get('status-pengajuan',[LaporanController::class,'statusPengajuan'])->name('status');
        Route::get('berkas-periode',[LaporanController::class,'berkasPerPeriode'])->name('periode');
        Route::get('disetujui-kegiatan',[LaporanController::class,'disetujuiPerKegiatan'])->name('disetujui');
        Route::get('kinerja-kantah',[LaporanController::class,'kinerjaKantah'])->name('kinerja');
        Route::get('durasi-penyelesaian',[LaporanController::class,'durasiPenyelesaian'])->name('durasi');
    });

    Route::middleware('role:admin_kanwil')
     ->prefix('pengguna')
     ->name('pengguna.')
     ->group(function () {
    Route::get('/',                           [PenggunaController::class, 'index'])->name('index');
    Route::get('/tambah',                     [PenggunaController::class, 'create'])->name('create');
    Route::post('/',                          [PenggunaController::class, 'store'])->name('store');
    Route::get('/{pengguna}',                 [PenggunaController::class, 'show'])->name('show');
    Route::get('/{pengguna}/edit',            [PenggunaController::class, 'edit'])->name('edit');
    Route::put('/{pengguna}',                 [PenggunaController::class, 'update'])->name('update');
    Route::post('/{pengguna}/reset-password', [PenggunaController::class, 'resetPassword'])->name('reset-password');
    Route::patch('/{pengguna}/toggle-status', [PenggunaController::class, 'toggleStatus'])->name('toggle-status');
    Route::delete('/{pengguna}',              [PenggunaController::class, 'destroy'])->name('destroy');
    });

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

    Route::get('/api/periode-aktif/{idJenisUsulan}',
    [PeriodeKegiatanController::class, 'cekAktif'])
    ->name('periode.cek-aktif')
    ->middleware('auth');

    // Rekap usulan per periode
    Route::get('/{periode}/usulan', [PeriodeKegiatanController::class, 'rekapUsulan'])
         ->name('usulan');
         
});
