@extends('layouts.app')
@section('title', 'Ruang Obrolan')
@section('header', 'Ruang Obrolan')

@section('sidebar')
    <a href="{{ route('client.dashboard') }}" @class(['flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition-all text-slate-300 hover:bg-slate-700 hover:text-white'])>
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        Dashboard
    </a>
    <a href="{{ route('client.events') }}" @class(['flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition-all text-slate-300 hover:bg-slate-700 hover:text-white'])>
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        Semua Event
    </a>
    <a href="{{ route('client.messages') }}" @class(['flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition-all bg-primary-600 text-white'])>
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
        Ruang Obrolan
    </a>
@endsection

@section('content')
<div class="max-w-2xl mx-auto space-y-4">
    <p class="text-sm text-slate-500">Percakapan Anda dengan tim EO per event:</p>

    @forelse($events as $event)
        @php $lastMsg = $event->messages->first(); @endphp
        <a href="{{ route('client.event.show', $event) }}"
            class="block bg-white rounded-xl border border-slate-200 p-5 hover:shadow-md transition-shadow hover:border-blue-200">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between mb-1">
                        <h4 class="font-semibold text-slate-800 truncate">{{ $event->nama_event }}</h4>
                        @if($lastMsg)
                            <span class="text-xs text-slate-400 shrink-0 ml-2">{{ $lastMsg->created_at->diffForHumans() }}</span>
                        @endif
                    </div>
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
            <p class="font-medium text-slate-600">Belum ada percakapan</p>
            <p class="text-sm text-slate-400 mt-1">Pesan akan muncul di sini ketika Anda mulai berinteraksi dengan EO dari halaman detail event.</p>
        </div>
    @endforelse
</div>
@endsection
