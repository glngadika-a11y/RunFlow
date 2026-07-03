<?php

namespace Database\Seeders;

use App\Models\ClientProfile;
use App\Models\EoProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $client = User::create([
            'name' => 'Budi Santoso',
            'email' => 'bumn.client@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'Client',
            'status_akun' => 'Aktif',
            'created_at' => '2026-06-20 10:00:00',
        ]);

        ClientProfile::create([
            'user_id' => $client->id,
            'nama_instansi' => 'Bank Mandiri (Persero)',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Gatot Subroto, Jakarta',
            'nama_pic' => 'Budi Santoso',
        ]);

        $eo = User::create([
            'name' => 'Galang Adika Ramadhan',
            'email' => 'galang@ayamsayur.id',
            'password' => Hash::make('password123'),
            'role' => 'EO',
            'status_akun' => 'Aktif',
            'created_at' => '2026-06-20 10:05:00',
        ]);

        EoProfile::create([
            'user_id' => $eo->id,
            'nama_staff' => 'Galang Adika Ramadhan',
            'jabatan' => 'Project Manager',
        ]);

    }
}
