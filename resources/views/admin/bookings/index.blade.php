@extends('layouts.app')
@section('title', 'Semua Transaksi')
@section('content')

<div class="relative min-h-[85vh] overflow-hidden">
    <div class="absolute inset-0 z-0 pointer-events-none">
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-blue-900/20 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob"></div>
        <div class="absolute top-40 -left-20 w-72 h-72 bg-indigo-900/20 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-2000"></div>
    </div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 pt-32 pb-12">
    <a href="{{ route('admin.dashboard') }}" class="px-4 py-1.5 bg-slate-50/80 hover:bg-slate-100 text-slate-700 hover:text-slate-900 rounded-full text-xs font-bold border border-slate-300 transition-all flex items-center gap-2 mb-6 group w-fit shadow-lg backdrop-blur-sm">
        <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"></path>
        </svg>
        Kembali ke Dashboard
    </a>
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-8">
        <div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">{{ __('Semua Transaksi') }}</h1>
            <p class="text-slate-600 text-sm mt-1">Kelola dan verifikasi pembayaran tiket penumpang.</p>
        </div>
        <a href="{{ route('admin.reports.weekly') }}" class="bg-indigo-600 hover:bg-indigo-500 text-white px-6 py-3 rounded-2xl text-sm font-bold shadow-lg shadow-indigo-900/20 active:scale-95 flex items-center gap-2 transition-all w-fit">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            {{ __('Laporan Mingguan') }}
        </a>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-6 gap-4 mb-8" x-data="{}">
        <div class="bg-white/80 backdrop-blur-xl border border-slate-200 rounded-2xl p-5 shadow-xl">
            <div class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center mb-3">
                <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
            </div>
            <p class="text-2xl font-black text-slate-900 leading-none mb-1">{{ $stats['total'] }}</p>
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">{{ __('Total') }}</p>
        </div>
        
        <a href="{{ route('admin.bookings.index', ['status' => 'awaiting_confirmation']) }}"
           class="bg-blue-600/5 border border-blue-500/30 rounded-2xl p-5 hover:bg-blue-600/10 transition-all group relative overflow-hidden shadow-xl {{ request('status') === 'awaiting_confirmation' ? 'ring-2 ring-blue-500 bg-blue-600/10' : '' }}">
            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-8 h-8 rounded-lg bg-blue-500 flex items-center justify-center text-white shadow-lg shadow-blue-500/30">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    @if(($stats['awaiting'] ?? 0) > 0)
                        <span class="flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-2 w-2 rounded-full bg-blue-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                        </span>
                    @endif
                </div>
                <p class="text-2xl font-black text-slate-900 hover:text-blue-400 transition-colors leading-none mb-1">{{ $stats['awaiting'] ?? 0 }}</p>
                <p class="text-[10px] font-black text-blue-400 uppercase tracking-widest">{{ __('Verifikasi') }}</p>
            </div>
        </a>

        <div class="bg-white/80 backdrop-blur-xl border border-slate-200 rounded-2xl p-5 shadow-xl">
            <div class="w-8 h-8 rounded-lg bg-amber-500/10 flex items-center justify-center mb-3">
                <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <p class="text-2xl font-black text-slate-900 leading-none mb-1">{{ $stats['pending'] }}</p>
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">{{ __('Pending') }}</p>
        </div>

        <div class="bg-white/80 backdrop-blur-xl border border-slate-200 rounded-2xl p-5 shadow-xl">
            <div class="w-8 h-8 rounded-lg bg-emerald-500/10 flex items-center justify-center mb-3">
                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <p class="text-2xl font-black text-slate-900 leading-none mb-1">{{ $stats['confirmed'] }}</p>
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">{{ __('Confirmed') }}</p>
        </div>

        <div class="bg-white/80 backdrop-blur-xl border border-slate-200 rounded-2xl p-5 shadow-xl">
            <div class="w-8 h-8 rounded-lg bg-orange-500/10 flex items-center justify-center mb-3">
                <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </div>
            <p class="text-2xl font-black text-slate-900 leading-none mb-1">{{ $stats['rejected'] ?? 0 }}</p>
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">{{ __('Ditolak') }}</p>
        </div>

        <div class="bg-white/80 backdrop-blur-xl border border-slate-200 rounded-2xl p-5 shadow-xl">
            <div class="w-8 h-8 rounded-lg bg-rose-500/10 flex items-center justify-center mb-3">
                <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
            </div>
            <p class="text-2xl font-black text-slate-900 leading-none mb-1">{{ $stats['cancelled'] }}</p>
            <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest">{{ __('Batal') }}</p>
        </div>
    </div>

    {{-- Filter --}}
    <form method="GET" class="flex flex-col md:flex-row gap-3 shadow-2xl shadow-black/20 mb-8 p-1 bg-white/30 rounded-2xl border border-slate-200 lg:w-4/5">
        <div class="flex-1 relative">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('Cari kode booking atau nama...') }}"
                class="w-full bg-transparent border-none text-slate-900 rounded-xl pl-11 pr-4 py-3 text-sm focus:ring-0 placeholder:text-slate-600">
        </div>
        <div class="w-px h-8 bg-slate-50 self-center hidden md:block"></div>
        <select name="status" class="bg-transparent border-none text-slate-600 focus:text-slate-900 rounded-xl px-4 py-3 text-sm focus:ring-0 cursor-pointer">
            <option value="">{{ __('Semua Status') }}</option>
            @foreach(['pending','awaiting_confirmation','confirmed','rejected','cancelled','expired'] as $s)
                <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>
                    {{ match($s) {
                        'awaiting_confirmation' => '⏳ ' . __('Verifikasi'),
                        'rejected' => '❌ ' . __('Ditolak'),
                        'confirmed' => '✅ ' . __('Berhasil'),
                        'pending' => '🕒 ' . __('Pending'),
                        'cancelled' => '🚫 ' . __('Batal'),
                        'expired' => '⌛ ' . __('Expired'),
                        default => ucfirst($s)
                    } }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="px-8 py-3 bg-blue-600 hover:bg-blue-500 text-white rounded-xl text-xs font-black uppercase tracking-widest transition-all">Filter</button>
        @if(request()->hasAny(['search', 'status']))
            <a href="{{ route('admin.bookings.index') }}" class="px-5 py-3 text-slate-500 hover:text-slate-900 rounded-xl text-xs font-black uppercase tracking-widest flex items-center transition-colors">Reset</a>
        @endif
    </form>

    <div x-data="{ 
            modalOpen: false, 
            proofUrl: '', 
            approveUrl: '', 
            rejectUrl: '', 
            bookingCode: '',
            openProof(url, code, approve, reject) {
                this.proofUrl = url;
                this.bookingCode = code;
                this.approveUrl = approve;
                this.rejectUrl = reject;
                this.modalOpen = true;
            }
         }"
         class="bg-white backdrop-blur-3xl border border-white/[0.05] rounded-[2.5rem] shadow-2xl relative overflow-hidden">
        
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-sm border-collapse">
                <thead class="bg-white/50">
                    <tr class="text-left text-slate-500">
                        <th class="px-6 py-5 font-black uppercase tracking-[0.2em] text-[10px] border-b border-slate-200/50">ID</th>
                        <th class="px-6 py-5 font-black uppercase tracking-[0.2em] text-[10px] border-b border-slate-200/50">Penumpang</th>
                        <th class="px-6 py-5 font-black uppercase tracking-[0.2em] text-[10px] border-b border-slate-200/50">Jadwal</th>
                        <th class="px-6 py-5 font-black uppercase tracking-[0.2em] text-[10px] border-b border-slate-200/50">Total</th>
                        <th class="px-6 py-5 font-black uppercase tracking-[0.2em] text-[10px] border-b border-slate-200/50">Bukti</th>
                        <th class="px-6 py-5 font-black uppercase tracking-[0.2em] text-[10px] border-b border-slate-200/50">Status</th>
                        <th class="px-6 py-5 font-black uppercase tracking-[0.2em] text-[10px] border-b border-slate-200/50">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/30">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-white/[0.02] transition-colors group {{ $booking->status === 'awaiting_confirmation' ? 'bg-blue-600/[0.03]' : '' }}">
                            <td class="px-6 py-5">
                                <div class="flex flex-col gap-1">
                                    <div class="flex items-center gap-2">
                                        <span class="font-black text-slate-900 text-[11px] tracking-widest">{{ $booking->booking_code }}</span>
                                        <button onclick="navigator.clipboard.writeText('{{ $booking->booking_code }}'); alert('Kode disalin!')" 
                                                class="text-slate-600 hover:text-blue-400 transition-colors p-1 rounded-md hover:bg-blue-500/10">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m-3 8h4m-2 2v-4"></path></svg>
                                        </button>
                                    </div>
                                    <span class="text-[9px] font-bold text-slate-500 uppercase">{{ $booking->created_at->translatedFormat('d M Y') }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex flex-col">
                                    <span class="text-slate-900 font-bold text-sm tracking-tight">{{ $booking->user->name }}</span>
                                    <span class="text-[10px] text-slate-500">{{ $booking->user->whatsapp ?? $booking->user->phone }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex flex-col gap-1">
                                    <div class="flex items-center gap-2 text-xs font-bold text-slate-700">
                                        <span>{{ $booking->schedule->route->origin }}</span>
                                        <svg class="w-3 h-3 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                        <span>{{ $booking->schedule->route->destination }}</span>
                                    </div>
                                    <span class="text-[10px] text-slate-500 font-medium">{{ $booking->schedule->departure_time->translatedFormat('l, d M H:i') }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <span class="text-blue-400 font-black text-sm tracking-tighter">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-6 py-5">
                                @if($booking->payment && $booking->payment->payment_proof)
                                    <button @click="openProof(
                                                '{{ Storage::url($booking->payment->payment_proof) }}', 
                                                '{{ $booking->booking_code }}',
                                                '{{ route('admin.bookings.approve', $booking) }}',
                                                '{{ route('admin.bookings.reject', $booking) }}'
                                            )"
                                            class="flex items-center gap-3 p-1 rounded-xl bg-emerald-500/5 border border-emerald-500/10 hover:border-emerald-500/40 transition-all group/item">
                                        <div class="w-10 h-10 rounded-lg overflow-hidden border border-slate-300/50 shadow-lg">
                                            <img src="{{ Storage::url($booking->payment->payment_proof) }}" 
                                                 class="w-full h-full object-cover group-hover/item:scale-110 transition-transform duration-500" alt="Bukti">
                                        </div>
                                        <span class="text-[10px] font-black uppercase text-emerald-500 tracking-widest px-2 pr-3">Preview</span>
                                    </button>
                                @else
                                    <span class="text-[10px] font-bold text-slate-600 uppercase tracking-widest">— No Proof</span>
                                @endif
                            </td>
                            <td class="px-6 py-5">
                                <div class="inline-flex items-center px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest
                                    @if($booking->status === 'confirmed') bg-emerald-500/10 text-emerald-400 border border-emerald-500/20
                                    @elseif($booking->status === 'pending') bg-amber-500/10 text-amber-500 border border-amber-500/20
                                    @elseif($booking->status === 'awaiting_confirmation') bg-blue-500 text-white shadow-lg shadow-blue-500/20
                                    @elseif($booking->status === 'rejected') bg-orange-500/10 text-orange-500 border border-orange-500/20
                                    @elseif(in_array($booking->status, ['cancelled', 'expired'])) bg-red-500/10 text-red-500 border border-red-500/20
                                    @else bg-slate-50 text-slate-500 @endif">
                                    {{ match($booking->status) {
                                        'awaiting_confirmation' => '⏳ Menunggu',
                                        'confirmed' => 'Verified',
                                        default => ucfirst($booking->status)
                                    } }}
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('admin.bookings.show', $booking) }}" 
                                       class="w-8 h-8 rounded-lg bg-blue-500/10 flex items-center justify-center text-blue-400 hover:bg-blue-600 hover:text-white transition-all shadow-lg shadow-blue-500/5" title="Detail">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    </a>
                                    
                                    @if(in_array($booking->status, ['pending', 'awaiting_confirmation', 'confirmed']))
                                        <form action="{{ route('admin.bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                                            @csrf
                                            <button type="submit" class="w-8 h-8 rounded-lg bg-red-500/10 flex items-center justify-center text-red-500 hover:bg-red-600 hover:text-white transition-all shadow-lg" title="Batalkan">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
                                            </button>
                                        </form>
                                    @endif
                                    
                                    <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Peringatan: Transaksi ini akan DIHAPUS PERMANEN. Lanjutkan?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center text-slate-500 hover:bg-red-950 hover:text-red-500 transition-all border border-slate-300" title="Hapus Permanen">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-20 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-24 h-24 rounded-full bg-slate-50/50 flex items-center justify-center mb-4 border border-slate-300/50">
                                        <svg class="w-10 h-10 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                    </div>
                                    <h3 class="text-slate-600 font-black uppercase tracking-widest text-sm">{{ __('Tidak Ada Transaksi') }}</h3>
                                    <p class="text-slate-600 text-xs mt-2 max-w-xs">{{ __('Silakan sesuaikan filter atau cari rincian transaksi lainnya.') }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-6 border-t border-slate-200/50 bg-white/20">
            {{ $bookings->links() }}
        </div>

        {{-- Verification Modal --}}
        <div x-show="modalOpen" x-cloak 
             class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 backdrop-blur-none"
             x-transition:enter-end="opacity-100 backdrop-blur-xl"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 backdrop-blur-xl"
             x-transition:leave-end="opacity-0 backdrop-blur-none">
             
            <div class="absolute inset-0 bg-white/80" @click="modalOpen = false"></div>
            
            <div class="relative w-full max-w-4xl bg-white border border-slate-300 rounded-[2rem] shadow-2xl overflow-hidden z-10 flex flex-col md:flex-row h-full max-h-[85vh]"
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100">
                
                {{-- Close Button --}}
                <button @click="modalOpen = false" class="absolute top-4 right-4 z-20 w-8 h-8 rounded-full bg-slate-50/80 hover:bg-red-600 text-white flex items-center justify-center transition-all border border-slate-300">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>

                {{-- Left Side: The Image --}}
                <div class="flex-1 bg-black/40 flex items-center justify-center overflow-hidden border-r border-slate-200">
                    <img :src="proofUrl" class="w-full h-full object-contain cursor-zoom-in" @click="window.open(proofUrl, '_blank')">
                </div>

                {{-- Right Side: Info & Actions --}}
                <div class="w-full md:w-80 p-8 flex flex-col justify-between">
                    <div>
                        <div class="mb-8">
                            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-blue-400 mb-2">Verifikasi Pembayaran</p>
                            <h3 class="text-2xl font-black text-slate-900" x-text="bookingCode"></h3>
                        </div>

                        <div class="space-y-4">
                            <div class="p-4 rounded-2xl bg-white/50 border border-slate-200">
                                <p class="text-[9px] font-black uppercase tracking-widest text-slate-500 mb-1">Panduan Admin:</p>
                                <p class="text-xs text-slate-600 leading-relaxed italic">
                                    "Pastikan nominal, nomor rekening, dan stempel/logo bank pada bukti valid sesuai dengan tagihan pesanan."
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-3 mt-8">
                        <form :action="approveUrl" method="POST">
                            @csrf
                            <button type="submit" class="w-full py-4 bg-emerald-600 hover:bg-emerald-500 text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-emerald-500/20 active:scale-95 transition-all outline-none">
                                Approve Ticket
                            </button>
                        </form>
                        
                        <form :action="rejectUrl" method="POST">
                            @csrf
                            <button type="submit" class="w-full py-4 bg-slate-50 hover:bg-orange-600 text-slate-600 hover:text-white rounded-2xl font-black text-xs uppercase tracking-widest border border-slate-300 hover:border-orange-500 active:scale-95 transition-all outline-none">
                                Tolak Pembayaran
                            </button>
                        </form>
                        
                        <p class="text-[10px] text-slate-600 text-center font-bold tracking-tight">E-Ticket dikirim otomatis setelah Approve.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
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

    [x-cloak] { display: none !important; }

    /* Custom Scrollbar for Table */
    .custom-scrollbar::-webkit-scrollbar { height: 6px; width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.05); border-radius: 10px; }
    .custom-scrollbar:hover::-webkit-scrollbar-thumb { background: rgba(59, 130, 246, 0.5); }
</style>
@endsection
