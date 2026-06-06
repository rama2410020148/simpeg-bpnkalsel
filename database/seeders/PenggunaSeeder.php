<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        /*
         * Password default semua akun: Password123!
         * Ganti segera setelah pertama kali login.
         */
        $defaultPassword = Hash::make('Password123!');

        $pengguna = [
            // ── Admin Kanwil ──────────────────────────────────
            [
                'nip'          => '199001012015011001',
                'nama_lengkap' => 'Admin Kanwil BPN Kalsel',
                'email'        => 'admin.kanwil@kalsel.atrbpn.go.id',
                'password'     => $defaultPassword,
                'role'         => 'admin_kanwil',
                'id_kantah'    => null,
                'jabatan'      => 'Kepala Sub Bagian Kepegawaian',
                'pangkat'      => 'Penata Tingkat I',
                'golongan'     => 'III/d',
                'status_aktif' => 1,
            ],
            // ── Admin Kantah Banjarmasin ──────────────────────
            [
                'nip'          => '199101012016011001',
                'nama_lengkap' => 'Admin Kantah Banjarmasin',
                'email'        => 'admin.banjarmasin@kalsel.atrbpn.go.id',
                'password'     => $defaultPassword,
                'role'         => 'admin_kantah',
                'id_kantah'    => 1,
                'jabatan'      => 'Kepala Sub Bagian Tata Usaha',
                'pangkat'      => 'Penata',
                'golongan'     => 'III/c',
                'status_aktif' => 1,
            ],
            // ── Admin Kantah Banjarbaru ───────────────────────
            [
                'nip'          => '199201012017011001',
                'nama_lengkap' => 'Admin Kantah Banjarbaru',
                'email'        => 'admin.banjarbaru@kalsel.atrbpn.go.id',
                'password'     => $defaultPassword,
                'role'         => 'admin_kantah',
                'id_kantah'    => 2,
                'jabatan'      => 'Kepala Sub Bagian Tata Usaha',
                'pangkat'      => 'Penata',
                'golongan'     => 'III/c',
                'status_aktif' => 1,
            ],
            // ── Pegawai contoh 1 ──────────────────────────────
            [
                'nip'          => '198801012010011001',
                'nama_lengkap' => 'Budi Santoso, S.T.',
                'email'        => 'budi.santoso@kalsel.atrbpn.go.id',
                'password'     => $defaultPassword,
                'role'         => 'pegawai',
                'id_kantah'    => 1,
                'jabatan'      => 'Analis Pertanahan Muda',
                'pangkat'      => 'Penata',
                'golongan'     => 'III/c',
                'status_aktif' => 1,
            ],
            // ── Pegawai contoh 2 ──────────────────────────────
            [
                'nip'          => '199001022012012001',
                'nama_lengkap' => 'Sri Wahyuni, S.H.',
                'email'        => 'sri.wahyuni@kalsel.atrbpn.go.id',
                'password'     => $defaultPassword,
                'role'         => 'pegawai',
                'id_kantah'    => 2,
                'jabatan'      => 'Pemeriksa Pertanahan Pertama',
                'pangkat'      => 'Penata Muda Tingkat I',
                'golongan'     => 'III/b',
                'status_aktif' => 1,
            ],
            // ── Pegawai contoh 3 ──────────────────────────────
            [
                'nip'          => '199501032014013001',
                'nama_lengkap' => 'Hendra Kusuma, S.IP.',
                'email'        => 'hendra.kusuma@kalsel.atrbpn.go.id',
                'password'     => $defaultPassword,
                'role'         => 'pegawai',
                'id_kantah'    => 7,
                'jabatan'      => 'Pengadministrasi Umum',
                'pangkat'      => 'Pengatur Tingkat I',
                'golongan'     => 'II/d',
                'status_aktif' => 1,
            ],
        ];

        foreach ($pengguna as $p) {
            DB::table('pengguna')->updateOrInsert(
                ['nip' => $p['nip']],
                array_merge($p, ['created_at' => now(), 'updated_at' => now()])
            );
        }
    }
}
