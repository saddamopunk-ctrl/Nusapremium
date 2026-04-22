<nav class="fixed left-0 top-20 bottom-0 w-72 z-40 bg-white/95 backdrop-blur-3xl border-r border-slate-300/80 flex flex-col shadow-2xl shadow-black/50">
    <div class="p-5 border-b border-slate-200/80">
        <h3 class="text-xs font-black text-slate-700 uppercase tracking-widest">Manajemen Cepat</h3>
        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed font-medium">Navigasi utama untuk memantau sistem admin secara keseluruhan.</p>
    </div>
    
    <div class="px-4 py-5 flex-1 overflow-y-auto custom-scrollbar space-y-2">
        <a href="{{ route('admin.dashboard') }}" class="flex items-start gap-4 p-3 rounded-2xl {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600/20 text-blue-400 border border-blue-500/20 shadow-lg shadow-blue-500/10' : 'hover:bg-slate-50 text-slate-700 hover:text-slate-900' }} transition-all duration-300 w-full group">
            <span class="text-2xl shrink-0">🏠</span>
            <div class="flex-1">
                <p class="font-bold text-sm {{ request()->routeIs('admin.dashboard') ? 'text-blue-400' : 'text-slate-800' }} group-hover:text-blue-400 transition-colors">Dashboard</p>
                <p class="text-[11px] {{ request()->routeIs('admin.dashboard') ? 'text-blue-300/60' : 'text-slate-500' }} mt-0.5 font-medium leading-tight">Beranda utama sistem</p>
            </div>
        </a>

        <div class="py-2 px-3">
            <div class="h-px bg-slate-50/80 w-full"></div>
        </div>

        <a href="{{ route('admin.buses.create') }}" class="flex items-start gap-4 p-3 rounded-2xl hover:bg-slate-50 transition-all duration-300 w-full group text-slate-700 hover:text-blue-400">
            <span class="text-2xl shrink-0">🚌</span>
            <div class="flex-1">
                <p class="font-bold text-sm text-slate-800 group-hover:text-blue-400 transition-colors">Tambah Armada</p>
                <p class="text-[11px] text-slate-500 mt-0.5 font-medium leading-tight group-hover:text-slate-600 transition-colors">Daftarkan bus baru ke sistem</p>
            </div>
        </a>

        <a href="{{ route('admin.bus-arrivals.index') }}" class="flex items-start gap-4 p-3 rounded-2xl hover:bg-slate-50 transition-all duration-300 w-full group text-slate-700 hover:text-indigo-400">
            <span class="text-2xl shrink-0">🏁</span>
            <div class="flex-1">
                <p class="font-bold text-sm text-slate-800 group-hover:text-indigo-400 transition-colors">Kesiapan Armada</p>
                <p class="text-[11px] text-slate-500 mt-0.5 font-medium leading-tight group-hover:text-slate-600 transition-colors">Data armada tiba & status</p>
            </div>
        </a>

        <a href="{{ route('admin.routes.create') }}" class="flex items-start gap-4 p-3 rounded-2xl hover:bg-slate-50 transition-all duration-300 w-full group text-slate-700 hover:text-cyan-400">
            <span class="text-2xl shrink-0">🗺️</span>
            <div class="flex-1">
                <p class="font-bold text-sm text-slate-800 group-hover:text-cyan-400 transition-colors">Buka Rute</p>
                <p class="text-[11px] text-slate-500 mt-0.5 font-medium leading-tight group-hover:text-slate-600 transition-colors">Penjadwalan jalur destinasi rute</p>
            </div>
        </a>

        <a href="{{ route('admin.schedules.create') }}" class="flex items-start gap-4 p-3 rounded-2xl hover:bg-slate-50 transition-all duration-300 w-full group text-slate-700 hover:text-purple-400">
            <span class="text-2xl shrink-0">📅</span>
            <div class="flex-1">
                <p class="font-bold text-sm text-slate-800 group-hover:text-purple-400 transition-colors">Buat Jadwal</p>
                <p class="text-[11px] text-slate-500 mt-0.5 font-medium leading-tight group-hover:text-slate-600 transition-colors">Set jam operasional keberangkatan</p>
            </div>
        </a>

        <a href="{{ route('admin.bookings.index', ['status' => 'awaiting_confirmation']) }}" class="flex items-start gap-4 p-3 rounded-2xl {{ request('status') === 'awaiting_confirmation' ? 'bg-emerald-600/20 text-emerald-400 border border-emerald-500/20 shadow-lg shadow-emerald-500/10' : 'hover:bg-slate-50 text-slate-700 hover:text-emerald-400' }} transition-all duration-300 w-full group border border-transparent">
            <span class="text-2xl shrink-0">🎫</span>
            <div class="flex-1">
                <p class="font-bold text-sm {{ request('status') === 'awaiting_confirmation' ? 'text-emerald-400' : 'text-slate-800' }} group-hover:text-emerald-400 transition-colors">Validasi Tiket</p>
                <p class="text-[11px] {{ request('status') === 'awaiting_confirmation' ? 'text-emerald-300/60' : 'text-slate-500' }} mt-0.5 font-medium leading-tight group-hover:text-slate-600 transition-colors">Verifikasi konfirmasi struk user</p>
            </div>
        </a>

        <a href="{{ route('admin.bookings.index') }}" class="flex items-start gap-4 p-3 rounded-2xl {{ request()->routeIs('admin.bookings.index') && !request('status') ? 'bg-amber-600/20 text-amber-400 border border-amber-500/20 shadow-lg shadow-amber-500/10' : 'hover:bg-slate-50 text-slate-700 hover:text-amber-400' }} transition-all duration-300 w-full group border border-transparent">
            <span class="text-2xl shrink-0">💳</span>
            <div class="flex-1">
                <p class="font-bold text-sm {{ request()->routeIs('admin.bookings.index') && !request('status') ? 'text-amber-400' : 'text-slate-800' }} group-hover:text-amber-400 transition-colors">Semua Transaksi</p>
                <p class="text-[11px] {{ request()->routeIs('admin.bookings.index') && !request('status') ? 'text-amber-300/60' : 'text-slate-500' }} mt-0.5 font-medium leading-tight group-hover:text-slate-600 transition-colors">Riwayat order masuk & kas</p>
            </div>
        </a>

        <a href="{{ route('admin.manual-booking.index') }}" class="flex items-start gap-4 p-3 rounded-2xl {{ request()->routeIs('admin.manual-booking.*') ? 'bg-teal-600/20 text-teal-400 border border-teal-500/20 shadow-lg shadow-teal-500/10' : 'hover:bg-slate-50 text-slate-700 hover:text-teal-400' }} transition-all duration-300 w-full group border border-transparent">
            <span class="text-2xl shrink-0">🧑‍💻</span>
            <div class="flex-1">
                <p class="font-bold text-sm {{ request()->routeIs('admin.manual-booking.*') ? 'text-teal-400' : 'text-slate-800' }} group-hover:text-teal-400 transition-colors">Pesan Manual</p>
                <p class="text-[11px] {{ request()->routeIs('admin.manual-booking.*') ? 'text-teal-300/60' : 'text-slate-500' }} mt-0.5 font-medium leading-tight group-hover:text-slate-600 transition-colors">Transaksi langsung di loket</p>
            </div>
        </a>

        <a href="{{ route('admin.reports.weekly') }}" class="flex items-start gap-4 p-3 rounded-2xl hover:bg-slate-50 transition-all duration-300 w-full group text-slate-700 hover:text-blue-400">
            <span class="text-2xl shrink-0">📊</span>
            <div class="flex-1">
                <p class="font-bold text-sm text-slate-800 group-hover:text-blue-400 transition-colors">Laporan Mingguan</p>
                <p class="text-[11px] text-slate-500 mt-0.5 font-medium leading-tight group-hover:text-slate-600 transition-colors">Pantau analisa arus kas 7 hari</p>
            </div>
        </a>

        <a href="{{ route('admin.feedbacks.index') }}" class="flex items-start gap-4 p-3 rounded-2xl {{ request()->routeIs('admin.feedbacks.*') ? 'bg-rose-600/20 text-rose-400 border border-rose-500/20 shadow-lg shadow-rose-500/10' : 'hover:bg-slate-50 text-slate-700 hover:text-rose-400' }} transition-all duration-300 w-full group border border-transparent">
            <span class="text-2xl shrink-0">💬</span>
            <div class="flex-1">
                <p class="font-bold text-sm {{ request()->routeIs('admin.feedbacks.*') ? 'text-rose-400' : 'text-slate-800' }} group-hover:text-rose-400 transition-colors">Feedback User</p>
                <p class="text-[11px] {{ request()->routeIs('admin.feedbacks.*') ? 'text-rose-300/60' : 'text-slate-500' }} mt-0.5 font-medium leading-tight group-hover:text-slate-600 transition-colors">Cek kotak form kepuasan layanan</p>
            </div>
        </a>

        <a href="{{ route('admin.users.index') }}" class="flex items-start gap-4 p-3 rounded-2xl {{ request()->routeIs('admin.users.*') ? 'bg-blue-600/20 text-blue-400 border border-blue-500/20 shadow-lg shadow-blue-500/10' : 'hover:bg-slate-50 text-slate-700 hover:text-blue-400' }} transition-all duration-300 w-full group border border-transparent">
            <span class="text-2xl shrink-0">👥</span>
            <div class="flex-1">
                <p class="font-bold text-sm {{ request()->routeIs('admin.users.*') ? 'text-blue-400' : 'text-slate-800' }} group-hover:text-blue-400 transition-colors">Data Pengguna</p>
                <p class="text-[11px] {{ request()->routeIs('admin.users.*') ? 'text-blue-300/60' : 'text-slate-500' }} mt-0.5 font-medium leading-tight group-hover:text-slate-600 transition-colors">Pantau & bantu reset password</p>
            </div>
        </a>
    </div>
</nav>

<style>
    /* Styling scrollbar for sidebar */
    .custom-scrollbar::-webkit-scrollbar { width: 5px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(71, 85, 105, 0.4); border-radius: 10px; }
    .custom-scrollbar:hover::-webkit-scrollbar-thumb { background: rgba(71, 85, 105, 0.8); }
</style>


