@extends('layouts.app')

@section('title', $event->nama_event)
@section('header', 'Kelola: ' . $event->nama_event)

@section('sidebar')
    @include('eo._sidebar')
@endsection

@section('content')
<div class="grid grid-cols-2 gap-6">

    <!-- Progress Tahapan -->
    <div class="bg-white rounded-xl border border-slate-200">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-semibold text-slate-800">Progress Tahapan</h3>
            <button onclick="document.getElementById('add-progress-form').classList.toggle('hidden')"
                class="text-xs text-blue-600 hover:text-blue-700 font-medium">+ Tambah Tahapan</button>
        </div>

        <div id="add-progress-form" class="hidden p-4 border-b border-slate-100 bg-slate-50">
            <form method="POST" action="{{ route('eo.progress.add', $event) }}" class="flex gap-2">
                @csrf
                <input type="text" name="nama_tahapan" placeholder="Nama tahapan baru..." required
                    class="flex-1 text-sm px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">Tambah</button>
            </form>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($event->progress as $item)
                <form method="POST" action="{{ route('eo.progress.update', $item) }}" class="p-4 flex items-start gap-3">
                    @csrf @method('PATCH')
                    <div @class([
                        'mt-0.5 w-6 h-6 rounded-full flex items-center justify-center shrink-0',
                        'bg-green-100' => $item->status_tahapan === 'Done',
                        'bg-blue-100' => $item->status_tahapan === 'On Progress',
                        'bg-slate-100' => $item->status_tahapan === 'Pending',
                    ])>
                        @if($item->status_tahapan === 'Done')
                            <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        @elseif($item->status_tahapan === 'On Progress')
                            <div class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></div>
                        @else
                            <div class="w-2 h-2 rounded-full bg-slate-400"></div>
                        @endif
                    </div>
                    <div class="flex-1 space-y-2">
                        <p class="text-sm font-medium text-slate-700">{{ $item->nama_tahapan }}</p>
                        <select name="status_tahapan" class="text-xs border border-slate-300 rounded-lg px-2 py-1.5 focus:outline-none focus:ring-1 focus:ring-blue-500">
                            @foreach(['Pending', 'On Progress', 'Done'] as $s)
                                <option value="{{ $s }}" @selected($item->status_tahapan === $s)>{{ $s }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="catatan" value="{{ $item->catatan }}" placeholder="Catatan (opsional)"
                            class="block w-full text-xs border border-slate-200 rounded-lg px-2 py-1.5 focus:outline-none focus:ring-1 focus:ring-blue-500">
                    </div>
                    <button type="submit" class="shrink-0 text-xs text-blue-600 hover:text-blue-700 font-medium mt-0.5">Simpan</button>
                </form>
            @empty
                <p class="p-5 text-sm text-slate-400 text-center">Belum ada tahapan.</p>
            @endforelse
        </div>
    </div>

    <!-- Chat -->
    <div class="bg-white rounded-xl border border-slate-200 flex flex-col">
        <div class="p-5 border-b border-slate-100">
            <h3 class="font-semibold text-slate-800">Pesan dari Client</h3>
            <p class="text-xs text-slate-400">{{ $event->client->name }}</p>
        </div>
        <div class="flex-1 p-4 space-y-3 overflow-y-auto max-h-96">
            @forelse($event->messages as $msg)
                <div @class(['flex gap-3', 'flex-row-reverse' => $msg->id_pengirim === auth()->id()])>
                    <div class="w-7 h-7 rounded-full bg-slate-200 flex items-center justify-center text-xs font-medium shrink-0">
                        {{ strtoupper(substr($msg->pengirim->name, 0, 1)) }}
                    </div>
                    <div @class([
                        'max-w-xs px-3 py-2 rounded-2xl text-xs',
                        'bg-blue-600 text-white' => $msg->id_pengirim === auth()->id(),
                        'bg-slate-100 text-slate-700' => $msg->id_pengirim !== auth()->id(),
                    ])>
                        <p>{{ $msg->isi_pesan }}</p>
                        <p @class(['text-xs mt-0.5 opacity-70'])>{{ $msg->created_at->format('d M, H:i') }}</p>
                    </div>
                </div>
            @empty
                <p class="text-sm text-center text-slate-400 py-8">Belum ada pesan.</p>
            @endforelse
        </div>
        <div class="p-4 border-t border-slate-100">
            <form method="POST" action="{{ route('eo.event.message', $event) }}" class="flex gap-2">
                @csrf
                <input type="text" name="isi_pesan" placeholder="Balas pesan..." required
                    class="flex-1 text-sm px-3 py-2 border border-slate-300 rounded-full focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-full text-sm hover:bg-blue-700">Kirim</button>
            </form>
        </div>
    </div>

    <!-- Peserta Table (full width) -->
    <div class="col-span-2 bg-white rounded-xl border border-slate-200">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-semibold text-slate-800">Data Peserta ({{ $event->peserta->count() }} orang)</h3>
            <a href="{{ route('eo.csv.form', $event) }}" class="text-xs text-blue-600 hover:text-blue-700 font-medium">+ Upload CSV</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-100 text-left">
                        <th class="px-5 py-3 text-xs font-medium text-slate-500 uppercase">ID</th>
                        <th class="px-5 py-3 text-xs font-medium text-slate-500 uppercase">Nama</th>
                        <th class="px-5 py-3 text-xs font-medium text-slate-500 uppercase">Gender</th>
                        <th class="px-5 py-3 text-xs font-medium text-slate-500 uppercase">Usia</th>
                        <th class="px-5 py-3 text-xs font-medium text-slate-500 uppercase">Kategori</th>
                        <th class="px-5 py-3 text-xs font-medium text-slate-500 uppercase">Jersey</th>
                        <th class="px-5 py-3 text-xs font-medium text-slate-500 uppercase">Waktu Daftar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($event->peserta as $p)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 text-slate-500 text-xs font-mono">{{ $p->id_pendaftaran }}</td>
                            <td class="px-5 py-3 font-medium text-slate-700">{{ $p->nama_peserta }}</td>
                            <td class="px-5 py-3">
                                <span @class([
                                    'text-xs px-2 py-0.5 rounded-full font-medium',
                                    'bg-blue-100 text-blue-700' => $p->gender === 'L',
                                    'bg-pink-100 text-pink-700' => $p->gender === 'P',
                                ])>{{ $p->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                            </td>
                            <td class="px-5 py-3 text-slate-600">{{ $p->usia }} th</td>
                            <td class="px-5 py-3 text-slate-600">{{ $p->kategori }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $p->ukuran_jersey }}</td>
                            <td class="px-5 py-3 text-slate-500 text-xs">{{ $p->waktu_daftar?->format('d M Y, H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-10 text-center text-slate-400">Belum ada data peserta. <a href="{{ route('eo.csv.form', $event) }}" class="text-blue-600 underline">Upload CSV</a></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
