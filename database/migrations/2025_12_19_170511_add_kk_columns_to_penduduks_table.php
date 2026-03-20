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
    Schema::table('penduduks', function (Blueprint $table) {
        $table->string('no_kk', 16)->nullable()->after('nik')->index(); // Index biar pencarian cepat
        $table->string('status_dalam_kk')->nullable()->after('jenis_kelamin'); // Kepala, Istri, Anak, dll
        $table->boolean('is_kepala_keluarga')->default(false)->after('status_dalam_kk');
    });
}

public function down(): void
{
    Schema::table('penduduks', function (Blueprint $table) {
        $table->dropColumn(['no_kk', 'status_dalam_kk', 'is_kepala_keluarga']);
    });
}
};
