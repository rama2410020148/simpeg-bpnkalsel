<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /*
         * Catatan:
         * Data kantah, pengguna, dan jenis_usulan sudah di-seed
         * melalui file SQL (db_simpeg_bpn.sql).
         *
         * Seeder ini hanya dijalankan jika Anda menggunakan
         * pendekatan migration + seeder penuh (tanpa import SQL).
         * Jika sudah import SQL, tidak perlu menjalankan seeder ini.
         */
        $this->call([
            KantahSeeder::class,
            JenisUsulanSeeder::class,
            PenggunaSeeder::class,
        ]);
    }
}
