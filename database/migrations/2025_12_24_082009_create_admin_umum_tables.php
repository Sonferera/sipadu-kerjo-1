<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdminUmumTables extends Migration
{
    public function up()
    {
        // 1. TABEL BUKU TAMU
        Schema::create('buku_tamus', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->time('jam')->nullable();
            $table->string('nama');
            $table->string('instansi')->nullable(); // Asal (Misal: Kec. Ponjong / Polsek)
            $table->string('jabatan')->nullable();
            $table->text('keperluan');
            $table->string('penerima'); // Perangkat dusun yang menemui
            $table->timestamps();
        });

        // 2. TABEL BUKU INVENTARIS (ASET)
        Schema::create('buku_inventaris', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang'); // Kursi, Laptop, Tenda
            $table->string('kode_barang')->nullable(); // Opsional
            $table->string('asal_barang'); // APBDes / Hibah / Swadaya
            $table->date('tanggal_perolehan');
            $table->integer('jumlah');
            $table->enum('kondisi', ['Baik', 'Rusak Ringan', 'Rusak Berat']);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('buku_inventaris');
        Schema::dropIfExists('buku_tamus');
    }
}