<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AddFaskesForPaginationSeeder extends Seeder
{
    public function run()
    {
        $rows = [
            [
                'provinsi' => 'SUMATERA BARAT',
                'kode_faskes' => 'X130201',
                'nama_faskes' => 'PUSKESMAS PAGARUYUNG',
                'tipe_faskes' => 'Puskesmas',
                'formasi' => json_encode(['terampil' => 0, 'ahli_pertama' => 0, 'ahli_muda' => 0]),
                'desk_kebutuhan' => json_encode(['terampil' => 2, 'ahli_pertama' => 1, 'ahli_muda' => 0]),
                'status_desk' => 'Terbuka',
                'status_usulan' => 'Terbuka'
            ],
            [
                'provinsi' => 'SUMATERA BARAT',
                'kode_faskes' => 'X130202',
                'nama_faskes' => 'PUSKESMAS SUNGAI TARAB',
                'tipe_faskes' => 'Puskesmas',
                'formasi' => json_encode(['terampil' => 0, 'ahli_pertama' => 0, 'ahli_muda' => 0]),
                'desk_kebutuhan' => json_encode(['terampil' => 1, 'ahli_pertama' => 3, 'ahli_muda' => 0]),
                'status_desk' => 'Terbuka',
                'status_usulan' => 'Terbuka'
            ],
        ];

        DB::table('faskes')->insert($rows);
    }
}
