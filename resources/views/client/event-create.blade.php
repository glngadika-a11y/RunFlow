@extends('layouts.app')
@section('title', 'Ajukan Event Baru')
@section('header', 'Ajukan Event Baru')

@section('sidebar')
    <a href="{{ route('client.dashboard') }}" @class(['flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition-all text-slate-300 hover:bg-slate-700 hover:text-white'])>
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        Dashboard
    </a>
    <a href="{{ route('client.events') }}" @class(['flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition-all bg-primary-600 text-white'])>
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
        Semua Event
    </a>
    <a href="{{ route('client.messages') }}" @class(['flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm transition-all text-slate-300 hover:bg-slate-700 hover:text-white'])>
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
        Ruang Obrolan
    </a>
@endsection

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-orange-500 to-orange-600 p-6 text-white">
            <h3 class="text-lg font-bold">Form Pengajuan Event</h3>
            <p class="text-orange-100 text-sm mt-1">Isi detail event lari yang ingin Anda selenggarakan. Tim EO kami akan meninjaunya segera.</p>
        </div>

        <form method="POST" action="{{ route('client.events.store') }}" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Event <span class="text-red-500">*</span></label>
                <input type="text" name="nama_event" value="{{ old('nama_event') }}" required
                    placeholder="cth: Mandiri Jogja Marathon 2026"
                    class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Kategori Event <span class="text-red-500">*</span></label>
                    <select name="kategori_event" required
                        class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-500 bg-white">
                        <option value="">Pilih kategori</option>
                        @foreach(['Marathon 42K', 'Half Marathon 21K', '10K', 'Fun Run 5K', '3K', 'Multi-kategori'] as $kat)
                            <option value="{{ $kat }}" @selected(old('kategori_event') === $kat)>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Target Peserta <span class="text-red-500">*</span></label>
                    <input type="number" name="target_peserta" value="{{ old('target_peserta') }}" required min="1"
                        placeholder="cth: 5000"
                        class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Tanggal Pelaksanaan <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal_event" value="{{ old('tanggal_event') }}" required
                    min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                    class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Upload TOR / Brief Event</label>
                <div class="border-2 border-dashed border-slate-300 rounded-xl p-5 text-center hover:border-orange-400 transition-colors">
                    <svg class="w-8 h-8 mx-auto text-slate-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                    <label class="cursor-pointer text-sm text-orange-600 hover:text-orange-700 font-medium">
                        Pilih file PDF/DOC
                        <input type="file" name="file_tor" accept=".pdf,.doc,.docx" class="hidden"
                            onchange="this.parentElement.parentElement.querySelector('span').textContent = this.files[0]?.name || 'Belum ada file'">
                    </label>
                    <span class="block text-xs text-slate-400 mt-1">Belum ada file</span>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('client.events') }}"
                    class="flex-1 text-center px-4 py-2.5 border border-slate-300 text-slate-600 text-sm font-medium rounded-lg hover:bg-slate-50 transition-colors">
                    Batal
                </a>
                <button type="submit"
                    class="flex-1 bg-orange-500 hover:bg-orange-600 text-white text-sm font-semibold py-2.5 rounded-lg transition-colors">
                    Ajukan Event
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
