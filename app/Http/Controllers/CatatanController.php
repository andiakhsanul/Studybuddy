<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCatatanRequest;
use App\Http\Requests\UpdateCatatanKategoriRequest;
use App\Http\Requests\UpdateCatatanRequest;
use App\Models\Catatan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CatatanController extends Controller
{
    public function store(StoreCatatanRequest $request)
    {
        $validatedData = $request->validated();

        Auth::user()->catatans()->create([
            'HARI' => $validatedData['hari'],
            'KEGIATAN' => $validatedData['kegiatan'],
            'kategori_id' => $validatedData['kategori'],
        ]);

        return redirect()->route('home')->with('success', 'Catatan harian berhasil disimpan.');
    }

    public function destroy($id)
    {
        $catatan = Catatan::findOrFail($id);
        $this->authorize('delete', $catatan);

        DB::transaction(function () use ($catatan) {
            $catatan->tugas()->delete();
            $catatan->delete();
        });

        return response()->json([
            'message' => 'Catatan berhasil dihapus beserta tugas yang terkait.',
        ]);
    }

    public function update(UpdateCatatanRequest $request, $id)
    {
        $catatan = Catatan::findOrFail($id);
        $this->authorize('update', $catatan);

        $validatedData = $request->validated();

        $catatan->update([
            'HARI' => $validatedData['hari'],
            'KEGIATAN' => $validatedData['kegiatan'],
            'kategori_id' => $validatedData['kategori'],
        ]);

        return redirect()->route('home')->with('success', 'Catatan harian berhasil diperbarui.');
    }

    public function updateKategori(UpdateCatatanKategoriRequest $request, $id)
    {
        $catatan = Catatan::findOrFail($id);
        $this->authorize('update', $catatan);

        $catatan->update([
            'kategori_id' => $request->validated()['kategori_id'],
        ]);

        return response()->json([
            'message' => 'Kategori catatan berhasil diperbarui.',
        ]);
    }
}
