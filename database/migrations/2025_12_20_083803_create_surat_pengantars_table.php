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
            Schema::create('surat_pengantars', function (Blueprint $table) {
                $table->id();

                // Relasi ke warga yang minta surat
                $table->foreignId('penduduk_id')->constrained('penduduks')->onDelete('cascade');

                // Detail Surat
                $table->string('jenis_surat'); // Contoh: 'pengantar_ktp', 'sktm', 'skck'
                $table->text('keterangan')->nullable(); // Keperluan spesifik
                $table->string('no_surat')->nullable(); // Diisi nanti saat di-ACC RW

                // Workflow Status
                $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending');
                $table->text('alasan_penolakan')->nullable(); // Jika ditolak RW

                // Audit Trail
                $table->unsignedBigInteger('created_by')->nullable(); // Siapa yang input (RT)
                $table->unsignedBigInteger('updated_by')->nullable(); // Siapa yang ACC (RW/Dukuh)

                $table->timestamps();
            });
        }

        public function down()
        {
            Schema::dropIfExists('surat_pengantars');
        }
};
