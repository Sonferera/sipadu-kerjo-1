<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penduduks', function (Blueprint $table) {
            // Kita letakkan setelah jenis kelamin biar rapi
            // Default wajib 'tetap'
            $table->enum('status_penduduk', ['tetap', 'sementara', 'pindah', 'meninggal'])
                  ->default('tetap')
                  ->after('jenis_kelamin');
        });
    }

    public function down(): void
    {
        Schema::table('penduduks', function (Blueprint $table) {
            $table->dropColumn('status_penduduk');
        });
    }
};