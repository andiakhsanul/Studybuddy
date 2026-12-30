<?php

namespace Database\Seeders;

use App\Models\Catatan;
use App\Models\Kategori;
use App\Models\Users;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class JadwalHarianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = Users::pluck('id', 'EMAIL');
        $kategoris = Kategori::pluck('id', 'Nama_Kategori');

        $jadwals = [
            [
                'email' => 'ghandi@gmail.com',
                'kategori' => 'Akademik',
                'HARI' => Carbon::today()->toDateString(),
                'KEGIATAN' => 'Kuliah Pemrograman Web',
            ],
            [
                'email' => 'ghandi@gmail.com',
                'kategori' => 'Praktikum',
                'HARI' => Carbon::today()->addDay()->toDateString(),
                'KEGIATAN' => 'Praktikum Basis Data',
            ],
            [
                'email' => 'ghandi@gmail.com',
                'kategori' => 'Ujian & Kuis',
                'HARI' => Carbon::today()->addDays(2)->toDateString(),
                'KEGIATAN' => 'Persiapan UTS Semester',
            ],
            [
                'email' => 'andi@gmail.com',
                'kategori' => 'Akademik',
                'HARI' => Carbon::today()->toDateString(),
                'KEGIATAN' => 'Diskusi Proyek Laravel',
            ],
            [
                'email' => 'andi@gmail.com',
                'kategori' => 'Organisasi',
                'HARI' => Carbon::today()->addDay()->toDateString(),
                'KEGIATAN' => 'Rapat Himpunan Jurusan',
            ],
            [
                'email' => 'siti@gmail.com',
                'kategori' => 'Praktikum',
                'HARI' => Carbon::today()->toDateString(),
                'KEGIATAN' => 'Lab Jaringan Komputer',
            ],
            [
                'email' => 'budi@gmail.com',
                'kategori' => 'Ujian & Kuis',
                'HARI' => Carbon::today()->addDays(3)->toDateString(),
                'KEGIATAN' => 'Belajar Kelompok Alpro',
            ],
            [
                'email' => 'rina@gmail.com',
                'kategori' => 'Pengembangan Diri',
                'HARI' => Carbon::today()->addDays(2)->toDateString(),
                'KEGIATAN' => 'Seminar UI UX Design',
            ],
        ];

        foreach ($jadwals as $item) {
            $userId = $users[$item['email']] ?? null;
            $kategoriId = $kategoris[$item['kategori']] ?? null;

            if (!$userId || !$kategoriId) {
                continue;
            }

            Catatan::firstOrCreate(
                [
                    'users_id' => $userId,
                    'KEGIATAN' => $item['KEGIATAN'],
                ],
                [
                    'kategori_id' => $kategoriId,
                    'HARI' => $item['HARI'],
                ]
            );
        }
    }
}
