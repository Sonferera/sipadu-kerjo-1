<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Kita ubah kolom ENUM untuk menambah status baru
        DB::statement("ALTER TABLE penduduks MODIFY COLUMN status ENUM('pending', 'valid', 'ditolak', 'pengajuan_hapus', 'pengajuan_edit') DEFAULT 'pending'");
    }

    public function down(): void
    {
        // Kembalikan ke semula jika rollback
        DB::statement("ALTER TABLE penduduks MODIFY COLUMN status ENUM('pending', 'valid', 'ditolak') DEFAULT 'pending'");
    }
};