<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('posting_laporan_kerusakan', function (Blueprint $table) {
            $table->unsignedBigInteger('id_user_posting')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('posting_laporan_kerusakan', function (Blueprint $table) {
            $table->unsignedBigInteger('id_user_posting')->nullable(false)->change();
        });
    }
};
