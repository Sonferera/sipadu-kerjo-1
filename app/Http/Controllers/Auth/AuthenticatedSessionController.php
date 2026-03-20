<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 1. Proses validasi login (bawaan Laravel)
        $request->authenticate();

        // 2. Buat ulang session biar aman (bawaan Laravel)
        $request->session()->regenerate();

        // 3. LOGIKA BARU KITA: Cek Role & Arahkan
        // Ambil peran user yang sedang login
        $role = $request->user()->role; 

        if ($role === 'rt') {
            return redirect()->route('dashboard.rt');
        } 
        
        if ($role === 'rw') {
            return redirect()->route('dashboard.rw');
        } 
        
        if ($role === 'dukuh') {
            return redirect()->route('dashboard.dukuh');
        }

        // Jaga-jaga kalau ada user tanpa role yang jelas, kembalikan ke home
        return redirect('/');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
