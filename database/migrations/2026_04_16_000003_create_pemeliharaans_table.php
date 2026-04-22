<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemeliharaans', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_pemeliharaan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemeliharaans');
    }
};
