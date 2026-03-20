<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BukuTamu;
use App\Models\BukuInventaris;
use Barryvdh\DomPDF\Facade\Pdf; // Untuk cetak nanti

class AdminUmumController extends Controller
{
    // --- BAGIAN 1: BUKU TAMU ---

    public function indexTamu()
    {
        $tamus = BukuTamu::latest()->get();
        return view('admin_umum.tamu_index', compact('tamus'));
    }

    public function storeTamu(Request $request)
    {
        $request->validate(['nama' => 'required', 'keperluan' => 'required']);
        BukuTamu::create($request->all());
        return back()->with('success', 'Tamu berhasil dicatat.');
    }

    public function destroyTamu($id)
    {
        BukuTamu::findOrFail($id)->delete();
        return back()->with('success', 'Data tamu dihapus.');
    }

    // --- BAGIAN 2: BUKU INVENTARIS ---

    public function indexInventaris()
    {
        $barangs = BukuInventaris::all();
        return view('admin_umum.inventaris_index', compact('barangs'));
    }

    public function storeInventaris(Request $request)
    {
        $request->validate(['nama_barang' => 'required', 'jumlah' => 'required']);
        BukuInventaris::create($request->all());
        return back()->with('success', 'Inventaris berhasil ditambahkan.');
    }

    public function updateInventaris(Request $request, $id)
    {
        $barang = BukuInventaris::findOrFail($id);
        $barang->update($request->all());
        return back()->with('success', 'Kondisi/Data barang diperbarui.');
    }

    public function destroyInventaris($id)
    {
        BukuInventaris::findOrFail($id)->delete();
        return back()->with('success', 'Barang dihapus dari inventaris.');
    }
}