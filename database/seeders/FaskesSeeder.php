<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FaskesSeeder extends Seeder
{
    public function run()
    {
        $rows = [
            [
                'provinsi' => 'SUMATERA BARAT',
                'kode_faskes' => 'D13000',
                'nama_faskes' => 'DINAS KESEHATAN PROVINSI SUMATERA BARAT',
                'tipe_faskes' => 'Dinas Kesehatan',
                'formasi' => json_encode(['terampil' => 0, 'ahli_pertama' => 0, 'ahli_muda' => 0]),
                'desk_kebutuhan' => json_encode(['terampil' => 1, 'ahli_pertama' => 38, 'ahli_muda' => 0]),
                'status_desk' => 'Tertutup',
                'status_usulan' => 'Terbuka'
            ],
            [
                'provinsi' => 'SUMATERA BARAT',
                'kode_faskes' => 'B130202',
                'nama_faskes' => 'BALAI KESEHATAN INDERA DAN MATA',
                'tipe_faskes' => 'Balai Pengobatan / Kesehatan Masyarakat',
                'formasi' => json_encode(['terampil' => 0, 'ahli_pertama' => 0, 'ahli_muda' => 0]),
                'desk_kebutuhan' => json_encode(['terampil' => 4, 'ahli_pertama' => 2, 'ahli_muda' => 4]),
                'status_desk' => 'Tertutup',
                'status_usulan' => 'Terbuka'
            ],
        ];

        DB::table('faskes')->insert($rows);
    }
}
