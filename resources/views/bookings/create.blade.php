@extends('layouts.app')

@section('title', 'Konfirmasi Pemesanan')

@section('content')
<div class="max-w-4xl mx-auto px-4 pt-32 pb-12">
    @if(auth()->check() && auth()->user()->isAdmin())
        <a href="{{ route('admin.dashboard') }}" class="text-blue-400 hover:text-blue-300 transition-all flex items-center gap-2 mb-6 group font-medium w-fit">
            <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"></path>
            </svg>
            Kembali ke Dashboard Admin
        </a>
    @endif
<div class="max-w-4xl mx-auto px-4 pt-32 pb-24">
    @if(auth()->check() && auth()->user()->isAdmin())
        <a href="{{ route('admin.dashboard') }}" class="text-blue-400 hover:text-blue-300 transition-all flex items-center gap-2 mb-6 group font-bold tracking-tighter w-fit">
            <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"></path>
            </svg>
            BACK TO ADMIN
        </a>
    @endif
    
    <div class="mb-10 text-center md:text-left">
        <h1 class="text-4xl md:text-5xl font-black text-slate-900 tracking-tighter">Konfirmasi <span class="text-blue-500">Pemesanan</span></h1>
        <p class="text-slate-500 font-bold uppercase tracking-[0.2em] text-[11px] mt-2">Lengkapi data untuk melanjutkan ke pembayaran</p>
    </div>

    {{-- Info Jadwal --}}
    <div class="bg-white backdrop-blur-3xl border border-slate-900/10 rounded-[2.5rem] p-8 md:p-10 mb-8 flex flex-col md:flex-row gap-8 items-center shadow-2xl relative overflow-hidden group">
        <div class="absolute -top-24 -right-24 w-64 h-64 bg-blue-600/10 rounded-full blur-3xl"></div>
        
        @if($schedule->bus->image)
            <div class="w-full md:w-56 h-40 shrink-0 rounded-3xl overflow-hidden border border-slate-200 shadow-xl relative z-10">
                <img src="{{ Storage::url($schedule->bus->image) }}" alt="Foto {{ $schedule->bus->name }}" class="w-full h-full object-cover">
            </div>
        @endif
        
        <div class="flex-1 w-full relative z-10">
            <div class="flex flex-wrap items-center gap-2 mb-4">
                <span class="px-2.5 py-0.5 text-[10px] font-black uppercase tracking-widest rounded-full bg-blue-500/10 text-blue-400 border border-blue-500/20">
                    {{ $schedule->bus->name }}
                </span>
                <span class="px-2.5 py-0.5 text-[10px] font-black uppercase tracking-widest rounded-full bg-slate-50 text-slate-600 border border-slate-300">
                    {{ $schedule->bus->type }}
                </span>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-center">
                <div>
                    <p class="text-3xl font-black text-slate-900 tracking-tighter">{{ $schedule->departure_time->format('H:i') }}</p>
                    <p class="text-[11px] font-black text-slate-500 uppercase tracking-widest">{{ $schedule->route->origin }}</p>
                </div>
                <div class="flex flex-col items-center gap-1 opacity-40">
                    <div class="w-12 h-px bg-slate-100"></div>
                    <span class="text-lg">🚌</span>
                </div>
                <div>
                    <p class="text-3xl font-black text-slate-900 tracking-tighter">{{ $schedule->arrival_time->format('H:i') }}</p>
                    <p class="text-[11px] font-black text-slate-500 uppercase tracking-widest">{{ $schedule->route->destination }}</p>
                </div>
            </div>
            
            <p class="mt-6 text-xs font-bold text-slate-500 uppercase tracking-widest flex items-center gap-2">
                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Brangkat pada {{ $schedule->departure_time->translatedFormat('l, d F Y') }}
            </p>
        </div>
    </div>

    {{-- Form Data Penumpang --}}
    <form method="POST" action="{{ route('bookings.store') }}" 
          x-data="{ 
              paymentType: 'online',
              seatCount: {{ count($selectedSeats) }},
              basePrice: {{ $schedule->price }},
              get adminFee() { return this.paymentType === 'cash_on_counter' ? (20000 * this.seatCount) : 0; },
              get totalAmount() { return (this.basePrice * this.seatCount) + this.adminFee; }
          }">
        @csrf
        <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">
        @foreach($selectedSeats as $seat)
            <input type="hidden" name="seat_ids[]" value="{{ $seat->id }}">
        @endforeach

        <div class="space-y-6 mb-10">
            @foreach($selectedSeats as $i => $seat)
                <div class="bg-white backdrop-blur-3xl border border-white/5 rounded-[2.5rem] p-8 md:p-10 shadow-xl group transition-all hover:border-blue-500/30">
                    <div class="flex items-center justify-between mb-8">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-blue-600/10 border border-blue-500/30 flex items-center justify-center text-blue-500 font-black text-sm">
                                {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
                            </div>
                            <div>
                                <h3 class="text-lg font-black text-slate-900 tracking-tight">Detail Penumpang</h3>
                                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Wajib diisi sesuai identitas</p>
                            </div>
                        </div>
                        <div class="px-4 py-2 bg-white border border-slate-200 rounded-xl font-black text-xs text-blue-400 uppercase tracking-widest flex items-center gap-2">
                            <span class="text-slate-600 font-normal">Seat</span> {{ $seat->seat_number }}
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="group/input">
                            <label class="block text-[11px] font-black text-blue-400 uppercase tracking-[0.2em] ml-2 mb-3">Nama Lengkap <span class="text-red-500 text-sm">*</span></label>
                            <div class="relative">
                                <span class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-600 transition-colors group-focus-within/input:text-blue-400">👤</span>
                                <input type="text" name="passengers[{{ $i }}][name]" required
                                    placeholder="Contoh: Budi Santoso"
                                    value="{{ old("passengers.{$i}.name", ($i === 0 ? auth()->user()->name : '')) }}"
                                    class="w-full bg-white/50 border border-slate-200 text-slate-900 rounded-2xl pl-14 pr-6 py-4 focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500/50 transition-all text-sm placeholder:text-slate-700 font-medium">
                            </div>
                        </div>
                        <div class="group/input">
                            <label class="block text-[11px] font-black text-blue-400 uppercase tracking-[0.2em] ml-2 mb-3">Nomor HP <span class="text-slate-600 lowercase font-normal ml-1">/ WhatsApp</span></label>
                            <div class="relative">
                                <span class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-600 transition-colors group-focus-within/input:text-blue-400">📱</span>
                                <input type="tel" name="passengers[{{ $i }}][id_number]"
                                    placeholder="0812xxxxxxxx"
                                    value="{{ old("passengers.{$i}.id_number") }}"
                                    class="w-full bg-white/50 border border-slate-200 text-slate-900 rounded-2xl pl-14 pr-6 py-4 focus:outline-none focus:ring-2 focus:ring-blue-500/30 focus:border-blue-500/50 transition-all text-sm placeholder:text-slate-700 font-medium">
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Ringkasan Harga --}}
        <div class="bg-white border border-slate-200 rounded-[2.5rem] p-8 md:p-10 mb-10 overflow-hidden relative">
            <div class="absolute -right-24 -bottom-24 w-64 h-64 bg-emerald-600/5 rounded-full blur-3xl"></div>
            
            <h2 class="text-lg font-black text-slate-900 tracking-tight mb-8">Ringkasan Pembayaran</h2>
            <div class="space-y-4 relative z-10">
                <div class="flex justify-between items-center">
                    <div class="flex flex-col">
                        <span class="text-[11px] font-black text-slate-500 uppercase tracking-widest">{{ count($selectedSeats) }} Tiket Terpilih</span>
                        <span class="text-xs font-medium text-slate-600">Rp {{ number_format($schedule->price, 0, ',', '.') }} per kursi</span>
                    </div>
                    <span class="text-lg font-bold text-slate-900">Rp {{ number_format(count($selectedSeats) * $schedule->price, 0, ',', '.') }}</span>
                </div>
                
                {{-- Biaya Tambahan Alpine Reactivity --}}
                <div x-show="adminFee > 0" x-cloak class="flex justify-between items-center bg-blue-500/10 border border-blue-500/20 p-3 rounded-xl mt-3">
                    <div class="flex flex-col">
                        <span class="text-[10px] font-black text-blue-400 uppercase tracking-widest">+ Biaya Admin Loket</span>
                        <span class="text-[9px] font-medium text-slate-600">Pemesanan manual (Tunai) &times; <span x-text="seatCount"></span> Kursi</span>
                    </div>
                    <span class="text-sm font-bold text-blue-400" x-text="`Rp ${new Intl.NumberFormat('id-ID').format(adminFee)}`"></span>
                </div>
                
                <div class="pt-6 border-t border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4 mt-6">
                    <div>
                        <p class="text-[11px] font-black text-emerald-500 uppercase tracking-[0.3em]">Total Bayar</p>
                        <p class="text-4xl font-black text-slate-900 tracking-tighter" x-text="`Rp ${new Intl.NumberFormat('id-ID').format(totalAmount)}`"></p>
                    </div>
                </div>
            </div>
            
            {{-- Pilihan Metode Booking --}}
            <div class="mt-8 pt-8 border-t border-slate-200 relative z-10">
                <h3 class="text-xs font-black text-slate-500 uppercase tracking-[0.2em] mb-4">Pilih Metode Booking</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <label class="cursor-pointer relative group/ptype block">
                        <input type="radio" name="payment_type" value="online" x-model="paymentType" class="peer sr-only" required>
                        <div class="p-6 border border-slate-200 rounded-2xl bg-white/50 hover:border-blue-500/30 peer-checked:border-blue-500 peer-checked:bg-blue-600/10 transition-all duration-300 h-full flex flex-col justify-center">
                            <span class="text-xl mb-2">💳</span>
                            <span class="text-xs font-black text-slate-900 uppercase tracking-widest block mb-1">Transfer / E-Wallet</span>
                            <span class="text-[10px] text-slate-500 font-medium">Bayar online dengan limit verifikasi 15 Menit.</span>
                        </div>
                        <div class="absolute top-4 right-4 w-5 h-5 bg-blue-500 text-white rounded-full flex items-center justify-center scale-0 peer-checked:scale-100 transition-transform shadow-lg">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                    </label>

                    <label class="cursor-pointer relative group/ptype block">
                        <input type="radio" name="payment_type" value="cash_on_counter" x-model="paymentType" class="peer sr-only">
                        <div class="p-6 border border-slate-200 rounded-2xl bg-white/50 hover:border-emerald-500/30 peer-checked:border-emerald-500 peer-checked:bg-emerald-600/10 transition-all duration-300 h-full flex flex-col justify-center">
                            <span class="text-xl mb-2">🎟️</span>
                            <span class="text-xs font-black text-slate-900 uppercase tracking-widest block mb-1">Bayar Cash di Loket</span>
                            <span class="text-[10px] text-slate-500 font-medium">Batas pembayaran maks. 30 menit sebelum berangkat.</span>
                        </div>
                        <div class="absolute top-4 right-4 w-5 h-5 bg-emerald-500 text-white rounded-full flex items-center justify-center scale-0 peer-checked:scale-100 transition-transform shadow-lg">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                    </label>
                </div>
                @error('payment_type')
                    <p class="text-red-500 text-xs mt-3 bg-red-500/10 border border-red-500/20 p-3 rounded-xl flex items-center gap-2">
                        <span>⚠️</span> {{ $message }}
                    </p>
                @enderror
            </div>
        </div>

        <div class="flex flex-col md:flex-row gap-4 mb-4">
            <a href="{{ route('seats.show', $schedule) }}"
               class="flex-1 py-5 text-center bg-white border border-slate-200 hover:border-slate-300 text-slate-600 hover:text-slate-900 rounded-[2rem] transition-all font-black text-xs uppercase tracking-widest flex items-center justify-center">
                ← Batal & Ganti Kursi
            </a>
            <button type="submit"
                :class="paymentType === 'cash_on_counter' ? 'from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 shadow-emerald-500/20' : 'from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 shadow-blue-500/20'"
                class="flex-[1.5] py-5 bg-gradient-to-r active:scale-[0.98] text-slate-900 font-black rounded-[2rem] transition-all shadow-xl text-xs uppercase tracking-[0.2em]">
                <span x-text="paymentType === 'cash_on_counter' ? 'Buat Pesanan & Bayar Di Loket' : 'Buat Pesanan & Bayar'"></span>
            </button>
        </div>

        <div class="flex items-center justify-center gap-4 py-8 opacity-40">
            <div class="w-12 h-px bg-slate-100"></div>
            <span class="text-[9px] font-black text-slate-500 uppercase tracking-[0.3em]">Transaki Aman & Terenskripsi</span>
            <div class="w-12 h-px bg-slate-100"></div>
        </div>
    </form>
</div>
</div>
@endsection
