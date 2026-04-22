<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posting_laporan_kerusakan', function (Blueprint $table) {
            $table->id();
            $table->text('keterangan_posting');
            $table->string('posting_image')->nullable();
            $table->string('posting_vidio')->nullable();
            $table->foreignId('id_lokasi')->constrained('lokasis')->cascadeOnDelete();
            $table->foreignId('id_pemeliharaan')->constrained('pemeliharaans')->cascadeOnDelete();
            $table->foreignId('id_bidang')->constrained('bidangs')->cascadeOnDelete();
            $table->decimal('nominal_biaya', 12, 2)->nullable();
            $table->enum('status_laporan', ['menunggu', 'diproses', 'selesai'])->default('menunggu');
            $table->timestamp('create_date')->useCurrent();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posting_laporan_kerusakan');
    }
};
