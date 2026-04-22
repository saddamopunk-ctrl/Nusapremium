@extends('layouts.app')

@section('title', 'Pilih Kursi — ' . $schedule->route->origin . ' ke ' . $schedule->route->destination)

@section('content')
<style>
    /* Seat base styling - Premium 3D Cushioned */
    .seat-btn {
        position: relative;
        transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        border-radius: 12px;
        box-shadow: 
            0 4px 0 rgba(0, 0, 0, 0.3),
            inset 0 1px 1px rgba(255, 255, 255, 0.1);
    }
    
    .seat-btn:not([disabled]):hover {
        transform: translateY(-4px) scale(1.05);
        box-shadow: 
            0 8px 15px rgba(59, 130, 246, 0.2),
            0 6px 0 rgba(29, 78, 216, 0.5),
            inset 0 1px 1px rgba(255, 255, 255, 0.15);
    }

    .seat-btn:not([disabled]):active {
        transform: translateY(2px) scale(0.95);
        box-shadow: 
            0 1px 0 rgba(0, 0, 0, 0.2),
            inset 0 2px 4px rgba(0, 0, 0, 0.4);
    }

    /* Available state */
    .seat-btn.seat-available {
        background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
        border: 1px solid rgba(255, 255, 255, 0.08);
        color: #64748b;
    }
    .seat-btn.seat-available:hover {
        border-color: rgba(59, 130, 246, 0.5);
        color: #94a3b8;
    }

    /* Selected state - Glowing Blue */
    .seat-btn.seat-selected {
        background: linear-gradient(180deg, #3b82f6 0%, #1d4ed8 100%);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: #ffffff;
        box-shadow: 
            0 0 25px rgba(59, 130, 246, 0.5),
            0 4px 0 #1e3a8a;
        animation: seatSelectedPop 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    @keyframes seatSelectedPop {
        0% { transform: scale(0.8); opacity: 0; }
        100% { transform: scale(1); opacity: 1; }
    }

    /* Booked state - Darkened & Textured */
    .seat-btn.seat-booked {
        background: #020617;
        border: 1px solid rgba(255, 255, 255, 0.03);
        color: rgba(51, 65, 85, 0.3);
        cursor: not-allowed;
        box-shadow: none;
        opacity: 0.6;
    }
    .seat-btn.seat-booked::after {
        content: '';
        position: absolute;
        inset: 0;
        background-image: repeating-linear-gradient(45deg, transparent, transparent 10px, rgba(255,255,255,0.02) 10px, rgba(255,255,255,0.02) 11px);
        pointer-events: none;
    }

    /* Aisle Lighting Glow */
    .aisle-light {
        background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.05) 50%, transparent);
        box-shadow: 0 0 20px rgba(59, 130, 246, 0.03);
    }

    /* Bus Environment */
    .bus-body {
        background: #040813;
        border: 1.5px solid rgba(59, 130, 246, 0.15);
        box-shadow: 
            0 0 80px rgba(0, 0, 0, 0.6),
            inset 0 0 50px rgba(59, 130, 246, 0.02);
    }
</style>

