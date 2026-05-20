<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class mbak_setor extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
    {
        $mbak = [

            // SHIFT 1 (24 orang)
            ['nama_mbak' => 'Siti Aminah', 'shift' => '1'],
            ['nama_mbak' => 'Sri Wahyuni', 'shift' => '1'],
            ['nama_mbak' => 'Dewi Lestari', 'shift' => '1'],
            ['nama_mbak' => 'Nur Aini', 'shift' => '1'],
            ['nama_mbak' => 'Rina Sari', 'shift' => '1'],
            ['nama_mbak' => 'Wati Handayani', 'shift' => '1'],
            ['nama_mbak' => 'Sulastri', 'shift' => '1'],
            ['nama_mbak' => 'Kartini', 'shift' => '1'],
            ['nama_mbak' => 'Linda Putri', 'shift' => '1'],
            ['nama_mbak' => 'Maya Sari', 'shift' => '1'],
            ['nama_mbak' => 'Desi Anggraini', 'shift' => '1'],
            ['nama_mbak' => 'Fitri Handayani', 'shift' => '1'],
            ['nama_mbak' => 'Ani Susanti', 'shift' => '1'],
            ['nama_mbak' => 'Lilis Suryani', 'shift' => '1'],
            ['nama_mbak' => 'Yuni Astuti', 'shift' => '1'],
            ['nama_mbak' => 'Sinta Dewi', 'shift' => '1'],
            ['nama_mbak' => 'Eva Lestari', 'shift' => '1'],
            ['nama_mbak' => 'Rini Handayani', 'shift' => '1'],
            ['nama_mbak' => 'Nur Hasanah', 'shift' => '1'],
            ['nama_mbak' => 'Diah Puspita', 'shift' => '1'],
            ['nama_mbak' => 'Sari Wulandari', 'shift' => '1'],
            ['nama_mbak' => 'Tina Marlina', 'shift' => '1'],
            ['nama_mbak' => 'Eka Saputri', 'shift' => '1'],
            ['nama_mbak' => 'Putri Ayu', 'shift' => '1'],

            // SHIFT 2 (14 orang)
            ['nama_mbak' => 'Nina Kartika', 'shift' => '2'],
            ['nama_mbak' => 'Yuliana', 'shift' => '2'],
            ['nama_mbak' => 'Murniati', 'shift' => '2'],
            ['nama_mbak' => 'Sulasmi', 'shift' => '2'],
            ['nama_mbak' => 'Rohani', 'shift' => '2'],
            ['nama_mbak' => 'Winda Lestari', 'shift' => '2'],
            ['nama_mbak' => 'Evi Susanti', 'shift' => '2'],
            ['nama_mbak' => 'Dewi Sartika', 'shift' => '2'],
            ['nama_mbak' => 'Fitri Yani', 'shift' => '2'],
            ['nama_mbak' => 'Sri Rahayu', 'shift' => '2'],
            ['nama_mbak' => 'Lina Marlina', 'shift' => '2'],
            ['nama_mbak' => 'Siti Rohmah', 'shift' => '2'],
            ['nama_mbak' => 'Ratna Dewi', 'shift' => '2'],
            ['nama_mbak' => 'Indah Permata', 'shift' => '2'],
        ];

        DB::table('mbak_setor')->insert($mbak);
    }
}
