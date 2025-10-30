<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,     // User harus pertama karena bisa jadi dibutuhkan seeder lain
            KategoriSeeder::class, // Kategori kedua karena Buku membutuhkan kategori
            AnggotaSeeder::class,
            BukuSeeder::class,
        ]);
    }
}
