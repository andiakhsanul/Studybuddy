<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $pengingat = $user->pengingats()
            ->orderBy('TANGGAL_PENGINGAT')
            ->get();

        $upcomingTugas = $user->tugas()
            ->with('jadwalHarian')
            ->where('STATUS', 0)
            ->orderBy('TENGGAT_WAKTU')
            ->limit(10)
            ->get();

        return view('pages.users.notifikasi', [
            'title' => 'Pengingat',
            'pengingat' => $pengingat,
            'upcomingTugas' => $upcomingTugas,
            'namaUser' => $user->NAMA,
        ]);
    }
}
