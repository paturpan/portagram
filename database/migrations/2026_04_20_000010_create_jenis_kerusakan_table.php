<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_kerusakan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_jenis_kerusakan');
            $table->timestamps();
        });
        // Tambah relasi ke posting_laporan_kerusakan
        Schema::table('posting_laporan_kerusakan', function (Blueprint $table) {
            $table->foreignId('id_jenis_kerusakan')->nullable()->constrained('jenis_kerusakan')->nullOnDelete()->after('id_bidang');
            $table->date('tanggal_perawatan_selesai')->nullable()->after('nominal_biaya');
        });
    }

    public function down(): void
    {
        Schema::table('posting_laporan_kerusakan', function (Blueprint $table) {
            $table->dropForeign(['id_jenis_kerusakan']);
            $table->dropColumn(['id_jenis_kerusakan', 'tanggal_perawatan_selesai']);
        });
        Schema::dropIfExists('jenis_kerusakan');
    }
};
