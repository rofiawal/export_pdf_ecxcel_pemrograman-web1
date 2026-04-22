<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;

class MahasiswaSeeder extends Seeder
{
    public function run()
    {
        for ($i = 1; $i <= 15; $i++) {
            Mahasiswa::create([
                'nim' => '101' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'nama' => 'Mahasiswa Dummy ' . $i,
                'id_jurusan' => rand(1, 3)
            ]);
        }
    }
}
