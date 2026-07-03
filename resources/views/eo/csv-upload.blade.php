@extends('layouts.app')

@section('title', 'Upload CSV Peserta')
@section('header', 'Upload Data Peserta — ' . $event->nama_event)

@section('sidebar')
    @include('eo._sidebar')
@endsection

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h3 class="font-semibold text-slate-800 mb-4">Upload File CSV Peserta</h3>

        <!-- Format info -->
        <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 mb-6">
            <p class="text-sm font-medium text-blue-800 mb-2">Format CSV yang diterima:</p>
            <code class="text-xs text-blue-700 bg-blue-100 px-2 py-1 rounded block">
                id_pendaftaran, nama_peserta, gender, usia, kategori, ukuran_jersey, waktu_daftar
            </code>
            <p class="text-xs text-blue-600 mt-2">Kolom gender: <strong>L</strong> atau <strong>P</strong>. Kolom waktu_daftar format: <strong>YYYY-MM-DD HH:MM:SS</strong></p>
        </div>

        <form method="POST" action="{{ route('eo.csv.upload', $event) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="border-2 border-dashed border-slate-300 rounded-xl p-8 text-center hover:border-blue-400 transition-colors"
                id="drop-zone">
                <svg class="w-10 h-10 mx-auto text-slate-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                </svg>
                <p class="text-sm text-slate-500 mb-2">Seret file CSV ke sini atau</p>
                <label class="cursor-pointer inline-block bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors">
                    Pilih File
                    <input type="file" name="csv_file" accept=".csv,.txt" class="hidden" id="csv-input"
                        onchange="document.getElementById('file-name').textContent = this.files[0].name">
                </label>
                <p id="file-name" class="text-xs text-slate-400 mt-2">Belum ada file dipilih</p>
            </div>

            <button type="submit"
                class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-xl transition-colors">
                Upload & Proses Data
            </button>
        </form>
    </div>

    <!-- Sample CSV -->
    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <h4 class="font-medium text-slate-700 mb-3 text-sm">Contoh isi file CSV:</h4>
        <pre class="bg-slate-50 rounded-lg p-3 text-xs text-slate-600 overflow-x-auto">id_pendaftaran,nama_peserta,gender,usia,kategori,ukuran_jersey,waktu_daftar
REG-001,Aditya Pratama,L,24,42K,M,2026-06-01 10:00:00
REG-002,Sarah Wijaya,P,27,21K,S,2026-06-01 10:15:00
REG-003,Reza Rahadian,L,35,42K,L,2026-06-02 09:00:00</pre>
    </div>
</div>
@endsection
