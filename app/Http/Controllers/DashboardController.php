<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penduduk;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
   public function index()
{
    $user = Auth::user();
    $query = Penduduk::query();

    // 1. FILTER WILAYAH
    if ($user->role == 'rt') {
        $rt = $user->no_rt ?? '01'; 
        $rw = $user->no_rw ?? '01';
        $query->where('no_rt', $rt)->where('no_rw', $rw);
    } 
    elseif ($user->role == 'rw') {
        $rw = $user->no_rw ?? '01';
        $query->where('no_rw', $rw);
    }

    // 2. QUERY DASAR (AKTIF)
    $queryAktif = (clone $query)->whereIn('status_penduduk', ['tetap', 'sementara']);

    // 3. STATISTIK UTAMA
    $total_aktif = (clone $queryAktif)->count();
    $total_laki = (clone $queryAktif)->where('jenis_kelamin', 'LIKE', 'L%')->count();
    $total_perempuan = (clone $queryAktif)->where('jenis_kelamin', 'LIKE', 'P%')->count();
    
    // Detail Status
    $tetap = (clone $query)->where('status_penduduk', 'tetap')->count();
    $sementara = (clone $query)->where('status_penduduk', 'sementara')->count();
    $pindah = (clone $query)->where('status_penduduk', 'pindah')->count();
    $meninggal = (clone $query)->where('status_penduduk', 'meninggal')->count();

    $total_kk = (clone $queryAktif)->where('is_kepala_keluarga', true)->count();
    $total_data = (clone $query)->count();

    // 4. STATISTIK USIA (PERBAIKAN DI SINI)
    $penduduk_all = (clone $queryAktif)->get(); 

    $usia_anak = $penduduk_all->filter(function ($p) {
        return \Carbon\Carbon::parse($p->tgl_lahir)->age <= 12;
    })->count();

    $usia_remaja = $penduduk_all->filter(function ($p) {
        $umur = \Carbon\Carbon::parse($p->tgl_lahir)->age;
        return $umur >= 13 && $umur <= 18;
    })->count();

    $usia_dewasa = $penduduk_all->filter(function ($p) {
        $umur = \Carbon\Carbon::parse($p->tgl_lahir)->age;
        return $umur >= 19 && $umur <= 59;
    })->count();

    $usia_lansia = $penduduk_all->filter(function ($p) {
        return \Carbon\Carbon::parse($p->tgl_lahir)->age >= 60;
    })->count();

    // 5. CHART DATA
    // Chart Bulanan
    $data_bulan = (clone $query)
        ->selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
        ->whereYear('created_at', date('Y'))
        ->groupBy('bulan')
        ->pluck('total', 'bulan')
        ->toArray();

    $chart_bulan = [];
    for ($i = 1; $i <= 12; $i++) {
        $chart_bulan[] = $data_bulan[$i] ?? 0;
    }

    // Chart Tahunan
    $data_tahun = (clone $query)
        ->selectRaw('YEAR(created_at) as tahun, COUNT(*) as total')
        ->whereYear('created_at', '>=', date('Y') - 4)
        ->groupBy('tahun')
        ->orderBy('tahun', 'ASC')
        ->pluck('total', 'tahun')
        ->toArray();
    
    $chart_tahun_labels = array_keys($data_tahun);
    $chart_tahun_values = array_values($data_tahun);

    return view('dashboard', compact(
        'total_kk', 'total_aktif', 'total_laki', 'total_perempuan',
        'tetap', 'sementara', 'pindah', 'meninggal', 'total_data',
        'usia_anak', 'usia_remaja', 'usia_dewasa', 'usia_lansia',
        'chart_bulan', 'chart_tahun_labels', 'chart_tahun_values'
    ));
}
}