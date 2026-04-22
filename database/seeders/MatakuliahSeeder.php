<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Matakuliah;

class MatakuliahSeeder extends Seeder
{
    public function run()
    {
        $mk = ['Pemrograman Web', 'Basis Data', 'Sistem Operasi', 'Kalkulus', 'Kecerdasan Buatan', 'Metode Numerik', 'Jaringan Komputer'];
        foreach ($mk as $nama) {
            Matakuliah::create([
                'nama_matakuliah' => $nama,
                'sks' => rand(2, 4),
                'id_jurusan' => rand(1, 3)
            ]);
        }
    }
}
