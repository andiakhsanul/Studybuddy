<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\Users;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function index()
    {
        return view('pages.Index.registrasi', [
            'title' => 'Register',
            'active' => 'register',
        ]);
    }

    public function submitRegister(RegisterRequest $request)
    {
        $validatedData = $request->validated();
        $validatedData['PASSWORD'] = Hash::make($validatedData['PASSWORD']);

        $user = new Users($validatedData);
        $user->Role = 0;
        $user->save();

        return redirect()->route('index')->with('success', 'Registrasi berhasil. Silakan login.');
    }
}
