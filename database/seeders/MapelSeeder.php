<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Mapel;

class MapelSeeder extends Seeder
{
    public function run(): void
    {
    Mapel::create([
        'kode_mapel' => 'MAT01',
        'nama_mapel' => 'Matematika'
    ]);

    Mapel::create([
        'kode_mapel' => 'INF01',
        'nama_mapel' => 'Pemrograman'
    ]);
    }
}
