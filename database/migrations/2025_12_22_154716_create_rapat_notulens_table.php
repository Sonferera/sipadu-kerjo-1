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
    Schema::create('rapat_notulens', function (Blueprint $table) {
        $table->id();
        $table->string('uuid')->unique(); // Untuk keamanan URL cetak
        $table->date('tanggal');
        $table->time('waktu_mulai');
        $table->time('waktu_selesai')->nullable();
        $table->string('tempat');
        $table->enum('jenis_rapat', ['Rutin', 'Insidentil', 'Musyawarah Dusun']);
        $table->string('agenda_utama');
        
        // Pimpinan & Notulis (String saja agar fleksibel historinya)
        $table->string('pimpinan_rapat'); 
        $table->string('notulis');

        $table->longText('isi_pembahasan'); // Rich Text Editor
        
        // Status & Validasi
        $table->enum('status', ['draft', 'final'])->default('draft');
        $table->unsignedBigInteger('created_by'); // RW (Pembuat Draft)
        $table->unsignedBigInteger('approved_by')->nullable(); // Dukuh (Pengesah)
        $table->timestamp('approved_at')->nullable();
        
        $table->timestamps();
        $table->softDeletes();
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('rapat_notulens');
    }
};
