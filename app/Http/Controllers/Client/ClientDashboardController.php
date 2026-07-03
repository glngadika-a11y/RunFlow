<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $events = Event::where('id_client', $user->id)
            ->withCount('peserta')
            ->latest()
            ->get();

        return view('client.dashboard', compact('user', 'events'));
    }

    public function showEvent(Event $event)
    {
        $this->authorize('view', $event);

        $event->load(['progress', 'messages.pengirim', 'peserta']);

        $kpi = [
            'total_peserta' => $event->peserta->count(),
            'sisa_kuota' => max(0, $event->target_peserta - $event->peserta->count()),
            'rasio_capaian' => $event->target_peserta > 0
                ? round(($event->peserta->count() / $event->target_peserta) * 100, 1)
                : 0,
        ];

        $demografi = [
            'gender' => $event->peserta->groupBy('gender')->map->count(),
            'kategori' => $event->peserta->groupBy('kategori')->map->count(),
            'usia' => $this->groupUsiaRange($event->peserta),
        ];

        return view('client.event-detail', compact('event', 'kpi', 'demografi'));
    }

    private function groupUsiaRange($peserta): array
    {
        $ranges = [
            '< 20' => 0, '20-25' => 0, '26-30' => 0,
            '31-35' => 0, '36-40' => 0, '> 40' => 0,
        ];

        foreach ($peserta as $p) {
            if ($p->usia < 20) $ranges['< 20']++;
            elseif ($p->usia <= 25) $ranges['20-25']++;
            elseif ($p->usia <= 30) $ranges['26-30']++;
            elseif ($p->usia <= 35) $ranges['31-35']++;
            elseif ($p->usia <= 40) $ranges['36-40']++;
            else $ranges['> 40']++;
        }

        return array_filter($ranges);
    }
}
