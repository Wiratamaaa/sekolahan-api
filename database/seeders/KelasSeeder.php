<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kelas;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
    Kelas::create([
        'kode_kelas' => 'X-TPA-1',
        'nama_kelas' => 'Teori Perancangan API'
    ]);

    Kelas::create([
        'kode_kelas' => 'X-TPA-2',
        'nama_kelas' => 'Praktik Perancangan API'
    ]);
    }
}
