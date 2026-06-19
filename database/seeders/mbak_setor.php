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
            ['nama_mbak' => 'Denok', 'shift' => '1'],
            ['nama_mbak' => 'Indah', 'shift' => '1'],
            ['nama_mbak' => 'Diana', 'shift' => '1'],
            ['nama_mbak' => 'Nuna', 'shift' => '1'],
            ['nama_mbak' => 'Tin', 'shift' => '1'],
            ['nama_mbak' => 'Ambar', 'shift' => '1'],
            ['nama_mbak' => 'Via', 'shift' => '1'],
            ['nama_mbak' => 'Lastri', 'shift' => '1'],
            ['nama_mbak' => 'Zaini', 'shift' => '1'],
            ['nama_mbak' => 'Ika', 'shift' => '1'],
            ['nama_mbak' => 'Rini', 'shift' => '1'],
            ['nama_mbak' => 'Nur', 'shift' => '1'],
            ['nama_mbak' => 'FItri', 'shift' => '1'],
            ['nama_mbak' => 'Yanti', 'shift' => '1'],
            ['nama_mbak' => 'Fida', 'shift' => '1'],
            ['nama_mbak' => 'Lilis', 'shift' => '1'],
            ['nama_mbak' => 'Hariawati', 'shift' => '1'],
            ['nama_mbak' => 'Nifa', 'shift' => '1'],
            ['nama_mbak' => 'Sari', 'shift' => '1'],
            ['nama_mbak' => 'Alia', 'shift' => '1'],
            ['nama_mbak' => 'Dewi', 'shift' => '1'],
            ['nama_mbak' => 'Yuli', 'shift' => '1'],
            ['nama_mbak' => 'Devi', 'shift' => '1'],
            ['nama_mbak' => 'Sulasih', 'shift' => '1'],

            // SHIFT 2 (14 orang)
            ['nama_mbak' => 'Nur H', 'shift' => '2'],
            ['nama_mbak' => 'Fani', 'shift' => '2'],
            ['nama_mbak' => 'Fira', 'shift' => '2'],
            ['nama_mbak' => 'Fadhila', 'shift' => '2'],
            ['nama_mbak' => 'Tika', 'shift' => '2'],
            ['nama_mbak' => 'Wida', 'shift' => '2'],
            ['nama_mbak' => 'Eka', 'shift' => '2'],
            ['nama_mbak' => 'Evi Yana', 'shift' => '2'],
            ['nama_mbak' => 'Sri Wahyuni', 'shift' => '2'],
            ['nama_mbak' => 'Amalia', 'shift' => '2'],
            ['nama_mbak' => 'Fanny Fardiana', 'shift' => '2'],
            ['nama_mbak' => 'Nagita', 'shift' => '2'],
            ['nama_mbak' => 'Wahyu Putri', 'shift' => '2'],
            ['nama_mbak' => 'Fatchiyah', 'shift' => '2'],
        ];

        DB::table('mbak_setor')->insert($mbak);
    }
}
