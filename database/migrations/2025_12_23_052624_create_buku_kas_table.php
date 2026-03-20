<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('buku_kas', function (Blueprint $table) {
        $table->id();
        $table->date('tanggal');
        $table->string('uraian'); // Contoh: "Iuran Warga RT 01", "Beli Semen"
        $table->enum('jenis', ['masuk', 'keluar']);
        $table->bigInteger('nominal'); // Gunakan BigInt (Rupiah tanpa koma)
        
        // Kategori sederhana untuk filter laporan
        $table->enum('kategori', ['operasional', 'pembangunan', 'sosial', 'lainnya'])->default('lainnya');
        
        $table->string('bukti_transaksi')->nullable(); // Path foto bon/nota
        
        // Workflow Penguncian
        $table->enum('status', ['draft', 'final'])->default('draft');
        $table->unsignedBigInteger('created_by'); // RW (Bendahara)
        $table->unsignedBigInteger('approved_by')->nullable(); // Dukuh
        $table->timestamp('approved_at')->nullable();

        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('buku_kas');
    }
};
