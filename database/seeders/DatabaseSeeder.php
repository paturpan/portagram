<?php

namespace Database\Seeders;

use App\Models\Bidang;
use App\Models\Lokasi;
use App\Models\Pemeliharaan;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Lokasi::insert([
            ['nama_lokasi' => 'Area Pintu Masuk'],
            ['nama_lokasi' => 'Dermaga Utama'],
            ['nama_lokasi' => 'Gudang Kontainer'],
        ]);

        Pemeliharaan::insert([
            ['jenis_pemeliharaan' => 'Pengecekan Rutin'],
            ['jenis_pemeliharaan' => 'Perbaikan Struktur'],
            ['jenis_pemeliharaan' => 'Pembersihan Drainase'],
        ]);

        Bidang::insert([
            ['nama_bidang' => 'Teknik'],
            ['nama_bidang' => 'Operasional'],
            ['nama_bidang' => 'Keselamatan'],
        ]);

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        User::create([
            'name' => 'Admin Portagram',
            'email' => 'admin@portagram.local',
            'password' => Hash::make('password'),
            'nipp' => 'ADMIN001',
            'realname' => 'Admin Portagram',
            'handphone' => '081234567890',
            'role_akses' => 'admin_teknik',
            'email_verified_at' => now(),
        ]);
    }
}
