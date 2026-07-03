<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function store(Request $request, Event $event)
    {
        $request->validate([
            'isi_pesan' => 'required|string|max:2000',
        ]);

        Message::create([
            'id_event' => $event->id,
            'id_pengirim' => Auth::id(),
            'isi_pesan' => $request->isi_pesan,
        ]);

        return back()->with('success', 'Pesan terkirim.');
    }
}
