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
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            
            // --- KOLOM YANG SEBELUMNYA HILANG ---
            $table->unsignedBigInteger('user_id'); // Siapa pelakunya
            $table->string('role');                // Role saat itu (RT/RW)
            $table->string('action');              // CREATE, UPDATE, dll
            $table->unsignedBigInteger('target_id'); // ID Data Penduduk yg diubah
            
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
        Schema::dropIfExists('activity_logs');
    }
};