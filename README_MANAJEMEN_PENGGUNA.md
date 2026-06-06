# Fitur Manajemen Pengguna — SIMPEG BPN
## Cara Mengintegrasikan ke Project Laravel

### 1. Copy File Controller
Salin file berikut ke project Laravel:
```
app/Http/Controllers/PenggunaController.php
```

### 2. Copy File View
Buat folder baru di `resources/views/pengguna/` lalu salin:
```
resources/views/pengguna/index.blade.php
resources/views/pengguna/create.blade.php
resources/views/pengguna/edit.blade.php
resources/views/pengguna/show.blade.php
```

### 3. Tambahkan Routes
Buka `routes/web.php`, tambahkan di bagian atas:
```php
use App\Http\Controllers\PenggunaController;
```

Lalu tambahkan route berikut di dalam group `middleware('auth')`:
```php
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
```

### 4. Tambahkan Menu Sidebar
Buka `resources/views/layouts/app.blade.php`.
Cari blok `@if(auth()->user()->isAdminKanwil())` yang sudah ada,
lalu tambahkan menu baru setelah menu "Durasi Penyelesaian":

```blade
<div class="nav-section mt-2">Administrasi</div>
<a href="{{ route('pengguna.index') }}"
   class="nav-link d-flex align-items-center gap-2 py-2 px-3 mb-1
          {{ request()->routeIs('pengguna.*') ? 'active' : '' }}">
  <i class="bi bi-people" style="width:18px;"></i> Manajemen Pengguna
</a>
```

### 5. Tambahkan Route Model Binding di Model Pengguna
Pastikan model `App\Models\Pengguna` menggunakan primary key yang benar.
Cek di `app/Models/Pengguna.php` sudah ada:
```php
protected $primaryKey = 'id_pengguna';
```

### 6. Bersihkan Cache
```bash
php artisan optimize:clear
```

---

## Fitur yang Tersedia

| Fitur                     | Role        | Keterangan                                      |
|---------------------------|-------------|-------------------------------------------------|
| Lihat daftar pengguna     | Admin Kanwil | Filter by role, kantah, status, pencarian       |
| Tambah pengguna baru      | Admin Kanwil | Pegawai, Admin Kantah, atau Admin Kanwil        |
| Edit data pengguna        | Admin Kanwil | NIP, nama, email, jabatan, pangkat, golongan    |
| Lihat detail + riwayat    | Admin Kanwil | Termasuk 5 usulan terbaru pegawai               |
| Aktifkan / Nonaktifkan    | Admin Kanwil | Toggle status tanpa menghapus data              |
| Reset kata sandi          | Admin Kanwil | Input password baru langsung dari form edit     |
| Hapus permanen            | Admin Kanwil | Hanya jika belum punya riwayat usulan           |

## Keamanan
- Seluruh route dilindungi middleware `auth` + `role:admin_kanwil`
- Admin Kanwil tidak bisa menghapus / menonaktifkan akunnya sendiri
- Pengguna yang sudah punya riwayat usulan tidak bisa dihapus permanen
- Password di-hash menggunakan bcrypt (Hash::make)
- Validasi unik untuk NIP dan email (kecuali milik pengguna yang sedang diedit)
