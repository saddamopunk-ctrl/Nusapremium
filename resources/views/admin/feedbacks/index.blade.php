@extends('layouts.app')

@section('title', 'Feedback & Pesan Masuk')

@section('content')
<div class="max-w-7xl mx-auto px-4 pt-32 pb-12 md:pt-36 md:pb-16">
    <div class="flex items-center justify-between mb-8">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="px-4 py-1.5 bg-slate-50/80 hover:bg-slate-100 text-slate-700 hover:text-slate-900 rounded-full text-xs font-bold border border-slate-300 transition-all flex items-center gap-2 mb-6 group w-fit shadow-lg backdrop-blur-sm">
                <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"></path>
                </svg>
                Kembali ke Dashboard
            </a>
            <h1 class="text-3xl font-bold text-slate-900 mb-2">Feedback & Pesan</h1>
            <p class="text-slate-600">Kelola pesan masuk dari pengunjung dan pelanggan Anda.</p>
        </div>
    </div>

    <div class="bg-white/90 backdrop-blur-xl border border-slate-300/50 rounded-3xl shadow-2xl overflow-hidden shadow-2xl">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/40 border-b border-slate-200">
                    <th class="px-6 py-4 text-xs font-bold text-slate-600 uppercase tracking-widest">Pengirim</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-600 uppercase tracking-widest text-center">Status</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-600 uppercase tracking-widest text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800/50">
                @forelse($feedbacks as $item)
                    <tr class="hover:bg-slate-50/30 transition-colors {{ !$item->is_read ? 'bg-blue-900/10' : '' }}">
                        <td class="px-6 py-5">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-slate-900 
                                    {{ !$item->is_read ? 'bg-blue-600' : 'bg-slate-100' }}">
                                    {{ strtoupper(substr($item->name, 0, 1)) }}
                                </div>
                                <div>
                                    <h4 class="text-slate-900 font-bold">{{ $item->masked_name }}</h4>
                                    <p class="text-slate-500 text-xs">{{ $item->masked_email }} • {{ $item->created_at->diffForHumans() }}</p>
                                    <p class="text-slate-600 text-sm mt-1 line-clamp-1 max-w-md">{{ $item->message }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-5 text-center">
                            @if(!$item->is_read)
                                <span class="px-3 py-1 bg-blue-900/50 text-blue-400 text-[10px] font-bold uppercase tracking-widest rounded-full border border-blue-500/30">
                                    Belum Dibaca
                                </span>
                            @else
                                <span class="px-3 py-1 bg-slate-50 text-slate-500 text-[10px] font-bold uppercase tracking-widest rounded-full border border-slate-300">
                                    Sudah Dibaca
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-5 text-right">
                            <div class="flex items-center justify-end gap-3">
                                @if(!$item->is_read)
                                    <form action="{{ route('admin.feedbacks.read', $item) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="p-2 bg-slate-50 hover:bg-emerald-600 text-slate-600 hover:text-white rounded-lg transition-all" title="Tandai Sudah Dibaca">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.feedbacks.show', $item) }}" 
                                   class="p-2 bg-slate-50 hover:bg-blue-600 text-slate-600 hover:text-white rounded-lg transition-all"
                                   title="Lihat Pesan">
                                   <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                       <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                       <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                   </svg>
                                </a>
                                <form action="{{ route('admin.feedbacks.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 bg-slate-50 hover:bg-red-600 text-slate-600 hover:text-white rounded-lg transition-all" title="Hapus Pesan">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-20 text-center">
                            <div class="text-6xl mb-4">📥</div>
                            <h3 class="text-xl font-bold text-slate-900 mb-2">Belum Ada Pesan</h3>
                            <p class="text-slate-500">Pesan dari pengunjung akan muncul di sini.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-6 border-t border-slate-200">
            {{ $feedbacks->links() }}
        </div>
    </div>
</div>
    </div>
</div>

<style>
    @keyframes blob {
        0% { transform: translate(0px, 0px) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
        100% { transform: translate(0px, 0px) scale(1); }
    }
    .animate-blob { animation: blob 7s infinite; }
    .animation-delay-2000 { animation-delay: 2s; }
</style>
@endsection
