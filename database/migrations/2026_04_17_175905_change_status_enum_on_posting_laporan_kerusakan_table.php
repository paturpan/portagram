<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('posting_laporan_kerusakan', function (Blueprint $table) {
            $table->enum('status_laporan', ['inbox', 'process', 'worked','done','report'])->change();
        });
    }

    public function down()
    {
        Schema::table('posting_laporan_kerusakan', function (Blueprint $table) {
            $table->enum('status_laporan', ['menunggu', 'diproses','selesai'])->change();
        });
    }
};
