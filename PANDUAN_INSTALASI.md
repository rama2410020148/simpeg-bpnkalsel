# PANDUAN INSTALASI LENGKAP
# SIMPEG BPN — Laravel 13 + Laragon + VSCode
# Kanwil ATR/BPN Provinsi Kalimantan Selatan

---

## PRASYARAT (cek sebelum mulai)

| Tool        | Versi Minimum | Cara Cek          |
|-------------|---------------|-------------------|
| PHP         | 8.3           | `php -v`          |
| Composer    | 2.x           | `composer -V`     |
| Node.js     | 18.x          | `node -v`         |
| npm         | 9.x           | `npm -v`          |
| MySQL       | 5.7 / 8.0     | via phpMyAdmin    |
| Laragon     | 6.x           | cek tray icon     |

---

## LANGKAH 1 — Siapkan Laragon

1. Buka Laragon → klik kanan → **PHP** → pilih **PHP 8.3.x**
2. Pastikan **Apache** dan **MySQL** dalam kondisi **Running** (ikon hijau)
3. Klik kanan Laragon → **Tools** → **Terminal** (atau gunakan terminal VSCode)

---

## LANGKAH 2 — Buat Project Laravel 13

Buka terminal, masuk ke folder www Laragon:

```bash
cd C:\laragon\www
laravel new simpeg-bpn
```

Saat ditanya pilihan instalasi:
- **Starter kit?** → pilih `None`
- **Testing framework?** → pilih `PHPUnit`
- **Database?** → pilih `MySQL`
- **Run default migrations?** → pilih `No` (kita import SQL manual)
- **Initialize git?** → pilih `Yes`

Buka folder di VSCode:
```bash
cd simpeg-bpn
code .
```

---

## LANGKAH 3 — Copy File Project

Ekstrak file ZIP yang disediakan, lalu copy isi folder `project/` ke dalam
folder `C:\laragon\www\simpeg-bpn\`:

```
Salin ini:                         Ke sini:
project/app/                    → simpeg-bpn/app/
project/resources/views/        → simpeg-bpn/resources/views/
project/routes/web.php          → simpeg-bpn/routes/web.php
project/config/auth.php         → simpeg-bpn/config/auth.php
project/bootstrap/app.php       → simpeg-bpn/bootstrap/app.php
project/database/migrations/    → simpeg-bpn/database/migrations/
project/database/seeders/       → simpeg-bpn/database/seeders/
project/.env.example            → (lihat Langkah 4)
```

> **Tips VSCode:** Tekan `Ctrl+Shift+E` buka Explorer, lalu drag-and-drop
> folder dari File Explorer Windows ke sidebar VSCode.

---

## LANGKAH 4 — Konfigurasi .env

Buat file `.env` dari template:

```bash
# Di terminal VSCode (Ctrl+`)
copy .env.example .env
```

Edit file `.env`, sesuaikan bagian berikut:

```env
APP_NAME="SIMPEG BPN Kalsel"
APP_URL=http://simpeg-bpn.test
APP_TIMEZONE=Asia/Makassar

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_simpeg_bpn
DB_USERNAME=root
DB_PASSWORD=           ← kosongkan jika Laragon default (tanpa password)

