<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posting_laporan_kerusakan', function (Blueprint $table) {
            $table->dropForeign(['id_pemeliharaan']);
            $table->dropForeign(['id_bidang']);
        });

        DB::statement('ALTER TABLE posting_laporan_kerusakan MODIFY COLUMN id_pemeliharaan BIGINT UNSIGNED NULL');
        DB::statement('ALTER TABLE posting_laporan_kerusakan MODIFY COLUMN id_bidang BIGINT UNSIGNED NULL');

        Schema::table('posting_laporan_kerusakan', function (Blueprint $table) {
            $table->foreign('id_pemeliharaan')->references('id')->on('pemeliharaans')->nullOnDelete();
            $table->foreign('id_bidang')->references('id')->on('bidangs')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('posting_laporan_kerusakan', function (Blueprint $table) {
            $table->dropForeign(['id_pemeliharaan']);
            $table->dropForeign(['id_bidang']);
        });

        DB::statement('ALTER TABLE posting_laporan_kerusakan MODIFY COLUMN id_pemeliharaan BIGINT UNSIGNED NOT NULL');
        DB::statement('ALTER TABLE posting_laporan_kerusakan MODIFY COLUMN id_bidang BIGINT UNSIGNED NOT NULL');

        Schema::table('posting_laporan_kerusakan', function (Blueprint $table) {
            $table->foreign('id_pemeliharaan')->references('id')->on('pemeliharaans')->cascadeOnDelete();
            $table->foreign('id_bidang')->references('id')->on('bidangs')->cascadeOnDelete();
        });
    }
};
