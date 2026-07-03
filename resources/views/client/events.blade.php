@extends('layouts.app')
@section('title', 'Semua Event')
@section('header', 'Semua Event')

@section('header-actions')
    <a href="{{ route('client.events.create') }}"
        class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Ajukan Event Baru
    </a>
@endsection

@section('sidebar')
    <a href="{{ route('client.dashboard') }}" @class(['flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition-all', 'bg-primary-600 text-white' => request()->routeIs('client.dashboard'), 'text-slate-300 hover:bg-slate-700 hover:text-white' => !request()->routeIs('client.dashboard')])>
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        Dashboard
    </a>
    <a href="{{ route('client.events') }}" @class(['flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition-all', 'bg-primary-600 text-white' => request()->routeIs('client.events*'), 'text-slate-300 hover:bg-slate-700 hover:text-white' => !request()->routeIs('client.events*')])>
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        Semua Event
    </a>
    <a href="{{ route('client.messages') }}" @class(['flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition-all', 'bg-primary-600 text-white' => request()->routeIs('client.messages'), 'text-slate-300 hover:bg-slate-700 hover:text-white' => !request()->routeIs('client.messages')])>
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
        Ruang Obrolan
    </a>
@endsection

@section('content')
<div class="space-y-4">
    @forelse($events as $event)
        <div class="bg-white rounded-xl border border-slate-200 p-5 hover:shadow-sm transition-shadow">
            <div class="flex items-start justify-between gap-4">
                <div class="flex-1">
                    <div class="flex items-center gap-2 mb-1">
                        <h3 class="font-semibold text-slate-800">{{ $event->nama_event }}</h3>
                        <span @class([
                            'text-xs px-2.5 py-0.5 rounded-full font-medium',
                            'bg-yellow-100 text-yellow-700' => $event->status_event === 'Pending',
                            'bg-blue-100 text-blue-700' => $event->status_event === 'In Progress',
                            'bg-green-100 text-green-700' => $event->status_event === 'Done',
                            'bg-red-100 text-red-700' => $event->status_event === 'Cancelled',
                        ])>{{ $event->status_event }}</span>
                    </div>
                    <div class="flex items-center gap-4 text-sm text-slate-500 mb-4">
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            {{ $event->kategori_event }}
                        </span>
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            {{ $event->tanggal_event->format('d M Y') }}
                        </span>
                    </div>
                    @php $rasio = $event->target_peserta > 0 ? min(100, round(($event->peserta_count / $event->target_peserta) * 100)) : 0; @endphp
                    <div class="flex items-center gap-3">
                        <div class="flex-1 bg-slate-200 rounded-full h-2">
                            <div class="{{ $rasio >= 80 ? 'bg-green-500' : ($rasio >= 50 ? 'bg-blue-500' : 'bg-orange-400') }} h-2 rounded-full transition-all" style="width: {{ $rasio }}%"></div>
                        </div>
                        <span class="text-xs text-slate-500 shrink-0 w-40 text-right">
                            {{ number_format($event->peserta_count) }} / {{ number_format($event->target_peserta) }} peserta · {{ $rasio }}%
                        </span>
                    </div>
                </div>
                <div class="shrink-0">
                    @if($event->status_event !== 'Pending')
                        <a href="{{ route('client.event.show', $event) }}"
                            class="inline-flex items-center gap-1 text-sm text-blue-600 hover:text-blue-700 font-medium bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition-colors">
                            Lihat Detail
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    @else
                        <span class="text-xs text-slate-400 italic">Menunggu persetujuan EO</span>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-xl border border-slate-200 p-16 text-center">
            <svg class="w-14 h-14 mx-auto mb-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            <p class="font-medium text-slate-600 mb-1">Belum ada event</p>
            <p class="text-sm text-slate-400 mb-4">Mulai dengan mengajukan event lari pertama Anda.</p>
            <a href="{{ route('client.events.create') }}" class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Ajukan Event Baru
            </a>
        </div>
    @endforelse
</div>
@endsection
