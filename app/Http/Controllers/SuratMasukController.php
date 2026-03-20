<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratMasuk;
use Illuminate\Support\Facades\Storage;

class SuratMasukController extends Controller
{
    // PROTEKSI: RT Dilarang Masuk Sini
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (auth()->user()->role == 'rt') {
                abort(403, 'Akses Ditolak: RT tidak memiliki akses ke Agenda Surat Masuk.');
            }
            return $next($request);
        });
    }

    public function index()
    {
        // Tampilkan semua surat masuk urut dari yang terbaru
        $surats = SuratMasuk::latest()->get();
        return view('surat_masuk.index', compact('surats'));
    }

    public function create()
    {
        return view('surat_masuk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_surat' => 'required|date',
            'nomor_surat'   => 'required|string',
            'asal_surat'    => 'required|string',
            'perihal'       => 'required|string',
            'file_surat'    => 'required|file|mimes:pdf,jpg,jpeg,png|max:20480', // Max 20MB
            'keterangan'    => 'nullable|string',
        ]);

        // Proses Upload File
        $path = $request->file('file_surat')->store('arsip_surat_masuk', 'public');

        SuratMasuk::create([
            'tanggal_surat' => $request->tanggal_surat,
            'nomor_surat'   => $request->nomor_surat,
            'asal_surat'    => $request->asal_surat,
            'perihal'       => $request->perihal,
            'file_surat'    => $path,
            'keterangan'    => $request->keterangan,
            'created_by'    => auth()->id(),
        ]);

        return redirect()->route('surat-masuk.index')->with('success', 'Surat Masuk berhasil diarsipkan!');
    }

    // Fitur Download File
    public function download($id)
    {
        $surat = SuratMasuk::findOrFail($id);
        
        if (Storage::disk('public')->exists($surat->file_surat)) {
            return Storage::disk('public')->download($surat->file_surat);
        }

        return back()->with('error', 'File tidak ditemukan.');
    }

    public function preview($id)
    {
        $surat = SuratMasuk::findOrFail($id);
        
        // Cek apakah file ada di storage
        if (Storage::disk('public')->exists($surat->file_surat)) {
            // Ambil Path Lengkap File
            $path = storage_path('app/public/' . $surat->file_surat);

            // Tampilkan file di browser (Inline)
            return response()->file($path);
        }

        return back()->with('error', 'File tidak ditemukan atau rusak.');
    }

}