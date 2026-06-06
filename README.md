# Fitur Manajemen Periode Kegiatan — SIMPEG BPN
## Panduan Integrasi Lengkap ke Project Laravel 13

---

## Konsep Kerja

```
ADMIN KANWIL                    SISTEM                      PEGAWAI & KANTAH
─────────────                   ──────                      ────────────────
1. Buat Periode ──────────────► Simpan sebagai Draft
2. Klik Aktifkan ─────────────► Ubah status → aktif
                                Kirim notifikasi ──────────► TERIMA NOTIF PEMBUKAAN
3. Periode berjalan             Cek setiap request          Pegawai: Ajukan Usulan ✓
                                                            Kantah: Verifikasi ✓
4. Batas Kantah tiba            Kirim pengingat ───────────► Admin Kantah: TERIMA PERINGATAN
5. Tanggal tutup tercapai  ──► Auto tutup + notif ─────────► TERIMA NOTIF PENUTUPAN
                                Pengajuan dikunci           Pegawai: Ajukan Usulan ✗ (terkunci)
```

---

## Daftar File dalam ZIP

```
pkg/
├── app/
│   ├── Console/Commands/
│   │   ├── TutupPeriodeBerakhir.php     ← Auto-tutup via scheduler
│   │   └── IngatkanBatasKantah.php      ← Pengingat 24 jam sebelum batas
│   ├── Http/Controllers/
│   │   └── PeriodeKegiatanController.php ← Controller lengkap (9 method)
│   └── Models/
│       └── PeriodeKegiatan.php           ← Model dengan scope & accessor
├── database/migrations/
│   └── ..._create_periode_kegiatan_table.php
├── resources/views/
│   ├── periode_kegiatan/
│   │   ├── index.blade.php              ← Daftar semua periode
│   │   ├── create.blade.php             ← Form buat periode baru
│   │   ├── edit.blade.php               ← Form edit (hanya draft)
│   │   ├── show.blade.php               ← Detail + timeline + statistik
│   │   └── usulan_per_periode.blade.php ← Rekap usulan dalam periode
│   ├── components/
│   │   └── periode-aktif.blade.php      ← Widget untuk dashboard
│   └── patch_usulan_create.blade.php    ← Patch form pengajuan
└── routes/
    ├── routes_periode.php               ← Route yang ditambahkan ke web.php
    ├── console.php                      ← Scheduler
    └── UsulanController_store_patch.php ← Patch method store()
```

---

## Langkah Instalasi (Urutan Wajib)

### 1. Buat Tabel Database
**Via phpMyAdmin** — Buka tab SQL, jalankan query berikut:

