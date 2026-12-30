<?php

namespace App\Http\Middleware;

use App\Models\Users;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            return redirect()->route('index')->with('error', 'Anda harus login sebagai admin.');
        }

        $user = Auth::user();

        if (!$user instanceof Users || (int) $user->Role !== 1) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Forbidden. Akses khusus admin.'], 403);
            }

            abort(403, 'Akses ditolak. Halaman ini khusus untuk admin.');
        }

        return $next($request);
    }
}
