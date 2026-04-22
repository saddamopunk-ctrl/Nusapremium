@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="relative min-h-[85vh] overflow-hidden">
    {{-- Decorative Background Blobs --}}
    <div class="absolute inset-0 z-0 pointer-events-none">
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-blue-900/20 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob"></div>
        <div class="absolute top-40 -left-20 w-72 h-72 bg-purple-900/20 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-2000"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 pt-32 pb-12 md:pt-36 md:pb-16">
        {{-- Header Section --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-10 gap-4">
            <div>
                <div class="flex items-center gap-4 mb-2">
                    <h1 class="text-3xl md:text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300 tracking-tight">
                        Dashboard System
                    </h1>
                    <a href="{{ route('home') }}" class="px-4 py-1.5 bg-slate-50/80 hover:bg-slate-100 text-slate-700 hover:text-slate-900 rounded-full text-xs font-bold border border-slate-300 transition-all flex items-center gap-2 group shadow-lg">
                        <svg class="w-3.5 h-3.5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        Lihat Website
                    </a>
                </div>
                <p class="text-slate-600 text-sm md:text-base">Monitor dan kelola seluruh armada, rute, dan transaksi masuk hari ini.</p>
            </div>
            <div class="text-left sm:text-right bg-white/80 backdrop-blur-md border border-slate-300/50 rounded-xl px-4 py-2 w-fit">
                <p class="text-xs text-slate-600 uppercase tracking-wide font-semibold mb-1">Status Server</p>
                <div class="flex items-center gap-2">
                    <span class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                    </span>
                    <span class="text-sm font-semibold text-emerald-400">Online & Secure</span>
                </div>
            </div>
        </div>

        {{-- Top Sidebar / Quick Info Banner --}}
        <div class="w-full mb-8 mt-2">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Quick Stats Banner --}}
                <div class="md:col-span-2 bg-gradient-to-r from-blue-900/60 via-indigo-900/60 to-purple-900/60 backdrop-blur-xl border border-indigo-500/30 rounded-3xl p-6 md:p-8 flex flex-col md:flex-row items-center justify-between shadow-2xl relative overflow-hidden group">
                    <div class="absolute inset-0 bg-white/5 opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                    <div class="relative z-10 flex items-center gap-5">
                        <div class="w-16 h-16 rounded-2xl bg-white/10 flex items-center justify-center text-3xl shadow-inner border border-slate-900/10 backdrop-blur-sm group-hover:scale-110 group-hover:rotate-3 transition-transform duration-500">
                            🚀
                        </div>
                        <div>
                            <h2 class="text-2xl font-extrabold text-slate-100 tracking-tight">Performa Sistem Optimal</h2>
                            <p class="text-sm text-indigo-100 mt-1 font-medium">Layanan pemesanan berjalan stabil. Pantau arus transaksi masuk secara realtime.</p>
                        </div>
                    </div>
                </div>

                {{-- Occupancy Card --}}
                <div class="bg-white/10 backdrop-blur-xl border border-slate-300/20 rounded-3xl p-6 shadow-xl relative overflow-hidden group">
                    <div class="relative z-10">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] mb-2">Okupansi Armada (7 Hari)</p>
                        <div class="flex items-end gap-3 mb-3">
                            <span class="text-4xl font-black text-blue-400">{{ $occupancyRate }}%</span>
                            <span class="text-xs text-slate-500 mb-1.5 font-bold tracking-tight">Capacity Fill</span>
                        </div>
                        <div class="w-full h-2 bg-slate-800 rounded-full overflow-hidden border border-slate-700">
                            <div class="h-full bg-gradient-to-r from-blue-600 to-cyan-400 rounded-full transition-all duration-1000" style="width: {{ $occupancyRate }}%"></div>
                        </div>
                    </div>
                    <div class="absolute -right-4 -bottom-4 opacity-5 group-hover:scale-110 transition-transform duration-700">
                        <svg class="w-24 h-24 text-blue-400" fill="currentColor" viewBox="0 0 24 24"><path d="M16 6l2.29 2.29-4.88 4.88-4-4L2 16.59 3.41 18l6-6 4 4 6.3-6.29L22 12V6z"/></svg>
                    </div>
                </div>
            </div>
        </div>

        {{-- Layout Wrap: Kiri (Main) & Kanan (Sidebar) --}}
        <div class="flex flex-col xl:flex-row gap-6 md:gap-8">
            {{-- Main Content Kolom Kiri --}}
            <div class="flex-1 w-full space-y-12 overflow-hidden">
                
                {{-- Stats Cards --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 xl:grid-cols-4 gap-4 md:gap-6">
            {{-- Card 1: Armada --}}
            <a href="{{ route('admin.buses.index') }}" class="block relative group bg-white/90 backdrop-blur-xl border border-slate-300/50 hover:border-blue-500/50 rounded-3xl p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl hover:shadow-blue-900/20 overflow-hidden cursor-pointer">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="relative z-10 flex flex-col h-full justify-between gap-4">
                    <div class="flex items-start justify-between">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-900/50 to-slate-800 border border-blue-800/50 flex items-center justify-center text-3xl shadow-inner group-hover:scale-110 group-hover:-rotate-3 transition-transform duration-300">🚌</div>
                        <span class="text-blue-400 bg-blue-900/30 border border-blue-800/50 px-2.5 py-1 rounded-lg text-xs font-semibold">+Aktif</span>
                    </div>
                    <div>
                        <p class="text-4xl font-extrabold text-slate-900 mb-1 group-hover:text-blue-400 transition-colors">{{ \App\Models\Bus::count() }}</p>
                        <p class="text-sm font-medium text-slate-600 uppercase tracking-widest">Total Armada</p>
                    </div>
                </div>
            </a>

            {{-- Card 2: Rute --}}
            <a href="{{ route('admin.routes.index') }}" class="block relative group bg-white/90 backdrop-blur-xl border border-slate-300/50 hover:border-cyan-500/50 rounded-3xl p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl hover:shadow-cyan-900/20 overflow-hidden cursor-pointer">
                <div class="absolute inset-0 bg-gradient-to-br from-cyan-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="relative z-10 flex flex-col h-full justify-between gap-4">
                    <div class="flex items-start justify-between">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-cyan-900/50 to-slate-800 border border-cyan-800/50 flex items-center justify-center text-3xl shadow-inner group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">🗺️</div>
                        <span class="text-cyan-400 bg-cyan-900/30 border border-cyan-800/50 px-2.5 py-1 rounded-lg text-xs font-semibold">+Rute</span>
                    </div>
                    <div>
                        <p class="text-4xl font-extrabold text-slate-900 mb-1 group-hover:text-cyan-400 transition-colors">{{ \App\Models\Route::count() }}</p>
                        <p class="text-sm font-medium text-slate-600 uppercase tracking-widest">Jalur Tersedia</p>
                    </div>
                </div>
            </a>

            {{-- Card 3: Jadwal --}}
            <a href="{{ route('admin.schedules.index') }}" class="block relative group bg-white/90 backdrop-blur-xl border border-slate-300/50 hover:border-purple-500/50 rounded-3xl p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl hover:shadow-purple-900/20 overflow-hidden cursor-pointer">
                <div class="absolute inset-0 bg-gradient-to-br from-purple-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="relative z-10 flex flex-col h-full justify-between gap-4">
                    <div class="flex items-start justify-between">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-purple-900/50 to-slate-800 border border-purple-800/50 flex items-center justify-center text-3xl shadow-inner group-hover:scale-110 group-hover:-rotate-3 transition-transform duration-300">📅</div>
                        <span class="text-purple-400 bg-purple-900/30 border border-purple-800/50 px-2.5 py-1 rounded-lg text-xs font-semibold">+On Time</span>
                    </div>
                    <div>
                        <p class="text-4xl font-extrabold text-slate-900 mb-1 group-hover:text-purple-400 transition-colors">{{ \App\Models\Schedule::where('status','scheduled')->count() }}</p>
                        <p class="text-sm font-medium text-slate-600 uppercase tracking-widest">Jadwal Menunggu</p>
                    </div>
                </div>
            </a>

            {{-- Card 4: Transaksi --}}
            <a href="{{ route('admin.bookings.index') }}" class="block relative group bg-white/90 backdrop-blur-xl border border-slate-300/50 hover:border-emerald-500/50 rounded-3xl p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl hover:shadow-emerald-900/20 overflow-hidden cursor-pointer">
                <div class="absolute inset-0 bg-gradient-to-br from-emerald-900/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="relative z-10 flex flex-col h-full justify-between gap-4">
                    <div class="flex items-start justify-between">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-900/50 to-slate-800 border border-emerald-800/50 flex items-center justify-center text-3xl shadow-inner group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">🎫</div>
                        <span class="text-emerald-400 bg-emerald-900/30 border border-emerald-800/50 px-2.5 py-1 rounded-lg text-xs font-semibold">Hari Ini</span>
                    </div>
                    <div>
                        <p class="text-4xl font-extrabold text-slate-900 mb-1 group-hover:text-emerald-400 transition-colors">{{ \App\Models\Booking::whereDate('created_at', today())->count() }}</p>
                        <p class="text-sm font-medium text-slate-600 uppercase tracking-widest">Tiket Terpesan</p>
                    </div>
                </div>
            </a>
        </div>

        {{-- Analytics Charts Section --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 my-10">
            {{-- Revenue Chart --}}
            <div class="bg-white/90 backdrop-blur-xl border border-slate-300/50 rounded-[2.5rem] p-8 shadow-2xl relative overflow-hidden group">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-xl font-black text-slate-900 tracking-tight">Tren Pendapatan</h3>
                        <p class="text-xs text-slate-500 font-bold uppercase tracking-widest mt-1">Siklus 30 Hari Terakhir</p>
                    </div>
                    <div class="px-4 py-2 bg-emerald-500/10 border border-emerald-500/20 rounded-xl">
                        <span class="text-emerald-400 font-black text-lg">Rp {{ number_format($revenueData['total'] ?? 0, 0, ',', '.') }}</span>
                    </div>
                </div>
                <div class="h-[300px] w-full relative">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

            {{-- Booking Distribution Doughnut --}}
            <div class="bg-white/90 backdrop-blur-xl border border-slate-300/50 rounded-[2.5rem] p-8 shadow-2xl relative overflow-hidden group">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-xl font-black text-slate-900 tracking-tight">Status Pemesanan</h3>
                        <p class="text-xs text-slate-500 font-bold uppercase tracking-widest mt-1">Distribusi Seluruh Waktu</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-blue-900/40 border border-blue-800/30 flex items-center justify-center text-xl">📊</div>
                </div>
                <div class="h-[300px] w-full relative flex items-center justify-center">
                    <canvas id="bookingStatusChart"></canvas>
                </div>
            </div>

            {{-- Popular Routes Bar Chart --}}
            <div class="lg:col-span-2 bg-white/90 backdrop-blur-xl border border-slate-300/50 rounded-[2.5rem] p-8 shadow-2xl relative overflow-hidden group">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-xl font-black text-slate-900 tracking-tight">Rute Terpopuler</h3>
                        <p class="text-xs text-slate-500 font-bold uppercase tracking-widest mt-1">Berdasarkan Tiket Terkonfirmasi</p>
                    </div>
                    <span class="px-4 py-1.5 bg-blue-500/10 border border-blue-500/20 rounded-full text-blue-400 text-[10px] font-black uppercase tracking-widest">TOP 5 ROUTES</span>
                </div>
                <div class="h-[350px] w-full relative">
                    <canvas id="routeChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Quick Action Section --}}
        <div>
            <div class="flex items-center gap-3 mb-6">
                <div class="w-8 h-8 rounded-lg bg-blue-900/50 border border-blue-800/50 text-blue-400 flex items-center justify-center shadow-inner">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <h2 class="text-xl font-bold text-slate-900 tracking-tight">Manajemen Cepat</h2>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 xl:grid-cols-3 gap-4 md:gap-5">
                {{-- Toggle Otomatisasi --}}
                <div class="group relative bg-white border border-slate-300/50 rounded-2xl overflow-hidden transition-all duration-300">
                    <div class="p-5 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-indigo-900/30 border border-indigo-500/30 flex items-center justify-center text-xl shadow-inner">🤖</div>
                            <div>
                                <p class="font-bold text-slate-800">Generate Otomatis</p>
                                <p class="text-[10px] font-medium {{ $quotaMet ? 'text-amber-400' : 'text-slate-500' }} mt-0.5 uppercase tracking-wider">
                                    {{ $currentCount }}/3 Rute Terbuat untuk Besok
                                </p>
                            </div>
                        </div>
                        <label class="relative inline-flex items-center {{ $quotaMet ? 'cursor-not-allowed opacity-50' : 'cursor-pointer' }} group scale-110">
                            <input type="checkbox" id="autoGenerateToggle" class="sr-only peer" {{ $autoGenerate ? 'checked' : '' }} {{ $quotaMet ? 'disabled' : '' }}>
                            <div id="toggleBg" class="w-14 h-7 rounded-full peer-focus:outline-none peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all shadow-inner relative transition-all duration-300"
                                style="background-color: {{ $autoGenerate ? '#2563eb' : '#dc2626' }}; {{ $quotaMet ? 'filter: grayscale(0.5);' : '' }}">
                                <span class="absolute left-2.5 top-[7px] text-[8px] font-black text-slate-900 peer-checked:opacity-0 transition-opacity uppercase pointer-events-none">OFF</span>
                                <span class="absolute right-2.5 top-[7px] text-[8px] font-black text-slate-900 opacity-0 peer-checked:opacity-100 transition-opacity uppercase pointer-events-none">ON</span>
                            </div>
                        </label>
                    </div>
                    <div id="toggleStatusLabel" class="px-5 pb-1 text-[10px] font-bold uppercase tracking-widest transition-colors flex justify-between items-center"
                         style="color: {{ $autoGenerate ? '#60a5fa' : '#f87171' }};">
                        <span>{{ $autoGenerate ? '● System Active' : '○ System Standby' }}</span>
                        @if($quotaMet)
                            <span class="text-[9px] text-amber-500 italic">Reset Otomatis Besok</span>
                        @endif
                    </div>

                    {{-- Dynamic Price Setting --}}
                    <div class="px-5 pb-4 mt-1 border-t border-slate-200/50 pt-3">
                        <label class="block text-[9px] font-bold text-slate-500 uppercase tracking-tighter mb-1.5">Harga Dasar (Per 250 KM)</label>
                        <div class="relative group">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-600 text-xs transition-colors group-focus-within:text-blue-400">Rp</span>
                            <input type="number" id="basePriceInput" value="{{ $pricePer250km }}" step="5000" min="1000"
                                   class="w-full bg-white/50 border border-slate-200 text-slate-900 rounded-lg pl-9 pr-3 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-blue-500/50 focus:border-blue-500/50 transition-all font-mono"
                                   placeholder="150000">
                        </div>
                        <p class="text-[8px] text-slate-600 mt-1.5 leading-tight italic">
                            *Setiap perubahan akan mempengaruhi perhitungan harga rute baru & otomatis.
                        </p>
                    </div>
                </div>


            </div>
        </div>
            </div> {{-- End Main Content Kolom Kiri --}}

            {{-- Right Sidebar --}}
            <div class="w-full xl:w-96 shrink-0 space-y-6">
                {{-- Widget Profil & Waktu --}}
                <div class="bg-white/90 backdrop-blur-xl border border-slate-300/50 rounded-3xl p-6 relative overflow-hidden group hover:border-blue-500/50 transition-colors shadow-2xl">
                    <div class="absolute top-0 right-0 p-4 opacity-5 group-hover:opacity-20 transition-opacity">
                        <svg class="w-32 h-32 text-slate-900" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                    </div>
                    <div class="relative z-10 flex items-center gap-4 mb-4 border-b border-slate-200/80 pb-5">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center text-slate-900 font-extrabold text-2xl shadow-[0_4px_15px_rgba(59,130,246,0.3)] ring-4 ring-slate-900/50 group-hover:scale-105 transition-transform duration-300">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-bold text-slate-900 text-lg leading-tight drop-shadow-md">{{ auth()->user()->name ?? 'Administrator' }}</p>
                            <span class="inline-block px-2.5 py-1 mt-1.5 bg-blue-500/20 border border-blue-500/30 text-blue-400 text-[10px] font-bold uppercase tracking-widest rounded-md">Admin Server</span>
                        </div>
                    </div>
                    <div class="relative z-10 text-sm space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 font-medium">Status Koneksi:</span>
                            <span class="flex items-center gap-1.5 text-[10px] font-bold text-emerald-400 uppercase tracking-wider bg-emerald-500/10 px-2.5 py-1 rounded-md border border-emerald-500/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Online
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 font-medium">Tanggal Login:</span>
                            <span class="font-bold text-slate-800">{{ now()->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-600 font-medium">Waktu Server:</span>
                            <span class="font-bold text-slate-800">{{ now()->format('H:i') }} WIB</span>
                        </div>
                    </div>
                </div>

                {{-- Widget Status Supir Armada --}}
                @php
                    $adminWorkload = \App\Models\AdminWorkload::where('admin_id', auth()->id())->first();
                    $pendingDriverNotifs = $adminWorkload ? $adminWorkload->pending_notifications : 0;
                @endphp
                <div class="bg-white/90 backdrop-blur-xl border border-slate-300/50 rounded-3xl p-6 relative overflow-hidden group hover:border-amber-500/50 transition-colors shadow-2xl">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-bold text-slate-900 flex items-center gap-2">
                            <span class="text-xl">🚌</span> Armada & Supir
                        </h3>
                        @if($pendingDriverNotifs > 0)
                            <span class="flex h-5 w-5 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold text-white shadow-lg animate-bounce">
                                {{ $pendingDriverNotifs > 99 ? '99+' : $pendingDriverNotifs }}
                            </span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-600 mb-4">Pembaruan laporan kesiapan dari supir di lapangan.</p>
                    <a href="{{ route('admin.drivers.index') }}" class="block w-full py-2.5 text-center text-xs font-bold uppercase tracking-wider rounded-xl transition-all duration-300 shadow-md {{ $pendingDriverNotifs > 0 ? 'bg-amber-500 text-white hover:bg-amber-600 shadow-amber-500/30' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 hover:text-slate-900 border border-slate-300' }}">
                        {{ $pendingDriverNotifs > 0 ? 'Cek Laporan Baru' : 'Kelola Armada' }}
                    </a>
                </div>

                {{-- Widget Log Aktivitas --}}
                <div class="bg-white/90 backdrop-blur-xl border border-slate-300/50 hover:border-indigo-500/40 rounded-3xl p-6 transition-all duration-300 shadow-2xl">
                    <div class="flex items-center justify-between mb-5 border-b border-slate-200/80 pb-4">
                        <h3 class="font-bold text-slate-900 flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-indigo-500 animate-pulse shadow-[0_0_8px_rgba(99,102,241,0.8)]"></span>
                            Aktivitas Terbaru
                        </h3>
                    </div>
                    
                    <div class="space-y-4">
                        <a href="{{ route('admin.bookings.index') }}" class="group/item flex gap-3 p-2 -mx-2 rounded-xl hover:bg-slate-50/50 transition-colors cursor-pointer">
                            <div class="w-10 h-10 rounded-xl bg-emerald-900/40 border border-emerald-800/30 flex items-center justify-center text-emerald-400 shrink-0 text-base shadow-inner group-hover/item:scale-110 transition-transform duration-300">🎫</div>
                            <div>
                                <p class="text-sm font-semibold text-slate-800 group-hover/item:text-emerald-400 transition-colors">Pesanan Tiket Masuk</p>
                                <p class="text-xs text-slate-600 mt-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    2 menit yang lalu
                                </p>
                            </div>
                        </a>
                        
                        <a href="{{ route('admin.buses.index') }}" class="group/item flex gap-3 p-2 -mx-2 rounded-xl hover:bg-slate-50/50 transition-colors cursor-pointer">
                            <div class="w-10 h-10 rounded-xl bg-blue-900/40 border border-blue-800/30 flex items-center justify-center text-blue-400 shrink-0 text-base shadow-inner group-hover/item:scale-110 transition-transform duration-300">🚌</div>
                            <div>
                                <p class="text-sm font-semibold text-slate-800 group-hover/item:text-blue-400 transition-colors">Sistem Armada Diupdate</p>
                                <p class="text-xs text-slate-600 mt-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    1 jam yang lalu
                                </p>
                            </div>
                        </a>
                        
                        <a href="{{ route('admin.routes.index') }}" class="group/item flex gap-3 p-2 -mx-2 rounded-xl hover:bg-slate-50/50 transition-colors cursor-pointer">
                            <div class="w-10 h-10 rounded-xl bg-purple-900/40 border border-purple-800/30 flex items-center justify-center text-purple-400 shrink-0 text-base shadow-inner group-hover/item:scale-110 transition-transform duration-300">🗺️</div>
                            <div>
                                <p class="text-sm font-semibold text-slate-800 group-hover/item:text-purple-400 transition-colors">Sinkronisasi Rute</p>
                                <p class="text-xs text-slate-600 mt-1 flex items-center gap-1">
                                    <svg class="w-3 h-3 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    3 jam yang lalu
                                </p>
                            </div>
                        </a>
                    </div>
                    
                    <a href="{{ route('admin.bookings.index') }}" class="block w-full text-center mt-6 py-2.5 text-[11px] font-bold text-blue-400 uppercase tracking-widest bg-blue-900/20 hover:bg-blue-600 hover:text-white border border-blue-900/40 hover:border-transparent rounded-xl transition-all duration-300 active:scale-95 shadow-lg shadow-transparent hover:shadow-blue-600/30">
                        Lihat Semua Log
                    </a>
                </div>
                
            </div> {{-- End Right Sidebar --}}

        </div> {{-- End Layout Wrapper --}}
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Shared chart configurations
    const chartFont = {
        family: "'Plus Jakarta Sans', 'Inter', sans-serif",
        weight: '600'
    };

    // 1. Revenue Chart (Line Glow)
    const revCtx = document.getElementById('revenueChart').getContext('2d');
    const revenueGradient = revCtx.createLinearGradient(0, 0, 0, 400);
    revenueGradient.addColorStop(0, 'rgba(59, 130, 246, 0.4)');
    revenueGradient.addColorStop(1, 'rgba(59, 130, 246, 0)');

    new Chart(revCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($revenueData['labels']) !!},
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: {!! json_encode($revenueData['data']) !!},
                borderColor: '#3b82f6',
                borderWidth: 4,
                fill: true,
                backgroundColor: revenueGradient,
                tension: 0.4,
                pointBackgroundColor: '#3b82f6',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(15, 23, 42, 0.9)',
                    titleFont: chartFont,
                    bodyFont: chartFont,
                    padding: 12,
                    cornerRadius: 12,
                    displayColors: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(15, 23, 42, 0.05)', drawBorder: false },
                    ticks: {
                        font: { size: 10, weight: '600' },
                        callback: value => 'Rp ' + value.toLocaleString()
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 10, weight: '600' } }
                }
            }
        }
    });

    // 2. Booking Status Chart (Doughnut)
    const statusCtx = document.getElementById('bookingStatusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($bookingStats['labels']) !!},
            datasets: [{
                data: {!! json_encode($bookingStats['data']) !!},
                backgroundColor: [
                    '#10b981', // Confirmed
                    '#f59e0b', // Pending
                    '#3b82f6', // Awaiting
                    '#f87171', // Rejected
                    '#64748b'  // Cancelled
                ],
                borderWidth: 0,
                hoverOffset: 20
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '75%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true,
                        font: { size: 11, weight: '600' }
                    }
                }
            }
        }
    });

    // 3. Popular Routes Chart (Bar)
    const routeCtx = document.getElementById('routeChart').getContext('2d');
    const routeGradient = routeCtx.createLinearGradient(0, 0, 400, 0);
    routeGradient.addColorStop(0, '#3b82f6');
    routeGradient.addColorStop(1, '#06b6d4');

    new Chart(routeCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($popularRoutes->pluck('label')) !!},
            datasets: [{
                label: 'Total Tiket',
                data: {!! json_encode($popularRoutes->pluck('value')) !!},
                backgroundColor: routeGradient,
                borderRadius: 12,
                barThickness: 45
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    grid: { color: 'rgba(15, 23, 42, 0.05)' },
                    ticks: { font: { weight: '600' } }
                },
                y: {
                    grid: { display: false },
                    ticks: { font: { weight: '700' } }
                }
            }
        }
    });
});

