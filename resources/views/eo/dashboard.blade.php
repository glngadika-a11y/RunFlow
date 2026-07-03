@extends('layouts.app')
@section('title', 'Dashboard EO')
@section('header', 'Dashboard EO')

@section('sidebar')
    @include('eo._sidebar')
@endsection

@section('content')
<div class="space-y-6">
    <!-- Stats -->
    <div class="grid grid-cols-4 gap-4">
        <div class="bg-white rounded-xl p-5 border border-slate-200">
            <p class="text-xs text-slate-400 uppercase tracking-wide mb-1">Total Event</p>
            <p class="text-3xl font-bold text-slate-800">{{ $events->count() }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-slate-200">
            <p class="text-xs text-slate-400 uppercase tracking-wide mb-1">In Progress</p>
            <p class="text-3xl font-bold text-blue-600">{{ $events->where('status_event', 'In Progress')->count() }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-slate-200">
            <p class="text-xs text-slate-400 uppercase tracking-wide mb-1">Antrean Masuk</p>
            <p class="text-3xl font-bold text-yellow-500">{{ $pendingCount }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-slate-200">
            <p class="text-xs text-slate-400 uppercase tracking-wide mb-1">Total Peserta</p>
            <p class="text-3xl font-bold text-green-600">{{ number_format($events->sum('peserta_count')) }}</p>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <form method="GET" action="{{ route('eo.dashboard') }}" class="flex items-center gap-3">
            <div class="flex-1 relative">
                <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari event atau nama client..."
                    class="w-full pl-9 pr-4 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <select name="status" class="text-sm border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                <option value="">Semua Status</option>
                @foreach(['Pending', 'In Progress', 'Done', 'Cancelled'] as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
                @endforeach
            </select>
            <select name="sort_date" class="text-sm border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                <option value="">Urutan Default</option>
                <option value="asc" @selected(request('sort_date') === 'asc')>Tanggal ↑</option>
                <option value="desc" @selected(request('sort_date') === 'desc')>Tanggal ↓</option>
            </select>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded-lg transition-colors">Filter</button>
            @if(request()->anyFilled(['search','status','sort_date']))
                <a href="{{ route('eo.dashboard') }}" class="text-sm text-slate-500 hover:text-slate-700 px-3 py-2">Reset</a>
            @endif
        </form>
    </div>

    <!-- Events Table -->
    <div class="bg-white rounded-xl border border-slate-200">
        <div class="p-5 border-b border-slate-100">
            <h3 class="font-semibold text-slate-800">Semua Event ({{ $events->count() }})</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-100">
                        <th class="px-5 py-3 text-left text-xs font-medium text-slate-500 uppercase">Event</th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-slate-500 uppercase">Client</th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-slate-500 uppercase">Tanggal</th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-slate-500 uppercase">Peserta</th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-slate-500 uppercase">Progress</th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-slate-500 uppercase">Status</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($events as $event)
                        @php
                            $doneCount = $event->progress->where('status_tahapan', 'Done')->count();
                            $totalProg = $event->progress->count();
                            $pct = $totalProg > 0 ? round(($doneCount / $totalProg) * 100) : 0;
                        @endphp
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-5 py-4">
                                <p class="font-medium text-slate-800">{{ $event->nama_event }}</p>
                                <p class="text-xs text-slate-400">{{ $event->kategori_event }}</p>
                            </td>
                            <td class="px-5 py-4 text-slate-600 text-xs">{{ $event->client->name }}</td>
                            <td class="px-5 py-4 text-slate-600 text-xs">{{ $event->tanggal_event->format('d M Y') }}</td>
                            <td class="px-5 py-4">
                                <span class="font-medium">{{ number_format($event->peserta_count) }}</span>
                                <span class="text-slate-400">/ {{ number_format($event->target_peserta) }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-20 bg-slate-200 rounded-full h-1.5">
                                        <div class="bg-green-500 h-1.5 rounded-full" style="width: {{ $pct }}%"></div>
                                    </div>
                                    <span class="text-xs text-slate-400">{{ $pct }}%</span>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <form method="POST" action="{{ route('eo.event.status', $event) }}">
                                    @csrf @method('PATCH')
                                    <select name="status_event" onchange="this.form.submit()"
                                        class="text-xs border border-slate-300 rounded-lg px-2 py-1.5 focus:outline-none bg-white">
                                        @foreach(['Pending', 'In Progress', 'Done', 'Cancelled'] as $s)
                                            <option value="{{ $s }}" @selected($event->status_event === $s)>{{ $s }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="px-5 py-4">
                                <a href="{{ route('eo.event.show', $event) }}" class="text-blue-600 hover:text-blue-700 font-medium text-xs whitespace-nowrap">Kelola →</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-10 text-center text-slate-400 text-sm">Tidak ada event yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
