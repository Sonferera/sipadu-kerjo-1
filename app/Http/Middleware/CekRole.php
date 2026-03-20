<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        // Cek 1: Apakah user sudah login? Kalau belum, tendang ke login
        if (! $request->user()) {
            return redirect('/login');
        }

        // Cek 2: Apakah role user SESUAI dengan yang diminta?
        // Contoh: Jika halaman butuh 'rw', tapi user adalah 'rt', maka TOLAK.
        if ($request->user()->role !== $role) {
            abort(403, 'Akses Ditolak! Anda tidak memiliki izin masuk ke sini.');
        }

        // Kalau lolos pengecekan, silakan lanjut
        return $next($request);
    }
}