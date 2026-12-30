<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\Users;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function index()
    {
        return view('pages.Index.login', [
            'title' => 'Login',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('index')->with('success', 'Anda telah berhasil logout.');
    }

    public function submitLogin(LoginRequest $request)
    {
        $credentials = $request->validated();

        $user = Users::where('EMAIL', $credentials['EMAIL'])->first();

        if ($user && Hash::check($credentials['PASSWORD'], $user->PASSWORD)) {
            $role = (int) $user->Role;

            if ($role === 0 || $role === 1) {
                Auth::login($user);
                $request->session()->regenerate();

                if ($role === 1) {
                    return redirect()->route('adminPage')->with('success', 'Berhasil Login');
                }

                return redirect()->route('home')->with('success', 'Login berhasil.');
            }
        }

        throw ValidationException::withMessages([
            'EMAIL' => 'Email atau password salah.',
        ]);
    }
}
