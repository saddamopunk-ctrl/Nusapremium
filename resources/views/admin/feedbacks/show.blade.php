@extends('layouts.app')

@section('title', 'Detail Pesan dari ' . $feedback->name)

@section('content')
<div class="max-w-4xl mx-auto px-4 pt-32 pb-12 md:pt-36 md:pb-16">
    <div class="mb-8 flex flex-col md:flex-row justify-between items-start gap-4">
        <div>
            <a href="{{ route('admin.feedbacks.index') }}" class="text-blue-400 hover:text-blue-300 transition-all flex items-center gap-2 mb-4 group font-medium">
                <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"></path>
                </svg>
                Kembali ke Kotak Masuk
            </a>
            <h1 class="text-3xl font-bold text-slate-900 mb-2">Pesan dari {{ $feedback->masked_name }}</h1>
            <p class="text-slate-500 font-medium">{{ $feedback->created_at->translatedFormat('d F Y • H:i') }} ({{ $feedback->created_at->diffForHumans() }})</p>
        </div>
        <form action="{{ route('admin.feedbacks.destroy', $feedback) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-5 py-2.5 bg-red-900/30 hover:bg-red-600 text-red-400 hover:text-white rounded-xl border border-red-500/30 transition-all shadow-xl shadow-red-900/20 font-bold flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                Hapus Pesan
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        {{-- Detail Pengirim --}}
        <div class="md:col-span-1 space-y-6">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-2xl">
                <h3 class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-4">Informasi Pengirim</h3>
                <div class="flex flex-col items-center gap-4 mb-6">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-600 to-cyan-500 flex items-center justify-center text-3xl font-black text-slate-900 shadow-xl shadow-blue-500/20">
                        {{ strtoupper(substr($feedback->name, 0, 1)) }}
                    </div>
                    <div class="text-center">
                        <p class="text-slate-900 font-bold text-lg leading-tight">{{ $feedback->masked_name }}</p>
                        <p class="text-slate-500 text-sm font-medium mt-1">{{ $feedback->masked_email }}</p>
                    </div>
                </div>
                <div class="pt-4 border-t border-slate-200 flex justify-center">
                    @php
                        $subject = rawurlencode('Tanggapan Feedback - BusTicket Nusa');
                        $body = rawurlencode("Halo {$feedback->name},\n\nTuliskan pesan balasan Anda di sini.\n\n---\nPesan Anda pada " . $feedback->created_at->format('d/m/Y') . ":\n{$feedback->message}");
                        $mailtoUrl = "mailto:{$feedback->email}?subject={$subject}&body={$body}";
                        $gmailUrl = "https://mail.google.com/mail/?view=cm&fs=1&to={$feedback->email}&su={$subject}&body={$body}";
                    @endphp
                    <div class="flex flex-col gap-2 w-full">
                        <a href="{{ $mailtoUrl }}" 
                           class="w-full text-center px-6 py-2.5 bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold uppercase tracking-widest rounded-xl transition-all shadow-lg shadow-blue-900/50 flex justify-center items-center gap-2">
                           <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                           Aplikasi Email
                        </a>
                        <a href="{{ $gmailUrl }}" target="_blank"
                           class="w-full text-center px-6 py-2.5 bg-slate-50 hover:bg-red-600/80 text-slate-700 hover:text-white border border-slate-300 hover:border-red-500/50 text-xs font-bold uppercase tracking-widest rounded-xl transition-all flex justify-center items-center gap-2">
                           <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M24 5.457v13.909c0 .904-.732 1.636-1.636 1.636h-3.819V11.73L12 16.64l-6.545-4.91v9.273H1.636A1.636 1.636 0 010 19.366V5.457c0-2.023 2.309-3.178 3.927-1.964L5.455 4.64 12 9.548l6.545-4.91 1.528-1.145C21.69 2.28 24 3.434 24 5.457z"/></svg>
                           Buka via Gmail
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Isi Pesan --}}
        <div class="md:col-span-2">
            <div class="bg-white border border-slate-200 rounded-2xl p-8 shadow-2xl relative overflow-hidden group">
                <h3 class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-6 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
                    Isi Pesan / Keluhan
                </h3>
                <div class="prose prose-invert prose-slate max-w-none">
                    <p class="text-slate-800 text-lg leading-relaxed whitespace-pre-wrap font-medium">
                        {{ $feedback->message }}
                    </p>
                </div>
            </div>
            <div class="mt-8 p-6 bg-blue-950/20 border border-blue-900/40 rounded-2xl flex items-center gap-4">
                <div class="w-10 h-10 rounded-full bg-blue-900/40 flex items-center justify-center text-blue-400">
                    💡
                </div>
                <div>
                    <p class="text-blue-300 text-xs font-bold leading-tight">TIP ADMIN</p>
                    <p class="text-slate-600 text-xs mt-1 leading-relaxed">Berikan tanggapan yang ramah dan cepat melalui email pengirim untuk meningkatkan kepuasan pelanggan.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
