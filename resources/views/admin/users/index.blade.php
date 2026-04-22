@extends('layouts.app')
@section('title', 'Daftar Pengguna Terdaftar')
@section('content')
<div class="max-w-7xl mx-auto px-4 py-10 pt-32">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-10">
        <div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tighter">Manajemen <span class="text-blue-500">Pengguna</span></h1>
            <p class="text-slate-500 text-sm mt-1 font-medium tracking-wide">Pantau dan bantu pengguna yang terdaftar di sistem.</p>
        </div>
        
        <form action="{{ route('admin.users.index') }}" method="GET" class="w-full md:w-96 relative group">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari Nama, No. HP, atau Email..."
                   class="w-full bg-white border border-slate-200 text-slate-900 rounded-2xl px-5 py-3.5 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all placeholder:text-slate-600 shadow-xl">
            <button type="submit" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-500 group-focus-within:text-blue-500 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </button>
        </form>
    </div>

    {{-- Users Table --}}
    <div class="bg-white backdrop-blur-3xl border border-slate-900/10 rounded-[2.5rem] shadow-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-white/5 bg-white/50">
                        <th class="px-8 py-5 text-[10px] font-black text-slate-500 uppercase tracking-widest">Avatar & Nama</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-500 uppercase tracking-widest">Kontak & WhatsApp</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-500 uppercase tracking-widest text-center">Status</th>
                        <th class="px-8 py-5 text-[10px] font-black text-slate-500 uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($users as $user)
                        <tr class="hover:bg-white/[0.02] transition-colors group">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 rounded-2xl bg-slate-50 border border-white/5 flex items-center justify-center text-xl overflow-hidden shadow-inner shrink-0 group-hover:scale-110 transition-transform">
                                        @if($user->avatar)
                                            <img src="{{ asset('storage/' . $user->avatar) }}" class="w-full h-full object-cover">
                                        @else
                                            <span class="font-bold text-blue-500">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="text-sm font-black text-slate-900 tracking-tight leading-none mb-1 group-hover:text-blue-400 transition-colors">{{ $user->name }}</p>
                                        <p class="text-[10px] font-black text-slate-600 uppercase tracking-widest">Joined: {{ $user->created_at->translatedFormat('d M Y') }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex flex-col gap-1.5">
                                    <div class="flex items-center gap-2">
                                        <span class="text-blue-500">📧</span>
                                        <span class="text-xs text-slate-700 font-medium">{{ $user->email }}</span>
                                    </div>
                                    @if($user->phone || $user->whatsapp)
                                        <div class="flex items-center gap-2">
                                            <span class="text-emerald-500 text-lg">📱</span>
                                            <span class="text-xs text-slate-700 font-bold tabular-nums">{{ $user->whatsapp ?? $user->phone }}</span>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-8 py-6 text-center">
                                <span class="px-3 py-1 bg-blue-500/10 text-blue-400 text-[10px] font-black uppercase tracking-widest border border-blue-500/20 rounded-lg">
                                    Regular User
                                </span>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="flex items-center justify-end gap-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('admin.users.show', $user) }}"
                                       class="p-2.5 bg-slate-50 hover:bg-blue-600 text-slate-600 hover:text-white rounded-xl transition-all shadow-xl"
                                       title="Lihat Detail Profil">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2.5 bg-slate-50 hover:bg-red-600 text-slate-600 hover:text-white rounded-xl transition-all shadow-xl" title="Hapus User">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-8 py-20 text-center">
                                <div class="w-20 h-20 bg-white rounded-3xl mx-auto flex items-center justify-center text-4xl mb-4 border border-slate-200">🔍</div>
                                <h3 class="text-slate-900 font-bold text-lg mb-1">User Tidak Ditemukan</h3>
                                <p class="text-slate-500 text-sm">Coba kata kunci pencarian lain.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="px-8 py-6 bg-white/30 border-t border-white/5 shadow-inner">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
