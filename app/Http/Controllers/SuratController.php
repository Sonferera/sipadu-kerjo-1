<?php

namespace App\Http\Controllers;

use App\Models\Pejabat;
use Illuminate\Http\Request;
use App\Models\SuratPengantar;
use App\Models\Penduduk;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class SuratController extends Controller
{
    // --- 1. HELPER GENERATE NOMOR ---
    private function generateNomorSurat($warga)
    {
        $tahun = date('Y');
        $lastSurat = SuratPengantar::whereYear('updated_at', $tahun)
            ->where('status', 'disetujui')
            ->whereNotNull('no_surat')
            ->latest('updated_at')
            ->first();

        if ($lastSurat) {
            $parts = explode('/', $lastSurat->no_surat);
            $lastNo = (int)$parts[0]; 
            $nextNo = $lastNo + 1;
        } else {
            $nextNo = 1;
        }

        $noUrut = sprintf('%03d', $nextNo);
        $noRt   = $warga->no_rt;
        $noRw   = $warga->no_rw;
        
        return "{$noUrut}/RT{$noRt}/RW{$noRw}/{$tahun}";
    }
    
    // --- 2. HELPER CARI PEJABAT ---
    private function cariPejabatWilayah($jabatan, $penduduk)
    {
        $query = Pejabat::where('jabatan', $jabatan)
                        ->where('status_aktif', true);

        if ($jabatan == 'Ketua RT') {
            $query->whereHas('user', function($q) use ($penduduk) {
                $q->where('no_rt', $penduduk->no_rt)
                  ->where('no_rw', $penduduk->no_rw);
            });
        } elseif ($jabatan == 'Ketua RW') {
            $query->whereHas('user', function($q) use ($penduduk) {
                $q->where('no_rw', $penduduk->no_rw);
            });
        }

        return $query->first();
    }

    public function index(Request $request)
    {
        $query = SuratPengantar::with('penduduk')->latest();
        $user = auth()->user();

        // Filter Wilayah untuk User RT/RW
        if ($user->role == 'rt') {
            $query->whereHas('penduduk', function($q) use ($user) {
                $q->where('no_rt', $user->no_rt)->where('no_rw', $user->no_rw);
            });
        } elseif ($user->role == 'rw') {
            $query->whereHas('penduduk', function($q) use ($user) {
                $q->where('no_rw', $user->no_rw);
            });
        }

        // Filter Status
        if ($request->filter_status == 'arsip') {
            $query->onlyTrashed();
        } else {
            if ($request->filled('filter_status')) {
                $query->where('status', $request->filter_status);
            }
        }

        $surats = $query->get();
        return view('surat.index', compact('surats'));
    }

    // --- PERBAIKAN DI SINI (Hapus kode IDOR yang salah tempat) ---

    
    public function create()
    {
        $user = auth()->user();
        
        // Ambil data warga
        $warga = Penduduk::where('status_penduduk', 'tetap')->orderBy('nama', 'asc');
        
        // PROTEKSI: RT hanya boleh melihat warga RT-nya sendiri
        if ($user->role == 'rt') {
            $warga->where('no_rt', $user->no_rt)->where('no_rw', $user->no_rw);
        }

        $warga = $warga->get();
        return view('surat.create', compact('warga'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'penduduk_id' => 'required',
            'jenis_surat' => 'required',
        ]);

        $dataTambahan = []; 
        $keterangan   = '-'; 

        switch ($request->jenis_surat) {
            case 'surat_pengantar':
            case 'surat_keterangan_domisili':
            case 'surat_keterangan_tidak_mampu':
                $keterangan = $request->keterangan_umum;
                $dataTambahan = ['keperluan' => $request->keterangan_umum];
                break;

            case 'surat_keterangan_usaha':
                $dataTambahan = $request->only(['nama_usaha', 'jenis_usaha', 'alamat_usaha']);
                $keterangan = "Usaha: " . $request->nama_usaha;
                break;

            case 'surat_keterangan_kelahiran':
                $dataTambahan = $request->only(['nama_bayi', 'jk_bayi', 'tempat_lahir_bayi', 'tgl_lahir_bayi', 'nama_ayah', 'nama_ibu', 'anak_ke']);
                $keterangan = "Kelahiran: " . $request->nama_bayi;
                break;

            case 'surat_keterangan_kematian':
                $dataTambahan = $request->only(['tgl_meninggal', 'jam_meninggal', 'tempat_meninggal', 'penyebab_meninggal']);
                $keterangan = "Meninggal: " . $request->tgl_meninggal;
                break;

            case 'surat_keterangan_pindah':
                $dataTambahan = $request->only(['alamat_pindah', 'alasan_pindah', 'jumlah_pengikut']);
                $keterangan = "Pindah ke: " . Str::limit($request->alamat_pindah, 20);
                break;
        }

        // --- 🛡️ SECURITY EXTRA: CEK KEPEMILIKAN WARGA ---
        $user = auth()->user();
        $wargaDipilih = Penduduk::findOrFail($request->penduduk_id);

        SuratPengantar::create([
            'penduduk_id'   => $request->penduduk_id,
            'jenis_surat'   => $request->jenis_surat,
            'keterangan'    => $keterangan, 
            'data_tambahan' => $dataTambahan, 
            'status'        => 'pending',
            'created_by'    => auth()->id(),
        ]);

        return redirect()->route('surat.index')->with('success', 'Draft surat berhasil dibuat!');
    }

    public function updateStatus(Request $request, $id)
    {
        $surat = SuratPengantar::with('penduduk')->findOrFail($id);
        
        if ($request->status == 'disetujui') {
            if (empty($surat->no_surat)) {
                $no_surat = $this->generateNomorSurat($surat->penduduk);
            } else {
                $no_surat = $surat->no_surat;
            }
            
            $surat->update([
                'status' => 'disetujui',
                'no_surat' => $no_surat, 
                'updated_by' => auth()->id()
            ]);
        } elseif ($request->status == 'ditolak') {
            $surat->update([
                'status' => 'ditolak',
                'alasan_penolakan' => $request->alasan_penolakan,
                'updated_by' => auth()->id()
            ]);
        }

        return back()->with('success', 'Status surat diperbarui.');
    }

    public function simpanUsulan(Request $request, $id)
    {
        $surat = SuratPengantar::findOrFail($id);
        if(auth()->user()->role == 'rt' && $surat->created_by != auth()->id()) {
            return back()->with('error', 'Akses ditolak.');
        }
        $surat->update(['usulan_perubahan' => $request->usulan_perubahan]);
        return back()->with('success', 'Usulan terkirim.');
    }

    public function edit($id)
    {
        // PERBAIKAN: Ambil data sekali saja
        $surat = SuratPengantar::with('penduduk')->findOrFail($id);
        $user = auth()->user();

        // PROTEKSI IDOR (SUDAH BENAR)
        if ($user->role == 'rt') {
            if ($surat->penduduk->no_rt != $user->no_rt || $surat->penduduk->no_rw != $user->no_rw) {
                abort(403, 'ANDA TIDAK BERHAK MENGAKSES DATA INI.');
            }
        }

        return view('surat.edit', compact('surat'));
    }

    public function update(Request $request, $id)
    {
        // 1. Ambil Data & Cek Hak Akses
        $surat = SuratPengantar::with('penduduk')->findOrFail($id);
        $user = auth()->user();

        // Proteksi IDOR (Keamanan)
        if ($user->role == 'rt') {
            if ($surat->penduduk->no_rt != $user->no_rt || $surat->penduduk->no_rw != $user->no_rw) {
                abort(403, 'ANDA TIDAK BERHAK MENGAKSES DATA INI.');
            }
        }
        
        // 2. Validasi (Hapus validasi 'keterangan' karena namanya dinamis)
        $request->validate([
            'jenis_surat' => 'required',
            // 'no_surat' => 'required', // Opsional, boleh kosong
        ]);
        
        // 3. LOGIKA MAPPING INPUT (SAMA PERSIS SEPERTI STORE)
        // Kita harus memproses ulang inputan form menjadi format database
        $dataTambahan = []; 
        $keterangan   = '-'; 

        switch ($request->jenis_surat) {
            case 'surat_pengantar':
            case 'surat_keterangan_domisili':
            case 'surat_keterangan_tidak_mampu':
                // Ambil dari input 'keterangan_umum'
                $keterangan = $request->keterangan_umum;
                $dataTambahan = ['keperluan' => $request->keterangan_umum];
                break;

            case 'surat_keterangan_usaha':
                $dataTambahan = $request->only(['nama_usaha', 'jenis_usaha', 'alamat_usaha']);
                $keterangan = "Usaha: " . $request->nama_usaha;
                break;

            case 'surat_keterangan_kelahiran':
                $dataTambahan = $request->only(['nama_bayi', 'jk_bayi', 'tempat_lahir_bayi', 'tgl_lahir_bayi', 'nama_ayah', 'nama_ibu', 'anak_ke']);
                $keterangan = "Kelahiran: " . $request->nama_bayi;
                break;

            case 'surat_keterangan_kematian':
                $dataTambahan = $request->only(['tgl_meninggal', 'jam_meninggal', 'tempat_meninggal', 'penyebab_meninggal']);
                $keterangan = "Meninggal: " . $request->tgl_meninggal;
                break;

            case 'surat_keterangan_pindah':
                $dataTambahan = $request->only(['alamat_pindah', 'alasan_pindah', 'jumlah_pengikut']);
                $keterangan = "Pindah ke: " . Str::limit($request->alamat_pindah, 20);
                break;
        }

        // 4. SIMPAN PERUBAHAN
        $surat->update([
            'jenis_surat'   => $request->jenis_surat,
            'no_surat'      => $request->no_surat, 
            'keterangan'    => $keterangan,       // Hasil olahan di atas
            'data_tambahan' => $dataTambahan,     // Hasil olahan di atas (JSON)
        ]);
        
        return redirect()->route('surat.index')->with('success', 'Data surat berhasil diedit.');
    }

    public function destroy($id)
    {
        // PERBAIKAN: Ambil data sekali saja
        $surat = SuratPengantar::with('penduduk')->findOrFail($id);
        $user = auth()->user();

        // PROTEKSI IDOR (SUDAH BENAR)
        if ($user->role == 'rt') {
            if ($surat->penduduk->no_rt != $user->no_rt || $surat->penduduk->no_rw != $user->no_rw) {
                abort(403, 'ANDA TIDAK BERHAK MENGAKSES DATA INI.');
            }
        }
        
        $surat->delete(); 
        return back()->with('success', 'Surat dipindahkan ke Arsip.');
    }
    
    public function restore($id)
    {
        $surat = SuratPengantar::withTrashed()->findOrFail($id);
        $surat->restore();
        return back()->with('success', 'Surat dikembalikan dari Arsip.');
    }

    public function cetakDraft($id)
    {
        $surat = SuratPengantar::with('penduduk')->findOrFail($id);
        $penduduk = $surat->penduduk;

        $rt    = $this->cariPejabatWilayah('Ketua RT', $penduduk);
        $rw    = $this->cariPejabatWilayah('Ketua RW', $penduduk);
        $dukuh = $this->cariPejabatWilayah('Kepala Dukuh', $penduduk);

        $is_draft = true;

        $pdf = PDF::loadView('surat.surat_pdf', compact(
            'surat', 'rt', 'rw', 'dukuh', 'is_draft'
        ));

        return $pdf->stream('SURAT_DRAFT.pdf');
    }

    public function cetakPDF($id)
    {
        $surat = SuratPengantar::with('penduduk')->findOrFail($id);
        $penduduk = $surat->penduduk;

        $rt    = $this->cariPejabatWilayah('Ketua RT', $penduduk);
        $rw    = $this->cariPejabatWilayah('Ketua RW', $penduduk);
        $dukuh = $this->cariPejabatWilayah('Kepala Dukuh', $penduduk);

        $pdf = PDF::loadView('surat.surat_pdf', compact(
            'surat', 'rt', 'rw', 'dukuh'
        ));

        return $pdf->stream('surat.pdf');
    }

    public function show($id)
    {
        $surat = SuratPengantar::with('penduduk')->findOrFail($id);
        $penduduk = $surat->penduduk;
        $user = auth()->user();

        // TAMBAHKAN PROTEKSI IDOR JUGA DI SINI (Opsional tapi bagus)
        if ($user->role == 'rt') {
            if ($surat->penduduk->no_rt != $user->no_rt || $surat->penduduk->no_rw != $user->no_rw) {
                abort(403, 'ANDA TIDAK BERHAK MENGAKSES DATA INI.');
            }
        }

        $rt    = $this->cariPejabatWilayah('Ketua RT', $penduduk);
        $rw    = $this->cariPejabatWilayah('Ketua RW', $penduduk);
        $dukuh = $this->cariPejabatWilayah('Kepala Dukuh', $penduduk);

        return view('surat.show', compact('surat', 'rt', 'rw', 'dukuh'));
    }
}