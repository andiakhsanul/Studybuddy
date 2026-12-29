<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            'Akademik',
            'Praktikum',
            'Ujian & Kuis',
            'Organisasi',
            'Pengembangan Diri',
        ];

        foreach ($kategoris as $namaKategori) {
            Kategori::firstOrCreate([
                'Nama_Kategori' => $namaKategori,
            ]);
        }
    }
}
