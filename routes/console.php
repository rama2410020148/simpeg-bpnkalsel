<?php
/**
 * FILE: routes/console.php
 *
 * Tambahkan jadwal berikut di dalam file routes/console.php
 * yang sudah ada di project Laravel Anda.
 *
 * Jika menggunakan Laravel 11+ (termasuk Laravel 13),
 * scheduler didefinisikan di sini, bukan di app/Console/Kernel.php.
 */

use Illuminate\Support\Facades\Schedule;

// Tutup otomatis periode yang sudah melewati tanggal tutup
// Dijalankan setiap 15 menit
Schedule::command('periode:tutup')->everyFifteenMinutes();

// Kirim pengingat ke Admin Kantah 24 jam sebelum batas verifikasi
// Dijalankan setiap jam
Schedule::command('periode:ingatkan-kantah')->hourly();

/**
 * CARA MENJALANKAN SCHEDULER:
 *
 * Development (Laragon):
 *   php artisan schedule:work
 *
 * Production (Linux server) — tambahkan cron:
 *   * * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
 *
 * Testing manual:
 *   php artisan periode:tutup
 *   php artisan periode:ingatkan-kantah
 */