document.getElementById('autoGenerateToggle').addEventListener('change', function() {
    const isChecked = this.checked;
    const label = document.getElementById('toggleStatusLabel');
    const bg = document.getElementById('toggleBg');
    
    // Feedback visual sementara
    label.textContent = 'Updating...';
    label.style.color = '#818cf8'; // indigo-400

    fetch("{{ route('admin.toggle-auto-schedule') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ status: isChecked })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (isChecked) {
                label.textContent = '● System Active';
                label.style.color = '#60a5fa'; // blue-400
                bg.style.backgroundColor = '#2563eb'; // blue-600
                
                // Jika diaktifkan dan kuota penuh (berdasarkan pesan sukses)
                if (data.message.includes('Jadwal baru')) {
                    // Update tampilan ke status penuh
                    setTimeout(() => {
                        this.disabled = true;
                        this.parentElement.classList.add('opacity-50', 'cursor-not-allowed');
                        this.parentElement.classList.remove('cursor-pointer');
                        bg.style.filter = 'grayscale(0.5)';
                        
                        // Update label kuota di atas (manual update)
                        const quotaText = document.querySelector('p.text-amber-400') || document.querySelector('p.text-slate-500');
                        if (quotaText) {
                            quotaText.textContent = '3/3 Rute Terbuat untuk Besok';
                            quotaText.className = 'text-[10px] font-medium text-amber-400 mt-0.5 uppercase tracking-wider';
                        }
                    }, 1000);
                }
            } else {
                label.textContent = '○ System Standby';
                label.style.color = '#f87171'; // red-400
                bg.style.backgroundColor = '#dc2626'; // red-600
            }
            
            // Tampilkan notifikasi sistem yang elegan
            showToast(data.message, isChecked ? 'success' : 'info');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        label.textContent = 'Error updating status';
        label.classList.add('text-red-500');
        showToast('Gagal memperbarui status otomatisasi.', 'error');
    });
});

