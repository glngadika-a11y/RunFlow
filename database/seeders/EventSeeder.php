<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $client = User::where('role', 'Client')->first();

        Event::create([
            'id_client' => $client->id,
            'nama_event' => 'Mandiri Jogja Marathon 2026',
            'kategori_event' => 'Marathon 42K',
            'target_peserta' => 5000,
            'tanggal_event' => '2026-08-15',
            'file_tor' => '/uploads/tor_mandiri.pdf',
            'status_event' => 'In Progress',
        ]);

        Event::create([
            'id_client' => $client->id,
            'nama_event' => 'Mandiri Fun Run',
            'kategori_event' => 'Fun Run 5K',
            'target_peserta' => 2000,
            'tanggal_event' => '2026-09-01',
            'file_tor' => '/uploads/tor_funrun.pdf',
            'status_event' => 'Pending',
        ]);
    }
}
