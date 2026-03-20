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
    Schema::create('surat_masuks', function (Blueprint $table) {
        $table->id();
        $table->date('tanggal_surat'); // Tanggal yang tertera di surat
        $table->string('nomor_surat');
        $table->string('asal_surat');  // Instansi pengirim
        $table->string('perihal');
        $table->string('file_surat');  // Path file (PDF/JPG)
        $table->text('keterangan')->nullable();

        $table->unsignedBigInteger('created_by'); // Siapa yang input (RW/Dukuh)
        $table->timestamps();
    });
    }

    public function down()
    {
        Schema::dropIfExists('surat_masuks');
    }
    };
