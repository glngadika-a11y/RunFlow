<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::where('id_client', Auth::id())
            ->withCount('peserta')
            ->latest()
            ->get();

        return view('client.events', compact('events'));
    }

    public function create()
    {
        return view('client.event-create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_event'     => 'required|string|max:255',
            'kategori_event' => 'required|string|max:100',
            'target_peserta' => 'required|integer|min:1',
            'tanggal_event'  => 'required|date|after:today',
            'file_tor'       => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $torPath = null;
        if ($request->hasFile('file_tor')) {
            $torPath = $request->file('file_tor')->store('tor', 'public');
        }

        Event::create([
            'id_client'      => Auth::id(),
            'nama_event'     => $request->nama_event,
            'kategori_event' => $request->kategori_event,
            'target_peserta' => $request->target_peserta,
            'tanggal_event'  => $request->tanggal_event,
            'file_tor'       => $torPath,
            'status_event'   => 'Pending',
        ]);

        return redirect()->route('client.events')->with('success', 'Event berhasil diajukan! Tim EO akan segera meninjau pengajuan Anda.');
    }
}
