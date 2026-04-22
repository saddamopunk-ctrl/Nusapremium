@extends('layouts.app')

@section('title', 'Riwayat Pesanan')

@section('content')
<div class="max-w-5xl mx-auto px-4 pt-32 pb-24">
    <div class="flex flex-col md:flex-row justify-between items-end gap-6 mb-12">
        <div>
            <h1 class="text-4xl md:text-6xl font-black text-slate-900 tracking-tighter">Riwayat <span class="text-blue-500">Pesanan</span></h1>
            <p class="text-slate-500 font-bold uppercase tracking-[0.2em] text-[11px] mt-2 ml-1">Lacak dan kelola semua perjalanan Anda</p>
        </div>
        <div class="hidden md:flex gap-4">
            <div class="px-6 py-3 bg-white backdrop-blur-xl border border-white/5 rounded-2xl flex flex-col items-center min-w-[120px]">
                <span class="text-2xl font-black text-slate-900 tracking-tighter">{{ $bookings->total() }}</span>
                <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest">Total Pesanan</span>
            </div>
        </div>
    </div>

    @if($bookings->isEmpty())
        <div class="relative group">
            <div class="absolute inset-0 bg-blue-600/5 blur-[100px] rounded-full"></div>
            <div class="relative text-center py-24 bg-white backdrop-blur-3xl border border-slate-900/10 rounded-[3rem] shadow-2xl">
                <div class="text-7xl mb-6 grayscale opacity-30 group-hover:grayscale-0 group-hover:opacity-100 transition-all duration-700 transform group-hover:scale-110">🎫</div>
                <h3 class="text-2xl font-black text-slate-900 tracking-tight mb-2 uppercase">Belum Ada Pesanan</h3>
                <p class="text-slate-500 font-bold text-sm mb-8 tracking-wide">Jelajahi destinasi baru dan mulai petualangan Anda sekarang juga!</p>
                <a href="{{ route('search.index') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-white text-slate-950 hover:bg-blue-600 hover:text-white font-black rounded-2xl transition-all duration-300 shadow-xl text-xs uppercase tracking-widest active:scale-95">
                    Cari Tiket Sekarang
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    @else
        <div class="space-y-6">
            @foreach($bookings as $booking)
                <div class="bg-white backdrop-blur-3xl border border-white/5 hover:border-blue-500/30 rounded-[2.5rem] p-8 md:p-10 transition-all duration-500 shadow-xl hover:shadow-blue-500/5 group relative overflow-hidden">
                    <div class="absolute -top-24 -right-24 w-64 h-64 bg-blue-600/5 rounded-full blur-3xl group-hover:bg-blue-600/10 transition-colors"></div>
                    
                    <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
                        <div class="flex-1">
                            <div class="flex flex-wrap items-center gap-4 mb-6">
                                <span class="bg-white border border-slate-200 text-blue-400 font-black text-[10px] px-3 py-1.5 rounded-xl uppercase tracking-widest shadow-inner">
                                    #{{ $booking->booking_code }}
                                </span>
                                <span class="flex items-center gap-2 px-3 py-1.5 text-[9px] font-black uppercase tracking-[0.15em] rounded-full
                                    @if($booking->status === 'confirmed') bg-emerald-500/10 text-emerald-400 border border-emerald-500/20
                                    @elseif($booking->status === 'pending')   bg-amber-500/10  text-amber-400  border border-amber-500/20
                                    @elseif($booking->status === 'awaiting_confirmation') bg-blue-500/10 text-blue-400 border border-blue-500/20
                                    @elseif($booking->status === 'rejected') bg-orange-500/10 text-orange-400 border border-orange-500/20
                                    @elseif($booking->status === 'cancelled') bg-red-500/10     text-red-400     border border-red-500/20
                                    @else                                     bg-slate-50/10   text-slate-600   border border-slate-200/20
                                    @endif">
                                    <span class="w-1.5 h-1.5 rounded-full animate-pulse
                                        @if($booking->status === 'confirmed') bg-emerald-400
                                        @elseif($booking->status === 'pending')   bg-amber-400
                                        @elseif($booking->status === 'awaiting_confirmation') bg-blue-400
                                        @elseif($booking->status === 'rejected') bg-orange-400
                                        @elseif($booking->status === 'cancelled') bg-red-400
                                        @else                                     bg-slate-400
                                        @endif"></span>
                                    {{ $booking->status_label }}
                                </span>
                                <span class="text-[10px] font-black text-slate-600 uppercase tracking-widest">{{ $booking->created_at->translatedFormat('d M Y') }}</span>
                            </div>
                            
                            <div class="flex flex-col md:flex-row md:items-center gap-6">
                                <div class="flex items-center gap-6 min-w-[280px]">
                                    <div class="text-left">
                                        <p class="text-2xl font-black text-slate-900 tracking-tighter uppercase">{{ $booking->schedule->route->origin }}</p>
                                        <p class="text-[9px] font-bold text-slate-500 uppercase tracking-widest">Keberangkatan</p>
                                    </div>
                                    <div class="flex flex-col items-center gap-1 opacity-20">
                                        <div class="w-8 h-px bg-slate-500"></div>
                                        <span>🚌</span>
                                    </div>
                                    <div class="text-left">
                                        <p class="text-2xl font-black text-slate-900 tracking-tighter uppercase">{{ $booking->schedule->route->destination }}</p>
                                        <p class="text-[9px] font-bold text-slate-500 uppercase tracking-widest">Tujuan</p>
                                    </div>
                                </div>
                                
                                <div class="h-10 w-px bg-slate-50 hidden md:block opacity-40"></div>
                                
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-lg">🚐</div>
                                    <div>
                                        <p class="text-sm font-black text-slate-900 tracking-tight uppercase">{{ $booking->schedule->bus->name }}</p>
                                        <p class="text-[9px] font-bold text-slate-500 uppercase tracking-widest">{{ $booking->schedule->departure_time->translatedFormat('l, d F Y - H:i') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-col md:flex-row items-center gap-6 pt-6 lg:pt-0 border-t border-white/5 lg:border-t-0">
                            <div class="md:text-right flex-1">
                                <p class="text-[9px] font-black text-slate-500 uppercase tracking-widest mb-1">Total Pembayaran</p>
                                <p class="text-3xl font-black text-emerald-400 tracking-tighter">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                                <p class="text-[10px] font-bold text-slate-600 uppercase tracking-widest">{{ $booking->total_seats }} Kursi</p>
                            </div>
                            
                            <div class="flex gap-2 w-full md:w-auto">
                                <form action="{{ route('bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pesanan ini dari riwayat?');" class="flex-1">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-full md:w-12 h-12 md:h-14 flex items-center justify-center text-slate-600 hover:text-red-400 bg-white border border-slate-200 hover:border-red-400/30 rounded-2xl transition-all" title="Hapus dari Riwayat">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </form>
                                <a href="{{ route('bookings.show', $booking) }}"
                                   class="flex-[2] md:min-w-[140px] h-12 md:h-14 flex items-center justify-center bg-white text-slate-950 hover:bg-blue-600 hover:text-white font-black text-[10px] uppercase tracking-widest rounded-2xl transition-all duration-300 shadow-xl active:scale-95">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-12">
            {{ $bookings->links() }}
        </div>
    @endif
</div>
@endsection
