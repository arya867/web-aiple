<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // 1. Cek apakah user sudah login
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        // 2. Cek apakah role user sesuai dengan middleware yang dipasang
        if (auth()->user()->role !== $role) {
            
            // Redirect cerdas berdasarkan role asli milik user
            if (auth()->user()->role === 'guru') {
                return redirect()->route('guru.exercises.index')
                    ->with('error', 'Akses dialihkan: Anda login sebagai Guru.');
            }

            if (auth()->user()->role === 'siswa') {
                return redirect()->route('dashboard')
                    ->with('error', 'Akses ditolak: Halaman tersebut khusus untuk Guru.');
            }

            abort(403, 'Akses Ditolak. Anda tidak memiliki izin untuk halaman ini.');
        }

        return $next($request);
    }
}