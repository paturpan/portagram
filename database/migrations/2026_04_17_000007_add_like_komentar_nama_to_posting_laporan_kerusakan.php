<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posting_laporan_kerusakan', function (Blueprint $table) {
            $table->unsignedBigInteger('id_user_posting')->after('user_id');
            $table->integer('jumlah_like')->default(0)->after('id_user_posting');
            $table->integer('jumlah_komentar')->default(0)->after('jumlah_like');
            $table->string('nama')->nullable()->after('jumlah_komentar');
        });
    }

    public function down(): void
    {
        Schema::table('posting_laporan_kerusakan', function (Blueprint $table) {
            $table->dropColumn(['id_user_posting', 'jumlah_like', 'jumlah_komentar', 'nama']);
        });
    }
};
