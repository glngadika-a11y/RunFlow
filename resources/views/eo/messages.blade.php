@extends('layouts.app')
@section('title', 'Pesan Klien')
@section('header', 'Pesan Klien')

@section('sidebar')
    @include('eo._sidebar')
@endsection

@section('content')
<div class="max-w-2xl mx-auto space-y-4">
    <p class="text-sm text-slate-500">Semua percakapan dengan klien per event:</p>

    @forelse($events as $event)
        @php $lastMsg = $event->messages->first(); @endphp
        <a href="{{ route('eo.event.show', $event) }}"
            class="block bg-white rounded-xl border border-slate-200 p-5 hover:shadow-md transition-shadow hover:border-blue-200">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-sm font-bold text-blue-600 shrink-0">
                    {{ strtoupper(substr($event->client->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between mb-1">
                        <h4 class="font-semibold text-slate-800 truncate">{{ $event->nama_event }}</h4>
                        @if($lastMsg)
                            <span class="text-xs text-slate-400 shrink-0 ml-2">{{ $lastMsg->created_at->diffForHumans() }}</span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-400 mb-1">{{ $event->client->name }}</p>
                    @if($lastMsg)
                        <p class="text-sm text-slate-500 truncate">
                            <span class="font-medium text-slate-600">{{ $lastMsg->pengirim->name }}:</span>
                            {{ $lastMsg->isi_pesan }}
                        </p>
                    @endif
                </div>
            </div>
        </a>
    @empty
        <div class="bg-white rounded-xl border border-slate-200 p-16 text-center">
            <svg class="w-12 h-12 mx-auto mb-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
            <p class="font-medium text-slate-600">Belum ada pesan</p>
        </div>
    @endforelse
</div>
@endsection
