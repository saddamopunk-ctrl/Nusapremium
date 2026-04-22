@extends('layouts.app')
@section('title', 'Kelola Armada Bus')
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
        <h1 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300 tracking-tight">Armada Bus</h1>
        <a href="{{ route('admin.buses.create') }}"
           class="px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-slate-900 font-bold rounded-xl shadow-[0_0_20px_rgba(79,70,229,0.3)] hover:shadow-[0_0_25px_rgba(79,70,229,0.5)] text-sm transition-all">
            + Tambah Bus
        </a>
    </div>

    <div class="bg-white/90 backdrop-blur-xl border border-slate-300/50 rounded-3xl shadow-2xl overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50">
                <tr class="text-left text-slate-600">
                    <th class="px-5 py-3 font-medium">Foto</th>
                    <th class="px-5 py-3 font-medium">Nama Bus</th>
                    <th class="px-5 py-3 font-medium">Plat</th>
                    <th class="px-5 py-3 font-medium">Tipe</th>
                    <th class="px-5 py-3 font-medium">Kursi</th>
                    <th class="px-5 py-3 font-medium">Status</th>
                    <th class="px-5 py-3 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                @forelse($buses as $bus)
                    <tr class="hover:bg-slate-50/40 transition-colors">
                        <td class="px-5 py-4">
                            @if($bus->image)
                                <img src="{{ Storage::url($bus->image) }}" alt="{{ $bus->name }}" class="w-16 h-10 object-cover rounded-md border border-slate-300">
                            @else
                                <div class="w-16 h-10 bg-slate-50 flex items-center justify-center rounded-md border border-slate-300 text-xs text-slate-500">
                                    🚌 No Img
                                </div>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-slate-900 font-medium">{{ $bus->name }}</td>
                        <td class="px-5 py-4 text-slate-700 font-mono">{{ $bus->plate_number }}</td>
                        <td class="px-5 py-4">
                            <span class="px-2 py-0.5 text-xs rounded-full
                                {{ $bus->type === 'sleeper' ? 'bg-purple-900/50 text-purple-300' :
                                   ($bus->type === 'executive' ? 'bg-blue-900/50 text-blue-300' : 'bg-slate-100 text-slate-700') }}">
                                {{ ucfirst($bus->type) }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-slate-700">{{ $bus->total_seats }} ({{ $bus->seats_count }} kursi)</td>
                        <td class="px-5 py-4">
                            <span class="px-2 py-0.5 text-xs rounded-full {{ $bus->is_active ? 'bg-emerald-900/50 text-emerald-300' : 'bg-slate-100 text-slate-500' }}">
                                {{ $bus->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex gap-2">
                                <a href="{{ route('admin.buses.edit', $bus) }}" class="text-blue-400 hover:text-blue-300 text-xs">Edit</a>
                                <form method="POST" action="{{ route('admin.buses.destroy', $bus) }}"
                                      onsubmit="return confirm('Hapus bus ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300 text-xs">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-10 text-center text-slate-500">Belum ada data bus.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $buses->links() }}</div>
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
</style>
@endsection
