<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;

class ClientMessagesController extends Controller
{
    public function index()
    {
        $events = Event::where('id_client', Auth::id())
            ->whereHas('messages')
            ->with(['messages' => fn($q) => $q->latest()->limit(1), 'messages.pengirim'])
            ->latest()
            ->get();

        return view('client.messages', compact('events'));
    }
}
