<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            [
                'nama_kategori' => 'Fiksi',
                'deskripsi' => 'Buku-buku fiksi dan novel'
            ],
            [
                'nama_kategori' => 'Non-Fiksi',
                'deskripsi' => 'Buku-buku non-fiksi dan pengetahuan umum'
            ],
            [
                'nama_kategori' => 'Pendidikan',
                'deskripsi' => 'Buku-buku pelajaran dan pendidikan'
            ],
            [
                'nama_kategori' => 'Teknologi',
                'deskripsi' => 'Buku-buku teknologi dan komputer'
            ],
            [
                'nama_kategori' => 'Bisnis',
                'deskripsi' => 'Buku-buku bisnis dan ekonomi'
            ],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::create($kategori);
        }
    }
}