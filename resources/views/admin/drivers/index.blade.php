@extends('layouts.app')
@section('title', 'Kesiapan Supir (Armada)')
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
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300 tracking-tight">Status Kesiapan Supir</h1>
        </div>

        @if(session('success'))
            <div class="p-4 mb-6 text-sm text-emerald-300 bg-emerald-900/50 rounded-xl max-w-md border border-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white/90 backdrop-blur-xl border border-slate-300/50 rounded-3xl shadow-2xl overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50">
                    <tr class="text-slate-600">
                        <th class="px-5 py-3 font-medium">Nama Supir</th>
                        <th class="px-5 py-3 font-medium">Bus / Armada</th>
                        <th class="px-5 py-3 font-medium">Status</th>
                        <th class="px-5 py-3 font-medium">Lokasi</th>
                        <th class="px-5 py-3 font-medium">Waktu Laporan</th>
                        <th class="px-5 py-3 font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($drivers as $driver)
                        <tr class="hover:bg-slate-50/40 transition-colors">
                            <td class="px-5 py-4 text-slate-900 font-medium">{{ $driver->user->name }}</td>
                            <td class="px-5 py-4 text-slate-700">{{ $driver->bus ? $driver->bus->name : 'Belum Ditugaskan' }}</td>
                            <td class="px-5 py-4">
                                @php
                                    $statusBadge = match($driver->status) {
                                        'siap' => 'bg-emerald-900/50 text-emerald-300',
                                        'menunggu' => 'bg-blue-900/50 text-blue-300',
                                        'berangkat' => 'bg-purple-900/50 text-purple-300',
                                        'kendala' => 'bg-red-900/50 text-red-300',
                                        'istirahat' => 'bg-slate-100 text-slate-700',
                                        default => 'bg-slate-100 text-slate-700',
                                    };
                                @endphp
                                <span class="px-2 py-0.5 text-xs rounded-full uppercase tracking-wide font-medium {{ $statusBadge }}">
                                    {{ ucfirst($driver->status) }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-slate-700">
                                <div>{{ $driver->location ?? '-' }}</div>
                                @if($driver->latitude && $driver->longitude)
                                    <a href="https://maps.google.com/?q={{ $driver->latitude }},{{ $driver->longitude }}" target="_blank" class="text-xs text-blue-400 hover:text-blue-300 inline-flex items-center gap-1 mt-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                        Buka Peta
                                    </a>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-slate-600 text-sm">
                                {{ $driver->last_reported_at ? \Carbon\Carbon::parse($driver->last_reported_at)->diffForHumans() : '-' }}
                            </td>
                            <td class="px-5 py-4">
                                <a href="{{ route('admin.drivers.show', $driver->id) }}" class="text-blue-400 hover:text-blue-300 text-xs shadow-sm bg-slate-50 rounded px-2 py-1">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">Belum ada data supir.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="p-4">{{ $drivers->links() }}</div>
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
