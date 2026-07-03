<?php

namespace App\Http\Controllers\EO;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EOMessagesController extends Controller
{
    public function index()
    {
        // Get all events that have messages, grouped for display
        $events = Event::whereHas('messages')
            ->with(['client', 'messages' => fn($q) => $q->latest()->limit(1)])
            ->latest()
            ->get();

        return view('eo.messages', compact('events'));
    }
}
