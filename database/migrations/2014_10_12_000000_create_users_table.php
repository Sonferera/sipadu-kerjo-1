<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            
            // PERUBAHAN PENTING: Ganti 'email' menjadi 'username'
            // Seeder menggunakan 'rt01', 'admin' (bukan format email)
            $table->string('username')->unique(); 
            
            $table->string('password');
            
            // Kolom tambahan untuk SIPADU
            $table->string('role')->default('warga'); // admin, rw, rt, warga
            $table->string('no_rt')->nullable();
            $table->string('no_rw')->nullable();
            
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
};