<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Siswa;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        Siswa::create([
            'nis' => '1001',
            'nama' => 'Andi',
            'gender' => 'laki-laki',
            'email' => 'andi@gmail.com',
            'kelas_id' => 1
        ]);
    }
}
