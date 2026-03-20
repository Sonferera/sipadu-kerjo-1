<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('penduduks', function (Blueprint $table) {
            
            // 1. Cek & Buat Kolom Satu Per Satu (Tanpa urutan 'after' biar aman)
            
            if (!Schema::hasColumn('penduduks', 'tempat_lahir')) {
                $table->string('tempat_lahir')->nullable();
            }
            if (!Schema::hasColumn('penduduks', 'tgl_lahir')) {
                $table->date('tgl_lahir')->nullable();
            }
            if (!Schema::hasColumn('penduduks', 'pendidikan_terakhir')) {
                $table->string('pendidikan_terakhir')->nullable();
            }
            if (!Schema::hasColumn('penduduks', 'pekerjaan')) {
                $table->string('pekerjaan')->nullable();
            }
            if (!Schema::hasColumn('penduduks', 'agama')) {
                $table->string('agama')->nullable();
            }
            if (!Schema::hasColumn('penduduks', 'kewarganegaraan')) {
                $table->string('kewarganegaraan')->default('WNI');
            }
            if (!Schema::hasColumn('penduduks', 'status_perkawinan')) {
                $table->string('status_perkawinan')->nullable();
            }
            if (!Schema::hasColumn('penduduks', 'alamat_lengkap')) {
                $table->string('alamat_lengkap')->nullable();
            }

            // INI YANG TADI ERROR. SEKARANG KITA PERBAIKI.
            // Kita pakai patokan 'status_dalam_kk' (sesuai database Anda)
            // ATAU kita biarkan tanpa 'after' agar otomatis ditaruh di belakang.
            
            if (!Schema::hasColumn('penduduks', 'tanggal_tinggal')) {
                if (Schema::hasColumn('penduduks', 'status_dalam_kk')) {
                    $table->date('tanggal_tinggal')->nullable()->after('status_dalam_kk');
                } else {
                    $table->date('tanggal_tinggal')->nullable(); // Fallback jika kolom tidak ketemu
                }
            }

            if (!Schema::hasColumn('penduduks', 'keterangan')) {
                $table->text('keterangan')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('penduduks', function (Blueprint $table) {
            // Kosongkan untuk safety
        });
    }
};