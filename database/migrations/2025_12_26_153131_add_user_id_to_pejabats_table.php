<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pejabats', function (Blueprint $table) {
            // CEK DULU: Jika kolom belum ada, baru buat.
            if (!Schema::hasColumn('pejabats', 'user_id')) {
                $table->foreignId('user_id')
                      ->nullable()
                      ->after('id')
                      ->constrained('users')
                      ->onDelete('cascade');
            }
        });
    }

    public function down()
    {
        Schema::table('pejabats', function (Blueprint $table) {
            if (Schema::hasColumn('pejabats', 'user_id')) {
                // Drop foreign key dulu (nama default biasanya pejabats_user_id_foreign)
                // Kita bungkus try catch agar aman jika constraint tidak ketemu
                try {
                    $table->dropForeign(['user_id']);
                } catch (\Exception $e) {}
                
                $table->dropColumn('user_id');
            }
        });
    }
};