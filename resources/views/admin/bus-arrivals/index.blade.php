@extends('layouts.app')
@section('title', 'Kesiapan & Kedatangan Armada')
@section('content')
<div class="relative min-h-[85vh] overflow-hidden">
    {{-- Decorative Background Blobs --}}
    <div class="absolute inset-0 z-0 pointer-events-none">
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-blue-900/20 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob"></div>
        <div class="absolute top-40 -left-20 w-72 h-72 bg-indigo-900/20 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-2000"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 pt-32 pb-12">
        <a href="{{ route('admin.dashboard') }}" class="px-4 py-1.5 bg-slate-50/80 hover:bg-slate-100 text-slate-700 hover:text-slate-900 rounded-full text-xs font-bold border border-slate-300 transition-all flex items-center gap-2 mb-6 group w-fit shadow-lg backdrop-blur-sm">
            <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"></path>
            </svg>
            Kembali ke Dashboard
        </a>
        
        <div class="flex items-center gap-4 mb-8">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-slate-900 text-xl shadow-[0_4px_15px_rgba(59,130,246,0.3)] ring-4 ring-slate-900/50">
                🏁
            </div>
            <div>
                <h1 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300 tracking-tight mb-1">
                    Kesiapan Armada
                </h1>
                <p class="text-slate-600 text-sm">Monitor data bus yang telah tiba di PO dan update status kesiapannya secara realtime.</p>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-8 p-4 rounded-2xl bg-emerald-900/40 border border-emerald-500/30 flex items-start gap-3 shadow-lg shadow-emerald-900/20 backdrop-blur-sm">
                <div class="w-6 h-6 rounded-full bg-emerald-500/20 flex items-center justify-center text-emerald-400 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <div class="text-emerald-100 text-sm font-medium mt-0.5">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Form Tambah -->
            <div class="lg:col-span-1 border border-slate-300/50 bg-white/90 backdrop-blur-xl rounded-3xl p-6 md:p-8 h-fit shadow-2xl relative group hover:border-blue-500/40 transition-colors">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-900/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 rounded-3xl pointer-events-none"></div>
                <h2 class="text-lg font-bold text-slate-900 mb-6 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-blue-500 animate-pulse shadow-[0_0_8px_rgba(59,130,246,0.8)]"></span>
                    Catat Kedatangan
                </h2>
                <form action="{{ route('admin.bus-arrivals.store') }}" method="POST" class="space-y-5 relative z-10">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-widest mb-1.5">Pilih Armada Bus</label>
                        <select name="bus_id" required class="w-full bg-white/50 border border-slate-300/80 text-slate-900 rounded-xl focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 p-3 text-sm transition-all shadow-inner">
                            <option value="">-- Pilih Bus --</option>
                            @foreach($buses as $bus)
                                <option value="{{ $bus->id }}">{{ $bus->name }} ({{ $bus->plate_number }}) - {{ ucfirst($bus->type) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-widest mb-1.5">Tanggal Kedatangan</label>
                        <input type="date" name="arrival_date" required value="{{ date('Y-m-d') }}" class="w-full bg-white/50 border border-slate-300/80 text-slate-900 rounded-xl focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 p-3 text-sm transition-all shadow-inner">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-widest mb-1.5">Status Kesiapan (Besok)</label>
                        <select name="status" required class="w-full bg-white/50 border border-slate-300/80 text-slate-900 rounded-xl focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 p-3 text-sm transition-all shadow-inner">
                            <option value="ready">🟢 Siap Berangkat (Ready)</option>
                            <option value="arrived">🔵 Tiba di PO / Standby</option>
                            <option value="maintenance">🔴 Perawatan (Maintenance)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-widest mb-1.5">Catatan Tambahan</label>
                        <textarea name="notes" rows="3" class="w-full bg-white/50 border border-slate-300/80 text-slate-900 rounded-xl focus:ring-2 focus:ring-blue-500/40 focus:border-blue-500 p-3 text-sm transition-all shadow-inner placeholder-slate-600" placeholder="Opsional..."></textarea>
                    </div>
                    <button type="submit" class="w-full py-3.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-slate-900 font-bold rounded-xl text-sm transition-all focus:ring-4 focus:ring-indigo-500/30 shadow-[0_0_20px_rgba(79,70,229,0.3)] hover:shadow-[0_0_25px_rgba(79,70,229,0.5)] active:scale-[0.98]">
                        Simpan Data Kedatangan
                    </button>
                </form>
            </div>

            <!-- Tabel Data -->
            <div class="lg:col-span-2 border border-slate-300/50 bg-white/90 backdrop-blur-xl rounded-3xl overflow-hidden shadow-2xl flex flex-col">
                <div class="p-6 border-b border-slate-200/80 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        Log Kedatangan Terbaru
                    </h2>
                </div>
                
                <div class="overflow-x-auto flex-1">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-white/50 text-xs text-slate-600 uppercase tracking-widest border-b border-slate-200/80">
                            <tr>
                                <th class="px-6 py-4 font-bold">Tanggal</th>
                                <th class="px-6 py-4 font-bold">Armada Bus</th>
                                <th class="px-6 py-4 font-bold">Status</th>
                                <th class="px-6 py-4 font-bold">Catatan</th>
                                <th class="px-6 py-4 font-bold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/50">
                            @forelse($arrivals as $arr)
                                <tr class="hover:bg-slate-50/40 transition-colors group">
                                    <td class="px-6 py-5">
                                        <div class="text-slate-900 font-medium whitespace-nowrap">{{ $arr->arrival_date->format('d M Y') }}</div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <div class="font-bold text-slate-900 flex items-center gap-2">
                                            <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center text-xs shadow-inner">🚌</div>
                                            <div>
                                                {{ $arr->bus->name }}
                                                <div class="text-[10px] text-slate-600 mt-0.5 tracking-wider font-mono">{{ $arr->bus->plate_number }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-bold uppercase tracking-wider rounded-lg border 
                                            {{ $arr->status === 'ready' ? 'bg-emerald-500/10 border-emerald-500/20 text-emerald-400' : 
                                               ($arr->status === 'arrived' ? 'bg-blue-500/10 border-blue-500/20 text-blue-400' : 'bg-red-500/10 border-red-500/20 text-red-400') }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $arr->status === 'ready' ? 'bg-emerald-500' : ($arr->status === 'arrived' ? 'bg-blue-500' : 'bg-red-500') }}"></span>
                                            {{ $arr->status === 'ready' ? 'Siap Berangkat' : ($arr->status === 'arrived' ? 'Tiba di PO' : 'Perawatan') }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 text-slate-600 italic text-xs max-w-[200px] truncate">
                                        {{ $arr->notes ?: '-' }}
                                    </td>
                                    <td class="px-6 py-5 text-right">
                                        <form method="POST" action="{{ route('admin.bus-arrivals.destroy', $arr) }}" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus catatan kedatangan ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="p-2 rounded-xl text-slate-600 hover:text-red-400 hover:bg-red-500/10 transition-all group-hover:opacity-100 opacity-60">
                                                <svg class="w-5 h-5 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-16 text-center">
                                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-50/50 mb-4 text-2xl">📭</div>
                                        <h3 class="text-sm font-bold text-slate-700 mb-1">Daftar Kosong</h3>
                                        <p class="text-xs text-slate-500">Belum ada data kedatangan armada yang dicatat.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($arrivals->hasPages())
                    <div class="p-4 border-t border-slate-200/80 bg-white">
                        {{ $arrivals->links() }}
                    </div>
                @endif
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
