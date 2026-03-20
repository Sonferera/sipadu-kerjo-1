<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pejabat;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PejabatController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (auth()->user()->role !== 'admin') { // Admin = Dukuh
                abort(403, 'Hanya Kepala Dukuh yang boleh mengatur pejabat.');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $pejabats = Pejabat::latest()->get();
        return view('pejabat.index', compact('pejabats'));
    }

    public function store(Request $request)
    {
        // 1. VALIDASI
        $request->validate([
            'nama'     => 'required|string',
            'jabatan'  => 'required|string',
            'nip'      => 'nullable|string', 
            'username' => 'required|string|unique:users,username',
            'email'    => 'required|email|unique:users,email', 
            'password' => 'required|min:6',
        ]);

        // 2. TENTUKAN ROLE USER LOGIN
        // Bendahara & Sekretaris kita beri role 'warga' (atau buat role baru 'staff' jika perlu akses khusus nanti)
        // Untuk saat ini 'warga' cukup, karena tujuannya hanya untuk TTD di PDF.
        $role = match ($request->jabatan) {
            'Ketua RT'     => 'rt',
            'Ketua RW'     => 'rw',
            'Kepala Dukuh' => 'admin', // Admin = Dukuh di sistem ini
            'Bendahara'    => 'bendahara',
            default        => 'warga', // Bendahara, Sekretaris, dll masuk sini
        };

        // 3. TENTUKAN WILAYAH (Null kan jika perangkat dusun)
        $no_rt = $request->no_rt;
        $no_rw = $request->no_rw;

        // Daftar jabatan tingkat dusun
        $jabatanDusun = ['Kepala Dukuh', 'Bendahara', 'Sekretaris', 'Seksi Pembangunan', 'Seksi Keamanan'];
        
        if (in_array($request->jabatan, $jabatanDusun)) {
            $no_rt = null;
            $no_rw = null;
        } elseif ($request->jabatan == 'Ketua RW') {
            $no_rt = null;
        }

        // 4. LOGIKA STATUS AKTIF (Matikan pejabat lama dengan jabatan yg sama)
        if ($request->has('status_aktif')) {
            $query = Pejabat::where('jabatan', $request->jabatan)
                            ->where('status_aktif', true);

            if ($request->jabatan == 'Ketua RT') {
                $query->whereHas('user', function($q) use ($no_rt, $no_rw) {
                    $q->where('no_rt', $no_rt)->where('no_rw', $no_rw);
                });
            } elseif ($request->jabatan == 'Ketua RW') {
                $query->whereHas('user', function($q) use ($no_rw) {
                    $q->where('no_rw', $no_rw);
                });
            }
            // Untuk Bendahara/Sekretaris, otomatis menonaktifkan Bendahara/Sekretaris lama (karena tidak ada filter RT/RW)
            
            $query->update(['status_aktif' => false]);
        }

        // 5. BUAT AKUN LOGIN
        $user = User::create([
            'name'     => $request->nama,
            'username' => $request->username,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $role,
            'no_rt'    => $no_rt,
            'no_rw'    => $no_rw,
        ]);

        // 6. SIMPAN DATA PEJABAT
        Pejabat::create([
            'user_id'      => $user->id,
            'nama'         => $request->nama,
            'nip'          => $request->nip, 
            'jabatan'      => $request->jabatan,
            'status_aktif' => $request->has('status_aktif'),
        ]);

        return back()->with('success', $request->jabatan . ' berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $pejabat = Pejabat::findOrFail($id);
        $userId = $pejabat->user_id;
        $pejabat->delete();

        if ($userId) {
            $user = User::find($userId);
            if ($user) $user->delete();
        }

        return back()->with('success', 'Data Pejabat dihapus.');
    }
    
    public function toggleAktif($id)
    {
        $pejabat = Pejabat::findOrFail($id);
        
        // Matikan jabatan sejenis dulu
        // Perlu logika tambahan jika ingin mematikan spesifik per RT/RW, 
        // tapi untuk Bendahara/Dukuh ini aman.
        Pejabat::where('jabatan', $pejabat->jabatan)->update(['status_aktif' => false]);
        
        $pejabat->update(['status_aktif' => true]);
        
        return back()->with('success', 'Pejabat diaktifkan.');
    }
}