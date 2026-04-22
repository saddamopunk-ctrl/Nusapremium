@extends('layouts.app')

@section('title', 'Laporan Pendapatan Mingguan')

@section('content')
<div class="max-w-7xl mx-auto px-4 pt-32 pb-12">
    <a href="{{ route('admin.dashboard') }}" class="text-blue-400 hover:text-blue-300 transition-all flex items-center gap-2 mb-4 group font-medium w-fit no-print">
        <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"></path>
        </svg>
        Kembali ke Dashboard
    </a>
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Laporan Mingguan</h1>
            <p class="text-slate-600 mt-1 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-blue-500 animate-pulse"></span>
                Periode: <span class="text-slate-800 font-semibold">{{ $stats['start_date'] }} — {{ $stats['end_date'] }}</span>
            </p>
        </div>
        <div class="flex items-center gap-3 no-print">
            <form method="GET" class="flex items-center gap-2">
                <div class="relative group">
                    <input type="date" name="date" value="{{ $stats['selected_date'] }}"
                           class="bg-white border border-slate-300 text-slate-900 rounded-xl text-sm px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none cursor-pointer"
                           onchange="this.form.submit()">
                </div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white px-5 py-2.5 rounded-xl text-sm font-bold transition-all shadow-lg shadow-blue-900/20 active:scale-95">
                    Filter Minggu
                </button>
            </form>
            <button onclick="window.print()" class="bg-slate-50 hover:bg-slate-100 text-slate-900 px-5 py-2.5 rounded-xl text-sm font-bold border border-slate-300 flex items-center gap-2 transition-all active:scale-95">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak Laporan
            </button>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <!-- Revenue Card -->
        <div class="relative group">
            <div class="absolute -inset-0.5 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-2xl blur opacity-20 group-hover:opacity-40 transition duration-1000 group-hover:duration-200"></div>
            <div class="relative bg-white border border-slate-200/50 rounded-2xl p-6 overflow-hidden">
                <div class="absolute right-0 top-0 -mt-4 -mr-4 w-24 h-24 bg-blue-500/10 rounded-full blur-3xl"></div>
                <p class="text-sm font-bold text-blue-400 uppercase tracking-widest mb-1">Pendapatan Minggu Ini</p>
                <p class="text-4xl font-black text-slate-900">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
                <div class="mt-4 flex items-center gap-2 text-[10px] text-slate-500 uppercase font-black tracking-tighter">
                    <span class="px-2 py-0.5 bg-blue-500/10 text-blue-400 rounded-lg border border-blue-500/20">CONFIRMED ONLY</span>
                    <span>Net Sales Minggu Ini</span>
                </div>
            </div>
        </div>
        
        <!-- Tickets Card -->
        <div class="relative group">
            <div class="absolute -inset-0.5 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-2xl blur opacity-20 group-hover:opacity-40 transition duration-1000 group-hover:duration-200"></div>
            <div class="relative bg-white border border-slate-200/50 rounded-2xl p-6 overflow-hidden">
                <div class="absolute right-0 top-0 -mt-4 -mr-4 w-24 h-24 bg-emerald-500/10 rounded-full blur-3xl"></div>
                <p class="text-sm font-bold text-emerald-400 uppercase tracking-widest mb-1">Total Reservasi</p>
                <p class="text-4xl font-black text-slate-900">{{ number_format($stats['total_bookings'], 0, ',', '.') }} <span class="text-lg font-bold text-slate-500">Trx</span></p>
                <div class="mt-4 flex items-center gap-2 text-[10px] text-slate-500 uppercase font-black tracking-tighter">
                    <span class="px-2 py-0.5 bg-emerald-500/10 text-emerald-400 rounded-lg border border-emerald-500/20">{{ $stats['total_seats'] }} Kursi</span>
                    <span>Total Kapasitas Terjual</span>
                </div>
            </div>
        </div>

        <!-- Action Card -->
        <div class="relative group">
            <div class="absolute -inset-0.5 bg-gradient-to-r from-amber-500 to-orange-500 rounded-2xl blur opacity-20 group-hover:opacity-40 transition duration-1000 group-hover:duration-200"></div>
            <div class="relative bg-white border border-slate-200/50 rounded-2xl p-6 overflow-hidden flex flex-col justify-center">
                <div class="absolute right-0 top-0 -mt-4 -mr-4 w-24 h-24 bg-amber-500/10 rounded-full blur-3xl"></div>
                <p class="text-sm font-bold text-amber-400 uppercase tracking-widest mb-3">Opsi Laporan Lain</p>
                <a href="{{ route('admin.reports.monthly') }}" class="inline-flex items-center justify-center gap-2 w-full py-2.5 bg-amber-500/10 hover:bg-amber-500/20 text-amber-300 border border-amber-500/20 rounded-xl text-xs font-bold transition-all">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    Lihat Laporan Bulanan
                </a>
            </div>
        </div>
    </div>

    <!-- Table Container -->
    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-2xl printable-list">
        <div class="px-6 py-5 border-b border-slate-200 bg-slate-50/20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-blue-500/20 flex items-center justify-center text-blue-400 font-bold">W</div>
                <h2 class="text-xs font-black text-slate-900 uppercase tracking-widest">Detail Penjualan Mingguan</h2>
            </div>
            <span class="px-3 py-1 bg-slate-50 text-slate-600 text-[10px] font-bold rounded-full border border-slate-300">
                {{ $bookings->count() }} TRANSAKSI BERHASIL
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-slate-500 text-[10px] uppercase tracking-[0.2em] border-b border-slate-200 bg-white/30">
                        <th class="px-6 py-4 font-black">Waktu Bayar</th>
                        <th class="px-6 py-4 font-black">Kode & Pelanggan</th>
                        <th class="px-6 py-4 font-black">Detail Perjalanan</th>
                        <th class="px-6 py-4 font-black text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($bookings as $booking)
                    <tr class="hover:bg-blue-600/[0.02] transition-colors group">
                        <td class="px-6 py-5 whitespace-nowrap">
                            <p class="text-sm font-bold text-slate-700">{{ $booking->payment->paid_at->format('d M Y') }}</p>
                            <p class="text-[10px] text-slate-600 font-mono italic">{{ $booking->payment->paid_at->diffForHumans() }}</p>
                        </td>
                        <td class="px-6 py-5">
                            <p class="font-mono text-[10px] text-blue-400 mb-1 tracking-tight">{{ $booking->booking_code }}</p>
                            <p class="text-sm font-bold text-slate-900 leading-tight">{{ $booking->user->name }}</p>
                        </td>
                        <td class="px-6 py-5">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs font-bold text-slate-700">{{ $booking->schedule->route->origin }}</span>
                                <span class="text-slate-600">→</span>
                                <span class="text-xs font-bold text-slate-700">{{ $booking->schedule->route->destination }}</span>
                            </div>
                            <p class="text-[10px] text-slate-500 uppercase tracking-wide">
                                {{ $booking->schedule->departure_time->format('H:i') }} • {{ $booking->total_seats }} Kursi
                            </p>
                        </td>
                        <td class="px-6 py-5 text-right whitespace-nowrap">
                            <p class="text-base font-black text-slate-900 tracking-tighter">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                            <span class="text-[9px] text-emerald-500 font-bold uppercase tracking-widest">PAID SUCCESS</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-24 text-center">
                            <div class="flex flex-col items-center justify-center opacity-30">
                                <span class="text-5xl mb-4">📊</span>
                                <p class="text-sm font-black uppercase tracking-[0.2em] text-slate-500">Tidak ada data untuk minggu ini</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if($bookings->count() > 0)
                <tfoot class="bg-blue-600/[0.03]">
                    <tr>
                        <td colspan="3" class="px-6 py-6 text-right font-black text-slate-500 text-[10px] uppercase tracking-widest">Grand Total Mingguan</td>
                        <td class="px-6 py-6 text-right">
                            <p class="text-2xl font-black text-blue-400 tracking-tighter">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
                        </td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>

<style>
@media print {
    .no-print { display: none !important; }
    body { background: white !important; color: black !important; padding-top: 0 !important; }
    .max-w-7xl { max-width: 100% !important; padding: 0 !important; margin: 0 !important; }
    .grid { display: grid !important; grid-template-columns: repeat(3, 1fr) !important; gap: 10px !important; margin-bottom: 20px !important; }
    .bg-white, .bg-slate-50\/20, .bg-white\/30 { background: white !important; border: 1px solid #ddd !important; }
    .text-slate-900, .text-slate-800, .text-slate-700, .text-slate-600 { color: black !important; }
    .text-blue-400, .text-emerald-400, .text-amber-400 { color: black !important; font-weight: bold !important; }
    .border-slate-200, .border-slate-300 { border-color: #eee !important; }
    table { width: 100% !important; border-collapse: collapse !important; }
    th, td { border: 1px solid #ddd !important; padding: 10px !important; color: black !important; }
    .blur-3xl, .animate-pulse, svg { display: none !important; }
    th { background: #f9f9f9 !important; }
}
</style>
@endsection
