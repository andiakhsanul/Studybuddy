<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        return $this->renderSearch($request, false);
    }

    public function filterCatatan(Request $request)
    {
        return $this->renderSearch($request, true);
    }

    private function renderSearch(Request $request, bool $forceSearch)
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kategoriFilter' => ['nullable', 'integer', 'exists:kategori,id'],
            'statusFilter' => ['nullable', 'in:0,1'],
            'prioritasFilter' => ['nullable', 'in:0,1'],
        ]);

        $user = Auth::user();
        $keyword = trim((string) ($validated['q'] ?? ''));
        $kategoriFilter = $validated['kategoriFilter'] ?? null;
        $statusFilter = $validated['statusFilter'] ?? null;
        $prioritasFilter = $validated['prioritasFilter'] ?? null;

        $hasQuery = $forceSearch
            || $keyword !== ''
            || $kategoriFilter !== null
            || $statusFilter !== null
            || $prioritasFilter !== null;

        $filteredData = collect();

        if ($hasQuery) {
            $query = $user->catatans()
                ->with(['kategori', 'tugas' => function ($q) use ($statusFilter, $prioritasFilter) {
                    if ($statusFilter !== null && $statusFilter !== '') {
                        $q->where('STATUS', (int) $statusFilter);
                    }
                    if ($prioritasFilter !== null && $prioritasFilter !== '') {
                        $q->where('Skala_Prioritas', (int) $prioritasFilter);
                    }
                    $q->orderBy('STATUS')->orderBy('TENGGAT_WAKTU');
                }]);

            if ($kategoriFilter !== null && $kategoriFilter !== '') {
                $query->where('kategori_id', (int) $kategoriFilter);
            }

            if ($keyword !== '') {
                $query->where(function ($sub) use ($keyword) {
                    $sub->where('KEGIATAN', 'like', '%' . $keyword . '%')
                        ->orWhereHas('tugas', function ($taskQ) use ($keyword) {
                            $taskQ->where('DESK_TUGAS', 'like', '%' . $keyword . '%')
                                ->orWhere('CATATAN', 'like', '%' . $keyword . '%');
                        });
                });
            }

            if (($statusFilter !== null && $statusFilter !== '') || ($prioritasFilter !== null && $prioritasFilter !== '')) {
                $query->whereHas('tugas', function ($taskQ) use ($statusFilter, $prioritasFilter) {
                    if ($statusFilter !== null && $statusFilter !== '') {
                        $taskQ->where('STATUS', (int) $statusFilter);
                    }
                    if ($prioritasFilter !== null && $prioritasFilter !== '') {
                        $taskQ->where('Skala_Prioritas', (int) $prioritasFilter);
                    }
                });
            }

            $filteredData = $query->orderByDesc('HARI')->orderByDesc('id')->get();
        }

        $kategoris = Kategori::orderBy('Nama_Kategori')->get();

        return view('pages.users.search', [
            'title' => 'Cari Catatan',
            'namaUser' => $user->NAMA,
            'usersId' => $user->id,
            'jadwalharian' => collect(),
            'tugas' => collect(),
            'kategoris' => $kategoris,
            'prioritasOptions' => collect([1, 0]),
            'statusOptions' => collect([0, 1]),
            'filteredData' => $filteredData,
            'keyword' => $keyword,
            'selectedKategori' => $kategoriFilter,
            'selectedStatus' => $statusFilter,
            'selectedPrioritas' => $prioritasFilter,
            'hasSearched' => $hasQuery,
            'currentRoute' => $hasQuery ? 'filterCatatan' : 'search',
        ]);
    }
}
