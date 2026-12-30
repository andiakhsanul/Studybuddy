<?php

namespace App\Http\Controllers;

use App\Models\Catatan;
use App\Models\Kategori;
use App\Models\Tugas;
use App\Models\Users;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminAnalitiksController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $tugasCount = Tugas::count();
        $catatanCount = Catatan::count();
        $userCount = Users::where('Role', 0)->count();
        $kategoriCount = Kategori::count();
        $newestUsers = Users::latest()->limit(5)->get();

        $kategoriUsage = DB::table('jadwalharian')
            ->join('kategori', 'jadwalharian.kategori_id', '=', 'kategori.id')
            ->select('jadwalharian.kategori_id', 'kategori.Nama_Kategori as nama_kategori', DB::raw('count(*) as total'))
            ->groupBy('jadwalharian.kategori_id', 'kategori.Nama_Kategori')
            ->get();

        return view('pages.admin.analyticsadmin', [
            'title' => 'Analytics',
            'namaUser' => $user->NAMA,
            'tugasCount' => $tugasCount,
            'catatanCount' => $catatanCount,
            'userCount' => $userCount,
            'kategoriCount' => $kategoriCount,
            'allUsers' => $newestUsers,
            'kategoriUsage' => $kategoriUsage,
        ]);
    }
}
