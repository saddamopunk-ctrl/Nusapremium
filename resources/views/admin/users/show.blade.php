@extends('layouts.app')
@section('title', 'Detail Profil — ' . $user->name)
@section('content')
<div class="max-w-7xl mx-auto px-4 py-32">

    {{-- Breadcrumb & Stats --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-8 mb-12">
        <div class="flex items-center gap-6">
            <a href="{{ route('admin.users.index') }}" class="w-14 h-14 bg-white border border-slate-200 rounded-2xl flex items-center justify-center text-slate-500 hover:text-blue-500 transition-all hover:scale-105 active:scale-95 shadow-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            </a>
            <div>
                <h1 class="text-4xl font-black text-slate-900 tracking-tighter">Profil <span class="text-blue-500">Penumpang</span></h1>
                <p class="text-slate-500 font-medium text-xs mt-1 uppercase tracking-[0.2em]">Member sejak {{ $user->created_at->translatedFormat('F Y') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="bg-indigo-600/10 border border-indigo-500/20 px-8 py-5 rounded-[2rem] shadow-xl text-center">
                <p class="text-[10px] font-black text-indigo-400 uppercase tracking-widest mb-1 opacity-70">Total Booking</p>
                <p class="text-2xl font-black text-slate-900 tabular-nums">{{ $stats['total_bookings'] }} x</p>
            </div>
            <div class="bg-emerald-600/10 border border-emerald-500/20 px-8 py-5 rounded-[2rem] shadow-xl text-center">
                <p class="text-[10px] font-black text-emerald-400 uppercase tracking-widest mb-1 opacity-70">Total Belanja</p>
                <p class="text-2xl font-black text-slate-900 tabular-nums">Rp {{ number_format($stats['total_spent'], 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    {{-- Main Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        
        {{-- Profile Card --}}
        <div class="lg:col-span-1 border border-white/5 bg-white backdrop-blur-3xl rounded-[3rem] p-10 shadow-2xl relative overflow-hidden group h-fit">
            <div class="absolute -top-12 -right-12 w-24 h-24 bg-blue-600/5 rounded-full blur-2xl"></div>
            
            <div class="flex flex-col items-center mb-10">
                <div class="w-32 h-32 rounded-[2.5rem] bg-white border-4 border-slate-200 shadow-2xl flex items-center justify-center text-5xl font-black text-blue-500 mb-6 overflow-hidden group-hover:scale-105 transition-all">
                    @if($user->avatar)
                        <img src="{{ asset('storage/' . $user->avatar) }}" class="w-full h-full object-cover">
                    @else
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    @endif
                </div>
                <h2 class="text-2xl font-black text-slate-900 tracking-tighter mb-1">{{ $user->name }}</h2>
                <p class="px-3 py-1 bg-white/50 border border-slate-200 text-[10px] font-black text-slate-500 uppercase rounded-xl tracking-widest uppercase italic">Reguler Passenger</p>
            </div>

            <div class="space-y-6 pt-10 border-t border-white/5 relative z-10">
                <div class="flex items-center gap-5 p-4 bg-white/40 rounded-2xl border border-white/5 hover:border-blue-500/20 transition-all">
                    <span class="text-2xl">📧</span>
                    <div class="flex-1">
                        <p class="text-[9px] font-black text-slate-500 uppercase tracking-widest mb-0.5">Contact Email</p>
                        <p class="text-sm font-bold text-slate-900 tracking-tight">{{ $user->email }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-5 p-4 bg-white/40 rounded-2xl border border-white/5 hover:border-emerald-500/20 transition-all">
                    <span class="text-2xl">🟢</span>
                    <div class="flex-1 text-left">
                        <p class="text-[9px] font-black text-slate-500 uppercase tracking-widest mb-0.5">WhatsApp / Phone</p>
                        <p class="text-sm font-black text-slate-900 tracking-widest">{{ $user->whatsapp ?? $user->phone ?? 'Belum Terdaftar' }}</p>
                    </div>
                </div>
            </div>

            @if(session('temp_password'))
                {{-- Floating Success Modal for Password Helper --}}
                <div class="mt-8 p-6 bg-emerald-600/10 border border-emerald-500/30 rounded-3xl group/wa shadow-2xl animate-pulse">
                    <div class="flex items-center gap-4 mb-4">
                        <span class="text-3xl">🔑</span>
                        <div>
                            <p class="text-[9px] font-black text-emerald-500 uppercase tracking-widest leading-none mb-1">PASSWORD BARU</p>
                            <p class="text-2xl font-black text-slate-900 tracking-widest font-mono">{{ session('temp_password') }}</p>
                        </div>
                    </div>
                    @php
                        $waMsg = "Halo {$user->name}, ini adalah bantuan Admin BusTicket Nusa. Password akun Anda telah di-reset menjadi: *" . session('temp_password') . "*. Silakan login kembali dan segera ganti password Anda di menu profil demi keamanan.";
                        $waNum = preg_replace('/[^0-9]/', '', $user->whatsapp ?? $user->phone);
                        if(str_starts_with($waNum, '0')) $waNum = '62' . substr($waNum, 1);
                    @endphp
                    <a href="https://wa.me/{{ $waNum }}?text={{ urlencode($waMsg) }}" target="_blank"
                       class="flex items-center justify-center gap-3 w-full py-4 bg-emerald-600 hover:bg-emerald-500 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-xl transition-all active:scale-95 group-hover/wa:scale-[1.02]">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.223-.57-.372V14.382zM12.004 0C5.374 0 0 5.373 0 12c0 2.123.55 4.12 1.516 5.861L.028 24l6.29-1.652A11.944 11.944 0 0012.004 24c6.628 0 12.002-5.373 12.002-12s-5.374-12-12.002-12zm.002 21.812c-1.921 0-3.805-.516-5.45-1.492l-.392-.232-3.71.973.99-3.614-.255-.406A9.782 9.782 0 012.188 12c0-5.405 4.407-9.812 9.818-9.812 5.411 0 9.818 4.407 9.818 9.812 0 5.405-4.407 9.812-9.818 9.812z"/></svg>
                        Klik Kirim via WhatsApp
                    </a>
                </div>
            @else
                <form action="{{ route('admin.users.reset-password', $user) }}" method="POST"
                      class="mt-10 pt-10 border-t border-white/5" 
                      onsubmit="return confirm('Sistem akan membuat password sementara baru untuk user ini. Lanjutkan?')">
                    @csrf
                    <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-6 text-center">Bantuan Akses Akun</p>
                    <button type="submit" 
                        class="w-full py-4 bg-white/80 border border-slate-300 hover:border-blue-500/50 hover:bg-white text-blue-500 font-black text-[10px] uppercase tracking-widest rounded-2xl shadow-xl transition-all active:scale-95 flex items-center justify-center gap-3">
                        ⚡ Bantu Reset Password
                    </button>
                    <p class="text-[8px] text-slate-600 font-bold mt-4 px-4 text-center leading-relaxed">Admin akan membuatkan PIN akses baru jika user lupa sandinya.</p>
                </form>
            @endif
        </div>

        {{-- Booking History --}}
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white border border-white/5 rounded-[3rem] p-10 shadow-2xl relative overflow-hidden h-full">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-lg font-black text-slate-900 tracking-tight">Riwayat <span class="text-blue-500">Pemesanan</span></h3>
                    <span class="px-4 py-1.5 bg-white border border-slate-200 rounded-xl text-[10px] font-black text-slate-500 uppercase tracking-widest">10 Pesanan Terakhir</span>
                </div>

                <div class="space-y-4">
                    @forelse($user->bookings as $booking)
                        <div class="group flex flex-col md:flex-row md:items-center justify-between gap-6 p-6 bg-white/50 border border-white/5 rounded-[2rem] hover:border-blue-500/20 shadow-xl transition-all duration-500">
                           <div class="flex items-center gap-6">
                                <div class="w-14 h-14 bg-white border border-slate-200 rounded-2xl flex flex-col items-center justify-center shadow-inner group-hover/item:scale-110 transition-transform">
                                    <span class="text-[8px] font-bold text-slate-500 uppercase tracking-tighter">ORDER</span>
                                    <span class="text-[10px] font-black text-blue-400 tracking-widest">#{{ substr($booking->booking_code, -4) }}</span>
                                </div>
                                <div>
                                    <div class="flex items-center gap-3 mb-1">
                                        <p class="text-sm font-black text-slate-900 tracking-tight">{{ $booking->schedule->route->origin }} → {{ $booking->schedule->route->destination }}</p>
                                    </div>
                                    <p class="text-[10px] font-black text-slate-600 uppercase tracking-widest leading-none">
                                        {{ $booking->schedule->departure_time->translatedFormat('d M Y - H:i') }}
                                    </p>
                                </div>
                           </div>
                           
                           <div class="flex items-center justify-between md:justify-end gap-10">
                               <div class="text-right">
                                   <p class="text-[9px] font-black text-slate-600 uppercase tracking-widest mb-0.5">Payment</p>
                                   <p class="text-[10px] font-black text-slate-900 tracking-tighter shadow-inner px-2 py-0.5 bg-white border border-slate-200 rounded-md">
                                        Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                   </p>
                               </div>
                               <div>
                                   <span class="px-4 py-2 rounded-2xl text-[9px] font-black uppercase tracking-widest border
                                       @if($booking->status === 'confirmed') bg-emerald-500/10 text-emerald-400 border-emerald-500/20
                                       @elseif($booking->status === 'pending') bg-amber-500/10 text-amber-400 border-amber-500/20
                                       @elseif(in_array($booking->status, ['cancelled', 'expired'])) bg-red-500/10 text-red-400 border-red-500/20
                                       @else bg-slate-50 text-slate-600 border-slate-300 @endif group-hover:scale-105 transition-transform">
                                       {{ $booking->status_label }}
                                   </span>
                               </div>
                           </div>
                        </div>
                    @empty
                        <div class="py-20 text-center bg-white/20 rounded-[2.5rem] border border-white/5 shadow-inner">
                            <span class="text-5xl block mb-6 scale-125 opacity-20">📭</span>
                            <p class="text-slate-500 font-black text-xs uppercase tracking-widest">Belum ada riwayat transaksi</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
