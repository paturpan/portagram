<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nipp')->nullable()->after('email');
            $table->string('realname')->nullable()->after('nipp');
            $table->string('handphone')->nullable()->after('password');
            $table->enum('role_akses', ['user_portgram', 'admin_teknik', 'superadmin', 'master_allaccess'])
                ->default('user_portgram')
                ->after('handphone');
            $table->string('api_token', 80)->nullable()->unique()->after('remember_token');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nipp', 'realname', 'handphone', 'role_akses', 'api_token']);
        });
    }
};
