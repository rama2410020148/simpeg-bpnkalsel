<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KantahSeeder extends Seeder
{
    public function run(): void
    {
        $kantah = [
            ['nama_kantah' => 'Kantor Pertanahan Kota Banjarmasin',              'kode_kantah' => 'KTH-001', 'kabupaten_kota' => 'Kota Banjarmasin',               'telepon' => '(0511) 3351234'],
            ['nama_kantah' => 'Kantor Pertanahan Kota Banjarbaru',               'kode_kantah' => 'KTH-002', 'kabupaten_kota' => 'Kota Banjarbaru',                'telepon' => '(0511) 4774321'],
            ['nama_kantah' => 'Kantor Pertanahan Kabupaten Banjar',              'kode_kantah' => 'KTH-003', 'kabupaten_kota' => 'Kabupaten Banjar',               'telepon' => '(0511) 4721234'],
            ['nama_kantah' => 'Kantor Pertanahan Kabupaten Barito Kuala',        'kode_kantah' => 'KTH-004', 'kabupaten_kota' => 'Kabupaten Barito Kuala',         'telepon' => '(0511) 4264321'],
            ['nama_kantah' => 'Kantor Pertanahan Kabupaten Tanah Laut',          'kode_kantah' => 'KTH-005', 'kabupaten_kota' => 'Kabupaten Tanah Laut',           'telepon' => '(0512) 2121234'],
            ['nama_kantah' => 'Kantor Pertanahan Kabupaten Tanah Bumbu',         'kode_kantah' => 'KTH-006', 'kabupaten_kota' => 'Kabupaten Tanah Bumbu',          'telepon' => '(0518) 6541234'],
            ['nama_kantah' => 'Kantor Pertanahan Kabupaten Kotabaru',            'kode_kantah' => 'KTH-007', 'kabupaten_kota' => 'Kabupaten Kotabaru',             'telepon' => '(0518) 2121234'],
            ['nama_kantah' => 'Kantor Pertanahan Kabupaten Tapin',               'kode_kantah' => 'KTH-008', 'kabupaten_kota' => 'Kabupaten Tapin',                'telepon' => '(0517) 4121234'],
            ['nama_kantah' => 'Kantor Pertanahan Kabupaten Hulu Sungai Selatan', 'kode_kantah' => 'KTH-009', 'kabupaten_kota' => 'Kabupaten Hulu Sungai Selatan',  'telepon' => '(0517) 4321234'],
            ['nama_kantah' => 'Kantor Pertanahan Kabupaten Hulu Sungai Tengah',  'kode_kantah' => 'KTH-010', 'kabupaten_kota' => 'Kabupaten Hulu Sungai Tengah',   'telepon' => '(0517) 5121234'],
            ['nama_kantah' => 'Kantor Pertanahan Kabupaten Hulu Sungai Utara',   'kode_kantah' => 'KTH-011', 'kabupaten_kota' => 'Kabupaten Hulu Sungai Utara',    'telepon' => '(0526) 2021234'],
            ['nama_kantah' => 'Kantor Pertanahan Kabupaten Balangan',            'kode_kantah' => 'KTH-012', 'kabupaten_kota' => 'Kabupaten Balangan',             'telepon' => '(0526) 2024321'],
            ['nama_kantah' => 'Kantor Pertanahan Kabupaten Tabalong',            'kode_kantah' => 'KTH-013', 'kabupaten_kota' => 'Kabupaten Tabalong',             'telepon' => '(0526) 4021234'],
        ];

        foreach ($kantah as $k) {
            DB::table('kantah')->updateOrInsert(
                ['kode_kantah' => $k['kode_kantah']],
                array_merge($k, ['alamat' => null])
            );
        }
    }
}
