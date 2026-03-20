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
        Schema::table('pejabats', function (Blueprint $table) {
            $table->string('no_rt', 3)->nullable()->after('jabatan');
            $table->string('no_rw', 3)->nullable()->after('no_rt');
        });
    }

    public function down(): void
    {
        Schema::table('pejabats', function (Blueprint $table) {
            $table->dropColumn(['no_rt', 'no_rw']);
        });
    }
};
