<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penduduks', function (Blueprint $table) {
            // Kolom status: pilihannya pending, valid, atau ditolak. Defaultnya pending.
            $table->enum('status', ['pending', 'valid', 'ditolak'])->default('pending')->after('no_rw');
            
            // Kolom keterangan: untuk menulis alasan kenapa data ditolak (opsional)
            $table->string('keterangan')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('penduduks', function (Blueprint $table) {
            $table->dropColumn(['status', 'keterangan']);
        });
    }
};