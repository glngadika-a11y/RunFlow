@extends('layouts.app')
@section('title', 'Manajemen Event')
@section('header', 'Manajemen Event')

@section('sidebar')
    @include('eo._sidebar')
@endsection

@section('content')
<div class="space-y-5">

    @if($pendingCount > 0)
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 flex items-center gap-3">
            <span class="bg-yellow-400 text-white text-xs font-bold px-2 py-0.5 rounded-full">{{ $pendingCount }}</span>
            <p class="text-sm text-yellow-800 font-medium">Ada {{ $pendingCount }} pengajuan event menunggu persetujuan Anda.</p>
        </div>
    @endif

    <!-- Filter -->
    <div class="bg-white rounded-xl border border-slate-200 p-4">
        <form method="GET" action="{{ route('eo.manage-events') }}" class="flex items-center gap-3">
            <div class="flex-1 relative">
                <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/></svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama event atau client..."
                    class="w-full pl-9 pr-4 py-2 text-sm border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <select name="status" class="text-sm border border-slate-300 rounded-lg px-3 py-2 focus:outline-none bg-white">
                <option value="">Semua Status</option>
                @foreach(['Pending', 'In Progress', 'Done', 'Cancelled'] as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded-lg transition-colors">Filter</button>
            @if(request()->anyFilled(['search','status']))
                <a href="{{ route('eo.manage-events') }}" class="text-sm text-slate-500 hover:text-slate-700 px-2">Reset</a>
            @endif
        </form>
    </div>

    <!-- Events Table -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="p-5 border-b border-slate-100">
            <h3 class="font-semibold text-slate-800">Antrean & Daftar Event ({{ $events->count() }})</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50">
                    <tr class="border-b border-slate-200">
                        <th class="px-5 py-3 text-left text-xs font-medium text-slate-500 uppercase">Event</th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-slate-500 uppercase">Client</th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-slate-500 uppercase">Tanggal</th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-slate-500 uppercase">Target</th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-slate-500 uppercase">Status</th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-slate-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($events as $event)
                        <tr @class(['hover:bg-slate-50 transition-colors', 'bg-yellow-50/50' => $event->status_event === 'Pending'])>
                            <td class="px-5 py-4">
                                <p class="font-medium text-slate-800">{{ $event->nama_event }}</p>
                                <p class="text-xs text-slate-400">{{ $event->kategori_event }}</p>
                            </td>
                            <td class="px-5 py-4 text-slate-600 text-xs">{{ $event->client->name }}</td>
                            <td class="px-5 py-4 text-slate-600 text-xs">{{ $event->tanggal_event->format('d M Y') }}</td>
                            <td class="px-5 py-4 text-slate-600 text-xs">{{ number_format($event->target_peserta) }} orang</td>
                            <td class="px-5 py-4">
                                <form method="POST" action="{{ route('eo.event.status', $event) }}">
                                    @csrf @method('PATCH')
                                    <select name="status_event" onchange="this.form.submit()"
                                        @class(['text-xs border rounded-lg px-2 py-1.5 focus:outline-none bg-white', 'border-yellow-400' => $event->status_event === 'Pending', 'border-slate-300' => $event->status_event !== 'Pending'])>
                                        @foreach(['Pending', 'In Progress', 'Done', 'Cancelled'] as $s)
                                            <option value="{{ $s }}" @selected($event->status_event === $s)>{{ $s }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="px-5 py-4">
                                <a href="{{ route('eo.event.show', $event) }}" class="text-blue-600 hover:text-blue-700 font-medium text-xs">Kelola →</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-10 text-center text-slate-400">Tidak ada event ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