<div class="max-w-5xl mx-auto px-4 pt-32 pb-12">
    @if(auth()->check() && auth()->user()->isAdmin())
        <a href="{{ route('admin.dashboard') }}" class="text-blue-400 hover:text-blue-300 transition-all flex items-center gap-2 mb-6 group font-medium w-fit">
            <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"></path>
            </svg>
            Kembali ke Dashboard Admin
        </a>
    @endif

    {{-- Header jadwal --}}
    <div class="bg-white/80 backdrop-blur-3xl border border-white/[0.08] rounded-2xl md:rounded-3xl p-6 md:p-8 mb-6 shadow-2xl relative overflow-hidden">
        <div class="absolute -top-20 -right-20 w-52 h-52 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-16 -left-16 w-40 h-40 bg-indigo-600/8 rounded-full blur-3xl pointer-events-none"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-4">
                    <span class="px-3 py-1 text-[9px] font-black uppercase tracking-[0.2em] rounded-lg
                        {{ $schedule->bus->type === 'sleeper' ? 'bg-purple-500/15 text-purple-400 border border-purple-500/20' : 'bg-blue-500/15 text-blue-400 border border-blue-500/20' }}">
                        {{ ucfirst($schedule->bus->type) }} Class
                    </span>
                    <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">{{ $schedule->bus->name }}</h1>
                </div>
                <div class="flex items-center gap-5">
                    <div>
                        <p class="text-3xl font-black text-slate-900 tracking-tighter leading-none">{{ $schedule->departure_time->format('H:i') }}</p>
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mt-1">{{ $schedule->route->origin }}</p>
                    </div>
                    <div class="flex items-center gap-1.5 opacity-50">
                        <div class="w-2 h-2 rounded-full bg-blue-500/60"></div>
                        <div class="w-12 h-px bg-gradient-to-r from-blue-500/50 to-indigo-500/50"></div>
                        <span class="text-xs">🚌</span>
                        <div class="w-12 h-px bg-gradient-to-r from-indigo-500/50 to-blue-500/50"></div>
                        <div class="w-2 h-2 rounded-full bg-indigo-500/60"></div>
                    </div>
                    <div>
                        <p class="text-3xl font-black text-slate-900 tracking-tighter leading-none">{{ $schedule->arrival_time->format('H:i') }}</p>
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mt-1">{{ $schedule->route->destination }}</p>
                    </div>
                </div>
            </div>
            <div class="md:text-right flex flex-col items-start md:items-end gap-1">
                <p class="text-[9px] font-bold text-slate-500 uppercase tracking-[0.2em]">Harga Tiket</p>
                <div class="flex items-baseline gap-1">
                    <span class="text-3xl font-black text-emerald-400 tracking-tighter">Rp {{ number_format($schedule->price, 0, ',', '.') }}</span>
                    <span class="text-[10px] text-slate-500 font-bold">/kursi</span>
                </div>
            </div>
        </div>
    </d    {{-- Legend --}}
    <div class="flex flex-wrap items-center justify-center gap-6 md:gap-10 mb-8 py-5 px-8 bg-white backdrop-blur-2xl border border-white/[0.05] rounded-2xl md:rounded-full shadow-xl">
        <div class="flex items-center gap-3">
            <div class="w-5 h-6 rounded-md seat-available border border-slate-900/10" style="background: linear-gradient(180deg, #1e293b, #0f172a);"></div>
            <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Tersedia</span>
        </div>
        <div class="flex items-center gap-3">
            <div class="w-5 h-6 rounded-md shadow-[0_0_15px_rgba(59,130,246,0.5)] border border-blue-400/30" style="background: linear-gradient(180deg, #3b82f6, #1d4ed8);"></div>
            <span class="text-[10px] font-black text-blue-400 uppercase tracking-widest">Dipilih</span>
        </div>
        <div class="flex items-center gap-3">
            <div class="w-5 h-6 rounded-md relative border border-white/5 opacity-40" style="background: #020617;">
                <div class="absolute inset-0 bg-white/5" style="clip-path: polygon(0 0, 100% 100%, 100% 95%, 5% 0);"></div>
            </div>
            <span class="text-[10px] font-black text-slate-700 uppercase tracking-widest">Terpesan</span>
        </div>
    </div>

    <form id="seat-form" method="GET" action="{{ route('bookings.create') }}">
        @csrf
        <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- ─── Seat Map ─────────────────────────────────────────── --}}
            <div class="lg:col-span-2">
                <div class="bus-body rounded-[2.5rem] p-8 md:p-12 shadow-2xl relative overflow-hidden">
                    {{-- Interior Atmosphere Blurs --}}
                    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-32 bg-blue-500/5 blur-[80px] pointer-events-none"></div>
                    
                    {{-- Section Header --}}
                    <div class="flex items-center justify-between mb-12 relative z-10">
                        <div>
                            <h2 class="text-2xl font-black text-slate-900 tracking-tighter">Pilih Kursi</h2>
                            <p class="text-[10px] font-bold text-blue-500/60 uppercase tracking-[0.2em] mt-1">Tap kursi untuk memilih</p>
                        </div>
                        <div class="bg-blue-500/5 border border-blue-500/10 rounded-2xl px-5 py-3 flex items-center gap-3">
                            <span class="text-3xl font-black text-blue-400 leading-none tabular-nums" id="available-count">{{ $schedule->bus->total_seats - count($bookedSeatIds) }}</span>
                            <div class="flex flex-col">
                                <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest leading-none mb-1">Kursi</span>
                                <span class="text-[9px] font-black text-blue-500/50 uppercase tracking-widest leading-none">Tersedia</span>
                            </div>
                        </div>
                    </div>

                    <div class="relative z-10 max-w-xs mx-auto">
                        {{-- Front Frame --}}
                        <div class="flex flex-col items-center mb-10">
                            <div class="w-full h-10 bg-gradient-to-b from-slate-800/40 to-transparent border-t border-x border-slate-300/30 rounded-t-[2rem] flex items-center justify-center">
                                <div class="w-16 h-1 bg-slate-50/50 rounded-full"></div>
                            </div>
                            <div class="flex items-center gap-6 justify-center w-full px-4 mt-4">
                                {{-- Assistant/Entry --}}
                                <div class="group/icon relative">
                                    <div class="w-14 h-14 rounded-2xl bg-white border border-slate-200/50 flex items-center justify-center shadow-lg transition-transform group-hover/icon:scale-105">
                                        <svg class="w-7 h-7 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    </div>
                                    <span class="absolute -bottom-5 left-1/2 -translate-x-1/2 text-[8px] font-black text-slate-700 uppercase tracking-widest">Entry</span>
                                </div>
                                
                                {{-- Aisle Entry --}}
                                <div class="flex-1 h-14 rounded-2xl border border-dashed border-slate-200/30 flex items-center justify-center bg-white/40 mt-1">
                                    <div class="w-1 h-1 rounded-full bg-slate-50"></div>
                                </div>
 
                                {{-- Driver --}}
                                <div class="group/icon relative">
                                    <div class="w-14 h-14 rounded-2xl bg-blue-600/5 border border-blue-500/20 flex items-center justify-center shadow-[0_0_20px_rgba(59,130,246,0.05)] transition-transform group-hover/icon:scale-105">
                                        <svg class="w-7 h-7 text-blue-500/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                    </div>
                                    <span class="absolute -bottom-5 left-1/2 -translate-x-1/2 text-[8px] font-black text-blue-500/40 uppercase tracking-widest">Captain</span>
                                </div>
                            </div>
                        </div>
                                 {{-- Kursi Grid --}}
                        @php
                            $seats = $schedule->bus->seats->where('is_active', true)->values();
                            $rows = $seats->groupBy(fn($s) => preg_replace('/[A-Z]/', '', $s->seat_number))
                                          ->sortBy(fn($item, $key) => (int)$key);
                        @endphp

                        <div class="space-y-4">
                            @foreach($rows as $rowNum => $rowSeats)
                                <div class="flex items-center gap-4 justify-center">
                                    {{-- Row label --}}
                                    <div class="w-5 text-[10px] font-black text-slate-800 text-center select-none tabular-nums">{{ str_pad($rowNum, 2, '0', STR_PAD_LEFT) }}</div>
                                    
                                    {{-- Left seats (A, B) --}}
                                    <div class="flex gap-2">
                                        @foreach(['A','B'] as $col)
                                            @php $seat = $rowSeats->firstWhere('seat_number', $rowNum.$col); @endphp
                                            @if($seat)
                                                @php $isBooked = in_array($seat->id, $bookedSeatIds); @endphp
                                                <button type="button"
                                                    data-seat-id="{{ $seat->id }}"
                                                    data-seat-number="{{ $seat->seat_number }}"
                                                    {{ $isBooked ? 'disabled' : '' }}
                                                    class="seat-btn w-11 h-12 text-[10px] font-black tracking-wide
                                                        {{ $isBooked ? 'seat-booked' : 'seat-available' }}">
                                                    {{ $seat->seat_number }}
                                                </button>
                                            @else
                                                <div class="w-11 h-12"></div>
                                            @endif
                                        @endforeach
                                    </div>

                                    {{-- Lorong with Glow --}}
                                    <div class="w-6 h-12 flex items-center justify-center relative">
                                        <div class="absolute inset-y-0 w-full aisle-light"></div>
                                        <div class="w-px h-full bg-slate-50/20 relative z-10"></div>
                                    </div>

                                    {{-- Right seats (C, D) --}}
                                    <div class="flex gap-2">
                                        @foreach(['C','D'] as $col)
                                            @php $seat = $rowSeats->firstWhere('seat_number', $rowNum.$col); @endphp
                                            @if($seat)
                                                @php $isBooked = in_array($seat->id, $bookedSeatIds); @endphp
                                                <button type="button"
                                                    data-seat-id="{{ $seat->id }}"
                                                    data-seat-number="{{ $seat->seat_number }}"
                                                    {{ $isBooked ? 'disabled' : '' }}
                                                    class="seat-btn w-11 h-12 text-[10px] font-black tracking-wide
                                                        {{ $isBooked ? 'seat-booked' : 'seat-available' }}">
                                                    {{ $seat->seat_number }}
                                                </button>
                                            @else
                                                <div class="w-11 h-12"></div>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        {{-- Back of bus --}}
                        <div class="mt-12 h-6 w-full bg-white/80 border border-slate-200/30 rounded-b-[2rem] flex items-center justify-center">
                            <div class="w-20 h-1 bg-white rounded-full"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ─── Panel Ringkasan ─────────────────────────────────── --}}
            <div class="lg:col-span-1">
                <div class="bg-white backdrop-blur-3xl border border-white/[0.08] rounded-[2.5rem] p-8 sticky top-24 shadow-2xl overflow-hidden group/card">
                    {{-- Premium Inner Glow --}}
                    <div class="absolute inset-0 border border-white/5 rounded-[2.5rem] pointer-events-none"></div>
                    <div class="absolute -top-24 -right-24 w-48 h-48 bg-blue-600/10 rounded-full blur-3xl group-hover/card:bg-blue-600/20 transition-colors duration-700"></div>
                    
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-8">
                            <div>
                                <h3 class="text-xl font-black text-slate-900 tracking-tighter">Ringkasan</h3>
                                <p class="text-[9px] font-black text-blue-500/60 uppercase tracking-[0.2em] mt-1">Konfirmasi Kursi</p>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-blue-600/10 border border-blue-500/20 flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                            </div>
                        </div>

                        {{-- Selected seats display --}}
                        <div id="selected-seats-list" class="min-h-[100px] mb-8">
                            <div class="flex flex-col items-center justify-center py-10 border-2 border-dashed border-slate-200/40 rounded-3xl bg-white/20" id="no-seat-msg">
                                <div class="w-12 h-12 rounded-full bg-white flex items-center justify-center mb-3">
                                    <span class="text-xl opacity-30">💺</span>
                                </div>
                                <p class="text-[10px] font-black text-slate-600 uppercase tracking-widest">Pilih Kursi Dulu</p>
                            </div>
                        </div>

                        {{-- Price summary --}}
                        <div id="price-summary" class="hidden space-y-6 border-t border-slate-200/50 pt-8 mb-8">
                            <div class="flex justify-between items-center group/price">
                                <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest" id="seat-count-label">0 kursi</span>
                                <span class="text-xs font-black text-slate-600 tabular-nums" id="price-per-seat">× Rp {{ number_format($schedule->price, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-end">
                                <div class="flex flex-col">
                                    <span class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-1">Total Harga</span>
                                    <div class="flex items-baseline gap-1">
                                        <span class="text-xs font-black text-blue-400/60 tracking-widest">IDR</span>
                                        <span id="total-price" class="text-3xl font-black text-blue-400 tracking-tighter tabular-nums">0</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Hidden inputs --}}
                        <div id="hidden-seat-inputs"></div>

                        {{-- Submit button --}}
                        <button type="submit" id="proceed-btn" disabled
                            class="group/btn w-full py-5 font-black rounded-2xl text-[11px] uppercase tracking-[0.2em] transition-all duration-500 relative overflow-hidden
                                   disabled:bg-slate-50/50 disabled:text-slate-600 disabled:cursor-not-allowed disabled:shadow-none
                                   bg-gradient-to-r from-blue-700 to-indigo-700 text-slate-900 shadow-xl shadow-blue-900/40 active:scale-[0.98]
                                   disabled:from-slate-800/50 disabled:to-slate-800/50">
                            <span class="relative z-10 flex items-center justify-center gap-2">
                                <span>Pesan Sekarang</span>
                                <svg class="w-4 h-4 group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                            </span>
                            <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/10 to-white/0 -translate-x-full group-hover/btn:translate-x-full transition-transform duration-1000"></div>
                        </button>
                        
                        <div class="mt-6 space-y-3">
                            <div class="flex items-center gap-3 p-3 rounded-xl bg-blue-500/5 border border-blue-500/10">
                                <div class="w-6 h-6 rounded-lg bg-blue-500/10 flex items-center justify-center shrink-0">
                                    <svg class="w-3.5 h-3.5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest leading-tight">Maksimum 6 kursi per transaksi</span>
                            </div>
                            <div class="flex items-center gap-3 p-3 rounded-xl bg-emerald-500/5 border border-emerald-500/10">
                                <div class="w-6 h-6 rounded-lg bg-emerald-500/10 flex items-center justify-center shrink-0">
                                    <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                </div>
                                <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest leading-tight">Keamanan data terenkripsi SSL</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const price            = {{ $schedule->price }};
    const maxSeats         = 6;
    const initialAvailable = {{ $schedule->bus->total_seats - count($bookedSeatIds) }};
    let selectedIds = [];
    let selectedNos = [];
    let currentTotalPrice = 0;

    document.querySelectorAll('.seat-btn:not([disabled])').forEach(btn => {
        btn.addEventListener('click', () => {
            const id  = btn.dataset.seatId;
            const no  = btn.dataset.seatNumber;
            const idx = selectedIds.indexOf(id);

            if (idx > -1) {
                // Deselect with transition
                selectedIds.splice(idx, 1);
                selectedNos.splice(idx, 1);
                btn.classList.remove('seat-selected');
                btn.classList.add('seat-available');
            } else {
                if (selectedIds.length >= maxSeats) {
                    btn.style.animation = 'none';
                    btn.offsetHeight; 
                    btn.style.animation = 'shake 0.5s cubic-bezier(.36,.07,.19,.97) both';
                    showToast(`Maksimum ${maxSeats} kursi per transaksi`);
                    return;
                }
                selectedIds.push(id);
                selectedNos.push(no);
                btn.classList.remove('seat-available');
                btn.classList.add('seat-selected');
            }

            updatePanel();
        });
    });

    function updatePanel() {
        const listEl      = document.getElementById('selected-seats-list');
        const summary     = document.getElementById('price-summary');
        const inputs      = document.getElementById('hidden-seat-inputs');
        const countLbl    = document.getElementById('seat-count-label');
        const totalEl     = document.getElementById('total-price');
        const btn         = document.getElementById('proceed-btn');
        const availableEl = document.getElementById('available-count');

        // Update available seats counter
        const currentAvailable = initialAvailable - selectedIds.length;
        availableEl.textContent = currentAvailable;

        if (selectedIds.length === 0) {
            listEl.innerHTML = `
                <div class="flex flex-col items-center justify-center py-10 border-2 border-dashed border-slate-200/40 rounded-3xl bg-white/20" id="no-seat-msg">
                    <div class="w-12 h-12 rounded-full bg-white flex items-center justify-center mb-3">
                        <span class="text-xl opacity-30">💺</span>
                    </div>
                    <p class="text-[10px] font-black text-slate-600 uppercase tracking-widest">Pilih Kursi Dulu</p>
                </div>`;
            summary.classList.add('hidden');
            inputs.innerHTML = '';
            btn.disabled = true;
            animatePrice(0);
            return;
        }

        listEl.innerHTML = '<div class="flex flex-wrap gap-2">' + selectedNos.map(no =>
            `<div class="seat-chip group/chip flex items-center gap-2 bg-blue-500/10 border border-blue-500/20 text-blue-300 text-[10px] font-black px-4 py-2.5 rounded-xl hover:bg-blue-500/20 transition-all cursor-default">
                <span class="w-1.5 h-1.5 rounded-full bg-blue-400 group-hover/chip:scale-125 transition-transform"></span>
                <span>${no}</span>
            </div>`
        ).join('') + '</div>';

        summary.classList.remove('hidden');
        countLbl.textContent = `${selectedIds.length} kursi`;
        
        const newTotal = selectedIds.length * price;
        animatePrice(newTotal);

        inputs.innerHTML = selectedIds.map(id =>
            `<input type="hidden" name="seat_ids[]" value="${id}">`
        ).join('');

        btn.disabled = false;
    }

    function animatePrice(target) {
        const totalEl = document.getElementById('total-price');
        const duration = 600;
        const start = currentTotalPrice;
        const end = target;
        let startTime = null;

        function step(timestamp) {
            if (!startTime) startTime = timestamp;
            const progress = Math.min((timestamp - startTime) / duration, 1);
            const easeOutExpo = 1 - Math.pow(2, -10 * progress);
            const current = Math.floor(start + (end - start) * easeOutExpo);
            totalEl.textContent = current.toLocaleString('id-ID');
            if (progress < 1) {
                window.requestAnimationFrame(step);
            } else {
                currentTotalPrice = target;
            }
        }
        window.requestAnimationFrame(step);
    }

    function showToast(message) {
        const existing = document.querySelector('.toast-msg');
        if (existing) existing.remove();

        const toast = document.createElement('div');
        toast.className = 'toast-msg fixed bottom-10 left-1/2 -translate-x-1/2 z-50 bg-white/90 backdrop-blur-2xl border border-slate-900/10 text-slate-900 text-[11px] font-black uppercase tracking-widest px-8 py-4 rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.5)] flex items-center gap-3';
        toast.innerHTML = `
            <div class="w-5 h-5 rounded-full bg-red-500/20 flex items-center justify-center">
                <svg class="w-3 h-3 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <span>${message}</span>
        `;
        document.body.appendChild(toast);
        
        // Entry animation
        toast.animate([
            { transform: 'translate(-50%, 20px)', opacity: 0 },
            { transform: 'translate(-50%, 0)', opacity: 1 }
        ], { duration: 400, easing: 'cubic-bezier(0.34, 1.56, 0.64, 1)' });

        setTimeout(() => {
            toast.animate([
                { transform: 'translate(-50%, 0)', opacity: 1 },
                { transform: 'translate(-50%, 20px)', opacity: 0 }
            ], { duration: 300, easing: 'ease-in' }).onfinish = () => toast.remove();
        }, 3000);
    }
</script>
<style>
    @keyframes shake {
        10%, 90% { transform: translate3d(-1px, 0, 0); }
        20%, 80% { transform: translate3d(2px, 0, 0); }
        30%, 50%, 70% { transform: translate3d(-4px, 0, 0); }
        40%, 60% { transform: translate3d(4px, 0, 0); }
    }
</style>
@endpush
