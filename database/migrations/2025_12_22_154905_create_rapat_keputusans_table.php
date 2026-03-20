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
    Schema::create('rapat_keputusans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('notulen_id')->constrained('rapat_notulens')->onDelete('cascade');
        
        // Nomor hanya diisi saat Finalisasi oleh Dukuh
        $table->string('nomor_keputusan')->nullable(); 
        
        $table->text('isi_keputusan');
        $table->enum('status', ['Berlaku', 'Dicabut', 'Dilaksanakan'])->default('Berlaku');
        $table->text('keterangan_tindak_lanjut')->nullable();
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
        Schema::dropIfExists('rapat_keputusans');
    }
};
