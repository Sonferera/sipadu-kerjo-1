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
    Schema::table('pejabats', function (Blueprint $table) {
        $table->foreignId('user_id')
              ->nullable()
              ->constrained()
              ->onDelete('cascade');
    });
}

public function down()
{
    Schema::table('pejabats', function (Blueprint $table) {
        $table->dropForeign(['user_id']);
        $table->dropColumn('user_id');
    });
}

};
