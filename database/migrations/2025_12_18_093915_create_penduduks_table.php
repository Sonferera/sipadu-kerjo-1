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
    public function up(): void
    {
        Schema::create('penduduks', function (Blueprint $table) {
            $table->id();
            
            // --- DATA PENDUDUK ---
            $table->string('nik', 16)->unique(); // NIK wajib unik, max 16 angka
            $table->string('nama');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('tempat_lahir')->nullable();
            $table->date('tgl_lahir')->nullable();
            $table->string('agama')->nullable();
            $table->string('pekerjaan')->nullable();
            
            // --- LOKASI (Penting untuk filter per RT) ---
            $table->string('no_rt', 3); // Contoh: 01
            $table->string('no_rw', 3); // Contoh: 02
            
            $table->timestamps(); // Mencatat kapan dibuat & diedit
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('penduduks');
    }
};
