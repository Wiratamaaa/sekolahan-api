<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Guru;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        Guru::create([
            'user_id' => 1,
            'nip' => '198712312',
            'nama' => 'Budi Santoso',
            'gender' => 'laki-laki',
            'email' => 'budi@gmail.com'
        ]);
    }
}