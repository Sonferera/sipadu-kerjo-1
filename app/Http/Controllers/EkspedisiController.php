<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratPengantar;
use Barryvdh\DomPDF\Facade\Pdf;

class EkspedisiController extends Controller
{
    public function index(Request $request)
    {
        // Default: Bulan & Tahun saat ini jika tidak difilter
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        // Query Dasar: Hanya yang DISETUJUI dan PUNYA NOMOR SURAT
        $query = SuratPengantar::with('penduduk')
            ->where('status', 'disetujui')
            ->whereNotNull('no_surat');

        // Filter Waktu (Berdasarkan Tanggal Dibuat / Tanggal Surat)
        // Kita pakai updated_at karena itu saat surat di-ACC (Diberi Nomor)
        $query->whereMonth('updated_at', $bulan)
              ->whereYear('updated_at', $tahun);

        // Filter Hak Akses
        $user = auth()->user();
        if ($user->role == 'rt') {
            // RT hanya lihat ekspedisi warganya sendiri
            $query->whereHas('penduduk', function($q) use ($user) {
                $q->where('no_rt', $user->no_rt)->where('no_rw', $user->no_rw);
            });
        } elseif ($user->role == 'rw') {
            // RW lihat satu RW
            $query->whereHas('penduduk', function($q) use ($user) {
                $q->where('no_rw', $user->no_rw);
            });
        }
        // Dukuh lihat semua (tidak perlu filter tambahan)

        // Sorting: Terbaru -> Terlama
        $data = $query->latest('updated_at')->get();

        return view('ekspedisi.index', compact('data', 'bulan', 'tahun'));
    }

    public function cetakPDF(Request $request)
    {
        // --- LOGIKA QUERY SAMA PERSIS DENGAN INDEX ---
        // (Dicopy agar konsisten saat cetak sesuai filter yang dipilih)
        
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        $query = SuratPengantar::with('penduduk')
            ->where('status', 'disetujui')
            ->whereNotNull('no_surat')
            ->whereMonth('updated_at', $bulan)
            ->whereYear('updated_at', $tahun);

        $user = auth()->user();
        if ($user->role == 'rt') {
            $query->whereHas('penduduk', function($q) use ($user) {
                $q->where('no_rt', $user->no_rt)->where('no_rw', $user->no_rw);
            });
        } elseif ($user->role == 'rw') {
            $query->whereHas('penduduk', function($q) use ($user) {
                $q->where('no_rw', $user->no_rw);
            });
        }

        $data = $query->oldest('updated_at')->get(); // Kalau cetak buku biasanya urut tanggal (terlama -> terbaru)

        // Load View PDF
        $pdf = Pdf::loadView('ekspedisi.pdf', compact('data', 'bulan', 'tahun'))
                  ->setPaper('a4', 'landscape'); // Landscape agar tabel muat

        return $pdf->stream('Buku_Ekspedisi_' . $bulan . '-' . $tahun . '.pdf');
    }
}