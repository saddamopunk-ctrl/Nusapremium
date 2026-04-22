@extends('layouts.app')

@section('title', 'Detail Booking — ' . $booking->booking_code)

@section('content')
@push('css')
<style>
    @keyframes shine {
        from { left: -100%; }
        to { left: 100%; }
    }
    .animate-shine {
        position: relative;
        overflow: hidden;
    }
    .animate-shine::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 50%;
        height: 100%;
        background: linear-gradient(to right, transparent, rgba(255,255,255,0.2), transparent);
        transform: skewX(-25deg);
        animation: shine 3s infinite;
    }
</style>
@endpush
<div class="max-w-4xl mx-auto px-4 pt-32 pb-24">

    {{-- Status Header --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 mb-12">
        <div>
            <div class="flex items-center gap-4 mb-4">
                <div class="group relative flex items-center">
                    <span class="px-4 py-1.5 bg-white/80 border border-slate-200 text-blue-400 font-black text-xs rounded-xl tracking-widest shadow-[0_0_20px_rgba(59,130,246,0.1)] group-hover:border-blue-500/50 transition-colors">#{{ $booking->booking_code }}</span>
                    <button @click="navigator.clipboard.writeText('{{ $booking->booking_code }}'); $dispatch('notify', { message: 'Kode booking disalin!', type: 'success' })" 
                            class="ml-2 w-8 h-8 flex items-center justify-center rounded-lg bg-white border border-slate-200 text-slate-500 hover:text-blue-400 hover:border-blue-500/30 transition-all opacity-0 group-hover:opacity-100"
                            title="Salin Kode">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    </button>
                </div>
                <div class="w-1 h-1 rounded-full bg-slate-50"></div>
                <p class="text-[10px] font-black text-slate-600 uppercase tracking-[0.2em] leading-none">Dipesan {{ $booking->created_at->translatedFormat('d F Y, H:i') }}</p>
            </div>
            <h1 class="text-5xl font-black text-slate-900 tracking-tighter leading-none">Detail <span class="bg-gradient-to-r from-blue-400 to-indigo-500 bg-clip-text text-transparent">Pemesanan</span></h1>
        </div>
        <div class="flex items-center gap-4">
             <span class="px-8 py-3.5 rounded-2xl text-[11px] font-black uppercase tracking-[0.25em] transition-all duration-500 shadow-2xl border flex items-center gap-3
                @if($booking->status === 'confirmed') bg-emerald-500/10 text-emerald-400 border-emerald-500/20 shadow-emerald-500/5
                @elseif($booking->status === 'pending')   bg-amber-500/10  text-amber-400  border-amber-500/20 shadow-amber-500/5
                @elseif($booking->status === 'awaiting_confirmation') bg-blue-500/10 text-blue-400 border-blue-500/20 shadow-blue-500/5
                @elseif(in_array($booking->status, ['cancelled', 'expired'])) bg-red-500/10 text-red-400 border-red-500/20 shadow-red-500/5
                @else bg-slate-50 text-slate-600 border-slate-300 @endif">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full opacity-75
                        @if($booking->status === 'confirmed') bg-emerald-400
                        @elseif($booking->status === 'pending')   bg-amber-400
                        @elseif($booking->status === 'awaiting_confirmation') bg-blue-400
                        @elseif(in_array($booking->status, ['cancelled', 'expired'])) bg-red-400
                        @else bg-slate-400 @endif"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2
                        @if($booking->status === 'confirmed') bg-emerald-500
                        @elseif($booking->status === 'pending')   bg-amber-500
                        @elseif($booking->status === 'awaiting_confirmation') bg-blue-500
                        @elseif(in_array($booking->status, ['cancelled', 'expired'])) bg-red-500
                        @else bg-slate-500 @endif"></span>
                </span>
                {{ $booking->status_label }}
            </span>
        </div>
    </div>

    {{-- Expiry countdown (hanya untuk pending) --}}
    @if($booking->status === 'pending' && $booking->expires_at && $booking->expires_at->isFuture())
        @php
            $isLoket = $booking->payment && $booking->payment->payment_method === 'Loket / Cash';
            $showCountdown = true;
            if ($isLoket) {
                // Countdown starts 1 hour before departure
                $countdownStartTime = $booking->schedule->departure_time->copy()->subHours(1);
                $showCountdown = now()->greaterThanOrEqualTo($countdownStartTime);
            }
        @endphp

        @if($showCountdown)
            <div class="group relative bg-amber-500/5 backdrop-blur-3xl border border-amber-500/20 rounded-[3.5rem] p-10 mb-12 flex flex-col md:flex-row items-center gap-10 shadow-[0_25px_60px_-15px_rgba(245,158,11,0.15)] overflow-hidden"
                 x-data="countdown('{{ $booking->expires_at->toIso8601String() }}')" x-init="init()">
                
                {{-- Decorative Glows --}}
                <div class="absolute -top-24 -right-24 w-64 h-64 bg-amber-500/10 rounded-full blur-[100px] group-hover:bg-amber-500/20 transition-colors duration-1000"></div>
                
                <div class="relative w-24 h-24 rounded-[2.5rem] bg-gradient-to-br from-amber-500/10 to-orange-700/20 border border-amber-500/30 flex items-center justify-center text-5xl shadow-2xl group-hover:scale-110 transition-transform duration-700">
                    <span class="animate-pulse" x-text="hours !== '00' ? '⏳' : '⚠️'"></span>
                </div>
                
                <div class="flex-1 text-center md:text-left relative z-10">
                    <h3 class="text-amber-400 font-black text-2xl tracking-tighter mb-2">Selesaikan Pembayaran</h3>
                    <p class="text-slate-500 font-bold text-sm tracking-wide leading-relaxed max-w-sm">Pesanan Anda akan hangus otomatis jika melewati batas waktu pembayaran.</p>
                </div>
                
                <div class="flex justify-center md:justify-end gap-3 md:gap-5 relative z-10">
                    <template x-if="hours !== '00'">
                        <div class="flex flex-col items-center justify-center w-20 md:w-24 h-20 md:h-24 bg-white/80 rounded-[2rem] border border-amber-500/30 shadow-[0_15px_30px_rgba(0,0,0,0.5)]">
                            <span class="text-3xl md:text-4xl font-black text-slate-900 tracking-tighter tabular-nums" x-text="hours">--</span>
                            <span class="text-[9px] text-amber-600 font-black uppercase tracking-[0.2em] mt-2">Jam</span>
                        </div>
                    </template>
                    <div class="flex flex-col items-center justify-center w-20 md:w-24 h-20 md:h-24 bg-white/80 rounded-[2rem] border border-amber-500/30 shadow-[0_15px_30px_rgba(0,0,0,0.5)]">
                        <span class="text-3xl md:text-4xl font-black text-slate-900 tracking-tighter tabular-nums" x-text="minutes">--</span>
                        <span class="text-[9px] text-amber-600 font-black uppercase tracking-[0.2em] mt-2">Menit</span>
                    </div>
                    <div class="flex flex-col items-center justify-center w-20 md:w-24 h-20 md:h-24 bg-white/80 rounded-[2rem] border border-amber-500/30 shadow-[0_15px_30px_rgba(0,0,0,0.5)]">
                        <span class="text-3xl md:text-4xl font-black text-slate-900 tracking-tighter tabular-nums" x-text="seconds">--</span>
                        <span class="text-[9px] text-amber-600 font-black uppercase tracking-[0.2em] mt-2">Detik</span>
                    </div>
                </div>
            </div>
        @endif
    @endif

    {{-- Rejection Notice --}}
    @if($booking->status === 'pending' && $booking->payment && $booking->payment->status === 'rejected')
        <div class="bg-red-500/5 backdrop-blur-3xl border border-red-500/20 rounded-[3rem] p-10 mb-12 shadow-2xl relative overflow-hidden group">
            <div class="absolute -top-12 -left-12 w-48 h-48 bg-red-500/10 rounded-full blur-[80px]"></div>
            
            <div class="flex items-center gap-8 mb-8 relative z-10">
                <div class="w-16 h-16 rounded-2xl bg-red-500/20 border border-red-500/30 flex items-center justify-center text-4xl shadow-inner group-hover:scale-110 transition-transform duration-500">⚠️</div>
                <div>
                    <h3 class="text-red-400 font-black text-2xl tracking-tighter">Bukti Pembayaran Ditolak</h3>
                    <p class="text-slate-500 font-bold text-[10px] uppercase tracking-[0.2em] mt-1">Silakan teliti alasan penolakan di bawah ini</p>
                </div>
            </div>
            
            <div class="bg-white/60 border border-red-500/20 rounded-[2rem] p-8 relative">
                 <div class="flex flex-col gap-2">
                    <p class="text-[10px] font-black text-red-500 uppercase tracking-[0.25em] mb-1">Catatan Admin</p>
                    <p class="text-slate-800 font-bold italic text-lg leading-relaxed">"{{ $booking->payment->admin_notes }}"</p>
                 </div>
                 <div class="mt-8 pt-8 border-t border-red-500/10 flex flex-col sm:flex-row justify-between items-center gap-4">
                    <p class="text-[9px] font-black text-slate-600 uppercase tracking-widest leading-none">Ditolak pada {{ $booking->payment->rejected_at?->translatedFormat('d M Y, H:i') }}</p>
                    <span class="px-5 py-2 bg-red-500 text-white text-[9px] font-black uppercase tracking-widest rounded-full shadow-[0_5px_15px_rgba(239,68,68,0.4)]">Aksi Diperlukan</span>
                 </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 mb-12">
        {{-- Detail Perjalanan & Penumpang --}}
        <div class="lg:col-span-2 space-y-8">
            {{-- Detail Perjalanan (Modern Timeline) --}}
            <div class="bg-white backdrop-blur-3xl border border-slate-900/10 rounded-[3.5rem] p-10 md:p-12 shadow-2xl relative overflow-hidden group">
                <div class="absolute -top-24 -left-24 w-64 h-64 bg-blue-600/5 rounded-full blur-[100px]"></div>
                
                <div class="flex items-center justify-between mb-12 relative z-10">
                    <h2 class="text-[12px] font-black text-slate-500 uppercase tracking-[0.4em]">Detail Perjalanan</h2>
                    <span class="px-4 py-2 bg-blue-500/10 border border-blue-500/20 rounded-xl text-[10px] items-center gap-2 font-black text-blue-400 uppercase tracking-widest flex shadow-[0_0_15px_rgba(59,130,246,0.1)]">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                        </span>
                        Confirmed Route
                    </span>
                </div>

                <div class="flex items-center justify-between gap-10 mb-12 relative z-10 px-4">
                    <div class="relative">
                        <p class="text-5xl font-black text-slate-900 tracking-tighter leading-none mb-2">{{ $booking->schedule->departure_time->format('H:i') }}</p>
                        <p class="text-[11px] font-black text-blue-400 uppercase tracking-[0.2em]">{{ $booking->schedule->route->origin }}</p>
                        <div class="absolute -left-6 top-1/2 -translate-y-1/2 w-1.5 h-10 bg-gradient-to-b from-blue-500/0 via-blue-500/40 to-blue-500/0 rounded-full"></div>
                    </div>
                    
                    <div class="flex-1 relative h-12 flex items-center">
                        {{-- Multi-layered Timeline --}}
                        <div class="absolute inset-x-0 top-1/2 -translate-y-1/2 h-[2px] bg-slate-50 rounded-full"></div>
                        <div class="absolute inset-x-0 top-1/2 -translate-y-1/2 h-[2px] bg-gradient-to-r from-blue-500/0 via-blue-500 to-blue-500/0 animate-pulse"></div>
                        
                        <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-14 h-14 bg-white border border-slate-200 rounded-2xl flex items-center justify-center shadow-2xl group-hover:scale-110 group-hover:rotate-12 transition-all duration-700">
                            <svg class="w-7 h-7 text-blue-500/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 5H11V7H13V5ZM13 9H11V11H13V9ZM13 13H11V15H13V13ZM13 17H11V19H13V17ZM17 5H15V7H17V5ZM17 9H15V11H17V9ZM17 13H15V15H17V13ZM17 17H15V19H17V17ZM7 5H5V7H7V5ZM7 9H5V11H7V9ZM7 13H5V15H7V13ZM7 17H5V19H7V17Z"/></svg>
                        </div>
                    </div>

                    <div class="text-right relative">
                        <p class="text-5xl font-black text-slate-900 tracking-tighter leading-none mb-2">{{ $booking->schedule->arrival_time->format('H:i') }}</p>
                        <p class="text-[11px] font-black text-blue-400 uppercase tracking-[0.2em]">{{ $booking->schedule->route->destination }}</p>
                        <div class="absolute -right-6 top-1/2 -translate-y-1/2 w-1.5 h-10 bg-gradient-to-b from-blue-500/0 via-blue-500/40 to-blue-500/0 rounded-full"></div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-10 pt-10 border-t border-white/[0.05] relative z-10">
                    <div class="group/info">
                        <p class="text-[10px] font-black text-slate-600 uppercase tracking-[0.3em] mb-2 group-hover/info:text-blue-500 transition-colors">Armada Bus</p>
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-white rounded-lg border border-slate-200 text-blue-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-md font-black text-slate-900 tracking-tight uppercase leading-none mb-1">{{ $booking->schedule->bus->name }}</p>
                                <p class="text-[11px] font-bold text-slate-500 tracking-wide">{{ ucfirst($booking->schedule->bus->type) }} Premium Class</p>
                            </div>
                        </div>
                    </div>
                    <div class="text-right group/info">
                        <p class="text-[10px] font-black text-slate-600 uppercase tracking-[0.3em] mb-2 group-hover/info:text-blue-500 transition-colors">Tanggal Berangkat</p>
                        <div class="flex items-center justify-end gap-3">
                            <div>
                                <p class="text-md font-black text-slate-900 tracking-tight leading-none mb-1">{{ $booking->schedule->departure_time->translatedFormat('l, d F Y') }}</p>
                                <p class="text-[11px] font-bold text-slate-500 tracking-wide">Pukul {{ $booking->schedule->departure_time->format('H:i') }} WITA</p>
                            </div>
                            <div class="p-2 bg-white rounded-lg border border-slate-200 text-blue-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Detail Penumpang (Ticket Stub Aesthetic) --}}
            <div class="bg-white backdrop-blur-3xl border border-slate-900/10 rounded-[3.5rem] p-10 md:p-12 shadow-2xl relative overflow-hidden group">
                <div class="flex items-center justify-between mb-10">
                    <h2 class="text-[12px] font-black text-slate-500 uppercase tracking-[0.4em]">Manifest Penumpang</h2>
                    <span class="text-[10px] font-black text-blue-500 uppercase tracking-widest">{{ count($booking->bookingSeats) }} Kursi Dipesan</span>
                </div>
                
                <div class="space-y-6">
                    @foreach($booking->bookingSeats as $seat)
                        <div class="relative flex transition-all duration-500 group/ticket">
                            {{-- Ticket Content --}}
                            <div class="flex-1 flex items-center justify-between p-7 bg-white/60 border border-slate-900/10 border-r-0 rounded-l-[2rem] group-hover/ticket:bg-white/80 group-hover/ticket:border-blue-500/30 transition-all">
                                <div class="flex items-center gap-6">
                                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-600/10 to-indigo-600/20 border border-blue-500/30 flex flex-col items-center justify-center text-blue-400 shadow-inner group-hover/ticket:scale-110 transition-transform">
                                        <span class="text-[9px] font-black uppercase tracking-tighter opacity-60">SEAT</span>
                                        <span class="text-xl font-black">{{ $seat->seat->seat_number }}</span>
                                    </div>
                                    <div>
                                        <p class="text-md font-black text-slate-900 tracking-tight uppercase mb-1">{{ $seat->passenger_name }}</p>
                                        <div class="flex items-center gap-2 text-slate-500 font-bold text-[10px] tracking-widest uppercase">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                            <span>{{ $seat->passenger_id_number ?? 'No. WhatsApp' }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-[10px] font-black text-slate-600 uppercase tracking-widest mb-1">Tiket Price</p>
                                    <p class="text-lg font-black text-blue-400 tracking-tighter leading-none">Rp {{ number_format($seat->price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            
                            {{-- Ticket Divider (Dashed) --}}
                            <div class="relative w-8 bg-white/60 border-y border-slate-900/10 flex flex-col items-center justify-between py-2 group-hover/ticket:border-blue-500/30 group-hover/ticket:bg-white/80 transition-all">
                                <div class="w-4 h-4 rounded-full bg-white border border-slate-900/10 -mt-4"></div>
                                <div class="flex-1 border-r-2 border-dashed border-slate-900/10 my-2"></div>
                                <div class="w-4 h-4 rounded-full bg-white border border-slate-900/10 -mb-4"></div>
                            </div>

                            {{-- Ticket Stub (Right End) --}}
                            <div class="w-16 bg-white/60 border border-slate-900/10 border-l-0 rounded-r-[2rem] flex items-center justify-center group-hover/ticket:bg-white/80 group-hover/ticket:border-blue-500/30 transition-all">
                                <span class="text-[10px] font-black text-slate-700 uppercase tracking-[0.5em] origin-center -rotate-90 select-none whitespace-nowrap">NUSA PREMIUM</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Panel Pembayaran (Glassmorphism Expansion) --}}
        <div class="lg:col-span-1">
            <div class="bg-white backdrop-blur-3xl border border-slate-900/10 rounded-[3.5rem] p-10 shadow-2xl sticky top-32 overflow-hidden group/sidebar hover:border-blue-500/20 transition-all duration-700">
                <div class="absolute -top-24 -right-24 w-48 h-48 bg-emerald-600/5 rounded-full blur-[80px] group-hover/sidebar:bg-emerald-600/10 transition-colors"></div>
                
                <h2 class="text-xl font-black text-slate-900 tracking-tighter mb-10">Informasi Bayar</h2>
                
                <div class="space-y-6 mb-10">
                    <div class="bg-white/40 p-6 rounded-2xl border border-white/[0.03] shadow-inner group-hover/sidebar:border-slate-900/10 transition-all duration-500">
                        <div class="flex justify-between items-center text-[11px] font-black text-slate-500 uppercase tracking-[0.2em] mb-4">
                            <span>{{ $booking->total_seats }} TIKET TERPILIH</span>
                            <span class="text-xs text-slate-900">×{{ number_format($booking->bookingSeats->first()->price, 0, ',', '.') }}</span>
                        </div>
                        <div class="pt-6 border-t border-slate-200/40">
                            <p class="text-[11px] font-black text-blue-500 uppercase tracking-[0.3em] mb-2">Total Tagihan</p>
                            <div class="flex items-baseline gap-2">
                                <span class="text-xs font-black text-blue-400 opacity-60">IDR</span>
                                <p class="text-4xl font-black text-slate-900 tracking-tighter tabular-nums">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                @if($booking->payment && $booking->payment->status === 'paid')
                    <div class="bg-emerald-500/5 border border-emerald-500/20 rounded-[2.5rem] p-8 text-center shadow-2xl relative overflow-hidden group/success">
                        <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/10 to-transparent"></div>
                        <div class="relative z-10">
                            <div class="w-16 h-16 rounded-2xl bg-emerald-500/20 border border-emerald-500/30 flex items-center justify-center text-3xl mb-4 mx-auto shadow-inner animate-pulse">✅</div>
                            <p class="text-[11px] font-black text-emerald-400 uppercase tracking-[0.3em] mb-2">Status Lunas</p>
                            <p class="text-md font-black text-slate-900 tracking-tight mb-2 uppercase">{{ $booking->payment->payment_method }}</p>
                            <div class="w-8 h-px bg-slate-50 mx-auto mb-3"></div>
                            <p class="text-[9px] font-black text-slate-500 uppercase tracking-[0.2em]">{{ $booking->payment->paid_at?->translatedFormat('d M Y - H:i') }}</p>
                        </div>
                    </div>
                @else
                    <div class="space-y-4">
                        <div class="flex items-center gap-4 py-5 px-6 bg-white/60 border border-slate-200 rounded-3xl hover:border-blue-500/30 transition-all">
                            <div class="w-12 h-12 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-2xl shadow-inner group-hover/sidebar:scale-110 transition-transform">💳</div>
                            <div class="flex-1">
                                <p class="text-[9px] font-black text-slate-600 uppercase tracking-[0.3em] leading-none mb-1.5">Metode Bayar</p>
                                <p class="text-[11px] font-black text-slate-900 tracking-widest uppercase">{{ $booking->payment->payment_method ?? 'Belum Dipilih' }}</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Form Pembayaran (hanya untuk status pending) --}}
    @if($booking->status === 'pending' && $booking->expires_at && $booking->expires_at->isFuture())
        @if($booking->payment && $booking->payment->payment_method === 'Loket / Cash')
            <div class="bg-emerald-600/10 backdrop-blur-3xl border border-emerald-500/20 rounded-[3rem] p-10 md:p-16 shadow-2xl relative overflow-hidden group mb-10 text-center">
                <div class="absolute -top-24 -left-24 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl group-hover:scale-110 transition-transform duration-1000"></div>
                
                <div class="relative z-10 flex flex-col items-center">
                    <div class="w-24 h-24 rounded-[2rem] bg-emerald-600/20 border border-emerald-500/30 flex items-center justify-center text-6xl mb-6 shadow-inner animate-pulse">🎟️</div>
                    <h2 class="text-3xl font-black text-slate-900 tracking-tighter mb-4">Bayar di <span class="text-emerald-500">Loket</span></h2>
                    <p class="text-slate-600 font-medium text-sm max-w-lg mb-8 leading-relaxed">Silakan menuju loket utama BusTicket Nusa terdekat dan sebutkan atau tunjukkan nomor pesanan <strong class="text-slate-900 tracking-widest bg-white px-2 py-1 rounded-md border border-slate-300">#{{ $booking->booking_code }}</strong> kepada petugas tiket kami untuk melunasi pembayaran secara tunai.</p>
                    
                    <div class="flex items-center gap-4 p-5 bg-red-500/10 border border-red-500/20 rounded-[1.5rem]">
                        <span class="text-2xl animate-bounce">⏳</span>
                        <div class="text-left">
                            <p class="text-[9px] font-black text-red-500 uppercase tracking-widest mb-0.5">Batas Waktu Pembayaran</p>
                            <p class="text-slate-900 font-bold text-sm tracking-tight">Maksimal 30 Menit Sebelum Keberangkatan</p>
                        </div>
                    </div>
                </div>

                {{-- Batal Command --}}
                <div class="flex justify-center mt-12 relative z-10">
                    <form method="POST" action="{{ route('bookings.cancel', $booking) }}">
                        @csrf
                        <button type="submit" 
                                onclick="return confirm('Yakin ingin membatalkan pesanan ini?')"
                                class="text-[10px] font-black text-slate-600 hover:text-red-500 uppercase tracking-[0.3em] transition-colors flex items-center gap-2 group">
                            <span class="w-6 h-px bg-slate-50 group-hover:bg-red-500/50 transition-colors"></span>
                            Batalkan Transaksi Ini
                            <span class="w-6 h-px bg-slate-50 group-hover:bg-red-500/50 transition-colors"></span>
                        </button>
                    </form>
                </div>
            </div>
        @else
        <form method="POST" action="{{ route('bookings.pay', $booking) }}" enctype="multipart/form-data" class="mb-12 space-y-10" x-data="{ tab: 'transfer', selectedMethod: '', fileName: '', previewUrl: '' }">
            @csrf
            
            <div class="bg-white backdrop-blur-3xl border border-slate-900/10 rounded-[4rem] p-12 shadow-2xl relative overflow-hidden group">
                <div class="absolute -top-32 -right-32 w-80 h-80 bg-blue-600/5 rounded-full blur-[120px]"></div>
                
                <h2 class="text-3xl font-black text-slate-900 tracking-tighter mb-12 relative z-10 text-center">Pilih Metode <span class="text-blue-500">Pembayaran</span></h2>
                
                {{-- Tabs Header --}}
                <div class="flex flex-wrap justify-center gap-4 mb-12 relative z-10">
                    <button type="button" @click="tab = 'transfer'; selectedMethod = ''"
                            :class="tab === 'transfer' ? 'bg-blue-600 text-white shadow-[0_15px_40px_rgba(37,99,235,0.3)] border-blue-400/50' : 'bg-white/80 text-slate-500 hover:text-slate-900 border-slate-200'"
                            class="px-8 py-4 rounded-2xl text-[11px] font-black uppercase tracking-[0.25em] transition-all duration-500 border">
                        🏛️ Bank Transfer
                    </button>
                    <button type="button" @click="tab = 'virtual_account'; selectedMethod = ''"
                            :class="tab === 'virtual_account' ? 'bg-blue-600 text-white shadow-[0_15px_40px_rgba(37,99,235,0.3)] border-blue-400/50' : 'bg-white/80 text-slate-500 hover:text-slate-900 border-slate-200'"
                            class="px-8 py-4 rounded-2xl text-[11px] font-black uppercase tracking-[0.25em] transition-all duration-500 border">
                        🛡️ Virtual Account
                    </button>
                    <button type="button" @click="tab = 'e_wallet'; selectedMethod = ''"
                            :class="tab === 'e_wallet' ? 'bg-blue-600 text-white shadow-[0_15px_40px_rgba(37,99,235,0.3)] border-blue-400/50' : 'bg-white/80 text-slate-500 hover:text-slate-900 border-slate-200'"
                            class="px-8 py-4 rounded-2xl text-[11px] font-black uppercase tracking-[0.25em] transition-all duration-500 border">
                        📱 E-Wallet
                    </button>
                </div>

                {{-- Hidden input for selected method --}}
                <input type="hidden" name="payment_method" :value="selectedMethod" required>

                {{-- Tab Content Grid --}}
                <div class="relative z-10 max-w-2xl mx-auto">
                    {{-- Transfer Bank --}}
                    <div x-show="tab === 'transfer'" x-transition class="grid grid-cols-2 md:grid-cols-4 gap-5">
                        <template x-for="bank in ['BCA', 'Bank Mandiri', 'BNI', 'BRI']">
                            <label class="cursor-pointer relative group/bank">
                                <input type="radio" :value="bank" x-model="selectedMethod" class="peer sr-only">
                                <div class="flex flex-col items-center justify-center p-8 border border-white/5 rounded-[2.5rem] bg-white/50 hover:border-blue-500/30 peer-checked:border-blue-500 peer-checked:bg-blue-600/10 transition-all duration-700 shadow-inner group-hover/bank:scale-105">
                                    <span class="text-xs font-black text-slate-500 group-hover/bank:text-slate-900 transition-colors uppercase tracking-[0.2em]" :class="selectedMethod === bank ? '!text-blue-400' : ''" x-text="bank"></span>
                                </div>
                                <div class="absolute -top-1 -right-1 w-7 h-7 bg-blue-500 text-white rounded-full flex items-center justify-center scale-0 peer-checked:scale-100 transition-transform duration-500 shadow-2xl z-10">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="4"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                            </label>
                        </template>
                    </div>

                    {{-- Virtual Account --}}
                    <div x-show="tab === 'virtual_account'" x-cloak x-transition class="grid grid-cols-2 md:grid-cols-3 gap-5">
                        <template x-for="va in ['BCA VA', 'Mandiri VA', 'BNI VA']">
                            <label class="cursor-pointer relative group/bank">
                                <input type="radio" :value="va" x-model="selectedMethod" class="peer sr-only">
                                <div class="flex flex-col items-center justify-center p-8 border border-white/5 rounded-[2.5rem] bg-white/50 hover:border-blue-500/30 peer-checked:border-blue-500 peer-checked:bg-blue-600/10 transition-all duration-700 shadow-inner group-hover/bank:scale-105">
                                    <span class="text-xs font-black text-slate-500 group-hover/bank:text-slate-900 transition-colors uppercase tracking-[0.2em]" :class="selectedMethod === va ? '!text-blue-400' : ''" x-text="va"></span>
                                </div>
                                <div class="absolute -top-1 -right-1 w-7 h-7 bg-blue-500 text-white rounded-full flex items-center justify-center scale-0 peer-checked:scale-100 transition-transform duration-500 shadow-2xl z-10">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="4"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                            </label>
                        </template>
                    </div>

                    {{-- E-Wallet --}}
                    <div x-show="tab === 'e_wallet'" x-cloak x-transition class="grid grid-cols-2 md:grid-cols-4 gap-5">
                        <template x-for="ewallet in ['GoPay', 'OVO', 'DANA', 'ShopeePay']">
                            <label class="cursor-pointer relative group/bank">
                                <input type="radio" :value="ewallet" x-model="selectedMethod" class="peer sr-only">
                                <div class="flex flex-col items-center justify-center p-8 border border-white/5 rounded-[2.5rem] bg-white/50 hover:border-blue-500/30 peer-checked:border-blue-500 peer-checked:bg-blue-600/10 transition-all duration-700 shadow-inner group-hover/bank:scale-105">
                                    <span class="text-[10px] font-black text-slate-500 group-hover/bank:text-slate-900 transition-colors uppercase tracking-[0.15em]" :class="selectedMethod === ewallet ? '!text-blue-400' : ''" x-text="ewallet"></span>
                                </div>
                                <div class="absolute -top-1 -right-1 w-7 h-7 bg-blue-500 text-white rounded-full flex items-center justify-center scale-0 peer-checked:scale-100 transition-transform duration-500 shadow-2xl z-10">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="4"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                            </label>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Informasi E-Wallet (Enhanced with modern UI) --}}
            <div x-show="['GoPay', 'OVO', 'DANA', 'ShopeePay'].includes(selectedMethod)" x-cloak x-transition class="bg-emerald-500/5 backdrop-blur-3xl border border-emerald-500/20 rounded-[4rem] p-12 shadow-2xl relative overflow-hidden group">
                <div class="absolute -top-32 -right-32 w-80 h-80 bg-emerald-500/10 rounded-full blur-[120px] group-hover:bg-emerald-500/20 transition-all duration-1000"></div>
                
                <div class="relative z-10 flex flex-col md:flex-row items-center gap-16">
                    <div class="bg-white p-8 rounded-[3rem] shadow-[0_30px_90px_rgba(0,0,0,0.6)] flex flex-col items-center gap-6 transition-transform duration-1000 group-hover:rotate-2">
                        <div class="w-48 h-48 bg-slate-50 rounded-[2rem] p-4 border border-slate-100 shadow-inner">
                            <img :src="'/images/qr/' + selectedMethod.toLowerCase().replace(' ', '') + '.png'" 
                                 class="w-full h-full object-contain" 
                                 :alt="'QR ' + selectedMethod">
                        </div>
                        <div class="bg-white px-8 py-4 rounded-2xl border border-slate-200 shadow-2xl relative group/copy cursor-pointer active:scale-95 transition-all"
                             @click="
                                navigator.clipboard.writeText('082338346184');
                                $dispatch('notify', { message: 'Nomor disalin!', type: 'success' });
                             ">
                            <p class="text-emerald-400 font-black text-2xl tracking-[0.1em] font-mono">082338346184</p>
                            <span class="absolute -top-3 -right-3 px-3 py-1 bg-emerald-500 text-[9px] text-white font-black rounded-full opacity-0 group-hover/copy:opacity-100 transition-all shadow-xl">KLIK SALIN</span>
                        </div>
                    </div>
                    
                    <div class="flex-1 text-center md:text-left">
                        <span class="inline-flex items-center gap-3 px-5 py-2 bg-emerald-950/50 border border-emerald-500/20 rounded-full mb-8">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                            <span class="text-[10px] font-black text-emerald-400 uppercase tracking-[0.2em]" x-text="selectedMethod + ' INSTANT SCANNER'"></span>
                        </span>
                        <h3 class="text-4xl font-black text-slate-900 tracking-tighter mb-6 leading-none">Keamanan <span class="bg-gradient-to-r from-emerald-400 to-teal-500 bg-clip-text text-transparent italic">Verified</span></h3>
                        <p class="text-md text-slate-500 font-bold leading-relaxed mb-10 max-w-sm">Scan QR di samping melalui aplikasi favorit Anda untuk konfirmasi pembayaran tiket secara instan dan otomatis.</p>
                        
                        <div class="grid grid-cols-2 gap-8 border-t border-white/5 pt-8">
                            <div class="flex flex-col gap-2">
                                <p class="text-[10px] font-black text-slate-600 uppercase tracking-[0.3em] leading-none">Beneficiary</p>
                                <p class="text-md font-black text-slate-900 tracking-tight leading-none uppercase">PT BUSTICKET OFFICIAL</p>
                            </div>
                            <div class="flex flex-col gap-2">
                                <p class="text-[10px] font-black text-slate-600 uppercase tracking-[0.3em] leading-none">Confirmation State</p>
                                <p class="text-md font-black text-emerald-500 tracking-tight leading-none uppercase">AUTOMATIC SYNC</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Informasi Rekening Bank (Enhanced) --}}
            <div x-show="['BCA', 'Bank Mandiri', 'BNI', 'BRI', 'BCA VA', 'Mandiri VA', 'BNI VA'].includes(selectedMethod)" x-cloak x-transition class="bg-blue-600/5 backdrop-blur-3xl border border-blue-500/20 rounded-[4rem] p-12 shadow-2xl relative overflow-hidden group">
                <div class="absolute -top-32 -right-32 w-80 h-80 bg-blue-500/10 rounded-full blur-[120px]"></div>
                <div class="relative z-10 flex flex-col md:flex-row items-center gap-12">
                    <div class="w-24 h-24 rounded-[2.5rem] bg-gradient-to-br from-blue-600/20 to-indigo-700/30 border border-blue-500/30 flex items-center justify-center text-6xl shadow-inner group-hover:rotate-12 transition-transform duration-1000">🏛️</div>
                    <div class="flex-1 text-center md:text-left">
                         <p class="text-md font-bold text-slate-600 mb-4 tracking-wide">Silakan transfer ke nomor rekening <strong x-text="selectedMethod" class="text-slate-900"></strong> berikut:</p>
                         <div class="inline-flex items-center gap-6 bg-white/80 px-10 py-6 rounded-[2.5rem] border border-slate-200 shadow-[0_20px_60px_rgba(0,0,0,0.5)] active:scale-95 transition-all cursor-pointer group/num"
                              @click="navigator.clipboard.writeText('892338346184'); $dispatch('notify', { message: 'Rekening disalin!', type: 'success' })">
                            <p class="text-4xl font-black text-slate-900 tracking-[0.25em] font-mono group-hover/num:text-blue-400 transition-colors">892338346184</p>
                            <div class="w-px h-10 bg-slate-50"></div>
                            <div class="text-left">
                                <p class="text-[10px] font-black text-blue-500 uppercase tracking-[0.2em] leading-none mb-1">COPY</p>
                                <p class="text-[10px] font-black text-slate-600 uppercase tracking-widest leading-none">ACCOUNT</p>
                            </div>
                         </div>
                         <div class="mt-8 flex items-center justify-center md:justify-start gap-4">
                             <div class="w-10 h-10 rounded-full bg-blue-500/20 flex items-center justify-center border border-blue-500/30">
                                 <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                             </div>
                             <p class="text-xs font-black text-slate-500 uppercase tracking-widest leading-none group-hover:text-blue-400 transition-colors">A.N. PT BusTicket Nusa Terpadu Official</p>
                         </div>
                    </div>
                </div>
            </div>

            {{-- Form Unggah Bukti --}}
            <div x-show="selectedMethod" x-cloak x-transition class="bg-white/90 backdrop-blur-3xl border border-white/5 rounded-[4rem] p-12 shadow-2xl relative overflow-hidden transition-all duration-700">
                <h2 class="text-3xl font-black text-slate-900 tracking-tighter mb-10 text-center md:text-left">Kirim <span class="bg-gradient-to-r from-blue-400 to-indigo-500 bg-clip-text text-transparent">Bukti Konfirmasi</span></h2>
                
                <div class="relative group/upload h-72 border-2 border-dashed border-slate-200 hover:border-blue-500/50 bg-white/50 rounded-[3rem] p-6 transition-all duration-700"
                     :class="fileName ? 'border-emerald-600/50 bg-emerald-950/10' : ''">
                    <input type="file" name="payment_proof" id="payment_proof" accept="image/png, image/jpeg, image/jpg, image/webp" required
                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20"
                        @change="fileName = $event.target.files[0]?.name || ''; 
                                 if($event.target.files[0]) { 
                                     previewUrl = URL.createObjectURL($event.target.files[0]); 
                                 }">
                    
                    <div class="absolute inset-0 z-10 flex flex-col items-center justify-center text-center p-10 pointer-events-none transition-all duration-500"
                         :class="previewUrl ? 'opacity-0 scale-90 translate-y-4' : 'opacity-100 scale-100 translate-y-0'">
                        <div class="w-24 h-24 rounded-[2rem] bg-white border border-slate-200 flex items-center justify-center text-5xl mb-6 shadow-[0_20px_40px_rgba(0,0,0,0.5)] group-hover/upload:scale-110 group-hover/upload:-rotate-3 transition-transform duration-700">📄</div>
                        <p class="text-xl font-black text-slate-900 tracking-tight leading-none mb-3">Unggah Lampiran Bukti</p>
                        <p class="text-[11px] font-black text-slate-600 uppercase tracking-[0.2em] leading-none">Maksimum 2MB (JPG, PNG, WEBP)</p>
                    </div>

                    <template x-if="previewUrl">
                        <div class="absolute inset-0 z-10 flex items-center justify-center p-8 text-center">
                            <div class="relative group/preview overflow-hidden rounded-[2rem] shadow-2xl border border-slate-900/10">
                                <img :src="previewUrl" class="max-h-56 w-auto object-contain transition-transform duration-1000 group-hover/preview:scale-105">
                                <div class="absolute inset-x-0 bottom-0 bg-emerald-500/90 py-3 px-6 text-white text-[10px] font-black uppercase tracking-widest flex items-center justify-center gap-2 backdrop-blur-md">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    <span x-text="fileName"></span>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="mt-12">
                    <button type="submit"
                        :disabled="!selectedMethod"
                        class="animate-shine w-full py-6 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 disabled:from-slate-800 disabled:to-slate-900 text-slate-900 font-black rounded-[2.5rem] transition-all shadow-[0_25px_50px_-12px_rgba(37,99,235,0.4)] active:scale-[0.98] text-[12px] uppercase tracking-[0.3em] flex items-center justify-center gap-4 border-t border-slate-900/10">
                        🚀 <span x-text="selectedMethod ? 'Konfirmasi Bayar ' + selectedMethod : 'Wajib Pilih Metode'"></span>
                    </button>
                </div>
            </div>

            {{-- Batal Command --}}
            <div class="flex justify-center pt-8">
                <button type="button" 
                        @click="if(confirm('Yakin ingin membatalkan pesanan ini?')) $refs.cancelBtn.click()"
                        class="text-[11px] font-black text-slate-600 hover:text-red-500 uppercase tracking-[0.4em] transition-all flex items-center gap-4 group/batal">
                    <span class="w-8 h-px bg-slate-50 group-hover/batal:bg-red-500/50 transition-all"></span>
                    Batalkan Transaksi Ini
                    <span class="w-8 h-px bg-slate-50 group-hover/batal:bg-red-500/50 transition-all"></span>
                </button>
            </div>
        </form>

        <form method="POST" action="{{ route('bookings.cancel', $booking) }}" class="hidden">
            @csrf
            <button type="submit" x-ref="cancelBtn">Submit</button>
        </form>
        @endif
    @elseif($booking->status === 'awaiting_confirmation')
        <div class="bg-blue-600/5 backdrop-blur-3xl border border-blue-500/20 rounded-[4rem] p-16 md:p-24 mb-12 text-center shadow-[0_40px_80px_-20px_rgba(37,99,235,0.1)] relative overflow-hidden group">
            <div class="absolute -top-32 -left-32 w-80 h-80 bg-blue-500/10 rounded-full blur-[120px] group-hover:bg-blue-500/20 transition-all duration-1000"></div>
            
            <div class="relative z-10 flex flex-col items-center">
                <div class="w-28 h-28 rounded-[3rem] bg-gradient-to-br from-blue-600/20 to-indigo-700/30 border border-blue-500/30 flex items-center justify-center text-7xl mb-10 animate-pulse shadow-2xl">⏳</div>
                <h3 class="text-4xl font-black text-slate-900 tracking-tighter mb-6 uppercase">Verifikasi <span class="bg-gradient-to-r from-blue-400 to-cyan-500 bg-clip-text text-transparent">Terkirim</span></h3>
                <p class="text-slate-500 font-bold text-lg leading-relaxed max-w-xl mb-14">Bukti pembayaran via <strong class="text-slate-900">{{ $booking->payment->payment_method }}</strong> telah diterima. Admin kami akan segera memvalidasi transaksi Anda.</p>
                
                <div class="flex flex-col gap-4 items-center">
                    <div class="flex items-center gap-3 px-6 py-2.5 bg-emerald-500/5 border border-emerald-500/20 rounded-full shadow-lg">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-[ping_1.5s_infinite]"></span>
                        <span class="text-[11px] font-black text-emerald-400 uppercase tracking-[0.25em]">Live Monitoring System</span>
                    </div>
                </div>

                {{-- Status Bukti Uploaded --}}
                @if($booking->payment && $booking->payment->payment_proof)
                    <div class="mt-16 group/proof" x-data="{ showModal: false }">
                        <div class="relative w-40 h-56 rounded-[2.5rem] bg-white/80 border border-slate-200 p-3 cursor-pointer shadow-[0_30px_60px_rgba(0,0,0,0.5)] hover:scale-105 transition-all duration-700 hover:border-blue-500/40" @click="showModal = true">
                            <img src="{{ Storage::url($booking->payment->payment_proof) }}" class="w-full h-full object-cover rounded-[1.8rem] opacity-30 group-hover/proof:opacity-100 transition-opacity duration-700">
                            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover/proof:opacity-100 transition-all">
                                <span class="bg-blue-600/90 text-[10px] text-white px-5 py-2.5 rounded-full font-black uppercase tracking-widest shadow-2xl backdrop-blur-md border border-slate-900/10">Preview Proof</span>
                            </div>
                        </div>

                        {{-- Modal Zoom --}}
                        <div x-show="showModal" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-8 md:p-20">
                            <div class="absolute inset-0 bg-white/98 backdrop-blur-3xl" @click="showModal = false"></div>
                            <div class="relative z-10 max-w-4xl w-full flex flex-col items-center">
                                <button @click="showModal = false" class="absolute -top-20 right-0 text-slate-900 bg-slate-50/80 hover:bg-slate-100 p-4 rounded-full transition-all border border-slate-900/10 shadow-2xl active:scale-90">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                                <img src="{{ Storage::url($booking->payment->payment_proof) }}" class="w-full h-auto max-h-[85vh] object-contain rounded-[2.5rem] shadow-[0_40px_100px_rgba(0,0,0,0.8)] border border-slate-900/10">
                                <p class="text-[12px] font-black text-blue-500 uppercase tracking-[0.4em] mt-10">Bukti Transfer #{{ $booking->booking_code }}</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        
        <a href="{{ route('bookings.history') }}"
           class="flex items-center justify-center gap-4 w-full py-6 border border-white/5 hover:border-blue-500/20 text-slate-500 hover:text-slate-900 rounded-[2.5rem] transition-all duration-500 font-black text-[12px] uppercase tracking-[0.3em] shadow-2xl group/back">
            <svg class="w-4 h-4 transition-transform group-hover/back:-translate-x-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Histori Pesanan
        </a>

    @elseif($booking->status === 'confirmed')
        <div class="mb-12 text-center">
            @if($booking->payment && $booking->payment->payment_method === 'Loket / Cash')
                <div class="bg-blue-600/5 border border-blue-500/20 rounded-[4rem] p-16 mb-10 shadow-2xl backdrop-blur-3xl relative overflow-hidden group">
                    <div class="absolute -top-32 -right-32 w-80 h-80 bg-blue-500/10 rounded-full blur-[120px]"></div>
                    <div class="w-24 h-24 rounded-[2.5rem] bg-gradient-to-br from-blue-600/20 to-indigo-700/30 flex items-center justify-center text-7xl mb-10 mx-auto shadow-2xl animate-bounce">🎫</div>
                    <h3 class="text-4xl font-black text-slate-900 tracking-tighter mb-6">Lunas Via <span class="text-blue-400">Loket Fisik</span></h3>
                    <p class="text-slate-600 font-bold text-lg max-w-lg mx-auto leading-relaxed relative z-10">Pembayaran tunai Anda telah terkonfirmasi. Silakan tunjukkan halaman ini ke petugas saat naik bus untuk mendapatkan tiket fisik resmi.</p>
                </div>
            @else
                <div class="bg-emerald-500/5 border border-emerald-500/20 rounded-[4rem] p-16 mb-10 shadow-2xl backdrop-blur-3xl relative overflow-hidden group">
                    <div class="absolute -top-32 -left-32 w-80 h-80 bg-emerald-500/10 rounded-full blur-[120px]"></div>
                    <div class="w-24 h-24 rounded-[2.5rem] bg-gradient-to-br from-emerald-500/20 to-teal-700/30 flex items-center justify-center text-7xl mb-10 mx-auto shadow-2xl animate-[pulse_2s_infinite]">✅</div>
                    <h3 class="text-4xl font-black text-slate-900 tracking-tighter mb-6">E-Ticket <span class="bg-gradient-to-r from-emerald-400 to-teal-500 bg-clip-text text-transparent">Siap Diunduh</span></h3>
                    <p class="text-slate-600 font-bold text-lg max-w-lg mx-auto leading-relaxed mb-12">Reservasi Anda telah terverifikasi sukses. Silakan unduh atau cetak E-Ticket digital Anda di bawah ini secara mandiri.</p>
                    
                    <a href="{{ route('bookings.ticket', $booking->id) }}" target="_blank"
                       class="animate-shine relative z-10 inline-flex items-center justify-center gap-4 px-12 py-6 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-slate-900 font-black rounded-[2.5rem] shadow-[0_30px_60px_-12px_rgba(16,185,129,0.4)] transition-all uppercase tracking-[0.25em] active:scale-[0.98] border-t border-slate-900/10">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Export PDF E-Ticket
                    </a>
                </div>
            @endif
        </div>

        {{-- Form Feedback Setelah Sukses --}}
        <div class="bg-white/90 backdrop-blur-3xl rounded-[3rem] p-10 border border-slate-300/50 shadow-2xl mb-10 relative overflow-hidden group">
            <h3 class="text-2xl font-black text-slate-900 mb-4 flex items-center gap-4">
                <span class="p-3 bg-blue-500/10 border border-blue-500/20 rounded-2xl text-2xl group-hover:rotate-12 transition-transform duration-700 leading-none">💬</span> 
                Beri Ulasan Kami
            </h3>
            <p class="text-slate-500 font-bold text-md mb-8 leading-relaxed max-w-xl text-left">Bagaimana pengalaman pemesanan Anda? Berikan saran atau ulasan agar kami dapat melayani Anda lebih baik di masa depan.</p>

            @if(session('success'))
                <div class="mb-6 p-5 bg-emerald-500/5 border border-emerald-500/20 text-emerald-400 text-sm font-black uppercase tracking-widest rounded-2xl flex items-center gap-4 animate-in fade-in slide-in-from-top-4 duration-1000">
                    <span class="w-8 h-8 rounded-full bg-emerald-500/20 flex items-center justify-center text-lg">✨</span>
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="name" value="{{ auth()->user()->name }}">
                <input type="hidden" name="email" value="{{ auth()->user()->email }}">
                
                <div class="relative group/field">
                    <textarea name="message" rows="4" placeholder="Tuliskan pengalaman atau saran Anda di sini..."
                        class="w-full bg-white border border-slate-200 text-slate-900 rounded-[2rem] px-8 py-6 focus:outline-none focus:border-blue-500/50 focus:ring-4 focus:ring-blue-500/5 transition-all font-bold placeholder:text-slate-700"
                        required></textarea>
                </div>
                <button type="submit"
                    class="w-full py-5 bg-gradient-to-r from-blue-600 to-cyan-500 hover:from-blue-500 hover:to-cyan-400 text-slate-900 rounded-[2rem] font-black shadow-[0_20px_40px_-10px_rgba(37,99,235,0.3)] transition-all active:scale-[0.98] flex items-center justify-center gap-4 text-[12px] uppercase tracking-[0.3em] border-t border-slate-900/10">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    Kirim Feedback
                </button>
            </form>
        </div>

        <div class="grid grid-cols-2 gap-4 pb-12">
            <a href="{{ route('bookings.history') }}"
               class="flex items-center justify-center py-4 text-center border border-white/5 hover:border-slate-900/10 text-slate-600 hover:text-slate-900 rounded-2xl transition-all font-black text-[10px] uppercase tracking-[0.3em] leading-none">
                ← Back to History
            </a>
            <a href="{{ route('home') }}"
               class="flex items-center justify-center py-4 text-center border border-white/5 hover:border-slate-900/10 text-slate-600 hover:text-slate-900 rounded-2xl transition-all font-black text-[10px] uppercase tracking-[0.3em] leading-none">
                Go to Home →
            </a>
        </div>
    @else
        <div class="pb-12 pt-8">
            <a href="{{ route('bookings.history') }}"
               class="flex items-center justify-center gap-4 w-full py-6 border border-white/5 hover:border-blue-500/20 text-slate-500 hover:text-slate-900 rounded-[2.5rem] transition-all font-black text-[12px] uppercase tracking-[0.3em] shadow-2xl group/back">
                <svg class="w-4 h-4 transition-transform group-hover/back:-translate-x-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Riwayat Pesanan
            </a>
        </div>
    @endif
</div>
@endsection