SESSION_DRIVER=database
```

Generate APP_KEY:
```bash
php artisan key:generate
```

---

## LANGKAH 5 — Buat Database & Import SQL

### A. Buat database
1. Buka browser → http://localhost/phpmyadmin
2. Klik **New** di sidebar kiri
3. Isi nama database: `db_simpeg_bpn`
4. Pilih **Collation**: `utf8mb4_unicode_ci`
5. Klik **Create**

### B. Import SQL utama
1. Klik database `db_simpeg_bpn` di sidebar
2. Klik tab **Import** di menu atas
3. Klik **Choose File** → pilih `db_simpeg_bpn.sql`
4. Pastikan Character Set: `utf8mb4`
5. Klik **Go** → tunggu hingga selesai (muncul pesan hijau)

### C. Import SQL view laporan
1. Masih di database `db_simpeg_bpn`
2. Klik tab **Import** lagi
3. Pilih `views_laporan_simpeg_bpn.sql`
4. Klik **Go**

### D. Verifikasi
Klik tab **Structure** di phpMyAdmin — pastikan ada:
- 6 tabel: `kantah`, `pengguna`, `jenis_usulan`, `usulan`, `berkas_usulan`, `notifikasi`
- 8 view: `v_rekap_usulan_per_kantah`, `v_rekap_usulan_per_jenis`,
  `v_lap_daftar_pegawai`, `v_lap_status_pengajuan`,
  `v_lap_berkas_masuk_per_periode`, `v_lap_usulan_disetujui_per_kegiatan`,
  `v_lap_monitoring_kinerja_kantah`, `v_lap_durasi_penyelesaian`

---

## LANGKAH 6 — Install Dependencies

```bash
# Di terminal VSCode:

# Install PHP packages
composer install

# Install Node packages (untuk Vite/CSS)
npm install
```

---

## LANGKAH 7 — Migrasi Tabel Laravel

Tabel sessions dan cache dibutuhkan Laravel (bukan dari SQL kita):

```bash
php artisan migrate
```

> Jika muncul pertanyaan "Create database?", ketik `yes`.
> Jika muncul error "Table already exists", tambahkan flag:
> `php artisan migrate --path=database/migrations`

---

## LANGKAH 8 — Storage Link

Wajib agar file upload berkas bisa diakses publik:

```bash
php artisan storage:link
```

---

## LANGKAH 9 — Jalankan Aplikasi

Buka **2 terminal terpisah** di VSCode (`Ctrl+Shift+5` untuk split):

**Terminal 1 — Laravel:**
```bash
php artisan serve
```
Output: `Server running on http://127.0.0.1:8000`

**Terminal 2 — Vite (asset CSS/JS):**
```bash
npm run dev
```
Output: `VITE vX.X.X  ready in...`

---

## LANGKAH 10 — Buka di Browser

Buka: **http://localhost:8000**

### Akun Login Default:

| Role             | NIP                  | Password       |
|------------------|----------------------|----------------|
| Admin Kanwil     | 199001012015011001   | Password123!   |
| Admin Kantah BJM | 199101012016011001   | Password123!   |
| Admin Kantah BJB | 199201012017011001   | Password123!   |
| Pegawai (Budi)   | 198801012010011001   | Password123!   |
| Pegawai (Sri)    | 199001022012012001   | Password123!   |
| Pegawai (Hendra) | 199501032014013001   | Password123!   |

> **Penting:** Ganti password segera setelah login pertama!

---

## LANGKAH 11 — Setup Domain Lokal (Opsional tapi Dianjurkan)

Agar bisa akses via `http://simpeg-bpn.test`:

1. Di Laragon → klik kanan → **Preferences** → **General**
2. Virtual host suffix: `.test`
3. Klik kanan → **Apache** → **Reload**
4. Buka `http://simpeg-bpn.test` di browser

---

## STRUKTUR FOLDER LENGKAP

```
simpeg-bpn/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   └── LoginController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── UsulanController.php
│   │   │   ├── VerifikasiController.php
│   │   │   ├── NotifikasiController.php
│   │   │   └── LaporanController.php
│   │   └── Middleware/
│   │       └── RoleMiddleware.php
│   └── Models/
│       ├── Kantah.php
│       ├── Pengguna.php
│       ├── JenisUsulan.php
│       ├── Usulan.php
│       ├── BerkasUsulan.php
│       └── Notifikasi.php
├── bootstrap/
│   └── app.php          ← Middleware RoleMiddleware didaftarkan di sini
├── config/
│   └── auth.php         ← Model Pengguna didaftarkan sebagai provider
├── database/
│   ├── migrations/      ← Hanya sessions & cache table
│   └── seeders/         ← Opsional, jika tidak import SQL
├── resources/
│   └── views/
│       ├── layouts/app.blade.php
│       ├── auth/login.blade.php
│       ├── dashboard/
│       │   ├── pegawai.blade.php
│       │   ├── admin_kantah.blade.php
│       │   └── admin_kanwil.blade.php
│       ├── usulan/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── show.blade.php
│       │   └── verifikasi.blade.php
│       ├── notifikasi/index.blade.php
│       └── laporan/
│           ├── pegawai.blade.php
│           ├── status_pengajuan.blade.php
│           ├── berkas_per_periode.blade.php
│           ├── disetujui_per_kegiatan.blade.php
│           ├── kinerja_kantah.blade.php
│           └── durasi_penyelesaian.blade.php
├── routes/
│   └── web.php
├── .env                 ← dibuat dari .env.example
└── composer.json
```

