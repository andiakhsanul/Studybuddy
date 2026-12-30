<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKategoriRequest;
use App\Http\Requests\UpdateKategoriRequest;
use App\Models\Kategori;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminKategoriController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $kategori = Kategori::orderBy('id')->get();
        $kategoriCount = $kategori->count();

        $kategoriUsage = DB::table('jadwalharian')
            ->join('kategori', 'jadwalharian.kategori_id', '=', 'kategori.id')
            ->select('jadwalharian.kategori_id', 'kategori.Nama_Kategori as nama_kategori', DB::raw('count(*) as total'))
            ->groupBy('jadwalharian.kategori_id', 'kategori.Nama_Kategori')
            ->get();

        return view('pages.admin.kategoriadmin', [
            'title' => 'Kategori',
            'namaUser' => $user->NAMA,
            'kategori' => $kategori,
            'kategoriCount' => $kategoriCount,
            'kategoriUsage' => $kategoriUsage,
        ]);
    }

    public function storeKategori(StoreKategoriRequest $request)
    {
        $validatedData = $request->validated();

        try {
            $kategori = Kategori::create([
                'Nama_Kategori' => $validatedData['namaKategori'],
            ]);

            return response()->json([
                'success' => 'Kategori berhasil ditambahkan.',
                'data' => $kategori,
            ], 201);
        } catch (\Throwable $e) {
            Log::error('Failed to store kategori', ['exception' => $e]);

            return response()->json([
                'error' => 'Terjadi kesalahan saat menambahkan kategori.',
            ], 500);
        }
    }

    public function editKategori(UpdateKategoriRequest $request, $id)
    {
        $kategori = Kategori::find($id);

        if (!$kategori) {
            return response()->json(['error' => 'Kategori tidak ditemukan.'], 404);
        }

        try {
            $kategori->update([
                'Nama_Kategori' => $request->validated()['edit_namaKategori'],
            ]);

            return response()->json([
                'Nama_Kategori' => $kategori->Nama_Kategori,
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed to edit kategori', ['kategori_id' => $id, 'exception' => $e]);

            return response()->json([
                'error' => 'Terjadi kesalahan saat memperbarui kategori.',
            ], 500);
        }
    }

    public function deleteKategori($id)
    {
        $kategori = Kategori::find($id);

        if (!$kategori) {
            return response()->json(['error' => 'Kategori tidak ditemukan.'], 404);
        }

        if ($kategori->catatans()->exists()) {
            return response()->json([
                'error' => 'Kategori tidak dapat dihapus karena masih digunakan oleh catatan harian.',
            ], 422);
        }

        try {
            $kategori->delete();

            return response()->json(['success' => 'Kategori berhasil dihapus.']);
        } catch (\Throwable $e) {
            Log::error('Failed to delete kategori', ['kategori_id' => $id, 'exception' => $e]);

            return response()->json([
                'error' => 'Terjadi kesalahan saat menghapus kategori.',
            ], 500);
        }
    }
}
