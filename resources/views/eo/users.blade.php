@extends('layouts.app')
@section('title', 'Daftar Pengguna')
@section('header', 'Daftar Pengguna (Client)')

@section('sidebar')
    @include('eo._sidebar')
@endsection

@section('content')
<div class="space-y-5">
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-semibold text-slate-800">Semua Akun Client ({{ $clients->count() }})</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50">
                    <tr class="border-b border-slate-200">
                        <th class="px-5 py-3 text-left text-xs font-medium text-slate-500 uppercase">Pengguna</th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-slate-500 uppercase">Instansi</th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-slate-500 uppercase">Kontak</th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-slate-500 uppercase">Event</th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-slate-500 uppercase">Status</th>
                        <th class="px-5 py-3 text-left text-xs font-medium text-slate-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($clients as $client)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-sm font-semibold text-blue-600">
                                        {{ strtoupper(substr($client->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-slate-800">{{ $client->name }}</p>
                                        <p class="text-xs text-slate-400">{{ $client->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-slate-600 text-xs">
                                {{ $client->clientProfile?->nama_instansi ?? '-' }}
                            </td>
                            <td class="px-5 py-4 text-slate-600 text-xs">
                                {{ $client->clientProfile?->no_hp ?? '-' }}
                            </td>
                            <td class="px-5 py-4">
                                <span class="text-sm font-semibold text-slate-800">{{ $client->events_count }}</span>
                                <span class="text-xs text-slate-400 ml-1">event</span>
                            </td>
                            <td class="px-5 py-4">
                                <span @class([
                                    'text-xs px-2.5 py-1 rounded-full font-medium',
                                    'bg-green-100 text-green-700' => $client->status_akun === 'Aktif',
                                    'bg-red-100 text-red-700' => $client->status_akun === 'Nonaktif',
                                ])>{{ $client->status_akun }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <form method="POST" action="{{ route('eo.users.toggle-status', $client) }}">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                        class="text-xs font-medium px-3 py-1.5 rounded-lg border transition-colors
                                        {{ $client->status_akun === 'Aktif'
                                            ? 'border-red-300 text-red-600 hover:bg-red-50'
                                            : 'border-green-300 text-green-600 hover:bg-green-50' }}">
                                        {{ $client->status_akun === 'Aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-10 text-center text-slate-400">Belum ada pengguna Client.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
