<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Buku;
use App\Models\Kategori;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoriTeknologi = Kategori::where('nama_kategori', 'Teknologi')->first();
        $kategoriPendidikan = Kategori::where('nama_kategori', 'Pendidikan')->first();

        $bukus = [
            [
                'kode_buku' => 'BK001',
                'judul' => 'Belajar Laravel Dasar',
                'gambar' => null,
                'status' => 'tersedia',
                'kategori_id' => $kategoriTeknologi->id
            ],
            [
                'kode_buku' => 'BK002',
                'judul' => 'Pemrograman PHP Modern',
                'gambar' => null,
                'status' => 'tersedia',
                'kategori_id' => $kategoriTeknologi->id
            ],
            [
                'kode_buku' => 'BK003',
                'judul' => 'Dasar Tailwind CSS',
                'gambar' => null,
                'status' => 'tersedia',
                'kategori_id' => $kategoriTeknologi->id
            ],
            [
                'kode_buku' => 'BK004',
                'judul' => 'Logika Pemrograman',
                'gambar' => null,
                'status' => 'tersedia',
                'kategori_id' => $kategoriPendidikan->id
            ],
            [
                'kode_buku' => 'BK005',
                'judul' => 'Panduan Database MySQL',
                'gambar' => null,
                'status' => 'tersedia',
                'kategori_id' => $kategoriTeknologi->id
            ],
        ];

        foreach ($bukus as $buku) {
            Buku::create($buku);
        }
    }
}
