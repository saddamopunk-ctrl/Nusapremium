@extends('layouts.app')

@section('title', 'Laporan Pendapatan Bulanan')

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
            <h1 class="text-3xl font-bold text-slate-900 tracking-tight">Laporan Pendapatan</h1>
            <p class="text-slate-600 mt-1 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Periode: <span class="text-slate-800 font-semibold">{{ $stats['month_name'] }} {{ $stats['selected_year'] }}</span>
            </p>
        </div>
        <div class="flex items-center gap-3 no-print">
            <form method="GET" class="flex items-center gap-2">
                <select name="month" class="bg-white border border-slate-300 text-slate-900 rounded-xl text-sm px-3 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none">
                    @foreach(range(1, 12) as $m)
                        <option value="{{ $m }}" {{ $stats['selected_month'] == $m ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                        </option>
                    @endforeach
                </select>
                <select name="year" class="bg-white border border-slate-300 text-slate-900 rounded-xl text-sm px-3 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none">
                    @foreach(range(date('Y')-2, date('Y')+1) as $y)
                        <option value="{{ $y }}" {{ $stats['selected_year'] == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
                <button type="submit" class="bg-blue-600 hover:bg-blue-500 text-white px-5 py-2.5 rounded-xl text-sm font-bold transition-all shadow-lg shadow-blue-900/20 active:scale-95">
                    Filter
                </button>
            </form>
            <a href="{{ route('admin.reports.weekly') }}" class="bg-indigo-600 hover:bg-indigo-500 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-indigo-900/20 active:scale-95 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Laporan Mingguan
            </a>
            <button onclick="window.print()" class="bg-slate-50 hover:bg-slate-100 text-slate-900 px-5 py-2.5 rounded-xl text-sm font-bold border border-slate-300 flex items-center gap-2 transition-all active:scale-95">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak
            </button>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <!-- Revenue Card -->
        <div class="relative group">
            <div class="absolute -inset-0.5 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-2xl blur opacity-20 group-hover:opacity-40 transition duration-1000 group-hover:duration-200"></div>
            <div class="relative bg-white border border-slate-200/50 rounded-2xl p-6 overflow-hidden">
                <div class="absolute right-0 top-0 -mt-4 -mr-4 w-24 h-24 bg-blue-500/10 rounded-full blur-3xl"></div>
                <p class="text-sm font-bold text-blue-400 uppercase tracking-widest mb-1">Total Pendapatan</p>
                <p class="text-4xl font-black text-slate-900">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
                <div class="mt-4 flex items-center gap-2 text-[10px] text-slate-500 uppercase font-black tracking-tighter">
                    <span class="px-2 py-0.5 bg-blue-500/10 text-blue-400 rounded-lg border border-blue-500/20">Success Only</span>
                    <span>Net Profit Bulan Ini</span>
                </div>
            </div>
        </div>
        
        <!-- Tickets Card -->
        <div class="relative group">
            <div class="absolute -inset-0.5 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-2xl blur opacity-20 group-hover:opacity-40 transition duration-1000 group-hover:duration-200"></div>
            <div class="relative bg-white border border-slate-200/50 rounded-2xl p-6 overflow-hidden">
                <div class="absolute right-0 top-0 -mt-4 -mr-4 w-24 h-24 bg-emerald-500/10 rounded-full blur-3xl"></div>
                <p class="text-sm font-bold text-emerald-400 uppercase tracking-widest mb-1">Tiket Terjual</p>
                <p class="text-4xl font-black text-slate-900">{{ number_format($stats['total_bookings'], 0, ',', '.') }} <span class="text-lg font-bold text-slate-500">Trx</span></p>
                <div class="mt-4 flex items-center gap-2 text-[10px] text-slate-500 uppercase font-black tracking-tighter">
                    <span class="px-2 py-0.5 bg-emerald-500/10 text-emerald-400 rounded-lg border border-emerald-500/20">{{ $stats['total_seats'] }} Kursi</span>
                    <span>Kapasitas Terisi</span>
                </div>
            </div>
        </div>

        <!-- Average Card -->
        <div class="relative group">
            <div class="absolute -inset-0.5 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl blur opacity-20 group-hover:opacity-40 transition duration-1000 group-hover:duration-200"></div>
            <div class="relative bg-white border border-slate-200/50 rounded-2xl p-6 overflow-hidden">
                <div class="absolute right-0 top-0 -mt-4 -mr-4 w-24 h-24 bg-purple-500/10 rounded-full blur-3xl"></div>
                <p class="text-sm font-bold text-purple-400 uppercase tracking-widest mb-1">Rata-rata Transaksi</p>
                <p class="text-4xl font-black text-slate-900">Rp {{ number_format($stats['total_bookings'] > 0 ? $stats['total_revenue'] / $stats['total_bookings'] : 0, 0, ',', '.') }}</p>
                <div class="mt-4 flex items-center gap-2 text-[10px] text-slate-500 uppercase font-black tracking-tighter">
                    <span class="px-2 py-0.5 bg-purple-500/10 text-purple-400 rounded-lg border border-purple-500/20">AOV</span>
                    <span>Nilai Per Booking</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Container -->
    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-2xl printable-list">
        <div class="px-6 py-5 border-b border-slate-200 bg-slate-50/20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-blue-500/20 flex items-center justify-center">
                    <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                </div>
                <h2 class="text-sm font-black text-slate-900 uppercase tracking-widest">Detail Transaksi Berhasil</h2>
            </div>
            <span class="px-3 py-1 bg-slate-50 text-slate-600 text-[10px] font-bold rounded-full border border-slate-300">
                {{ $bookings->count() }} RECORDS FOUND
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-slate-500 text-[10px] uppercase tracking-[0.2em] border-b border-slate-200 bg-white/30">
                        <th class="px-6 py-4 font-black">Tanggal</th>
                        <th class="px-6 py-4 font-black">Booking Code</th>
                        <th class="px-6 py-4 font-black">Penumpang</th>
                        <th class="px-6 py-4 font-black">Rute & Jadwal</th>
                        <th class="px-6 py-4 font-black text-right">Total Bayar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($bookings as $booking)
                    <tr class="hover:bg-blue-600/[0.02] transition-colors group">
                        <td class="px-6 py-5 whitespace-nowrap">
                            <p class="text-sm font-bold text-slate-700">{{ $booking->payment->paid_at->format('d M Y') }}</p>
                            <p class="text-[10px] text-slate-600 font-mono">{{ $booking->payment->paid_at->format('H:i:s') }}</p>
                        </td>
                        <td class="px-6 py-5">
                            <span class="font-mono text-xs text-blue-400 bg-blue-500/5 px-2 py-1 rounded border border-blue-500/20 group-hover:bg-blue-500/10 transition-colors">
                                {{ $booking->booking_code }}
                            </span>
                        </td>
                        <td class="px-6 py-5">
                            <p class="text-sm font-bold text-slate-900 leading-tight">{{ $booking->user->name }}</p>
                            <p class="text-[10px] text-slate-500">{{ $booking->user->email }}</p>
                        </td>
                        <td class="px-6 py-5">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-sm font-bold text-slate-700">{{ $booking->schedule->route->origin }}</span>
                                <svg class="w-3 h-3 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                                <span class="text-sm font-bold text-slate-700">{{ $booking->schedule->route->destination }}</span>
                            </div>
                            <p class="text-[10px] uppercase font-black tracking-tighter text-slate-600">
                                {{ $booking->schedule->departure_time->format('d M Y') }} • {{ $booking->total_seats }} Kursi
                            </p>
                        </td>
                        <td class="px-6 py-5 text-right whitespace-nowrap">
                            <p class="text-lg font-black text-slate-900 tracking-tighter">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                            <span class="text-[9px] text-emerald-500 font-bold uppercase tracking-widest">PAID SUCCESS</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-24 text-center">
                            <div class="flex flex-col items-center justify-center opacity-20">
                                <svg class="w-20 h-20 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                <p class="text-xl font-bold uppercase tracking-[0.3em]">No Data Available</p>
                                <p class="text-sm mt-2">Tidak ada transaksi yang berhasil diselesaikan pada periode ini.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if($bookings->count() > 0)
                <tfoot class="bg-blue-600/5">
                    <tr>
                        <td colspan="4" class="px-6 py-6 text-right">
                            <p class="text-xs font-black text-slate-600 uppercase tracking-widest">Grand Total Pendapatan</p>
                        </td>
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
    .no-print, nav, footer {
        display: none !important;
    }
    body {
        background: white !important;
        color: black !important;
        font-size: 12pt;
    }
    .max-w-7xl {
        max-width: 100% !important;
        width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }
    /* Ganti grid stats dengan layout baris sederhana */
    .grid {
        display: block !important;
    }
    .grid > div {
        margin-bottom: 10px;
        border: 1px solid black !important;
        background: transparent !important;
        padding: 10px !important;
    }
    .blur, .shadow-2xl, .shadow-lg, .animate-pulse {
        display: none !important;
    }
    /* Pastikan header cetak jelas */
    h1 {
        color: black !important;
        font-size: 24pt !important;
        margin-bottom: 5px !important;
    }
    .text-slate-600, .text-slate-500, .text-slate-600 {
        color: #333 !important;
    }
    /* Tabel dengan baris dan kolom yang tegas */
    .printable-list {
        border: 2px solid black !important;
        background: white !important;
        border-collapse: collapse !important;
        width: 100% !important;
    }
    table {
        border-collapse: collapse !important;
        width: 100% !important;
    }
    th, td {
        border: 1px solid black !important;
        padding: 8px !important;
        color: black !important;
    }
    thead {
        background-color: #f2f2f2 !important;
    }
    th {
        font-weight: bold !important;
        text-transform: uppercase !important;
    }
    /* Sembunyikan elemen dekoratif */
    .bg-blue-500\/5, .bg-blue-600\/5, .bg-slate-50\/20, .bg-blue-500\/10, .bg-emerald-500\/10, .bg-purple-500\/10 {
        background: transparent !important;
    }
    .text-blue-400, .text-emerald-400, .text-purple-400, .text-white, .text-slate-800, .text-slate-700 {
        color: black !important;
    }
    /* Detail rute agar tetap terbaca */
    .flex.items-center.gap-2.mb-1 {
        display: block !important;
    }
    svg {
        display: none !important;
    }
    tr {
        page-break-inside: avoid;
    }
}
</style>
@endsection
