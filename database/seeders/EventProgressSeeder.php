<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\EventProgress;
use Illuminate\Database\Seeder;

class EventProgressSeeder extends Seeder
{
    public function run(): void
    {
        $event = Event::where('nama_event', 'Mandiri Jogja Marathon 2026')->first();

        $progressItems = [
            ['nama_tahapan' => 'Izin Lokasi & Rute', 'status_tahapan' => 'Done', 'created_at' => '2026-06-25 14:00:00'],
            ['nama_tahapan' => 'Produksi Jersey & Medali', 'status_tahapan' => 'On Progress', 'created_at' => '2026-06-28 09:30:00'],
            ['nama_tahapan' => 'Finalisasi Data Peserta', 'status_tahapan' => 'Pending', 'created_at' => '2026-07-02 11:00:00'],
            ['nama_tahapan' => 'Setup Checkpoint & Perlengkapan', 'status_tahapan' => 'Pending', 'created_at' => '2026-07-02 11:00:00'],
            ['nama_tahapan' => 'Briefing Volunteer & Panitia', 'status_tahapan' => 'Pending', 'created_at' => '2026-07-02 11:00:00'],
        ];

        foreach ($progressItems as $item) {
            EventProgress::create([
                'id_event' => $event->id,
                'nama_tahapan' => $item['nama_tahapan'],
                'status_tahapan' => $item['status_tahapan'],
                'created_at' => $item['created_at'],
                'updated_at' => $item['created_at'],
            ]);
        }
    }
}
