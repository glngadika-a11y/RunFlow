@extends('layouts.app')
@section('title', 'Data Peserta')
@section('header', 'Data Peserta')

@section('sidebar')
    @include('eo._sidebar')
@endsection

@section('content')
<div class="space-y-4">
    <p class="text-sm text-slate-500">Pilih event untuk mengunggah atau melihat data peserta CSV.</p>

    @forelse($events as $event)
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <h3 class="font-semibold text-slate-800">{{ $event->nama_event }}</h3>
                        <span @class([
                            'text-xs px-2 py-0.5 rounded-full font-medium',
                            'bg-yellow-100 text-yellow-700' => $event->status_event === 'Pending',
                            'bg-blue-100 text-blue-700' => $event->status_event === 'In Progress',
                            'bg-green-100 text-green-700' => $event->status_event === 'Done',
                        ])>{{ $event->status_event }}</span>
                    </div>
                    <p class="text-sm text-slate-500">
                        {{ $event->client->name }} · {{ $event->tanggal_event->format('d M Y') }}
                    </p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-right">
                        <p class="text-2xl font-bold text-slate-800">{{ number_format($event->peserta_count) }}</p>
                        <p class="text-xs text-slate-400">dari {{ number_format($event->target_peserta) }} target</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('eo.event.show', $event) }}"
                            class="inline-flex items-center gap-1 text-sm text-slate-600 hover:text-slate-800 border border-slate-300 px-3 py-1.5 rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            Lihat Data
                        </a>
                        <a href="{{ route('eo.csv.form', $event) }}"
                            class="inline-flex items-center gap-1 text-sm text-white bg-blue-600 hover:bg-blue-700 px-3 py-1.5 rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            Upload CSV
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-xl border border-slate-200 p-16 text-center">
            <svg class="w-12 h-12 mx-auto mb-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <p class="font-medium text-slate-600">Belum ada event</p>
        </div>
    @endforelse
</div>
@endsection
