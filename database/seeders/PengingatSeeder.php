<?php

namespace Database\Seeders;

use App\Models\Pengingat;
use App\Models\Users;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PengingatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = Users::pluck('id', 'EMAIL');

        $pengingatList = [
            [
                'email' => 'ghandi@gmail.com',
                'TANGGAL_PENGINGAT' => Carbon::now()->addHours(2),
                'JUDUL_PENGINGAT' => 'Deadline Tugas Web',
                'KETERANGAN' => 'Upload proyek Laravel ke GitHub sebelum 23:59',
            ],
            [
                'email' => 'ghandi@gmail.com',
                'TANGGAL_PENGINGAT' => Carbon::now()->addDay(),
                'JUDUL_PENGINGAT' => 'Praktikum Basis Data',
                'KETERANGAN' => 'Bawa laptop dan file CDM/PDM ke laboratorium',
            ],
            [
                'email' => 'andi@gmail.com',
                'TANGGAL_PENGINGAT' => Carbon::now()->addHours(5),
                'JUDUL_PENGINGAT' => 'Rapat Himpunan',
                'KETERANGAN' => 'Siapkan presentasi progres divisi acara',
            ],
            [
                'email' => 'siti@gmail.com',
                'TANGGAL_PENGINGAT' => Carbon::now()->addDay(),
                'JUDUL_PENGINGAT' => 'Laporan Jaringan',
                'KETERANGAN' => 'Finalisasi topologi Cisco Packet Tracer',
            ],
            [
                'email' => 'budi@gmail.com',
                'TANGGAL_PENGINGAT' => Carbon::now()->addDays(2),
                'JUDUL_PENGINGAT' => 'Kuis Algoritma',
                'KETERANGAN' => 'Pelajari materi rekursi dan struktur data',
            ],
        ];

        foreach ($pengingatList as $item) {
            $userId = $users[$item['email']] ?? null;
            if (!$userId) {
                continue;
            }

            Pengingat::firstOrCreate(
                [
                    'users_id' => $userId,
                    'JUDUL_PENGINGAT' => $item['JUDUL_PENGINGAT'],
                ],
                [
                    'TANGGAL_PENGINGAT' => $item['TANGGAL_PENGINGAT'],
                    'KETERANGAN' => $item['KETERANGAN'],
                ]
            );
        }
    }
}
