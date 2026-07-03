@extends('layouts.app')

@section('title', $event->nama_event)
@section('header', $event->nama_event)

@section('sidebar')
    <a href="{{ route('client.dashboard') }}" class="sidebar-link">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Kembali ke Dashboard
    </a>
@endsection

@section('content')
<div class="space-y-6">

    <!-- KPI Cards -->
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white rounded-xl p-5 border border-slate-200">
            <p class="text-xs text-slate-400 uppercase tracking-wide mb-1">Total Pendaftar</p>
            <p class="text-3xl font-bold text-slate-800">{{ number_format($kpi['total_peserta']) }}</p>
            <p class="text-sm text-slate-500">dari target {{ number_format($event->target_peserta) }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-slate-200">
            <p class="text-xs text-slate-400 uppercase tracking-wide mb-1">Sisa Kuota</p>
            <p class="text-3xl font-bold text-orange-500">{{ number_format($kpi['sisa_kuota']) }}</p>
            <p class="text-sm text-slate-500">tempat tersedia</p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-slate-200">
            <p class="text-xs text-slate-400 uppercase tracking-wide mb-1">Capaian Target</p>
            <p class="text-3xl font-bold text-green-600">{{ $kpi['rasio_capaian'] }}%</p>
            <div class="mt-2 bg-slate-200 rounded-full h-1.5">
                <div class="bg-green-500 h-1.5 rounded-full transition-all" style="width: {{ min(100, $kpi['rasio_capaian']) }}%"></div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-3 gap-6">

        <!-- Left: Demografi + Progress -->
        <div class="col-span-2 space-y-6">

            <!-- Demografi -->
            <div class="bg-white rounded-xl border border-slate-200">
                <div class="p-5 border-b border-slate-100">
                    <h3 class="font-semibold text-slate-800">Demografi Peserta</h3>
                </div>
                <div class="p-5 grid grid-cols-3 gap-5">
                    <!-- Gender -->
                    <div>
                        <p class="text-xs font-medium text-slate-500 uppercase tracking-wide mb-3">Gender</p>
                        @foreach($demografi['gender'] as $gender => $count)
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-sm w-6 text-slate-600">{{ $gender }}</span>
                                <div class="flex-1 bg-slate-100 rounded-full h-2">
                                    @php $pct = $kpi['total_peserta'] > 0 ? ($count / $kpi['total_peserta']) * 100 : 0; @endphp
                                    <div class="{{ $gender === 'L' ? 'bg-blue-500' : 'bg-pink-400' }} h-2 rounded-full" style="width: {{ $pct }}%"></div>
                                </div>
                                <span class="text-xs text-slate-500 w-10 text-right">{{ $count }} ({{ round($pct) }}%)</span>
                            </div>
                        @endforeach
                    </div>
                    <!-- Kategori -->
                    <div>
                        <p class="text-xs font-medium text-slate-500 uppercase tracking-wide mb-3">Kategori</p>
                        @foreach($demografi['kategori'] as $kat => $count)
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-sm text-slate-600">{{ $kat }}</span>
                                <span class="text-xs font-medium bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full">{{ $count }}</span>
                            </div>
                        @endforeach
                    </div>
                    <!-- Usia -->
                    <div>
                        <p class="text-xs font-medium text-slate-500 uppercase tracking-wide mb-3">Rentang Usia</p>
                        @foreach($demografi['usia'] as $range => $count)
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-xs w-12 text-slate-600">{{ $range }}</span>
                                <div class="flex-1 bg-slate-100 rounded-full h-2">
                                    @php $pct = $kpi['total_peserta'] > 0 ? ($count / $kpi['total_peserta']) * 100 : 0; @endphp
                                    <div class="bg-violet-400 h-2 rounded-full" style="width: {{ $pct }}%"></div>
                                </div>
                                <span class="text-xs text-slate-400 w-4">{{ $count }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Progress Tahapan -->
            <div class="bg-white rounded-xl border border-slate-200">
                <div class="p-5 border-b border-slate-100">
                    <h3 class="font-semibold text-slate-800">Progress Operasional EO</h3>
                </div>
                <div class="p-5 space-y-3">
                    @forelse($event->progress as $item)
                        <div class="flex items-center gap-4">
                            <div @class([
                                'w-7 h-7 rounded-full flex items-center justify-center shrink-0',
                                'bg-green-100' => $item->status_tahapan === 'Done',
                                'bg-blue-100' => $item->status_tahapan === 'On Progress',
                                'bg-slate-100' => $item->status_tahapan === 'Pending',
                            ])>
                                @if($item->status_tahapan === 'Done')
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                @elseif($item->status_tahapan === 'On Progress')
                                    <div class="w-2.5 h-2.5 rounded-full bg-blue-500 animate-pulse"></div>
                                @else
                                    <div class="w-2.5 h-2.5 rounded-full bg-slate-400"></div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-slate-700">{{ $item->nama_tahapan }}</p>
                                @if($item->catatan)
                                    <p class="text-xs text-slate-400">{{ $item->catatan }}</p>
                                @endif
                            </div>
                            <span @class([
                                'text-xs px-2.5 py-1 rounded-full font-medium',
                                'bg-green-100 text-green-700' => $item->status_tahapan === 'Done',
                                'bg-blue-100 text-blue-700' => $item->status_tahapan === 'On Progress',
                                'bg-slate-100 text-slate-500' => $item->status_tahapan === 'Pending',
                            ])>{{ $item->status_tahapan }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400 text-center py-4">Belum ada data progress.</p>
                    @endforelse
                </div>
            </div>

            <!-- Messages -->
            <div class="bg-white rounded-xl border border-slate-200">
                <div class="p-5 border-b border-slate-100">
                    <h3 class="font-semibold text-slate-800">Komunikasi dengan EO</h3>
                </div>
                <div class="p-5 space-y-3 max-h-72 overflow-y-auto" id="message-container">
                    @forelse($event->messages as $msg)
                        <div @class(['flex gap-3', 'flex-row-reverse' => $msg->id_pengirim === auth()->id()])>
                            <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-xs font-medium shrink-0">
                                {{ strtoupper(substr($msg->pengirim->name, 0, 1)) }}
                            </div>
                            <div @class([
                                'max-w-xs px-4 py-2.5 rounded-2xl text-sm',
                                'bg-blue-600 text-white' => $msg->id_pengirim === auth()->id(),
                                'bg-slate-100 text-slate-700' => $msg->id_pengirim !== auth()->id(),
                            ])>
                                <p>{{ $msg->isi_pesan }}</p>
                                <p @class(['text-xs mt-1', 'text-blue-200' => $msg->id_pengirim === auth()->id(), 'text-slate-400' => $msg->id_pengirim !== auth()->id()])>
                                    {{ $msg->created_at->format('d M, H:i') }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400 text-center py-4">Belum ada pesan.</p>
                    @endforelse
                </div>
                <div class="p-4 border-t border-slate-100">
                    <form method="POST" action="{{ route('client.event.message', $event) }}" class="flex gap-2">
                        @csrf
                        <input type="text" name="isi_pesan" placeholder="Ketik pesan..." required
                            class="flex-1 px-4 py-2 text-sm border border-slate-300 rounded-full focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-full text-sm hover:bg-blue-700 transition-colors">
                            Kirim
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right: AI Assistant -->
        <div class="space-y-4">
            <div class="bg-white rounded-xl border border-slate-200 sticky top-4">
                <div class="p-5 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-violet-500 to-blue-500 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-semibold text-slate-800 text-sm">AI Analytics</h3>
                            <p class="text-xs text-slate-400">RunFlow Assistant</p>
                        </div>
                    </div>
                </div>

                <!-- Chat history -->
                <div class="p-4 space-y-3 max-h-80 overflow-y-auto" id="ai-chat">
                    <div class="bg-slate-50 rounded-xl p-3 text-xs text-slate-600">
                        <strong class="text-violet-700">AI:</strong> Halo! Saya RunFlow Analytics Assistant. Tanyakan apa saja tentang data event ini — demografi peserta, KPI, atau progress operasional.
                    </div>

                    @if(session('llm_question'))
                        <div class="bg-blue-50 rounded-xl p-3 text-xs text-blue-700 ml-4">
                            <strong>Anda:</strong> {{ session('llm_question') }}
                        </div>
                    @endif

                    @if(session('llm_answer'))
                        <div class="bg-slate-50 rounded-xl p-3 text-xs text-slate-700">
                            <strong class="text-violet-700">AI:</strong>
                            <div class="mt-1 whitespace-pre-line">{{ session('llm_answer') }}</div>
                        </div>
                    @endif
                </div>

                <!-- Input -->
                <div class="p-4 border-t border-slate-100">
                    <form method="POST" action="{{ route('client.event.chat', $event) }}" class="space-y-2">
                        @csrf
                        <div class="flex gap-2">
                            <input type="text" name="pertanyaan"
                                placeholder="Tanyakan sesuatu..."
                                class="flex-1 text-xs px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-violet-500">
                            <button type="submit" class="bg-violet-600 hover:bg-violet-700 text-white px-3 py-2 rounded-lg text-xs transition-colors">
                                Tanya
                            </button>
                        </div>
                    </form>
                    <div class="mt-2 flex flex-wrap gap-1">
                        @foreach(['Sebaran gender peserta?', 'Kategori terpopuler?', 'Sisa kuota berapa?'] as $suggestion)
                            <button onclick="document.querySelector('[name=pertanyaan]').value = '{{ $suggestion }}'"
                                class="text-xs bg-slate-100 hover:bg-slate-200 text-slate-600 px-2 py-1 rounded-full transition-colors">
                                {{ $suggestion }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
