<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jurusan;

class JurusanSeeder extends Seeder
{
    public function run()
    {
        Jurusan::create(['nama_jurusan' => 'Teknik Informatika', 'akreditasi' => 'B']);
        Jurusan::create(['nama_jurusan' => 'Sistem Informasi', 'akreditasi' => 'A']);
        Jurusan::create(['nama_jurusan' => 'Desain Komunikasi Visual', 'akreditasi' => 'B']);
    }
}
