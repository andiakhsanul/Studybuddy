<?php

namespace Database\Seeders;

use App\Models\Users;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (app()->isProduction() && !env('ALLOW_DEMO_SEED', false)) {
            return;
        }

        $defaultPassword = Hash::make(env('DEMO_DEFAULT_PASSWORD') ?: 'password123');

        $users = [
            [
                'NAMA' => 'Admin StudyBuddy',
                'NIS' => '0000000001',
                'ALAMAT' => 'Jl. Pendidikan No. 1, Surabaya',
                'EMAIL' => 'admin@gmail.com',
                'PASSWORD' => $defaultPassword,
                'Role' => 1,
            ],
            [
                'NAMA' => 'Muhamad Ghandi',
                'NIS' => '434221014',
                'ALAMAT' => 'Jl. Dharmawangsa No. 10, Surabaya',
                'EMAIL' => 'ghandi@gmail.com',
                'PASSWORD' => $defaultPassword,
                'Role' => 0,
            ],
            [
                'NAMA' => 'Andi Akhsanul',
                'NIS' => '434221022',
                'ALAMAT' => 'Jl. Airlangga No. 22, Surabaya',
                'EMAIL' => 'andi@gmail.com',
                'PASSWORD' => $defaultPassword,
                'Role' => 0,
            ],
            [
                'NAMA' => 'Siti Rahmawati',
                'NIS' => '434221031',
                'ALAMAT' => 'Jl. Gubeng Kertajaya No. 5, Surabaya',
                'EMAIL' => 'siti@gmail.com',
                'PASSWORD' => $defaultPassword,
                'Role' => 0,
            ],
            [
                'NAMA' => 'Budi Santoso',
                'NIS' => '434221045',
                'ALAMAT' => 'Jl. Mulyosari No. 18, Surabaya',
                'EMAIL' => 'budi@gmail.com',
                'PASSWORD' => $defaultPassword,
                'Role' => 0,
            ],
            [
                'NAMA' => 'Rina Kartika',
                'NIS' => '434221058',
                'ALAMAT' => 'Jl. Kertajaya Indah No. 9, Surabaya',
                'EMAIL' => 'rina@gmail.com',
                'PASSWORD' => $defaultPassword,
                'Role' => 0,
            ],
        ];

        foreach ($users as $userData) {
            $role = $userData['Role'];
            unset($userData['Role']);

            $user = Users::updateOrCreate(
                ['EMAIL' => $userData['EMAIL']],
                $userData
            );
            $user->Role = $role;
            $user->save();
        }
    }
}
