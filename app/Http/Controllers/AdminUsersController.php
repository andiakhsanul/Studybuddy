<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminStoreUserRequest;
use App\Http\Requests\AdminUpdateUserRequest;
use App\Models\Users;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AdminUsersController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $userCount = Users::where('Role', 0)->count();
        $users = Users::orderBy('id')->get();

        return view('pages.admin.usersadmin', [
            'title' => 'User',
            'namaUser' => $user->NAMA,
            'userCount' => $userCount,
            'users' => $users,
        ]);
    }

    public function storeUser(AdminStoreUserRequest $request)
    {
        $validatedData = $request->validated();

        try {
            $newUser = new Users([
                'NAMA' => $validatedData['namaUser'],
                'NIS' => $validatedData['nis'],
                'ALAMAT' => $validatedData['alamat'],
                'EMAIL' => $validatedData['email'],
                'PASSWORD' => Hash::make($validatedData['password']),
            ]);
            $newUser->Role = (int) ($validatedData['role'] ?? 0);
            $newUser->save();

            return response()->json([
                'success' => 'User berhasil ditambahkan.',
                'data' => $newUser,
            ], 201);
        } catch (\Throwable $e) {
            Log::error('Failed to store user', ['exception' => $e]);

            return response()->json([
                'error' => 'Terjadi kesalahan saat menambahkan user.',
            ], 500);
        }
    }

    public function editUser(AdminUpdateUserRequest $request, $id)
    {
        $targetUser = Users::find($id);

        if (!$targetUser) {
            return response()->json(['error' => 'User tidak ditemukan.'], 404);
        }

        $validatedData = $request->validated();

        if ((int) Auth::id() === (int) $targetUser->id && (int) $validatedData['edit_role'] !== 1) {
            return response()->json([
                'error' => 'Anda tidak dapat menurunkan role akun admin Anda sendiri.',
            ], 422);
        }

        try {
            $targetUser->NAMA = $validatedData['edit_namaUser'];
            $targetUser->NIS = $validatedData['edit_nis'];
            $targetUser->ALAMAT = $validatedData['edit_alamat'];
            $targetUser->EMAIL = $validatedData['edit_email'];
            $targetUser->Role = (int) $validatedData['edit_role'];

            if (!empty($validatedData['edit_password'])) {
                $targetUser->PASSWORD = Hash::make($validatedData['edit_password']);
            }

            $targetUser->save();

            return response()->json([
                'NAMA' => $targetUser->NAMA,
                'NIS' => $targetUser->NIS,
                'ALAMAT' => $targetUser->ALAMAT,
                'EMAIL' => $targetUser->EMAIL,
                'Role' => $targetUser->Role,
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed to edit user', ['user_id' => $id, 'exception' => $e]);

            return response()->json([
                'error' => 'Terjadi kesalahan saat memperbarui user.',
            ], 500);
        }
    }

    public function deleteUser($id)
    {
        $targetUser = Users::find($id);

        if (!$targetUser) {
            return response()->json(['error' => 'User tidak ditemukan.'], 404);
        }

        if ((int) Auth::id() === (int) $targetUser->id) {
            return response()->json([
                'error' => 'Anda tidak dapat menghapus akun Anda sendiri.',
            ], 422);
        }

        try {
            $targetUser->delete();

            return response()->json(['success' => 'User berhasil dihapus.']);
        } catch (\Throwable $e) {
            Log::error('Failed to delete user', ['user_id' => $id, 'exception' => $e]);

            return response()->json([
                'error' => 'Gagal menghapus user. Pastikan data terkait dapat dihapus.',
            ], 422);
        }
    }
}
