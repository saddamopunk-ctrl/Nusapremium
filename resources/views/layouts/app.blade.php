<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="@yield('meta_description', 'Sistem pemesanan tiket bus online terpercaya. Pesan tiket bus dengan mudah dan aman.')">
    <title>@yield('title', 'Bus Ticket') — Bus Ticket</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="h-full bg-slate-50 text-slate-900 font-sans antialiased relative {{ auth()->check() && auth()->user()->isAdmin() ? 'sidebar-padding' : '' }}">

    {{-- ─── Navbar ─────────────────────────────────────────────────── --}}
    @php
        $isHome = request()->routeIs('home');
        $navClass = $isHome ? 'navbar-transparent text-slate-900' : 'bg-white border-b border-slate-200 text-slate-900';
    @endphp
    <nav id="main-nav" class="{{ $navClass }} fixed w-full z-50 transition-all duration-500 ease-in-out">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex-shrink-0 flex items-center gap-3 cursor-pointer group py-2">
                    <img src="{{ asset('logo_busticket_nusa.png') }}" alt="TicketBus Nusa" class="h-12 w-auto md:h-16 md:w-auto translate-y-1 object-contain transition-all duration-300 group-hover:scale-110 drop-shadow-lg">
                    <div class="flex flex-col justify-center">
                        <span class="text-xl md:text-2xl font-black tracking-tighter leading-none text-slate-900">TicketBus<span class="text-blue-400">Nusa</span></span>
                        <span class="text-[8px] md:text-[10px] uppercase font-bold tracking-[0.2em] text-blue-500 leading-none mt-1">Nusa Premium Transport</span>
                    </div>
                </a>

                {{-- Nav Links --}}
                <div class="hidden lg:flex items-center gap-8">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}"
                                class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">{{ __('Dashboard') }}</a>
                                
                            <div class="relative group cursor-pointer py-4">
                                <span class="nav-link flex items-center gap-1 {{ request()->routeIs('admin.buses.*', 'admin.routes.*', 'admin.schedules.*', 'admin.bus-arrivals.*') ? 'active' : '' }}">
                                    Master Data
                                    <svg class="w-4 h-4 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </span>
                                <div class="absolute left-0 top-12 w-48 rounded-xl shadow-lg shadow-black/50 bg-white border border-slate-300 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform group-hover:translate-y-0 translate-y-2 z-50 overflow-hidden backdrop-blur-md">
                                    <a href="{{ route('admin.buses.index') }}" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-blue-600 hover:text-white border-b border-slate-200">Armada Bus</a>
                                    <a href="{{ route('admin.routes.index') }}" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-blue-600 hover:text-white border-b border-slate-200">Rute Perjalanan</a>
                                    <a href="{{ route('admin.schedules.index') }}" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-blue-600 hover:text-white border-b border-slate-200">Jadwal Keberangkatan</a>
                                    <a href="{{ route('admin.bus-arrivals.index') }}" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-blue-600 hover:text-white border-b border-slate-200">Kesiapan Armada</a>
                                </div>
                            </div>

                            <a href="{{ route('admin.bookings.index') }}"
                                class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">Transaksi</a>
                                
                            <div class="relative group cursor-pointer py-4">
                                <span class="nav-link flex items-center gap-1 {{ request()->routeIs('admin.reports.*', 'admin.feedbacks.*') ? 'active' : '' }}">
                                    Laporan
                                    <svg class="w-4 h-4 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </span>
                                <div class="absolute left-0 top-12 w-48 rounded-xl shadow-lg shadow-black/50 bg-white border border-slate-300 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform group-hover:translate-y-0 translate-y-2 z-50 overflow-hidden backdrop-blur-md">
                                    <a href="{{ route('admin.reports.weekly') }}" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-blue-600 hover:text-white border-b border-slate-200">Grafik Mingguan</a>
                                    <a href="{{ route('admin.feedbacks.index') }}" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-blue-600 hover:text-white border-b border-slate-200">Feedback User</a>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('search.index') }}"
                                class="nav-link {{ request()->routeIs('search.*') ? 'active' : '' }}">{{ __('Cari Tiket') }}</a>
                            <a href="{{ route('bookings.history') }}"
                                class="nav-link {{ request()->routeIs('bookings.history') ? 'active' : '' }}">{{ __('Riwayat Pesanan') }}</a>
                        @endif
                    @endauth
                </div>

                {{-- User Menu --}}
                <div class="flex items-center gap-4">
                    {{-- Language Switcher --}}
                    <div class="flex items-center gap-1.5 px-2 py-1 rounded-full bg-white/5 border border-slate-900/10 group-hover:border-blue-500/30 transition-all">
                        <a href="{{ route('lang.switch', 'id') }}" 
                           class="px-2 py-0.5 rounded-full text-[9px] font-black tracking-widest transition-all {{ app()->getLocale() == 'id' ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20' : 'text-slate-500 hover:text-slate-700' }}">ID</a>
                        <a href="{{ route('lang.switch', 'en') }}" 
                           class="px-2 py-0.5 rounded-full text-[9px] font-black tracking-widest transition-all {{ app()->getLocale() == 'en' ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20' : 'text-slate-500 hover:text-slate-700' }}">ENG</a>
                    </div>

                    @auth
                        <div class="hidden sm:flex items-center gap-4 pl-4 border-l border-slate-200">
                            <div class="flex flex-col items-end">
                                <span class="text-[11px] font-black text-slate-900 leading-none tracking-tight">{{ auth()->user()->name }}</span>
                                <span class="text-[8px] text-blue-400 font-black uppercase tracking-[0.15em] mt-1">{{ auth()->user()->role === 'admin' ? 'Administrator' : 'Premium Member' }}</span>
                            </div>
                            <div class="relative group">
                                <div class="w-10 h-10 rounded-xl overflow-hidden ring-2 ring-white/10 group-hover:ring-blue-500/50 transition-all duration-500 shadow-2xl relative">
                                    @if(auth()->user()->avatar)
                                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Avatar" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-slate-50 flex items-center justify-center border border-white/5">
                                            <span class="text-sm font-black text-blue-400">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                                        </div>
                                    @endif
                                    <div class="absolute inset-0 bg-blue-600/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                                </div>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="ml-2">
                            @csrf
                            <button type="submit"
                                class="p-2.5 rounded-xl bg-red-500/10 hover:bg-red-500 text-red-500 hover:text-white transition-all duration-300 border border-red-500/20">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-900 hover:text-blue-600 transition-colors">{{ __('Masuk') }}</a>
                        <a href="{{ route('register') }}"
                            class="px-5 py-2.5 bg-blue-600 hover:bg-blue-500 text-white text-sm font-bold rounded-xl shadow-lg shadow-blue-600/20 transition-all duration-300 active:scale-95">
                            {{ __('Daftar Sekarang') }}
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- ─── Flash Messages ──────────────────────────────────────────── --}}
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 pt-4">
            <div class="flex items-start gap-3 bg-emerald-900/50 border border-emerald-700 text-emerald-300 px-4 py-3 rounded-xl text-sm"
                role="alert">
                <span class="text-lg">✅</span>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error') || $errors->any())
        <div class="max-w-7xl mx-auto px-4 pt-4">
            <div class="flex items-start gap-3 bg-red-900/50 border border-red-700 text-red-300 px-4 py-3 rounded-xl text-sm"
                role="alert">
                <span class="text-lg">❌</span>
                <div>
                    @if(session('error'))
                        <p>{{ session('error') }}</p>
                    @endif
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    {{-- ─── Main Content ──────────────────────────────────────────────── --}}
    <main class="min-h-screen">
        @yield('content')
    </main>

    {{-- ─── Footer ─────────────────────────────────────────────────── --}}
    <footer class="bg-white border-t border-slate-200 mt-16 py-8">
        <div class="max-w-7xl mx-auto px-4 text-center text-slate-500 text-sm">
            <p>© {{ date('Y') }} BusTicket — Sistem Pemesanan Tiket Bus Online</p>
        </div>
    </footer>

    @stack('scripts')
    <style>
        .navbar-transparent { @apply bg-transparent border-transparent; }
        .nav-link { @apply text-slate-500 hover:text-slate-900 transition-all duration-300 text-sm font-bold relative py-1; }
        .nav-link::after { @apply content-[''] absolute bottom-0 left-0 w-full h-0.5 bg-blue-600 scale-x-0 transition-transform duration-300 origin-right; }
        .nav-link:hover::after, .nav-link.active::after { @apply scale-x-100 origin-left; }
        .nav-link.active { @apply text-blue-600 font-black; }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const nav = document.getElementById('main-nav');
            const isHome = {{ request()->routeIs('home') ? 'true' : 'false' }};
            
            if (isHome) {
                window.addEventListener('scroll', () => {
                    if (window.scrollY > 100) {
                        nav.classList.remove('navbar-transparent', 'text-slate-900', 'border-transparent');
                        nav.classList.add('bg-white/95', 'backdrop-blur-xl', 'border-slate-200', 'shadow-2xl', 'shadow-blue-500/5');
                        nav.querySelectorAll('.nav-link').forEach(link => link.classList.remove('text-slate-900'));
                    } else {
                        nav.classList.add('navbar-transparent', 'text-slate-900', 'border-transparent');
                        nav.classList.remove('bg-white/95', 'backdrop-blur-xl', 'border-slate-200', 'shadow-2xl', 'shadow-blue-500/5');
                    }
                });
            }
        });
    </script>
    <style>
        @media (min-width: 1024px) {
            .sidebar-padding { padding-left: 18rem; } /* Matches w-72 */
        }
    </style>
    @auth
        @if(auth()->user()->isAdmin())
            <x-admin-sidebar />
        @endif
    @endauth

    {{-- ─── Floating WhatsApp Button ──────────────────────────────────── --}}
    @if(!auth()->check() || (auth()->check() && !auth()->user()->isAdmin()))
    <a href="https://wa.me/6282338346184?text={{ urlencode('Halo Admin BusTicket Nusa, saya ingin bertanya tentang pemesanan tiket bus.') }}" 
       target="_blank" rel="noopener noreferrer"
       id="wa-float-btn"
       class="fixed bottom-6 right-6 z-[80] flex items-center gap-0 group transition-all duration-500 ease-out"
       aria-label="Hubungi Admin via WhatsApp">
        {{-- Expanded label --}}
        <div class="max-w-0 group-hover:max-w-[200px] overflow-hidden transition-all duration-500 ease-out opacity-0 group-hover:opacity-100">
            <div class="bg-white/95 backdrop-blur-xl border border-emerald-500/20 rounded-l-2xl py-3 px-4 mr-0 whitespace-nowrap shadow-xl">
                <p class="text-xs font-bold text-slate-900 leading-tight">Bantuan WhatsApp</p>
                <p class="text-[10px] text-emerald-400 leading-tight">Chat Admin Sekarang</p>
            </div>
        </div>
        {{-- Button --}}
        <div class="relative w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center shadow-lg shadow-emerald-500/30 hover:shadow-emerald-500/50 hover:scale-105 active:scale-95 transition-all border border-emerald-400/30">
            {{-- Pulse ring --}}
            <div class="absolute inset-0 rounded-2xl bg-emerald-500 animate-ping opacity-20"></div>
            <svg class="w-7 h-7 text-slate-900 relative z-10" fill="currentColor" viewBox="0 0 24 24">
                <path fill-rule="evenodd" d="M20.52 3.44A11.95 11.95 0 0 0 12.06 0a12 12 0 0 0-10.3 17.89L0 24l6.27-1.63a11.98 11.98 0 0 0 5.79 1.49h.01a12 12 0 0 0 12.06-12 11.95 11.95 0 0 0-3.61-8.42ZM12.06 19.83a9.98 9.98 0 0 1-5.1-1.39l-.37-.22-3.8.1.99-3.7-.24-.39a9.96 9.96 0 0 1 18.52 5.05A10.02 10.02 0 0 1 12.05 19.83ZM17.5 12.4c-.3-.15-1.78-.88-2.06-.98-.28-.1-.49-.15-.7.15s-.78.98-.95 1.18-.35.23-.65.08c-.3-.15-1.27-.47-2.42-1.5-.9-.8-1.5-1.8-1.68-2.1s-.02-.45.13-.6c.14-.14.3-.35.45-.53.15-.17.2-.3.3-.5.1-.2.05-.38-.02-.53-.08-.15-.7-1.7-.96-2.33-.25-.61-.51-.53-.7-.54l-.6-.01c-.22 0-.58.08-.88.4A2.7 2.7 0 0 0 5.1 8c0 1.63 1.16 3.2 1.32 3.42.15.2 2.33 3.56 5.65 5 1.06.46 1.88.74 2.53.94 1.05.34 2.01.29 2.76.18.84-.13 2.58-1.05 2.94-2.08.36-1.02.36-1.9.25-2.08-.1-.18-.38-.28-.68-.43Z" clip-rule="evenodd"/>
            </svg>
        </div>
    </a>
    @endif

</body>

</html>