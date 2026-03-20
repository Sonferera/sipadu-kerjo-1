<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDetailsToPenduduksTable extends Migration
{
    public function up()
{
    Schema::table('penduduks', function (Blueprint $table) {

        if (!Schema::hasColumn('penduduks', 'pendidikan_terakhir')) {
            $table->string('pendidikan_terakhir')->nullable();
        }

        if (!Schema::hasColumn('penduduks', 'agama')) {
            $table->string('agama')->nullable();
        }

        if (!Schema::hasColumn('penduduks', 'kewarganegaraan')) {
            $table->string('kewarganegaraan')->default('WNI');
        }

        if (!Schema::hasColumn('penduduks', 'alamat_lengkap')) {
            $table->string('alamat_lengkap')->nullable();
        }

        if (!Schema::hasColumn('penduduks', 'tanggal_tinggal')) {
            $table->date('tanggal_tinggal')->nullable();
        }

        if (!Schema::hasColumn('penduduks', 'keterangan')) {
            $table->text('keterangan')->nullable();
        }

    });
}


    public function down()
    {
        Schema::table('penduduks', function (Blueprint $table) {
            $table->dropColumn([
                'pendidikan_terakhir',
                'agama',
                'kewarganegaraan',
                'alamat_lengkap',
                'tanggal_tinggal',
                'keterangan',
            ]);
        });
    }
}
