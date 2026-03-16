<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        Jadwal::create([
            'kelas_id' => 1,
            'mapel_id' => 1,
            'guru_id' => 1,
            'hari' => 'senin',
            'jam_pelajaran' => '08:00-10:00'
        ]);
    }
}
