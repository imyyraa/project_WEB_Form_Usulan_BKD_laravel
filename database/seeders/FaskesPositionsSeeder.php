<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FaskesPositionsSeeder extends Seeder
{
    public function run()
    {
        // attach sample positions to existing seeded faskes
        $rows = [];

        // We will assign positions to the first faskes (id 1) and second (id 2)
        $rows[] = [
            'faskes_id' => 1,
            'nama_jabatan' => 'Tenaga Sanitasi Lingkungan',
            'desk_terampil' => 1, 'desk_ahli_pertama' => 0, 'desk_ahli_muda' => 0,
            'abk_terampil' => 1, 'abk_ahli_pertama' => 0, 'abk_ahli_muda' => 0,
            'calc_pppk' => 0, 'calc_pns' => 0, 'calc_total_asn' => 0,
            'existing_non_asn' => 0, 'existing_terampil' => 0, 'existing_ahli_pertama' => 0, 'existing_ahli_muda' => 0,
            'created_at' => now(), 'updated_at' => now(),
        ];

        $rows[] = [
            'faskes_id' => 1,
            'nama_jabatan' => 'Dokter',
            'desk_terampil' => 0, 'desk_ahli_pertama' => 1, 'desk_ahli_muda' => 0,
            'abk_terampil' => 0, 'abk_ahli_pertama' => 1, 'abk_ahli_muda' => 0,
            'calc_pppk' => 1, 'calc_pns' => 0, 'calc_total_asn' => 1,
            'existing_non_asn' => 0, 'existing_terampil' => 0, 'existing_ahli_pertama' => 0, 'existing_ahli_muda' => 0,
            'created_at' => now(), 'updated_at' => now(),
        ];

        $rows[] = [
            'faskes_id' => 1,
            'nama_jabatan' => 'Perekam Medis',
            'desk_terampil' => 1, 'desk_ahli_pertama' => 0, 'desk_ahli_muda' => 0,
            'abk_terampil' => 1, 'abk_ahli_pertama' => 0, 'abk_ahli_muda' => 0,
            'calc_pppk' => 0, 'calc_pns' => 0, 'calc_total_asn' => 0,
            'existing_non_asn' => 0, 'existing_terampil' => 0, 'existing_ahli_pertama' => 0, 'existing_ahli_muda' => 0,
            'created_at' => now(), 'updated_at' => now(),
        ];

        $rows[] = [
            'faskes_id' => 1,
            'nama_jabatan' => 'Teknisi Elektromedis',
            'desk_terampil' => 0, 'desk_ahli_pertama' => 0, 'desk_ahli_muda' => 0,
            'abk_terampil' => 0, 'abk_ahli_pertama' => 0, 'abk_ahli_muda' => 0,
            'calc_pppk' => 0, 'calc_pns' => 0, 'calc_total_asn' => 0,
            'existing_non_asn' => 0, 'existing_terampil' => 0, 'existing_ahli_pertama' => 0, 'existing_ahli_muda' => 0,
            'created_at' => now(), 'updated_at' => now(),
        ];

        $rows[] = [
            'faskes_id' => 2,
            'nama_jabatan' => 'Pranata Laboratorium Kesehatan',
            'desk_terampil' => 1, 'desk_ahli_pertama' => 2, 'desk_ahli_muda' => 0,
            'abk_terampil' => 1, 'abk_ahli_pertama' => 2, 'abk_ahli_muda' => 0,
            'calc_pppk' => 3, 'calc_pns' => 5, 'calc_total_asn' => 8,
            'existing_non_asn' => 13, 'existing_terampil' => 24, 'existing_ahli_pertama' => 28, 'existing_ahli_muda' => 56,
            'created_at' => now(), 'updated_at' => now(),
        ];

        $rows[] = [
            'faskes_id' => 2,
            'nama_jabatan' => 'Dokter Spesialis Patologi Klinik',
            'desk_terampil' => 0, 'desk_ahli_pertama' => 0, 'desk_ahli_muda' => 0,
            'abk_terampil' => 0, 'abk_ahli_pertama' => 0, 'abk_ahli_muda' => 0,
            'calc_pppk' => 0, 'calc_pns' => 1, 'calc_total_asn' => 1,
            'existing_non_asn' => 1, 'existing_terampil' => 1, 'existing_ahli_pertama' => 2, 'existing_ahli_muda' => 4,
            'created_at' => now(), 'updated_at' => now(),
        ];

        DB::table('faskes_positions')->insert($rows);
    }
}
