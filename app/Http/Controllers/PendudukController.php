<?php

namespace App\Http\Controllers;

use App\Exports\PendudukExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\Penduduk;
use App\Models\ActivityLog;
use App\Models\Pejabat; // <--- JANGAN LUPA TAMBAHKAN BARIS INI!

class PendudukController extends Controller
{
    // --- FUNGSI BANTUAN UNTUK CATAT LOG ---
    private function logActivity($action, $target_id)
    {
        ActivityLog::create([
            'user_id'   => auth()->id(),
            'role'      => auth()->user()->role,
            'action'    => $action,
            'target_id' => $target_id
        ]);
    }

    public function index(Request $request)
    {
        $query = Penduduk::query();
        $user = auth()->user();

        // 1. Filter Role
        if ($user->role == 'rt') {
            $query->where('no_rt', $user->no_rt)->where('no_rw', $user->no_rw);
        } elseif ($user->role == 'rw') {
            $query->where('no_rw', $user->no_rw);
        }

        // 2. Filter Tampilkan KK
        if ($request->filled('tampilkan_kk') && $request->tampilkan_kk == 'ya') {
            $query->where('is_kepala_keluarga', true);
        }

        // 3. Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('no_kk', 'like', "%{$search}%");
            });
        }

        // 4. Filter Status
        if ($request->filled('filter_status')) {
            $status = $request->filter_status;
            if ($status == 'aktif') {
                $query->whereIn('status_penduduk', ['tetap', 'sementara'])->where('status', '!=', 'ditolak'); 
            } elseif ($status == 'arsip') {
                $query->whereIn('status_penduduk', ['pindah', 'meninggal']);
            } elseif ($status == 'ditolak') {
                $query->where('status', 'ditolak');
            } elseif ($status == 'menunggu_validasi') {
                $query->whereIn('status', ['pending', 'pengajuan_edit', 'pengajuan_hapus']);
            } else {
                $query->where('status_penduduk', $status);
            }
        }

        // 5. Filter Dukuh/RW
        if ($user->role == 'dukuh' && $request->filled('filter_rw')) {
            $query->where('no_rw', $request->filter_rw);
        }
        if (($user->role == 'dukuh' || $user->role == 'rw') && $request->filled('filter_rt')) {
            $query->where('no_rt', $request->filter_rt);
        }

        // --- UPDATE SORTING (HIERARKI KELUARGA) ---
        // 1. Urutkan berdasarkan No KK
        // 2. Custom Sort: Kepala -> Istri -> Anak -> Lainnya
        // 3. Jika status sama (misal anak banyak), urutkan berdasarkan Tanggal Lahir (Tertua diatas)
        $penduduks = $query->orderBy('no_rw', 'asc')
            ->orderBy('no_rt', 'asc')
            ->orderBy('no_kk', 'asc')
            ->orderByRaw("
                CASE 
                    WHEN status_dalam_kk = 'kepala_keluarga' THEN 1
                    WHEN status_dalam_kk = 'istri' THEN 2
                    WHEN status_dalam_kk = 'anak' THEN 3
                    WHEN status_dalam_kk = 'famili_lain' THEN 4
                    ELSE 5 
                END ASC
            ")
            ->orderBy('tgl_lahir', 'asc') 
            ->get();
        
        // Data Dropdown Filter
        $list_rw = ($user->role == 'dukuh') ? Penduduk::select('no_rw')->distinct()->orderBy('no_rw')->pluck('no_rw') : [];
        $rt_query = Penduduk::select('no_rt')->distinct()->orderBy('no_rt');
        if ($user->role == 'rw') $rt_query->where('no_rw', $user->no_rw);
        $list_rt = ($user->role == 'dukuh' || $user->role == 'rw') ? $rt_query->pluck('no_rt') : [];

        return view('penduduk.index', compact('penduduks', 'list_rw', 'list_rt'));
    }

    public function create()
    {
        return view('penduduk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik'             => 'required|numeric',
            'no_kk'           => 'required|numeric',
            'nama'            => 'required',
            'no_rt'           => 'required',
            'no_rw'           => 'required',
            'jenis_kelamin'   => 'required',
            'status_dalam_kk' => 'required',
            'status_lainnya'  => 'required_if:status_dalam_kk,lainnya',
            'status_penduduk' => 'required',
            'tempat_lahir'    => 'nullable',
            'tanggal_lahir'   => 'nullable|date',
            'agama'           => 'nullable',
            'pendidikan_terakhir' => 'nullable',
            'pendidikan_lainnya'  => 'required_if:pendidikan_terakhir,lainnya',
            'kewarganegaraan' => 'nullable',
            'alamat_lengkap'  => 'nullable',
            'tanggal_tinggal' => 'nullable|date',
            
        ]);

        if ($request->status_dalam_kk == 'kepala_keluarga') {
            $cekKepala = Penduduk::where('no_kk', $request->no_kk)
                                 ->where('is_kepala_keluarga', true)
                                 ->exists();
            if ($cekKepala) {
                return back()->withErrors(['status_dalam_kk' => 'KK ini sudah punya Kepala Keluarga!'])->withInput();
            }
        }

        $data = $request->except(['tanggal_lahir', '_token', 'status_lainnya', 'pendidikan_lainnya']); 

        if ($request->status_dalam_kk == 'lainnya') {
            $data['status_dalam_kk'] = $request->status_lainnya; 
        }

        $data['tgl_lahir'] = $request->filled('tanggal_lahir') ? $request->tanggal_lahir : null;
        $data['tanggal_tinggal'] = $request->filled('tanggal_tinggal') ? $request->tanggal_tinggal : null;

        $data['status'] = (auth()->user()->role == 'rt') ? 'pending' : 'valid';
        $data['is_kepala_keluarga'] = ($request->status_dalam_kk == 'kepala_keluarga');
        $data['created_by'] = auth()->id();

        $penduduk = Penduduk::create($data);

        $this->logActivity('CREATE', $penduduk->id);

        return redirect()->route('penduduk.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit(Penduduk $penduduk)
    {
        return view('penduduk.edit', compact('penduduk'));
    }

    public function update(Request $request, Penduduk $penduduk)
    {
        $request->validate([
            'nik'             => 'required|numeric',
            'no_kk'           => 'required|numeric',
            'nama'            => 'required',
            'no_rt'           => 'required',
            'no_rw'           => 'required',
            'jenis_kelamin'   => 'required|in:L,P,Laki-laki,Perempuan', 
            'status_dalam_kk' => 'required',
            'status_penduduk' => 'required',
        ]);

        if ($request->status_dalam_kk == 'kepala_keluarga') {
            $cekKepala = Penduduk::where('no_kk', $request->no_kk)
                                 ->where('is_kepala_keluarga', true)
                                 ->where('id', '!=', $penduduk->id)
                                 ->exists();
            if ($cekKepala) {
                return back()->withErrors(['status_dalam_kk' => 'Gagal Update: No KK ini sudah memiliki Kepala Keluarga lain.'])->withInput();
            }
        }

        $data = $request->except(['tanggal_lahir', '_token', '_method', 'status_lainnya', 'pendidikan_lainnya']);
        
        if ($request->status_dalam_kk == 'lainnya' && $request->filled('status_lainnya')) {
            $data['status_dalam_kk'] = $request->status_lainnya;
        }

        if ($request->pendidikan_terakhir == 'lainnya' && $request->filled('pendidikan_lainnya')) {
            $data['pendidikan_terakhir'] = $request->pendidikan_lainnya;
        }

        $data['tgl_lahir'] = $request->filled('tanggal_lahir') ? $request->tanggal_lahir : null;
        $data['tanggal_tinggal'] = $request->filled('tanggal_tinggal') ? $request->tanggal_tinggal : null;

        if (auth()->user()->role !== 'rt') {
            $data['status'] = 'valid'; 
        } else {
            $data['status'] = 'pending';
        }

        $data['is_kepala_keluarga'] = ($request->status_dalam_kk == 'kepala_keluarga');
        $data['updated_by'] = auth()->id();

        $penduduk->update($data);

        $this->logActivity('UPDATE', $penduduk->id);

        return redirect()->route('penduduk.index')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy(Penduduk $penduduk)
    {
        $id = $penduduk->id; 
        $penduduk->delete();
        $this->logActivity('DELETE', $id);
        return redirect()->route('penduduk.index')->with('success', 'Data Penduduk Berhasil Dihapus!');
    }

    public function updateStatus(Request $request, $id)
    {
        $penduduk = Penduduk::findOrFail($id);
        $data = [
            'status' => $request->status,
            'updated_by' => auth()->id()
        ];

        $action = 'UPDATE_STATUS'; 
        if ($request->status == 'ditolak') {
            $request->validate(['keterangan' => 'required|string']);
            $data['keterangan'] = $request->keterangan;
            $action = 'REJECT'; 
        } else if ($request->status == 'valid') {
            $data['keterangan'] = null; 
            $action = 'VALIDATE';
        }

        $penduduk->update($data);
        $this->logActivity($action, $penduduk->id);

        $msg = $request->status == 'valid' ? 'Data berhasil Divalidasi!' : 'Data berhasil Ditolak!';
        return redirect()->back()->with('success', $msg);
    }

    public function ajukan(Request $request, $id)
    {
        $penduduk = Penduduk::findOrFail($id);
        
        $request->validate([
            'keterangan' => 'required|string|max:255',
            'jenis_pengajuan' => 'required|in:pengajuan_hapus,pengajuan_edit'
        ]);

        $penduduk->update([
            'status' => $request->jenis_pengajuan,
            'keterangan' => $request->keterangan,
            'updated_by' => auth()->id()
        ]);

        $action = ($request->jenis_pengajuan == 'pengajuan_edit') ? 'REQUEST_EDIT' : 'REQUEST_DELETE';
        $this->logActivity($action, $penduduk->id);

        return redirect()->back()->with('success', 'Pengajuan berhasil dikirim ke RW/Dukuh!');
    }

    // --- FITUR EXPORT ---

    private function getFilteredPenduduk()
    {
        $user = auth()->user();
        $query = Penduduk::query();

        if ($user->role == 'rt') {
            $query->where('no_rt', $user->no_rt);
        }
        
        if ($user->role == 'rw') {
            $query->where('no_rw', $user->no_rw);
        }

        // --- UPDATE SORTING EXPORT (SAMA DENGAN INDEX) ---
        // Agar hasil export juga rapi hierarkinya
        $query->orderBy('no_rw', 'asc')
              ->orderBy('no_rt', 'asc')
              ->orderBy('no_kk', 'asc') // Group KK
              ->orderByRaw("
                CASE 
                    WHEN status_dalam_kk = 'kepala_keluarga' THEN 1
                    WHEN status_dalam_kk = 'istri' THEN 2
                    WHEN status_dalam_kk = 'anak' THEN 3
                    WHEN status_dalam_kk = 'famili_lain' THEN 4
                    ELSE 5 
                END ASC
              ")
              ->orderBy('tgl_lahir', 'asc'); // Urutkan anak berdasarkan umur

        return $query->get();
    }

    public function exportPDF()
    {
        $penduduks = $this->getFilteredPenduduk();
        
        // AMBIL DATA PEJABAT (KEPALA DUKUH) YANG AKTIF
        // Pastikan di database tabel pejabats ada yang jabatannya 'Kepala Dukuh' dan status_aktif = 1
        $pejabat = Pejabat::where('jabatan', 'Kepala Dukuh')
                          ->where('status_aktif', true)
                          ->first();
        
        // Kirim variabel $pejabat ke view
        $pdf = Pdf::loadView('penduduk.pdf_export', compact('penduduks', 'pejabat'))
                  ->setPaper('legal', 'landscape'); 
        
        return $pdf->stream('laporan_data_penduduk.pdf');
    }
    // --- FITUR EXPORT EXCEL ---

    public function exportExcel()
    {
        // Pastikan Anda sudah import: use App\Exports\PendudukExport;
        // Pastikan Anda sudah import: use Maatwebsite\Excel\Facades\Excel;
        
        $data = $this->getFilteredPenduduk();
        return Excel::download(new PendudukExport($data), 'data_penduduk_genjahan.xlsx');
    }
}