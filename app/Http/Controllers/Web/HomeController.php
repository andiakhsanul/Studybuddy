<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $kategoriFilter = $request->query('kategoriFilter');

        $allSchedules = $user->catatans()
            ->with(['kategori', 'tugas' => fn ($q) => $q->orderBy('STATUS')->orderBy('TENGGAT_WAKTU')])
            ->orderByDesc('HARI')
            ->orderByDesc('id')
            ->get();

        $jadwalharian = $kategoriFilter
            ? $allSchedules->where('kategori_id', (int) $kategoriFilter)->values()
            : $allSchedules;

        $allTugas = $allSchedules->pluck('tugas')->flatten();
        $todayString = Carbon::today()->toDateString();

        $todaySchedules = $allSchedules->filter(function ($item) use ($todayString) {
            return Carbon::parse($item->HARI)->toDateString() === $todayString;
        })->values();

        $incompleteTugas = $allTugas->filter(fn ($t) => (int) $t->STATUS === 0);
        $upcomingTugas = $incompleteTugas
            ->sortBy('TENGGAT_WAKTU')
            ->take(5)
            ->values();

        $dueSoonCount = $incompleteTugas->filter(function ($t) {
            $deadline = Carbon::parse($t->TENGGAT_WAKTU);
            return $deadline->isPast() || $deadline->lte(Carbon::now()->addHours(48));
        })->count();

        $stats = [
            'totalJadwal' => $allSchedules->count(),
            'tugasAktif' => $incompleteTugas->count(),
            'tugasMendekati' => $dueSoonCount,
            'tugasSelesai' => $allTugas->filter(fn ($t) => (int) $t->STATUS === 1)->count(),
        ];

        $kategoris = Kategori::orderBy('Nama_Kategori')->get();

        return view('pages.users.home', [
            'title' => 'Beranda',
            'namaUser' => $user->NAMA,
            'usersId' => $user->id,
            'jadwalharian' => $jadwalharian,
            'todaySchedules' => $todaySchedules,
            'upcomingTugas' => $upcomingTugas,
            'stats' => $stats,
            'tugas' => $jadwalharian->pluck('tugas')->flatten(),
            'kategoris' => $kategoris,
            'selectedKategori' => $kategoriFilter,
            'prioritasOptions' => collect([1, 0]),
            'statusOptions' => collect([0, 1]),
            'filteredData' => $kategoriFilter ? $jadwalharian : collect(),
        ]);
    }
}
