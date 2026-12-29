<?php

namespace Database\Seeders;

use App\Models\Catatan;
use App\Models\Tugas;
use App\Models\Users;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class TugasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = Users::pluck('id', 'EMAIL');
        $jadwals = Catatan::all()->keyBy(fn ($item) => $item->users_id . '|' . $item->KEGIATAN);

        $tugasList = [
            [
                'email' => 'ghandi@gmail.com',
                'kegiatan' => 'Kuliah Pemrograman Web',
                'DESK_TUGAS' => 'Implementasi CRUD Laravel',
                'TENGGAT_WAKTU' => Carbon::now()->addHours(12),
                'STATUS' => 0,
                'CATATAN' => 'Selesaikan fitur catatan dan tugas',
                'Skala_Prioritas' => 1,
            ],
            [
                'email' => 'ghandi@gmail.com',
                'kegiatan' => 'Kuliah Pemrograman Web',
                'DESK_TUGAS' => 'Mengerjakan Laporan Praktikum',
                'TENGGAT_WAKTU' => Carbon::now()->addDay(),
                'STATUS' => 1,
                'CATATAN' => 'Format PDF maksimal 10 halaman',
                'Skala_Prioritas' => 0,
            ],
            [
                'email' => 'ghandi@gmail.com',
                'kegiatan' => 'Praktikum Basis Data',
                'DESK_TUGAS' => 'Desain ERD dan Normalisasi 3NF',
                'TENGGAT_WAKTU' => Carbon::now()->addDays(2),
                'STATUS' => 0,
                'CATATAN' => 'Cek relasi tabel jadwalharian dan tugas',
                'Skala_Prioritas' => 1,
            ],
            [
                'email' => 'ghandi@gmail.com',
                'kegiatan' => 'Persiapan UTS Semester',
                'DESK_TUGAS' => 'Review Materi UTS',
                'TENGGAT_WAKTU' => Carbon::now()->addDays(3),
                'STATUS' => 0,
                'CATATAN' => 'Fokus bab routing, MVC, dan query SQL',
                'Skala_Prioritas' => 1,
            ],
            [
                'email' => 'andi@gmail.com',
                'kegiatan' => 'Diskusi Proyek Laravel',
                'DESK_TUGAS' => 'Membuat Halaman Dashboard Admin',
                'TENGGAT_WAKTU' => Carbon::now()->addHours(18),
                'STATUS' => 1,
                'CATATAN' => 'Integrasi grafik Chart.js selesai',
                'Skala_Prioritas' => 1,
            ],
            [
                'email' => 'andi@gmail.com',
                'kegiatan' => 'Diskusi Proyek Laravel',
                'DESK_TUGAS' => 'Mengerjakan Laporan Praktikum',
                'TENGGAT_WAKTU' => Carbon::now()->addDays(2),
                'STATUS' => 0,
                'CATATAN' => 'Tambahkan screenshot hasil uji coba',
                'Skala_Prioritas' => 0,
            ],
            [
                'email' => 'andi@gmail.com',
                'kegiatan' => 'Rapat Himpunan Jurusan',
                'DESK_TUGAS' => 'Menyusun Notulensi Rapat',
                'TENGGAT_WAKTU' => Carbon::now()->addDays(1)->addHours(4),
                'STATUS' => 0,
                'CATATAN' => 'Kirim ringkasan ke grup panitia',
                'Skala_Prioritas' => 0,
            ],
            [
                'email' => 'siti@gmail.com',
                'kegiatan' => 'Lab Jaringan Komputer',
                'DESK_TUGAS' => 'Mengerjakan Laporan Praktikum',
                'TENGGAT_WAKTU' => Carbon::now()->addDay(),
                'STATUS' => 0,
                'CATATAN' => 'Lampirkan file Packet Tracer',
                'Skala_Prioritas' => 1,
            ],
            [
                'email' => 'siti@gmail.com',
                'kegiatan' => 'Lab Jaringan Komputer',
                'DESK_TUGAS' => 'Konfigurasi Routing Statis',
                'TENGGAT_WAKTU' => Carbon::now()->addDays(2),
                'STATUS' => 1,
                'CATATAN' => 'Uji ping antar subnet berhasil',
                'Skala_Prioritas' => 1,
            ],
            [
                'email' => 'budi@gmail.com',
                'kegiatan' => 'Belajar Kelompok Alpro',
                'DESK_TUGAS' => 'Review Materi UTS',
                'TENGGAT_WAKTU' => Carbon::now()->addDays(3),
                'STATUS' => 0,
                'CATATAN' => 'Latihan soal array dan rekursi',
                'Skala_Prioritas' => 1,
            ],
            [
                'email' => 'budi@gmail.com',
                'kegiatan' => 'Belajar Kelompok Alpro',
                'DESK_TUGAS' => 'Latihan Soal Struktur Data',
                'TENGGAT_WAKTU' => Carbon::now()->addDays(4),
                'STATUS' => 0,
                'CATATAN' => 'Linked list dan binary tree',
                'Skala_Prioritas' => 0,
            ],
            [
                'email' => 'rina@gmail.com',
                'kegiatan' => 'Seminar UI UX Design',
                'DESK_TUGAS' => 'Membuat Wireframe Aplikasi',
                'TENGGAT_WAKTU' => Carbon::now()->addDays(5),
                'STATUS' => 1,
                'CATATAN' => 'Desain prototipe di Figma',
                'Skala_Prioritas' => 0,
            ],
        ];

        foreach ($tugasList as $item) {
            $userId = $users[$item['email']] ?? null;
            if (!$userId) {
                continue;
            }

            $jadwal = $jadwals[$userId . '|' . $item['kegiatan']] ?? null;
            if (!$jadwal) {
                continue;
            }

            Tugas::firstOrCreate(
                [
                    'jadwalharian_id' => $jadwal->id,
                    'users_id' => $userId,
                    'DESK_TUGAS' => $item['DESK_TUGAS'],
                ],
                [
                    'TENGGAT_WAKTU' => $item['TENGGAT_WAKTU'],
                    'STATUS' => $item['STATUS'],
                    'CATATAN' => $item['CATATAN'],
                    'Skala_Prioritas' => $item['Skala_Prioritas'],
                ]
            );
        }
    }
}
