<?php

namespace App\Http\Controllers;

use App\Models\BukuKas;
use App\Models\Pejabat;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class KasController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));

        // 1. Hitung Saldo Awal
        $saldoAwal = BukuKas::where('tanggal', '<', "$tahun-$bulan-01")
            ->selectRaw("SUM(CASE WHEN jenis='masuk' THEN nominal ELSE -nominal END) as total")
            ->value('total') ?? 0;

        // 2. Ambil Transaksi
        $transaksi = BukuKas::whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal', 'asc')
            ->get();

        // 3. Hitung Saldo Berjalan
        $saldoBerjalan = $saldoAwal;
        foreach ($transaksi as $t) {
            if ($t->jenis == 'masuk') $saldoBerjalan += $t->nominal;
            else $saldoBerjalan -= $t->nominal;
            $t->saldo_akhir = $saldoBerjalan;
        }

        return view('kas.index', compact('transaksi', 'saldoAwal', 'bulan', 'tahun'));
    }

    public function store(Request $request)
    {
        // Validasi Akses: RW ATAU Bendahara boleh input
        if(!in_array(auth()->user()->role, ['rw', 'bendahara', 'admin'])) {
            abort(403, 'Anda tidak memiliki akses untuk mencatat kas.');
        }

        $request->validate([
            'tanggal' => 'required|date',
            'uraian' => 'required',
            'jenis' => 'required',
            'nominal' => 'required|numeric',
            'bukti_transaksi' => 'image|max:2048'
        ]);
        
        // LOGIKA KATEGORI LAINNYA
        $kategori = $request->kategori;
        if ($kategori == 'lainnya') {
            // Jika pilih 'lainnya', ambil dari text input. Jika kosong, tulis 'Lainnya'
            $kategori = $request->kategori_lainnya ?? 'Lainnya';
        }


        // Upload Gambar
        $path = null;
        if ($request->file('bukti_transaksi')) {
            $path = $request->file('bukti_transaksi')->store('bukti_kas', 'public');
        }

        BukuKas::create([
            'tanggal' => $request->tanggal,
            'uraian' => $request->uraian,
            'jenis' => $request->jenis,
            'nominal' => $request->nominal,
            'kategori' => $kategori, // <--- Pakai variabel yang sudah diola
            'bukti_transaksi' => $path,
            'created_by' => auth()->id(),
            'status' => 'draft' // Default Draft
        ]);

        return back()->with('success', 'Transaksi dicatat.');
    }

    // --- FITUR EDIT ---
    public function edit($id)
    {
        $kas = BukuKas::findOrFail($id);

        // PROTEKSI: Jika Final, RW tidak boleh edit. Dukuh BOLEH.
        if ($kas->status == 'final' && auth()->user()->role != 'admin') {
            return redirect()->route('kas.index')->with('error', 'Data sudah dikunci (Final), Anda tidak bisa mengedit.');
        }

        // Pastikan hanya RW atau Bendahara atau Dukuh yang bisa akses halaman edit
        if(!in_array(auth()->user()->role, ['rw', 'bendahara', 'admin'])) abort(403);

        return view('kas.edit', compact('kas'));
    }

    public function update(Request $request, $id)
    {
        $kas = BukuKas::findOrFail($id);
        
        // PROTEKSI: RW tidak boleh update jika final
        if ($kas->status == 'final' && auth()->user()->role != 'dukuh') {
            abort(403, 'Akses Ditolak: Data sudah disahkan.');
        }

        $request->validate([
            'tanggal' => 'required|date',
            'uraian' => 'required',
            'jenis' => 'required',
            'nominal' => 'required|numeric',
        ]);


        // LOGIKA KATEGORI LAINNYA (UPDATE)
        $kategori = $request->kategori;
        if ($kategori == 'lainnya') {
            $kategori = $request->kategori_lainnya ?? 'Lainnya';
        }


        if ($request->hasFile('bukti_transaksi')) {
            $path = $request->file('bukti_transaksi')->store('bukti_kas', 'public');
            $kas->bukti_transaksi = $path;
        }

        $kas->update([
            'tanggal' => $request->tanggal,
            'uraian' => $request->uraian,
            'jenis' => $request->jenis,
            'nominal' => $request->nominal,
            'kategori' => $kategori, // <--- Pakai variabel yang sudah diolah
        ]);

        return redirect()->route('kas.index')->with('success', 'Data kas berhasil diperbaiki.');
    }

    // --- FITUR HAPUS ---
    public function destroy($id)
    {
        $kas = BukuKas::findOrFail($id);

        // PROTEKSI: RW tidak boleh hapus jika final
        if ($kas->status == 'final' && auth()->user()->role != 'dukuh') {
            return back()->with('error', 'Gagal hapus! Data sudah dikunci.');
        }

        $kas->delete();
        return back()->with('success', 'Data transaksi dihapus.');
    }

    // --- PENGESAHAN OLEH DUKUH (KUNCI) ---
    public function tutupBuku(Request $request)
    {
        if(auth()->user()->role != 'admin' && auth()->user()->role != 'rw') abort(403);

        BukuKas::whereMonth('tanggal', $request->bulan)
            ->whereYear('tanggal', $request->tahun)
            ->update([
                'status' => 'final',
                'approved_by' => auth()->id(),
                'approved_at' => now()
            ]);

        return back()->with('success', 'Buku kas bulan ini telah DISAHKAN & DIKUNCI.');
    }

    // --- PEMBATALAN OLEH DUKUH (BUKA KUNCI) ---
    public function bukaBuku(Request $request)
    {
        if(auth()->user()->role != 'admin') abort(403);

        BukuKas::whereMonth('tanggal', $request->bulan)
            ->whereYear('tanggal', $request->tahun)
            ->update([
                'status' => 'draft',
                'approved_by' => null,
                'approved_at' => null
            ]);

        return back()->with('success', 'Kunci dibuka. Data bisa diedit kembali.');
    }

    // --- CETAK PDF ---
    public function cetakLaporan(Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        // Logic Saldo
        $saldoAwal = BukuKas::where('tanggal', '<', "$tahun-$bulan-01")
            ->selectRaw("SUM(CASE WHEN jenis='masuk' THEN nominal ELSE -nominal END) as total")
            ->value('total') ?? 0;

        $data = BukuKas::whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal', 'asc')
            ->get();
        
        // Cek Status Laporan (Ambil satu sampel data bulan ini)
        // Jika ada 1 saja yang masih draft, maka laporan dianggap DRAFT
        $sample = $data->first();
        $isDraft = $sample ? ($sample->status == 'draft') : true;

        // --- AMBIL DATA PEJABAT UNTUK TTD ---
        // 1. Kepala Dukuh
        $dukuh = Pejabat::where('jabatan', 'Kepala Dukuh')->where('status_aktif', true)->first();
        
        // 2. Ketua RW (Ambil dari Pejabat yang jabatannya Ketua RW)
        // Jika sistem multi-RW, harus filter berdasarkan RW user yg login, tapi disini kita ambil yg aktif saja
        $ketuaRw = Pejabat::where('jabatan', 'Ketua RW')->where('status_aktif', true)->first();

        // 3. Bendahara (Opsional: Bisa ambil dari pejabat "Bendahara" atau user RW yg sedang login)
        // Disini kita cari pejabat bernama "Bendahara", jika tidak ada pakai nama User Login
        $bendahara = Pejabat::where('jabatan', 'Bendahara')->where('status_aktif', true)->first();
        
        $pdf = Pdf::loadView('kas.pdf_laporan', compact(
            'data', 'saldoAwal', 'bulan', 'tahun', 
            'dukuh', 'ketuaRw', 'bendahara', 'isDraft'
        ))->setPaper('a4', 'portrait');

        return $pdf->stream("Laporan_Keuangan_$bulan-$tahun.pdf");
    }
}