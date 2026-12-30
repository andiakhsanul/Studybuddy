<?php

namespace App\Http\Middleware;

use App\Models\Users;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UsersMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard()->guest()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            return redirect()->route('index')->with('error', 'Anda harus login terlebih dahulu.');
        }

        $user = Auth::user();

        if (!$user instanceof Users) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Forbidden.'], 403);
            }

            return redirect()->route('index')->with('error', 'Anda harus login sebagai mahasiswa.');
        }

        return $next($request);
    }
}
