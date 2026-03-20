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
    Schema::create('rapat_pesertas', function (Blueprint $table) {
        $table->id();
        $table->foreignId('notulen_id')->constrained('rapat_notulens')->onDelete('cascade');
        $table->string('nama');
        $table->string('jabatan')->default('Warga'); // Ketua RT, Tokoh Agama, dll
        $table->string('alamat')->nullable(); // Opsional, RT/RW
        $table->enum('status_kehadiran', ['Hadir', 'Izin', 'Sakit', 'Alpha'])->default('Hadir');
        $table->string('keterangan')->nullable();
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
        Schema::dropIfExists('rapat_pesertas');
    }
};
