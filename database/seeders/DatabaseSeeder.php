<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Setup Admin Default
        User::create([
            'name' => 'Admin Akademika',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);
        
        $this->call([
            JurusanSeeder::class,
            MahasiswaSeeder::class,
            MatakuliahSeeder::class,
        ]);
    }
}
