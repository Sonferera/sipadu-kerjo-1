<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('penduduks', function (Blueprint $table) {
            // Menghapus aturan UNIQUE pada kolom nik
            // Syntax: $table->dropUnique(['nama_kolom']);
            $table->dropUnique(['nik']); 
        });
    }

    public function down()
    {
        Schema::table('penduduks', function (Blueprint $table) {
            // Mengembalikan aturan UNIQUE (jika di-rollback)
            $table->unique('nik');
        });
    }
};