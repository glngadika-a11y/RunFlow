@extends('layouts.app')

@section('title', 'Dashboard Client')
@section('header', 'Dashboard Saya')

@section('header-actions')
    <a href="{{ route('client.events.create') }}"
        class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Ajukan Event Baru
    </a>
@endsection

@section('sidebar')
    @php $cur = request()->routeIs('client.dashboard') ? 'active' : ''; @endphp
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
<div class="space-y-6">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-2xl p-6 text-white relative overflow-hidden">
        <div class="absolute right-0 top-0 w-48 h-48 bg-white/5 rounded-full -translate-y-12 translate-x-12"></div>
        <h3 class="text-xl font-bold mb-1">Halo, {{ auth()->user()->clientProfile?->nama_pic ?? auth()->user()->name }}! 👋</h3>
        <p class="text-blue-100 text-sm">{{ auth()->user()->clientProfile?->nama_instansi ?? 'RunFlow Client' }} — Kelola event lari Anda di sini.</p>
    </div>

    <!-- KPI Stats -->
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white rounded-xl p-5 border border-slate-200">
            <p class="text-xs text-slate-400 uppercase tracking-wide mb-1">Total Event</p>
            <p class="text-3xl font-bold text-slate-800">{{ $events->count() }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-slate-200">
            <p class="text-xs text-slate-400 uppercase tracking-wide mb-1">Sedang Berjalan</p>
            <p class="text-3xl font-bold text-blue-600">{{ $events->where('status_event', 'In Progress')->count() }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-slate-200">
            <p class="text-xs text-slate-400 uppercase tracking-wide mb-1">Total Peserta</p>
            <p class="text-3xl font-bold text-green-600">{{ number_format($events->sum('peserta_count')) }}</p>
        </div>
    </div>

    <!-- Events -->
    <div class="bg-white rounded-xl border border-slate-200">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-semibold text-slate-800">Event Aktif Saya</h3>
            <a href="{{ route('client.events') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">Lihat semua →</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($events->take(5) as $event)
                <div class="p-5 hover:bg-slate-50 transition-colors">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <h4 class="font-medium text-slate-800">{{ $event->nama_event }}</h4>
                                <span @class([
                                    'text-xs px-2 py-0.5 rounded-full font-medium',
                                    'bg-yellow-100 text-yellow-700' => $event->status_event === 'Pending',
                                    'bg-blue-100 text-blue-700' => $event->status_event === 'In Progress',
                                    'bg-green-100 text-green-700' => $event->status_event === 'Done',
                                    'bg-red-100 text-red-700' => $event->status_event === 'Cancelled',
                                ])>{{ $event->status_event }}</span>
                            </div>
                            <p class="text-sm text-slate-500 mb-3">{{ $event->kategori_event }} · {{ $event->tanggal_event->format('d M Y') }}</p>
                            @php $rasio = $event->target_peserta > 0 ? min(100, round(($event->peserta_count / $event->target_peserta) * 100)) : 0; @endphp
                            <div class="flex items-center gap-3">
                                <div class="flex-1 bg-slate-200 rounded-full h-1.5">
                                    <div class="bg-blue-500 h-1.5 rounded-full transition-all" style="width: {{ $rasio }}%"></div>
                                </div>
                                <span class="text-xs text-slate-500 shrink-0">{{ number_format($event->peserta_count) }}/{{ number_format($event->target_peserta) }} ({{ $rasio }}%)</span>
                            </div>
                        </div>
                        <a href="{{ route('client.event.show', $event) }}" class="ml-4 shrink-0 text-sm text-blue-600 hover:text-blue-700 font-medium">Detail →</a>
                    </div>
                </div>
            @empty
                <div class="p-12 text-center text-slate-400">
                    <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <p class="font-medium">Belum ada event</p>
                    <p class="text-sm mt-1">Klik "Ajukan Event Baru" di pojok kanan atas untuk memulai.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@section('fab')
{{-- Floating AI Assistant Button --}}
<div x-data="{ open: false, question: '', answer: '', loading: false, history: [] }" class="fixed bottom-6 right-6 z-50">
    <!-- FAB Button -->
    <button @click="open = !open"
        class="w-14 h-14 bg-gradient-to-br from-violet-600 to-blue-600 hover:from-violet-700 hover:to-blue-700 text-white rounded-full shadow-lg flex items-center justify-center transition-all hover:scale-105 active:scale-95">
        <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
        <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>

    <!-- Chat Popup -->
    <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95 translate-y-2" x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        class="absolute bottom-16 right-0 w-80 bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-violet-600 to-blue-600 p-4 text-white">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-full bg-white/20 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-semibold">RunFlow AI</p>
                    <p class="text-xs text-white/70">Analytics Assistant</p>
                </div>
            </div>
        </div>

        <!-- Pilih event -->
        <div class="p-4 border-b border-slate-100">
            <p class="text-xs text-slate-500 mb-2">Pilih event untuk dianalisis:</p>
            <div class="space-y-1">
                @foreach($events->where('status_event', 'In Progress') as $ev)
                    <a href="{{ route('client.event.show', $ev) }}"
                        class="block text-sm text-blue-600 hover:text-blue-700 hover:bg-blue-50 px-3 py-1.5 rounded-lg transition-colors">
                        {{ $ev->nama_event }}
                    </a>
                @endforeach
                @if($events->where('status_event', 'In Progress')->isEmpty())
                    <p class="text-xs text-slate-400 italic px-2">Tidak ada event aktif saat ini.</p>
                @endif
            </div>
        </div>
        <div class="p-3 text-xs text-slate-500 text-center">
            Buka halaman detail event untuk menggunakan AI Analytics.
        </div>
    </div>
</div>

<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
@endsection
