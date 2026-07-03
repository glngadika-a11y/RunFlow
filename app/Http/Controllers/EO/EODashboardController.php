<?php

namespace App\Http\Controllers\EO;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventProgress;
use Illuminate\Http\Request;

class EODashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::withCount('peserta')->with('client', 'progress')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_event', 'like', "%{$search}%")
                  ->orWhereHas('client', fn($q2) => $q2->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status_event', $request->status);
        }

        if ($request->filled('sort_date')) {
            $query->orderBy('tanggal_event', $request->sort_date);
        }

        $events = $query->get();

        $pendingCount = Event::where('status_event', 'Pending')->count();

        return view('eo.dashboard', compact('events', 'pendingCount'));
    }

    public function manageEvents(Request $request)
    {
        $query = Event::withCount('peserta')->with('client', 'progress')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_event', 'like', "%{$search}%")
                  ->orWhereHas('client', fn($q2) => $q2->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status_event', $request->status);
        }

        $events = $query->get();
        $pendingCount = Event::where('status_event', 'Pending')->count();

        return view('eo.manage-events', compact('events', 'pendingCount'));
    }

    public function updateEventStatus(Request $request, Event $event)
    {
        $request->validate([
            'status_event' => 'required|in:Pending,In Progress,Done,Cancelled',
        ]);

        $event->update(['status_event' => $request->status_event]);

        return back()->with('success', 'Status event berhasil diperbarui.');
    }

    public function showEvent(Event $event)
    {
        $event->load(['progress', 'messages.pengirim', 'peserta', 'client']);
        return view('eo.event-detail', compact('event'));
    }

    public function updateProgress(Request $request, EventProgress $progress)
    {
        $request->validate([
            'status_tahapan' => 'required|in:Pending,On Progress,Done',
            'catatan' => 'nullable|string|max:500',
        ]);

        $progress->update($request->only('status_tahapan', 'catatan'));

        return back()->with('success', 'Status tahapan berhasil diperbarui.');
    }

    public function addProgress(Request $request, Event $event)
    {
        $request->validate([
            'nama_tahapan' => 'required|string|max:255',
        ]);

        EventProgress::create([
            'id_event' => $event->id,
            'nama_tahapan' => $request->nama_tahapan,
            'status_tahapan' => 'Pending',
        ]);

        return back()->with('success', 'Tahapan baru berhasil ditambahkan.');
    }

    public function dataPeserta(Request $request)
    {
        $events = Event::withCount('peserta')->with('client')->latest()->get();
        $pendingCount = Event::where('status_event', 'Pending')->count();

        return view('eo.data-peserta', compact('events', 'pendingCount'));
    }
}
