<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\User;

class ForgotPasswordController extends Controller
{
    // 1. TAMPILKAN FORM INPUT EMAIL
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    // 2. PROSES KIRIM LINK KE EMAIL
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);

        // Buat Token Random
        $token = Str::random(64);

        // Simpan Token ke Database
        DB::table('password_resets')->updateOrInsert( 
            ['email' => $request->email],
            [
                'email' => $request->email,
                'token' => $token,
                'created_at' => Carbon::now()
            ]
        );

        // Kirim Email (HTML Langsung di sini agar praktis)
        Mail::send([], [], function ($message) use ($request, $token) {
            $link = route('password.reset', ['token' => $token, 'email' => $request->email]);
            
            $message->to($request->email)
                    ->subject('Reset Password - SIPADU Kerjo')
                    ->html("
                        <h3>Permintaan Reset Password</h3>
                        <p>Seseorang meminta reset password untuk akun ini.</p>
                        <p>Silakan klik link di bawah ini untuk membuat password baru:</p>
                        <a href='{$link}' style='background:#2563eb; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;'>Buat Password Baru</a>
                        <br><br>
                        <p>Link ini akan kadaluarsa dalam 60 menit.</p>
                    ");
        });

        return back()->with('status', 'Link reset password telah dikirim ke email Anda!');
    }

    // 3. TAMPILKAN FORM RESET PASSWORD (SAAT KLIK LINK DARI EMAIL)
    public function showResetForm($token, $email)
    {
        return view('auth.reset-password', ['token' => $token, 'email' => $email]);
    }

    // 4. PROSES SIMPAN PASSWORD BARU
    public function submitResetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:6|confirmed',
            'token' => 'required'
        ]);

        // Cek Token
        $checkToken = DB::table('password_resets')
                ->where([
                    'email' => $request->email,
                    'token' => $request->token
                ])->first();

        if(!$checkToken){
            return back()->withInput()->withErrors(['email' => 'Token tidak valid atau sudah kadaluarsa!']);
        }

        // Update Password
        User::where('email', $request->email)->update([
            'password' => Hash::make($request->password)
        ]);

        // Hapus Token agar tidak bisa dipakai lagi
        DB::table('password_resets')->where(['email'=> $request->email])->delete();

        return redirect()->route('login')->with('status', 'Password berhasil diubah! Silakan login.');
    }
}