function showToast(message, type) {
    const toast = document.createElement('div');
    toast.className = `fixed bottom-10 right-10 z-[100] px-6 py-4 rounded-2xl border backdrop-blur-xl shadow-2xl transition-all duration-500 translate-y-20 opacity-0 flex items-center gap-3`;
    
    if (type === 'success') {
        toast.classList.add('bg-emerald-900/80', 'border-emerald-500/50', 'text-emerald-100');
        toast.innerHTML = '<span>✅</span>';
    } else if (type === 'error') {
        toast.classList.add('bg-red-900/80', 'border-red-500/50', 'text-red-100');
        toast.innerHTML = '<span>❌</span>';
    } else {
        toast.classList.add('bg-white', 'border-slate-300/50', 'text-slate-100');
        toast.innerHTML = '<span>ℹ️</span>';
    }
    
    const textNode = document.createElement('span');
    textNode.className = 'font-bold text-sm';
    textNode.textContent = message;
    toast.appendChild(textNode);
    
    document.body.appendChild(toast);
    
    // Animate In
    setTimeout(() => {
        toast.classList.remove('translate-y-20', 'opacity-0');
    }, 100);
    
    // Smooth Out
    setTimeout(() => {
        toast.classList.add('translate-y-[-20px]', 'opacity-0');
        setTimeout(() => toast.remove(), 500);
    }, 4000);
}

// 2. Handle Price Setting Update
const priceInput = document.getElementById('basePriceInput');
if (priceInput) {
    priceInput.addEventListener('change', function() {
        const newValue = this.value;
        const saveUrl = '{{ route("admin.update-price-setting") }}';

        // Brief loading feedback on the input parent
        this.style.opacity = '0.5';

        fetch(saveUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ price_per_250km: newValue })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showToast(data.message, 'success');
            } else {
                showToast('Gagal menyimpan harga.', 'error');
            }
        })
        .catch(err => {
            console.error(err);
            showToast('Terjadi kesalahan koneksi.', 'error');
        })
        .finally(() => {
            this.style.opacity = '1';
        });
    });
}
</script>
@endpush

@push('scripts')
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
@endpush
