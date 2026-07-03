<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Seeder;

class MessageSeeder extends Seeder
{
    public function run(): void
    {
        $event = Event::where('nama_event', 'Mandiri Jogja Marathon 2026')->first();
        $client = User::where('role', 'Client')->first();
        $eo = User::where('role', 'EO')->first();

        Message::create([
            'id_event' => $event->id,
            'id_pengirim' => $client->id,
            'isi_pesan' => 'Halo mas, untuk desain medali apakah sudah bisa direview?',
            'created_at' => '2026-06-26 08:00:00',
        ]);

        Message::create([
            'id_event' => $event->id,
            'id_pengirim' => $eo->id,
            'isi_pesan' => 'Pagi pak, siang ini kami kirimkan mockup-nya via email ya. Terima kasih.',
            'created_at' => '2026-06-26 08:30:00',
        ]);
    }
}
