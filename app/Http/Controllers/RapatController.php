<?php

namespace App\Http\Controllers;

use App\Models\RapatNotulen;
use App\Models\RapatPeserta;
use App\Models\RapatKeputusan;
use App\Models\Pejabat;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class RapatController extends Controller
{
    // --- 1. CRUD UTAMA ---

    public function index()
    {
        $rapats = RapatNotulen::latest()->get();
        return view('rapat.index', compact('rapats'));
    }

    public function create()
    {
        return view('rapat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_rapat' => 'required',
            'tanggal' => 'required|date',
            'waktu_mulai' => 'required',
            'tempat' => 'required',
            'jenis_rapat' => 'required',
            'pimpinan_rapat' => 'required',
            'notulis' => 'required',
        ]);

        $rapat = RapatNotulen::create([
            'uuid' => Str::uuid(), // Generate UUID unik untuk link cetak
            'agenda_utama' => $request->judul_rapat,
            'tanggal' => $request->tanggal,
            'waktu_mulai' => $request->waktu_mulai,
            'tempat' => $request->tempat,
            'jenis_rapat' => $request->jenis_rapat,
            'pimpinan_rapat' => $request->pimpinan_rapat,
            'notulis' => $request->notulis,
            'isi_pembahasan' => 'Belum ada notulen...',
            'status' => 'draft',
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('rapat.edit', $rapat->id)->with('success', 'Draft rapat dibuat! Silakan tambah peserta dan hasil rapat.');
    }

    public function edit($id)
    {
        $rapat = RapatNotulen::with(['pesertas', 'keputusans'])->findOrFail($id);
        return view('rapat.edit', compact('rapat'));
    }

    public function update(Request $request, $id)
    {
        $rapat = RapatNotulen::findOrFail($id);
        
        // Update isi pembahasan (Notulen Text)
        $rapat->update([
            'isi_pembahasan' => $request->isi_pembahasan
        ]);

        return back()->with('success', 'Notulen berhasil disimpan.');
    }

    public function destroy($id)
    {
        $rapat = RapatNotulen::findOrFail($id);
        
        // Hapus anak-anaknya dulu (opsional jika sudah cascade di database)
        $rapat->pesertas()->delete();
        $rapat->keputusans()->delete();
        
        $rapat->delete();
        return redirect()->route('rapat.index')->with('success', 'Rapat berhasil dihapus.');
    }

    // --- 2. FITUR PESERTA ---

    public function storePeserta(Request $request, $id)
    {
        $request->validate(['nama' => 'required']);
        
        RapatPeserta::create([
            'notulen_id' => $id,
            'nama' => $request->nama,
            'jabatan' => $request->jabatan ?? 'Warga',
            'status_kehadiran' => $request->status_kehadiran ?? 'Hadir'
        ]);

        return back()->with('success', 'Peserta ditambahkan.');
    }

    public function deletePeserta($id_peserta)
    {
        // Cari Peserta berdasarkan ID Peserta (Bukan ID Rapat)
        $peserta = RapatPeserta::findOrFail($id_peserta);
        $peserta->delete();

        return back()->with('success', 'Peserta dihapus.');
    }

    // --- 3. FITUR KEPUTUSAN ---

    public function storeKeputusan(Request $request, $id)
    {
        $request->validate(['isi_keputusan' => 'required']);

        RapatKeputusan::create([
            'notulen_id' => $id,
            'isi_keputusan' => $request->isi_keputusan,
            'status' => 'Berlaku'
        ]);

        return back()->with('success', 'Poin keputusan ditambahkan.');
    }

    public function deleteKeputusan($id_keputusan)
    {
        // Cari Keputusan berdasarkan ID Keputusan (Bukan ID Rapat)
        $keputusan = RapatKeputusan::findOrFail($id_keputusan);
        $keputusan->delete();

        return back()->with('success', 'Poin keputusan dihapus.');
    }

    // --- 4. FINALISASI & CETAK ---

    public function finalize($id)
    {
        $rapat = RapatNotulen::findOrFail($id);
        $rapat->update(['status' => 'final']);
        
        return back()->with('success', 'Rapat disahkan dan dikunci.');
    }

    public function cetakNotulen($uuid)
    {
        $rapat = RapatNotulen::with(['pesertas', 'keputusans'])->where('uuid', $uuid)->firstOrFail();
        
        // Ambil Data Pejabat (Dukuh) untuk tanda tangan
        $dukuh = Pejabat::where('jabatan', 'Kepala Dukuh')->first();

        // --- TAMBAHKAN BARIS INI (DEFINISI VARIABEL isDraft) ---
        $isDraft = ($rapat->status != 'final'); 

        // --- MASUKKAN $isDraft KE DALAM COMPACT ---
        $pdf = Pdf::loadView('rapat.pdf_notulen', compact('rapat', 'dukuh', 'isDraft'))
                  ->setPaper('a4', 'portrait');
        
        return $pdf->stream('Notulen.pdf');
    }
}