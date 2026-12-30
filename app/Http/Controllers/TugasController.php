<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTugasRequest;
use App\Http\Requests\UpdateTugasRequest;
use App\Models\Catatan;
use App\Models\Tugas;
use Illuminate\Support\Facades\Auth;

class TugasController extends Controller
{
    public function store(StoreTugasRequest $request)
    {
        $validatedData = $request->validated();

        $catatan = Catatan::findOrFail($validatedData['jadwalharian_id']);
        $this->authorize('update', $catatan);

        $tugas = $catatan->tugas()->create([
            'users_id' => Auth::id(),
            'DESK_TUGAS' => $validatedData['DESK_TUGAS'],
            'TENGGAT_WAKTU' => $validatedData['TENGGAT_WAKTU'],
            'STATUS' => $validatedData['STATUS'],
            'Skala_Prioritas' => $validatedData['Skala_Prioritas'],
            'CATATAN' => $validatedData['CATATAN'] ?? null,
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => 'Tugas berhasil ditambahkan.',
                'data' => $tugas,
            ], 201);
        }

        return redirect()->route('home')->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function delete($id)
    {
        $tugas = Tugas::findOrFail($id);
        $this->authorize('delete', $tugas);

        $tugas->delete();

        return response()->json([
            'message' => 'Tugas berhasil dihapus.',
        ]);
    }

    public function update(UpdateTugasRequest $request, $id)
    {
        $tugas = Tugas::findOrFail($id);
        $this->authorize('update', $tugas);

        $validatedData = $request->validated();

        $updatePayload = [
            'DESK_TUGAS' => $validatedData['DESK_TUGAS'],
            'TENGGAT_WAKTU' => $validatedData['TENGGAT_WAKTU'],
            'STATUS' => $validatedData['STATUS'],
        ];

        if (array_key_exists('Skala_Prioritas', $validatedData)) {
            $updatePayload['Skala_Prioritas'] = $validatedData['Skala_Prioritas'];
        }

        if (array_key_exists('CATATAN', $validatedData)) {
            $updatePayload['CATATAN'] = $validatedData['CATATAN'];
        }

        $tugas->update($updatePayload);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => 'Tugas berhasil diperbarui.',
                'data' => $tugas->fresh(),
            ]);
        }

        return redirect()->back()->with('success', 'Tugas berhasil diperbarui.');
    }
}
