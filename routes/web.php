<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PendudukController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\SuratMasukController;
use App\Http\Controllers\EkspedisiController;
use App\Http\Controllers\PejabatController;
use App\Http\Controllers\Auth\ForgotPasswordController; // <--- PENTING: Import ini ditambahkan
use App\Models\User;
use App\Models\Pejabat;
use App\Http\Controllers\BackupController; // <--- WAJIB TAMBAH INI


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. HALAMAN DEPAN (Bisa diakses siapa saja)
Route::get('/', function () {
    return redirect()->route('login');
});

// --- TAMBAHAN: ROUTE LUPA PASSWORD (MANUAL) ---
// Ditaruh di sini agar bisa diakses tanpa login (Guest)
Route::middleware('guest')->group(function () {
    // 1. Minta Link (Input Email)
    Route::get('forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])
                ->name('password.request');

    // 2. Kirim Email
    Route::post('forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])
                ->name('password.email');

    // 3. Form Reset (Dari Klik Link Email)
    Route::get('reset-password/{token}/{email}', [ForgotPasswordController::class, 'showResetForm'])
                ->name('password.reset');

    // 4. Proses Simpan Password Baru (CUSTOM NAME)
    Route::post('reset-password', [ForgotPasswordController::class, 'submitResetPassword'])
                ->name('password.update.proses');

    
});


// 2. DASHBOARD REDIRECTOR (Wajib Login)
Route::get('/dashboard', function () {
    $role = auth()->user()->role; 
    return redirect()->route('dashboard.' . $role);
})->middleware(['auth', 'verified'])->name('dashboard');


// 3. GROUP UTAMA (SEMUA FITUR APLIKASI)
// Semua route di dalam sini WAJIB LOGIN dulu.
Route::middleware(['auth', 'verified'])->group(function () {

    // --- A. DASHBOARD PER ROLE ---
    Route::middleware(['role:rt'])->get('/dashboard/rt', [DashboardController::class, 'index'])->name('dashboard.rt');
    Route::middleware(['role:rw'])->get('/dashboard/rw', [DashboardController::class, 'index'])->name('dashboard.rw');
    Route::middleware(['role:dukuh'])->get('/dashboard/dukuh', [DashboardController::class, 'index'])->name('dashboard.dukuh');
    Route::middleware(['role:admin'])->get('/dashboard/admin', [DashboardController::class, 'index'])->name('dashboard.admin');
    Route::get('/dashboard/warga', [DashboardController::class, 'index'])->name('dashboard.warga');
    
    // Jika login sebagai bendahara, langsung lempar ke halaman KAS (bypass dashboard)
    Route::middleware(['role:bendahara'])->get('/dashboard/bendahara', function() {
        return redirect()->route('kas.index');
    })->name('dashboard.bendahara');
    
    // --- B. MODUL PENDUDUK ---
    Route::resource('penduduk', PendudukController::class);
    Route::post('/penduduk/{id}/status', [PendudukController::class, 'updateStatus'])->name('penduduk.updateStatus');
    Route::post('/penduduk/{id}/ajukan', [PendudukController::class, 'ajukan'])->name('penduduk.ajukan');

    // --- C. MODUL SURAT MENYURAT ---
    Route::post('surat/{id}/status', [SuratController::class, 'updateStatus'])->name('surat.updateStatus');
    Route::post('surat/{id}/usulan', [SuratController::class, 'simpanUsulan'])->name('surat.simpanUsulan');
    Route::post('surat/{id}/restore', [SuratController::class, 'restore'])->name('surat.restore');
    
    // Route Cetak Surat
    Route::get('surat/cetak-pdf/{id}', [SuratController::class, 'cetakPDF'])->name('surat.cetakPDF');
    Route::get('surat/cetak-draft/{id}', [SuratController::class, 'cetakDraft'])->name('surat.cetakDraft');
    Route::resource('surat', SuratController::class);


    // --- D. MODUL SURAT MASUK (AGENDA) ---
    Route::resource('surat-masuk', SuratMasukController::class)->only(['index', 'create', 'store']);
    Route::get('surat-masuk/{id}/download', [SuratMasukController::class, 'download'])->name('surat-masuk.download');
    Route::get('surat-masuk/{id}/preview', [SuratMasukController::class, 'preview'])->name('surat-masuk.preview');

    // --- E. MODUL EKSPEDISI (REKAP) ---
    Route::get('ekspedisi', [EkspedisiController::class, 'index'])->name('ekspedisi.index');
    Route::get('ekspedisi/cetak', [EkspedisiController::class, 'cetakPDF'])->name('ekspedisi.cetak');

    // --- F. MODUL MASTER DATA PEJABAT ---
    Route::resource('pejabat', PejabatController::class)->except(['create', 'edit', 'show']);
    Route::post('pejabat/{id}/aktifkan', [PejabatController::class, 'toggleAktif'])->name('pejabat.aktifkan');

    // --- G. PROFILE USER ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- MODULE RAPAT & KEPUTUSAN ---
    // Tambah Peserta
    Route::post('rapat/{id}/peserta', [App\Http\Controllers\RapatController::class, 'storePeserta'])->name('rapat.peserta.store');
    Route::delete('rapat/peserta/{id_peserta}', [App\Http\Controllers\RapatController::class, 'deletePeserta'])->name('rapat.peserta.delete');
    
    // Tambah Keputusan
    Route::post('rapat/{id}/keputusan', [App\Http\Controllers\RapatController::class, 'storeKeputusan'])->name('rapat.keputusan.store');
    Route::delete('rapat/keputusan/{id_keputusan}', [App\Http\Controllers\RapatController::class, 'deleteKeputusan'])->name('rapat.keputusan.delete');

    // Finalisasi & Cetak
    Route::post('rapat/{id}/finalize', [App\Http\Controllers\RapatController::class, 'finalize'])->name('rapat.finalize');
    Route::get('rapat/{uuid}/cetak', [App\Http\Controllers\RapatController::class, 'cetakNotulen'])->name('rapat.cetak');

    // Resource Utama Rapat
    Route::resource('rapat', App\Http\Controllers\RapatController::class);

    // --- MODULE BUKU KAS DUSUN ---
    Route::get('kas', [App\Http\Controllers\KasController::class, 'index'])->name('kas.index');
    Route::post('kas', [App\Http\Controllers\KasController::class, 'store'])->name('kas.store');
    Route::post('kas/tutup-buku', [App\Http\Controllers\KasController::class, 'tutupBuku'])->name('kas.tutup-buku');
    Route::get('kas/cetak', [App\Http\Controllers\KasController::class, 'cetakLaporan'])->name('kas.cetak');
    Route::get('kas/{id}/edit', [App\Http\Controllers\KasController::class, 'edit'])->name('kas.edit');
    Route::put('kas/{id}', [App\Http\Controllers\KasController::class, 'update'])->name('kas.update');
    Route::delete('kas/{id}', [App\Http\Controllers\KasController::class, 'destroy'])->name('kas.destroy');
    Route::post('kas/buka-buku', [App\Http\Controllers\KasController::class, 'bukaBuku'])->name('kas.buka-buku');

    // --- MODUL 4.7A: BUKU TAMU & INVENTARIS ---
    
    // Buku Tamu
    Route::get('buku-tamu', [App\Http\Controllers\AdminUmumController::class, 'indexTamu'])->name('tamu.index');
    Route::post('buku-tamu', [App\Http\Controllers\AdminUmumController::class, 'storeTamu'])->name('tamu.store');
    Route::delete('buku-tamu/{id}', [App\Http\Controllers\AdminUmumController::class, 'destroyTamu'])->name('tamu.destroy');

    // Buku Inventaris
    Route::get('inventaris', [App\Http\Controllers\AdminUmumController::class, 'indexInventaris'])->name('inventaris.index');
    Route::post('inventaris', [App\Http\Controllers\AdminUmumController::class, 'storeInventaris'])->name('inventaris.store');
    Route::put('inventaris/{id}', [App\Http\Controllers\AdminUmumController::class, 'updateInventaris'])->name('inventaris.update');
    Route::delete('inventaris/{id}', [App\Http\Controllers\AdminUmumController::class, 'destroyInventaris'])->name('inventaris.destroy');

    // Export Data Penduduk
    Route::get('penduduk/export/excel', [App\Http\Controllers\PendudukController::class, 'exportExcel'])->name('penduduk.export.excel');
    Route::get('penduduk/export/pdf', [App\Http\Controllers\PendudukController::class, 'exportPDF'])->name('penduduk.export.pdf');

    // Sync Pejabat (Utility)
    Route::get('/sync-pejabat', function () {
        $users = User::whereIn('role', ['rt','rw','admin'])->get();
        foreach ($users as $user) {
            Pejabat::firstOrCreate([
                'user_id' => $user->id
            ], [
                'nama' => $user->name,
                'jabatan' => ucfirst($user->role),
                'status_aktif' => true,
            ]);
        }
        return 'Sinkron selesai';
    });

    // // TAMBAHKAN INI:
    Route::get('/backup/download', [BackupController::class, 'downloadDb'])->name('backup.download');

});

require __DIR__.'/auth.php';