```sql
CREATE TABLE `periode_kegiatan` (
  `id_periode`        INT(11)       NOT NULL AUTO_INCREMENT,
  `id_jenis_usulan`   INT(11)       NOT NULL,
  `judul`             VARCHAR(200)  NOT NULL,
  `deskripsi`         TEXT              NULL,
  `tanggal_buka`      DATETIME      NOT NULL,
  `tanggal_tutup`     DATETIME      NOT NULL,
  `batas_kantah`      DATETIME          NULL,
  `status`            ENUM('draft','aktif','ditutup') NOT NULL DEFAULT 'draft',
  `notif_terkirim`    TINYINT(1)    NOT NULL DEFAULT 0,
  `created_by`        INT(11)       NOT NULL,
  `created_at`        DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`        DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_periode`),
  CONSTRAINT `fk_periode_jenis`
    FOREIGN KEY (`id_jenis_usulan`) REFERENCES `jenis_usulan`(`id_jenis_usulan`)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_periode_creator`
    FOREIGN KEY (`created_by`) REFERENCES `pengguna`(`id_pengguna`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

**Atau via Migration Laravel:**
```bash
# Salin file migration ke database/migrations/
php artisan migrate
```

### 2. Copy Semua File
Salin seluruh isi folder `pkg/` ke folder project Laravel.

### 3. Daftarkan Routes di web.php
Buka `routes/web.php`, tambahkan di bagian use:
```php
use App\Http\Controllers\PeriodeKegiatanController;
```
Lalu salin isi `routes/routes_periode.php` ke dalam group `middleware('auth')`.

### 4. Patch UsulanController::store()
Ganti isi method `store()` di `app/Http/Controllers/UsulanController.php`
dengan versi dari `routes/UsulanController_store_patch.php`.
Tambahkan import:
```php
use App\Models\PeriodeKegiatan;
```

### 5. Patch Form Pengajuan
Di `resources/views/usulan/create.blade.php`:
- Tambahkan kode dari `patch_usulan_create.blade.php` setelah `@section('content')`
- Ganti tombol submit dengan versi yang bisa `disabled`

### 6. Tambahkan Widget ke Dashboard
Di `resources/views/dashboard/pegawai.blade.php` dan
`resources/views/dashboard/admin_kantah.blade.php`,
tambahkan sebelum baris kartu statistik:
```blade
@include('components.periode-aktif')
```

### 7. Tambahkan Menu Sidebar
Di `resources/views/layouts/app.blade.php`,
di dalam blok `@if(auth()->user()->isAdminKanwil())`:
```blade
<div class="nav-section mt-2">Administrasi</div>
<a href="{{ route('periode.index') }}"
   class="nav-link d-flex align-items-center gap-2 py-2 px-3 mb-1
          {{ request()->routeIs('periode.*') ? 'active' : '' }}">
  <i class="bi bi-calendar-event" style="width:18px;"></i> Periode Kegiatan
</a>
```

### 8. Setup Scheduler (Opsional tapi Dianjurkan)
Salin isi `routes/console.php` ke `routes/console.php` project.
Jalankan di terminal:
```bash
# Development (biarkan terminal ini terbuka)
php artisan schedule:work
```

### 9. Bersihkan Cache
```bash
php artisan optimize:clear
```

---

## Tiga Status Periode

| Status    | Keterangan                                           | Dapat Diedit? |
|-----------|------------------------------------------------------|---------------|
| `draft`   | Baru dibuat, pengajuan masih terkunci               | ✅ Ya          |
| `aktif`   | Dibuka, notifikasi terkirim, pengajuan bisa dilakukan| ❌ Tidak       |
| `ditutup` | Pengajuan dikunci, arsip read-only                   | ❌ Tidak       |

---

## Fitur Scheduled Commands

| Command                      | Frekuensi     | Fungsi                                      |
|------------------------------|---------------|---------------------------------------------|
| `php artisan periode:tutup`  | Setiap 15 mnt | Auto-tutup periode yang sudah berakhir      |
| `php artisan periode:ingatkan-kantah` | Setiap jam | Kirim peringatan 24 jam sebelum batas Kantah |

Test manual:
```bash
php artisan periode:tutup
php artisan periode:ingatkan-kantah
```

---

## Ringkasan 9 Method Controller

| Method         | Route                          | Fungsi                                    |
|----------------|--------------------------------|-------------------------------------------|
| `index`        | GET /periode                   | Daftar semua periode + auto-tutup expired |
| `create`       | GET /periode/buat              | Form buat periode baru                    |
| `store`        | POST /periode                  | Simpan periode (status: draft)            |
| `show`         | GET /periode/{id}              | Detail + timeline + statistik             |
| `edit`         | GET /periode/{id}/edit         | Form edit (hanya draft)                   |
| `update`       | PUT /periode/{id}              | Update data (hanya draft)                 |
| `aktifkan`     | PATCH /periode/{id}/aktifkan   | Buka periode + kirim notifikasi massal    |
| `tutup`        | PATCH /periode/{id}/tutup      | Tutup manual + notifikasi penutupan       |
| `destroy`      | DELETE /periode/{id}           | Hapus (hanya draft)                       |
| `rekapUsulan`  | GET /periode/{id}/usulan       | Rekap usulan dalam periode                |