---

## TROUBLESHOOTING

| Error | Kemungkinan Penyebab | Solusi |
|-------|----------------------|--------|
| `Class Pengguna not found` | Autoload belum diperbarui | `composer dump-autoload` |
| Login loop / redirect terus | Model auth salah | Cek `config/auth.php`, pastikan model = `Pengguna::class` |
| `419 Page Expired` | Session belum jalan | Pastikan `SESSION_DRIVER=database` dan tabel sessions ada |
| File upload gagal | Storage link belum dibuat | `php artisan storage:link` |
| `403 Forbidden` | RoleMiddleware tidak terdaftar | Cek `bootstrap/app.php` bagian `withMiddleware` |
| View tidak ditemukan | Nama file Blade salah | Pastikan huruf kecil semua, misal `admin_kantah.blade.php` |
| `SQLSTATE[42S02]` | View laporan belum diimport | Import `views_laporan_simpeg_bpn.sql` di phpMyAdmin |
| Password tidak cocok | Hash berbeda | Jalankan `php artisan tinker` → `Hash::make('Password123!')` dan update manual |
| Notifikasi tidak muncul | Route `notifikasi.count` error | Pastikan `NotifikasiController` sudah ada dan routes terdaftar |
| `npm run dev` error | Node modules belum install | `npm install` lalu `npm run dev` |
| Gambar/file tidak tampil | Storage link rusak | Hapus `public/storage`, jalankan ulang `php artisan storage:link` |

---

## PERINTAH ARTISAN BERGUNA

```bash
# Lihat semua route terdaftar
php artisan route:list

# Bersihkan cache (jika ada perubahan config)
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Semua sekaligus
php artisan optimize:clear

# Jalankan tinker (REPL interaktif)
php artisan tinker

# Cek versi Laravel
php artisan --version

# Lihat semua migration
php artisan migrate:status
```

---

## ALUR PENGGUNAAN SISTEM

```
PEGAWAI
  └─ Login → Dashboard → Ajukan Usulan
       └─ Isi formulir + upload berkas
           └─ Submit → Status: Menunggu Kantah
               └─ Notifikasi diterima Admin Kantah

ADMIN KANTAH
  └─ Login → Dashboard → Lihat daftar usulan masuk
       └─ Klik "Periksa" → Periksa berkas
           ├─ Setujui → Status: Menunggu Kanwil
           │     └─ Notifikasi diterima Admin Kanwil
           └─ Kembalikan → Status: Perbaikan Kantah
                 └─ Notifikasi diterima Pegawai

ADMIN KANWIL
  └─ Login → Dashboard → Lihat daftar usulan dari Kantah
       └─ Klik "Verifikasi" → Periksa ulang
           ├─ Setujui → Status: Disetujui (Siap ke Pusat)
           │     └─ Notifikasi diterima Pegawai
           └─ Kembalikan → Status: Perbaikan Kanwil
                 └─ Notifikasi diterima Pegawai + Kantah

LAPORAN (Admin Kantah & Kanwil)
  └─ Daftar Pegawai
  └─ Status Pengajuan
  └─ Berkas per Periode
  └─ Usulan Disetujui per Kegiatan
  └─ Kinerja Kantah         (Kanwil only)
  └─ Durasi Penyelesaian    (Kanwil only)
```
