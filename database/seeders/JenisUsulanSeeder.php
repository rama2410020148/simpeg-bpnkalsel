<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JenisUsulanSeeder extends Seeder
{
    public function run(): void
    {
        $jenis = [
            [
                'nama_jenis'   => 'Kenaikan Pangkat',
                'kode_jenis'   => 'KP',
                'deskripsi'    => 'Usulan kenaikan pangkat reguler dan pilihan bagi Pegawai Negeri Sipil.',
                'persyaratan'  => 'SK Pangkat Terakhir; SKP 2 Tahun Terakhir; Surat Pernyataan Tidak Pernah Dihukum; Fotokopi Ijazah Terakhir; Sertifikat Diklat',
                'status_aktif' => 1,
            ],
            [
                'nama_jenis'   => 'Kenaikan Jenjang Jabatan Fungsional',
                'kode_jenis'   => 'JF',
                'deskripsi'    => 'Usulan kenaikan jenjang bagi pejabat fungsional.',
                'persyaratan'  => 'SK Jabatan Fungsional Terakhir; Dupak Terakhir; PAK (Penetapan Angka Kredit); SKP 2 Tahun Terakhir; Sertifikat Uji Kompetensi',
                'status_aktif' => 1,
            ],
            [
                'nama_jenis'   => 'Izin Belajar',
                'kode_jenis'   => 'IB',
                'deskripsi'    => 'Permohonan izin mengikuti pendidikan formal di luar jam dinas.',
                'persyaratan'  => 'Surat Permohonan; Surat Keterangan Penerimaan dari Perguruan Tinggi; Fotokopi Ijazah Terakhir; SK Pangkat Terakhir; Kartu Pegawai',
                'status_aktif' => 1,
            ],
            [
                'nama_jenis'   => 'Tugas Belajar',
                'kode_jenis'   => 'TB',
                'deskripsi'    => 'Penugasan untuk mengikuti pendidikan formal dengan meninggalkan tugas pokok.',
                'persyaratan'  => 'Surat Permohonan; Surat Penerimaan Perguruan Tinggi; SK Pangkat Terakhir; SKP 2 Tahun Terakhir; Surat Rekomendasi Atasan; Kartu Pegawai',
                'status_aktif' => 1,
            ],
            [
                'nama_jenis'   => 'Izin Pencantuman Gelar (IPG)',
                'kode_jenis'   => 'IPG',
                'deskripsi'    => 'Permohonan pencantuman gelar akademik baru yang diperoleh setelah pengangkatan menjadi PNS.',
                'persyaratan'  => 'Surat Permohonan; Fotokopi Ijazah Legalisir; Transkrip Nilai Legalisir; Surat Keterangan Akreditasi Program Studi; SK Pangkat Terakhir; Kartu Pegawai',
                'status_aktif' => 1,
            ],
            [
                'nama_jenis'   => 'Ujian Dinas',
                'kode_jenis'   => 'UD',
                'deskripsi'    => 'Ujian untuk PNS golongan I/II yang akan naik ke golongan II/III.',
                'persyaratan'  => 'Surat Permohonan; SK Pangkat Terakhir; SKP Tahun Terakhir; Surat Izin Atasan; Kartu Pegawai',
                'status_aktif' => 1,
            ],
            [
                'nama_jenis'   => 'Ujian Penyesuaian Kenaikan Pangkat (UPKP)',
                'kode_jenis'   => 'UPKP',
                'deskripsi'    => 'Ujian penyesuaian bagi PNS yang memperoleh ijazah lebih tinggi.',
                'persyaratan'  => 'Surat Permohonan; Fotokopi Ijazah Legalisir; Transkrip Nilai Legalisir; SK Pangkat Terakhir; SKP Tahun Terakhir; Surat Keterangan Akreditasi; Kartu Pegawai',
                'status_aktif' => 1,
            ],
            [
                'nama_jenis'   => 'Kenaikan Reguler Sederhana (KRS)',
                'kode_jenis'   => 'KRS',
                'deskripsi'    => 'Kenaikan pangkat reguler untuk golongan I dan II dengan persyaratan sederhana.',
                'persyaratan'  => 'SK Pangkat Terakhir; SKP Tahun Terakhir; Kartu Pegawai; Surat Pernyataan Masih Aktif Bekerja',
                'status_aktif' => 1,
            ],
        ];

        foreach ($jenis as $j) {
            DB::table('jenis_usulan')->updateOrInsert(
                ['kode_jenis' => $j['kode_jenis']],
                $j
            );
        }
    }
}
