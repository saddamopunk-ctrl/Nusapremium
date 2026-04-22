<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BusTicket Nusa | Perjalanan Cerdas & Nyaman</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Outfit:wght@500;700;900&display=swap"
        rel="stylesheet">
    <!-- Tailwind -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
            overflow-x: hidden;
        }

        .glass-nav {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* Blobs Animation */
        @keyframes blob {
            0% {
                transform: translate(0px, 0px) scale(1);
            }

            33% {
                transform: translate(30px, -50px) scale(1.1);
            }

            66% {
                transform: translate(-20px, 20px) scale(0.9);
            }

            100% {
                transform: translate(0px, 0px) scale(1);
            }
        }

        .animate-blob {
            animation: blob 10s infinite alternate;
        }

        .animation-delay-2000 {
            animation-delay: 2s;
        }

        .animation-delay-4000 {
            animation-delay: 4s;
        }

        /* Smooth reveal on scroll */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease-out;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Armada Premium Styles */
        .armada-card {
            perspective: 1000px;
            cursor: pointer;
        }

        .armada-inner {
            position: relative;
            transform-style: preserve-3d;
            transition: transform 0.6s cubic-bezier(0.23, 1, 0.320, 1);
        }

        .armada-card:hover .armada-inner {
            transform: rotateY(10deg) rotateX(5deg) scale(1.05);
        }

        .glass-badge {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }

        .aurora-glow {
            position: absolute;
            inset: -20px;
            background: radial-gradient(circle at center, var(--glow-color, #3b82f6) 0%, transparent 70%);
            opacity: 0;
            filter: blur(40px);
            transition: opacity 0.5s ease;
            z-index: -1;
            pointer-events: none;
        }

        .armada-card:hover .aurora-glow {
            opacity: 0.3;
        }

        .text-border {
            -webkit-text-stroke: 1px rgba(255, 255, 255, 0.3);
        }

        .stats-glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-left: 4px solid var(--accent-color, #3b82f6);
            transition: all 0.3s ease;
        }

        .stats-glass:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateX(10px);
            border-left-width: 8px;
        }

        .floating-badge {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(15, 23, 42, 0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.1);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* True Antigravity Mesh Gradient & Noise */
        #noise-overlay {
            position: fixed;
            inset: 0;
            z-index: -1;
            opacity: 0.15;
            pointer-events: none;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)'/%3E%3C/svg%3E");
        }

        .mesh-blob {
            position: fixed;
            border-radius: 50%;
            filter: blur(120px);
            z-index: -2;
            will-change: transform;
            mix-blend-mode: soft-light;
        }

        #cursor-glow {
            transition: opacity 2s ease;
            position: fixed;
            inset: 0;
            z-index: -2;
            pointer-events: none;
        }
    </style>
</head>

<body class="antialiased selection:bg-blue-500/30">

    {{-- True Antigravity Mesh Background --}}
    <div id="noise-overlay"></div>
    <div id="mesh-container" class="fixed inset-0 z-[-2] overflow-hidden pointer-events-none bg-[#f8fafc]">
        <div id="blob-1" class="mesh-blob w-[800px] h-[800px] bg-blue-500/30 -top-20 -left-20"></div>
        <div id="blob-2" class="mesh-blob w-[700px] h-[700px] bg-indigo-500/25 top-1/2 left-3/4"></div>
        <div id="blob-3" class="mesh-blob w-[900px] h-[900px] bg-purple-500/20 bottom-0 left-1/4"></div>
        <div id="blob-4" class="mesh-blob w-[600px] h-[600px] bg-cyan-500/25 top-1/4 left-1/2"></div>
    </div>

    {{-- Interactive Spotlight Glow --}}
    <div id="cursor-glow" class="opacity-0">
        <div class="absolute w-[800px] h-[800px] bg-blue-400/20 rounded-full blur-[100px] -translate-x-1/2 -translate-y-1/2" id="glow-inner"></div>
    </div>

    {{-- Navbar --}}
    <nav id="main-nav"
        class="fixed w-full z-50 navbar-transparent text-slate-900 transition-all duration-500 font-medium border-b border-transparent">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-24">
                <a href="{{ route('home') }}" class="flex-shrink-0 flex items-center gap-4 cursor-pointer group">
                    <img src="{{ asset('logo_busticket_nusa.png') }}" alt="TicketBus Nusa" class="h-20 w-auto md:h-24 md:w-auto translate-y-2 object-contain transition-all duration-500 group-hover:scale-110 drop-shadow-[0_0_15px_rgba(59,130,246,0.2)]">
                    <div class="flex flex-col justify-center">
                        <span class="text-2xl md:text-3xl font-black tracking-tighter leading-none text-slate-900">TicketBus<span class="text-blue-400">Nusa</span></span>
                        <span class="text-[10px] md:text-sm uppercase font-bold tracking-[0.4em] text-blue-400/80 leading-none mt-1.5 line-clamp-1">Nusa Premium Transport</span>
                    </div>
                </a>

                {{-- Desktop Menu --}}
                <div class="hidden lg:flex items-center space-x-10">
                    <a href="#beranda" class="nav-link font-bold active">{{ __('Beranda') }}</a>
                    <a href="#profil" class="nav-link font-bold">{{ __('Profil') }}</a>
                    <a href="#armada" class="nav-link font-bold">{{ __('Armada') }}</a>
                    <a href="#kontak" class="nav-link font-bold">{{ __('Kontak') }}</a>

                    {{-- Language Switcher --}}
                    <div class="flex items-center gap-2 text-[10px] font-black tracking-widest mr-2">
                        <a href="{{ route('lang.switch', 'id') }}" 
                           class="transition-all {{ app()->getLocale() == 'id' ? 'text-blue-400' : 'text-slate-900/30 hover:text-slate-900' }}">ID</a>
                        <span class="text-slate-900/10">|</span>
                        <a href="{{ route('lang.switch', 'en') }}" 
                           class="transition-all {{ app()->getLocale() == 'en' ? 'text-blue-400' : 'text-slate-900/30 hover:text-slate-900' }}">ENG</a>
                    </div>

                    <div class="w-px h-6 bg-white/10 mx-1"></div>

                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('search.index') }}"
                            class="px-6 py-3 rounded-2xl bg-slate-900/5 hover:bg-slate-900/10 backdrop-blur-md border border-slate-900/10 text-slate-900 font-bold transition-all hover:shadow-[0_0_30px_-5px_rgba(255,255,255,0.2)]">
                            Portal {{ auth()->user()->isAdmin() ? 'Admin' : 'Penumpang' }}
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="text-sm font-bold text-slate-900 hover:text-blue-400 transition-colors">{{ __('Masuk') }}</a>
                        <a href="{{ route('register') }}"
                            class="px-7 py-3.5 rounded-2xl bg-blue-600 hover:bg-blue-500 text-slate-900 font-bold shadow-[0_15px_30px_-10px_rgba(37,99,235,0.6)] transition-all active:scale-95 border border-slate-900/10">
                            {{ __('Daftar Sekarang') }}
                        </a>
                    @endauth
                </div>

                {{-- Mobile menu button --}}
                <div class="lg:hidden flex items-center">
                    <button id="mobile-menu-toggle" class="p-2 text-slate-900/80 hover:text-slate-900 transition-colors">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16m-7 6h7" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Sidebar Drawer --}}
        <div id="mobile-menu" class="fixed inset-0 z-[60] lg:hidden hidden">
            <div class="absolute inset-0 bg-white/60 backdrop-blur-sm" id="mobile-menu-overlay"></div>
            <div class="absolute right-0 top-0 bottom-0 w-80 bg-white border-l border-slate-200 shadow-2xl p-8 transform translate-x-full transition-transform duration-500 ease-out"
                id="mobile-menu-container">
                <div class="flex justify-between items-center mb-12">
                    <span class="text-xl font-black tracking-tighter text-slate-900">Menu</span>
                    <button id="mobile-menu-close" class="p-2 text-slate-600 hover:text-slate-900">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="flex flex-col gap-6">
                    <a href="#beranda"
                        class="text-2xl font-bold text-slate-900 hover:text-blue-400 transition-colors">Beranda</a>
                    <a href="#profil"
                        class="text-2xl font-bold text-slate-900 hover:text-blue-400 transition-colors">Profil</a>
                    <a href="#armada"
                        class="text-2xl font-bold text-slate-900 hover:text-blue-400 transition-colors">Armada</a>
                    <a href="#kontak"
                        class="text-2xl font-bold text-slate-900 hover:text-blue-400 transition-colors">Kontak</a>

                    {{-- Admin WhatsApp --}}
                    <a href="https://wa.me/6282338346184" target="_blank"
                        class="flex items-center gap-4 mt-2 mb-2 p-4 rounded-2xl bg-emerald-900/20 border border-emerald-500/30 hover:bg-emerald-900/40 hover:border-emerald-500/50 transition-all group">
                        <div
                            class="w-12 h-12 rounded-full bg-emerald-500/20 flex items-center justify-center text-emerald-500 group-hover:scale-110 group-hover:text-emerald-400 transition-all">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill-rule="evenodd"
                                    d="M20.52 3.44A11.95 11.95 0 0 0 12.06 0a12 12 0 0 0-10.3 17.89L0 24l6.27-1.63a11.98 11.98 0 0 0 5.79 1.49h.01a12 12 0 0 0 12.06-12 11.95 11.95 0 0 0-3.61-8.42ZM12.06 19.83a9.98 9.98 0 0 1-5.1-1.39l-.37-.22-3.8.1.99-3.7-.24-.39a9.96 9.96 0 0 1 18.52 5.05A10.02 10.02 0 0 1 12.05 19.83ZM17.5 12.4c-.3-.15-1.78-.88-2.06-.98-.28-.1-.49-.15-.7.15s-.78.98-.95 1.18-.35.23-.65.08c-.3-.15-1.27-.47-2.42-1.5-.9-.8-1.5-1.8-1.68-2.1s-.02-.45.13-.6c.14-.14.3-.35.45-.53.15-.17.2-.3.3-.5.1-.2.05-.38-.02-.53-.08-.15-.7-1.7-.96-2.33-.25-.61-.51-.53-.7-.54l-.6-.01c-.22 0-.58.08-.88.4A2.7 2.7 0 0 0 5.1 8c0 1.63 1.16 3.2 1.32 3.42.15.2 2.33 3.56 5.65 5 1.06.46 1.88.74 2.53.94 1.05.34 2.01.29 2.76.18.84-.13 2.58-1.05 2.94-2.08.36-1.02.36-1.9.25-2.08-.1-.18-.38-.28-.68-.43Z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="flex flex-col">
                            <span
                                class="text-sm font-bold text-slate-900 group-hover:text-emerald-400 transition-colors">Admin
                                WhatsApp</span>
                            <span class="text-xs font-medium text-emerald-500/80 mt-0.5">+62 823-3834-6184</span>
                        </div>
                    </a>

                    <div class="h-px bg-slate-100 my-2"></div>
                    @auth
                        <a href="{{ route('search.index') }}"
                            class="w-full py-4 bg-blue-600 text-slate-900 text-center rounded-2xl font-bold shadow-lg shadow-blue-600/20">Dashboard</a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="w-full py-4 border border-red-500/30 text-red-500 rounded-2xl font-bold mt-2">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                            class="w-full py-4 border border-slate-900/10 text-slate-900 text-center rounded-2xl font-bold">Masuk</a>
                        <a href="{{ route('register') }}"
                            class="w-full py-4 bg-blue-600 text-slate-900 text-center rounded-2xl font-bold shadow-lg shadow-blue-600/20">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <section id="beranda" class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 min-h-screen flex items-center overflow-hidden">
        {{-- Antigravity Particle Canvas --}}
        <canvas id="particle-canvas" class="absolute inset-0 z-0 pointer-events-none opacity-40"></canvas>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center w-full">

            <div class="sticky top-[20vh] xl:top-[25vh] z-0 drop-shadow-2xl">
                <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight mb-6 reveal"
                    style="transition-delay: 100ms;">
                    {{ __('Jelajahi Nusantara Dengan Kenyamanan Ekstra') }}
                </h1>

                <p class="mt-4 max-w-2xl text-lg md:text-xl text-slate-600 mx-auto mb-10 reveal"
                    style="transition-delay: 200ms;">
                    {{ __('Ribuan armada eksklusif, ketepatan waktu tinggi, dan kemudahan pemesanan dalam genggaman. Perjalanan Anda dimulai dari sini.') }}
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center reveal"
                    style="transition-delay: 300ms;">
                    <a href="{{ route('search.index') }}"
                        class="w-full sm:w-auto px-8 py-4 bg-blue-600 hover:bg-blue-500 text-slate-900 rounded-full font-bold text-lg shadow-[0_0_40px_-10px_rgba(37,99,235,0.6)] hover:shadow-[0_0_60px_-10px_rgba(37,99,235,0.7)] transition-all active:scale-95 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        {{ __('Cari Tiket Sekarang') }}
                    </a>
                    <a href="#armada"
                        class="w-full sm:w-auto px-8 py-4 bg-slate-100/80 backdrop-blur-md border border-slate-300 hover:bg-slate-200 text-slate-900 rounded-full font-bold text-lg transition-all flex items-center justify-center gap-2">
                        {{ __('Lihat Armada') }}
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Mockup Image Overlay --}}
            <div class="mt-32 relative mx-auto max-w-5xl reveal z-10 bg-slate-50/95 backdrop-blur-xl rounded-3xl shadow-[0_-20px_50px_rgba(255,255,255,0.9)] p-2 md:p-4"
                style="transition-delay: 400ms;">
                <div
                    class="absolute inset-0 bg-gradient-to-t from-white via-transparent to-transparent z-10 bottom-0 h-full rounded-3xl pointer-events-none">
                </div>
                <img src="https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&fit=crop&q=80&w=1600&h=800"
                    alt="Bus Dashboard"
                    class="rounded-[1.5rem] border border-slate-200 shadow-2xl opacity-80 mask-image:linear-gradient(to_bottom,black_50%,transparent_100%)">
            </div>
        </div>
    </section>

    {{-- Profile Section --}}
    <section id="profil" class="py-32 relative overflow-hidden bg-slate-50">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-blue-600/5 rounded-full filter blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-indigo-600/5 rounded-full filter blur-[120px] pointer-events-none"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid lg:grid-cols-2 gap-20 items-center">
                <div class="reveal">
                    <span class="inline-block px-4 py-1.5 rounded-full bg-cyan-500/10 border border-cyan-500/20 text-cyan-400 font-bold text-xs tracking-[0.3em] uppercase mb-6">Discovery & Legacy</span>
                    <h3 class="text-4xl md:text-6xl font-black text-slate-900 tracking-tighter mb-8 leading-[1.1]" style="font-family: 'Outfit', sans-serif;">Mendefinisikan Ulang <span class="text-blue-500">Perjalanan</span> Darat</h3>
                    
                    <div class="space-y-6 mb-12">
                        <p class="text-slate-600 text-lg leading-relaxed">
                            Sejak didirikan pada tahun 2020, <span class="text-slate-900 font-bold">BusTicket Nusa</span> telah berevolusi dari operator regional menjadi raksasa transportasi antar-kota antar-provinsi (AKAP) paling modern.
                        </p>
                        <p class="text-slate-600 text-lg leading-relaxed">
                            Kami tidak hanya menjual kursi; kami menyajikan <span class="text-blue-400 font-semibold italic">pengalaman</span>. Dengan dukungan teknologi terpusat dan armada Euro-4, keselamatan dan kemewahan bukanlah lagi pilihan, tetapi standar kami.
                        </p>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div class="stats-glass p-6 rounded-2xl" style="--accent-color: #3b82f6;">
                            <div class="flex items-center gap-3 mb-2">
                                <span class="text-2xl">👥</span>
                                <h4 class="text-3xl font-black text-slate-900 tracking-tight" style="font-family: 'Outfit', sans-serif;">5 Juta+</h4>
                            </div>
                            <p class="text-slate-500 text-sm font-bold uppercase tracking-wider">Penumpang / Tahun</p>
                        </div>
                        <div class="stats-glass p-6 rounded-2xl" style="--accent-color: #a855f7;">
                            <div class="flex items-center gap-3 mb-2">
                                <span class="text-2xl">⚡</span>
                                <h4 class="text-3xl font-black text-slate-900 tracking-tight" style="font-family: 'Outfit', sans-serif;">98%</h4>
                            </div>
                            <p class="text-slate-500 text-sm font-bold uppercase tracking-wider">Ketepatan Waktu</p>
                        </div>
                    </div>
                </div>

                <div class="relative reveal" style="transition-delay: 200ms;">
                    <div class="absolute -inset-4 bg-gradient-to-tr from-blue-600/20 to-indigo-600/20 rounded-[3rem] blur-3xl opacity-30 animate-pulse"></div>
                    <div class="relative rounded-[2.5rem] overflow-hidden border border-slate-900/10 shadow-2xl">
                        <img src="{{ asset('assets/images/bus_sunset.png') }}"
                             alt="Luxury Bus Fleet Sunset" 
                             class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-white/40 via-transparent to-transparent"></div>
                    </div>

                    {{-- Floating Glass Badge --}}
                    <div class="absolute -bottom-10 -left-10 floating-badge p-6 rounded-[2rem] z-20 max-w-[280px]">
                        <div class="flex items-start gap-5">
                            <div class="w-14 h-14 rounded-2xl bg-blue-600/20 text-blue-400 flex items-center justify-center text-2xl border border-blue-500/30">
                                🛡️
                            </div>
                            <div>
                                <h4 class="text-slate-900 font-black text-lg tracking-tight mb-1" style="font-family: 'Outfit', sans-serif;">Keselamatan ISO 9001</h4>
                                <p class="text-slate-600 text-xs leading-relaxed">Sistem manajemen keselamatan tersertifikasi standar global untuk perlindungan Anda.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Visi Misi Section --}}
    <section class="py-24 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 mb-16 reveal">Landasan Filosofis Kami</h2>

            <div class="grid md:grid-cols-3 gap-8">
                {{-- Card 1 --}}
                <div
                    class="bg-white/80 backdrop-blur-xl border border-slate-300/50 hover:border-blue-500/50 rounded-3xl p-8 hover:-translate-y-2 transition-all duration-300 reveal">
                    <div
                        class="w-16 h-16 rounded-2xl bg-blue-900/30 text-blue-400 flex items-center justify-center text-3xl mb-6 mx-auto border border-blue-800/50">
                        🎯</div>
                    <h3 class="text-xl font-bold text-slate-900 mb-4">Misi Pelayanan</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">Menyediakan platform yang memungkinkan pelancong
                        memesan kursi dengan transparansi total, tanpa biaya tersembunyi, dan dengan dukungan 24/7.</p>
                </div>
                {{-- Card 2 --}}
                <div class="bg-white/80 backdrop-blur-xl border border-slate-300/50 hover:border-purple-500/50 rounded-3xl p-8 hover:-translate-y-2 transition-all duration-300 reveal"
                    style="transition-delay: 150ms;">
                    <div
                        class="w-16 h-16 rounded-2xl bg-purple-900/30 text-purple-400 flex items-center justify-center text-3xl mb-6 mx-auto border border-purple-800/50">
                        👁️</div>
                    <h3 class="text-xl font-bold text-slate-900 mb-4">Visi Global</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">Menjadi tulang punggung konektivitas transportasi
                        jalur darat di Asia Tenggara, mengelektrifikasi seluruh armada kami pada tahun 2030 demi bumi
                        yang hijau.</p>
                </div>
                {{-- Card 3 --}}
                <div class="bg-white/80 backdrop-blur-xl border border-slate-300/50 hover:border-cyan-500/50 rounded-3xl p-8 hover:-translate-y-2 transition-all duration-300 reveal"
                    style="transition-delay: 300ms;">
                    <div
                        class="w-16 h-16 rounded-2xl bg-cyan-900/30 text-cyan-400 flex items-center justify-center text-3xl mb-6 mx-auto border border-cyan-800/50">
                        🤝</div>
                    <h3 class="text-xl font-bold text-slate-900 mb-4">Nilai Inti (Core Value)</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">Keamanan penumpang adalah absolut. Empati dalam
                        bertindak. Kemewahan dengan harga merakyat. Inovasi tiada henti di semua lini.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Portfolio / Kelas Armada --}}
    <section id="armada" class="py-32 relative overflow-hidden bg-white">
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-blue-100/50 via-white to-white"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-24 reveal">
                <span class="inline-block px-4 py-1.5 rounded-full bg-blue-500/10 border border-blue-500/20 text-blue-600 font-bold text-xs tracking-[0.3em] uppercase mb-4">Elite Fleet Selection</span>
                <h3 class="text-4xl md:text-6xl font-black text-slate-900 tracking-tighter mb-4" style="font-family: 'Outfit', sans-serif;">Pilih Kelas <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">Kenyamanan</span> Anda</h3>
                <p class="text-slate-500 max-w-xl mx-auto font-medium">Temukan standar perjalanan baru dengan armada pilihan yang dirancang khusus untuk setiap gaya perjalanan Anda.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-12">
                {{-- Sleeper --}}
                <div class="armada-card reveal" style="--glow-color: #a855f7;" onclick="openArmadaModal('sleeper')">
                    <div class="aurora-glow"></div>
                    <div class="armada-inner group h-[500px] rounded-[2.5rem] overflow-hidden border border-slate-900/10 shadow-2xl">
                        <img src="{{ asset('assets/images/sleeper.png') }}"
                             alt="Sleeper Class"
                             class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-white via-white/50 to-transparent"></div>
                        <div class="absolute inset-0 p-10 flex flex-col justify-end">
                            <div class="glass-badge px-4 py-1.5 rounded-full w-fit mb-4">
                                <span class="text-[10px] font-black text-purple-400 tracking-widest uppercase">Elite Sleeper Pods</span>
                            </div>
                            <h4 class="text-3xl font-black text-slate-900 mb-2 tracking-tight" style="font-family: 'Outfit', sans-serif;">Kabin <span class="text-purple-400">Pribadi</span></h4>
                            <p class="text-slate-600 text-sm leading-relaxed mb-6 opacity-0 group-hover:opacity-100 transition-opacity duration-500">Privasi total dengan kasur full-flat, entertainment personal, dan layanan pramugari eksklusif.</p>
                            <div class="flex gap-4 opacity-70">
                                <div class="flex items-center gap-1.5"><span class="text-xs">🛏️</span> <span class="text-[9px] font-bold">180° Flat</span></div>
                                <div class="flex items-center gap-1.5"><span class="text-xs">📺</span> <span class="text-[9px] font-bold">Smart TV</span></div>
                                <div class="flex items-center gap-1.5"><span class="text-xs">📶</span> <span class="text-[9px] font-bold">Wifi 5G</span></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Executive --}}
                <div class="armada-card reveal" style="--glow-color: #06b6d4; transition-delay: 150ms;" onclick="openArmadaModal('executive')">
                    <div class="aurora-glow"></div>
                    <div class="armada-inner group h-[500px] rounded-[2.5rem] overflow-hidden border border-slate-900/10 shadow-2xl">
                        <img src="{{ asset('assets/images/executive.png') }}"
                             alt="Executive Class"
                             class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-white via-white/50 to-transparent"></div>
                        <div class="absolute inset-0 p-10 flex flex-col justify-end">
                            <div class="glass-badge px-4 py-1.5 rounded-full w-fit mb-4">
                                <span class="text-[10px] font-black text-cyan-400 tracking-widest uppercase">Luxury Seating</span>
                            </div>
                            <h4 class="text-3xl font-black text-slate-900 mb-2 tracking-tight" style="font-family: 'Outfit', sans-serif;">Sofa <span class="text-cyan-400">Eksekutif</span></h4>
                            <p class="text-slate-600 text-sm leading-relaxed mb-6 opacity-0 group-hover:opacity-100 transition-opacity duration-500">Konfigurasi 2-1 dengan kursi kulit premium, legrest elektrik, dan suspensi udara tercanggih.</p>
                            <div class="flex gap-4 opacity-70">
                                <div class="flex items-center gap-1.5"><span class="text-xs">🦦</span> <span class="text-[9px] font-bold">Leather</span></div>
                                <div class="flex items-center gap-1.5"><span class="text-xs">⚡</span> <span class="text-[9px] font-bold">USB C</span></div>
                                <div class="flex items-center gap-1.5"><span class="text-xs">☕</span> <span class="text-[9px] font-bold">Coffee</span></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Business --}}
                <div class="armada-card reveal" style="--glow-color: #3b82f6; transition-delay: 300ms;" onclick="openArmadaModal('business')">
                    <div class="aurora-glow"></div>
                    <div class="armada-inner group h-[500px] rounded-[2.5rem] overflow-hidden border border-slate-900/10 shadow-2xl">
                        <img src="{{ asset('assets/images/business.png') }}"
                             alt="Business Class"
                             class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-white via-white/50 to-transparent"></div>
                        <div class="absolute inset-0 p-10 flex flex-col justify-end">
                            <div class="glass-badge px-4 py-1.5 rounded-full w-fit mb-4">
                                <span class="text-[10px] font-black text-blue-400 tracking-widest uppercase">Standard Plus</span>
                            </div>
                            <h4 class="text-3xl font-black text-slate-900 mb-2 tracking-tight" style="font-family: 'Outfit', sans-serif;">Bisnis <span class="text-blue-400">Plus</span></h4>
                            <p class="text-slate-600 text-sm leading-relaxed mb-6 opacity-0 group-hover:opacity-100 transition-opacity duration-500">Efisiensi tanpa kompromi. Konfigurasi 2-2 yang luas dengan AC terfragmentasi dan audio premium.</p>
                            <div class="flex gap-4 opacity-70">
                                <div class="flex items-center gap-1.5"><span class="text-xs">❄️</span> <span class="text-[9px] font-bold">Dual AC</span></div>
                                <div class="flex items-center gap-1.5"><span class="text-xs">🎧</span> <span class="text-[9px] font-bold">Audio</span></div>
                                <div class="flex items-center gap-1.5"><span class="text-xs">🍱</span> <span class="text-[9px] font-bold">Snack</span></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Contact Section --}}
    <section id="kontak" class="py-24 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div
                class="bg-gradient-to-br from-blue-100/60 to-slate-50 border border-blue-200/50 rounded-3xl p-8 md:p-16 relative overflow-hidden reveal">
                {{-- BG element --}}
                <div class="absolute top-0 right-0 w-64 h-64 bg-cyan-200/20 rounded-full filter blur-[80px]"></div>

                <div class="grid md:grid-cols-2 gap-12 relative z-10">
                    <div>
                        <h2 class="text-3xl md:text-5xl font-extrabold text-slate-900 mb-6">Siap Untuk Perjalanan Anda
                            Berikutnya?</h2>
                        <p class="text-slate-600 text-lg mb-8">Hubungi pusat bantuan kami jika Anda butuh reservasi
                            dalam skala grup, charter armada pariwisata, atau punya pertanyaan.</p>

                        <div class="space-y-6">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center text-blue-400 text-xl border border-slate-300">
                                    📍</div>
                                <div>
                                    <h4 class="text-slate-900 font-bold">Kantor Pusat</h4>
                                    <p class="text-slate-600 text-sm">Jl. poros gowa-malino(teknik Unhas Gowa), Makassar
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center text-blue-400 text-xl border border-slate-300">
                                    📞</div>
                                <div>
                                    <h4 class="text-slate-900 font-bold">Layanan Pelanggan (24/7)</h4>
                                    <p class="text-slate-600 text-sm">1500-BUS-OK (toll-free)</p>
                                </div>
                            </div>
                            <a href="https://wa.me/6282338346184?text={{ urlencode('Halo Admin BusTicket Nusa, saya ingin bertanya.') }}" 
                               target="_blank" rel="noopener noreferrer"
                               class="flex items-center gap-4 group hover:bg-emerald-500/5 -mx-2 px-2 py-1 rounded-xl transition-colors">
                                <div
                                    class="w-12 h-12 rounded-xl bg-emerald-900/30 flex items-center justify-center border border-emerald-500/30 group-hover:bg-emerald-500/20 transition-colors shrink-0">
                                    <svg class="w-6 h-6 text-emerald-400" fill="currentColor" viewBox="0 0 24 24">
                                        <path fill-rule="evenodd" d="M20.52 3.44A11.95 11.95 0 0 0 12.06 0a12 12 0 0 0-10.3 17.89L0 24l6.27-1.63a11.98 11.98 0 0 0 5.79 1.49h.01a12 12 0 0 0 12.06-12 11.95 11.95 0 0 0-3.61-8.42ZM12.06 19.83a9.98 9.98 0 0 1-5.1-1.39l-.37-.22-3.8.1.99-3.7-.24-.39a9.96 9.96 0 0 1 18.52 5.05A10.02 10.02 0 0 1 12.05 19.83ZM17.5 12.4c-.3-.15-1.78-.88-2.06-.98-.28-.1-.49-.15-.7.15s-.78.98-.95 1.18-.35.23-.65.08c-.3-.15-1.27-.47-2.42-1.5-.9-.8-1.5-1.8-1.68-2.1s-.02-.45.13-.6c.14-.14.3-.35.45-.53.15-.17.2-.3.3-.5.1-.2.05-.38-.02-.53-.08-.15-.7-1.7-.96-2.33-.25-.61-.51-.53-.7-.54l-.6-.01c-.22 0-.58.08-.88.4A2.7 2.7 0 0 0 5.1 8c0 1.63 1.16 3.2 1.32 3.42.15.2 2.33 3.56 5.65 5 1.06.46 1.88.74 2.53.94 1.05.34 2.01.29 2.76.18.84-.13 2.58-1.05 2.94-2.08.36-1.02.36-1.9.25-2.08-.1-.18-.38-.28-.68-.43Z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-slate-900 font-bold group-hover:text-emerald-400 transition-colors">WhatsApp Admin</h4>
                                    <p class="text-slate-600 text-sm">+62 823-3834-6184 · <span class="text-emerald-400 text-xs font-semibold">Pesan Tiket Manual</span></p>
                                </div>
                            </a>
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center text-blue-400 text-xl border border-slate-300">
                                    ✉️</div>
                                <div>
                                    <h4 class="text-slate-900 font-bold">Email Bisnis</h4>
                                    <p class="text-slate-600 text-sm">hello@busticketnusa.com</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Quick Book / Contact CTA --}}
                    <div class="bg-white/80 backdrop-blur-md rounded-2xl p-8 border border-slate-300/50 shadow-2xl">
                        <h3 class="text-2xl font-bold text-slate-900 mb-2">Mari Terhubung</h3>
                        <p class="text-slate-600 text-sm mb-6">Punya pertanyaan seputar bisnis? Tinggalkan pesan.</p>

                        @if(session('success'))
                            <div
                                class="mb-4 p-4 bg-emerald-900/50 border border-emerald-500/50 text-emerald-400 text-sm rounded-xl">
                                {{ session('success') }}
                            </div>
                        @endif

                        @auth
                            <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
                                @csrf
                                <div>
                                    <input type="text" name="name" value="{{ auth()->user()->name }}" placeholder="Nama Lengkap"
                                        class="w-full bg-slate-100/50 border border-slate-300/50 text-slate-700 rounded-xl px-4 py-3 cursor-not-allowed focus:outline-none"
                                        required readonly>
                                </div>
                                <div>
                                    <input type="email" name="email" value="{{ auth()->user()->email }}" placeholder="Alamat Email"
                                        class="w-full bg-slate-100/50 border border-slate-300/50 text-slate-700 rounded-xl px-4 py-3 cursor-not-allowed focus:outline-none"
                                        required readonly>
                                </div>
                                <div>
                                    <textarea name="message" rows="3" placeholder="Tulis pesan Anda di sini..."
                                        class="w-full bg-slate-100 border border-slate-300 text-slate-900 rounded-xl px-4 py-3 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                                        required></textarea>
                                </div>
                                <button type="submit"
                                    class="w-full py-3 bg-gradient-to-r from-blue-600 to-cyan-500 hover:from-blue-500 hover:to-cyan-400 text-slate-900 rounded-xl font-bold shadow-lg shadow-blue-500/30 transition-all active:scale-95">
                                    Kirim Pesan
                                </button>
                            </form>
                        @else
                            <div class="flex flex-col items-center justify-center py-4 text-center h-full">
                                <div class="w-16 h-16 bg-emerald-900/30 rounded-2xl flex items-center justify-center mb-5 border border-emerald-500/30 shadow-inner">
                                    <svg class="w-8 h-8 text-emerald-400" fill="currentColor" viewBox="0 0 24 24">
                                        <path fill-rule="evenodd" d="M20.52 3.44A11.95 11.95 0 0 0 12.06 0a12 12 0 0 0-10.3 17.89L0 24l6.27-1.63a11.98 11.98 0 0 0 5.79 1.49h.01a12 12 0 0 0 12.06-12 11.95 11.95 0 0 0-3.61-8.42ZM12.06 19.83a9.98 9.98 0 0 1-5.1-1.39l-.37-.22-3.8.1.99-3.7-.24-.39a9.96 9.96 0 0 1 18.52 5.05A10.02 10.02 0 0 1 12.05 19.83ZM17.5 12.4c-.3-.15-1.78-.88-2.06-.98-.28-.1-.49-.15-.7.15s-.78.98-.95 1.18-.35.23-.65.08c-.3-.15-1.27-.47-2.42-1.5-.9-.8-1.5-1.8-1.68-2.1s-.02-.45.13-.6c.14-.14.3-.35.45-.53.15-.17.2-.3.3-.5.1-.2.05-.38-.02-.53-.08-.15-.7-1.7-.96-2.33-.25-.61-.51-.53-.7-.54l-.6-.01c-.22 0-.58.08-.88.4A2.7 2.7 0 0 0 5.1 8c0 1.63 1.16 3.2 1.32 3.42.15.2 2.33 3.56 5.65 5 1.06.46 1.88.74 2.53.94 1.05.34 2.01.29 2.76.18.84-.13 2.58-1.05 2.94-2.08.36-1.02.36-1.9.25-2.08-.1-.18-.38-.28-.68-.43Z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <h4 class="text-lg font-bold text-slate-900 mb-2">Hubungi Kami via WhatsApp</h4>
                                <p class="text-slate-600 text-sm mb-6">Belum punya akun? Tidak masalah! Hubungi admin kami untuk bantuan pemesanan tiket secara manual atau pertanyaan lainnya.</p>
                                
                                <div class="flex flex-col gap-3 w-full">
                                    <a href="https://wa.me/6282338346184?text={{ urlencode('Halo Admin BusTicket Nusa, saya ingin memesan tiket bus. Bisa dibantu?') }}" 
                                       target="_blank" rel="noopener noreferrer"
                                       class="w-full py-3.5 bg-gradient-to-r from-emerald-600 to-teal-500 hover:from-emerald-500 hover:to-teal-400 text-slate-900 rounded-xl font-bold shadow-lg shadow-emerald-500/30 transition-all text-center flex items-center justify-center gap-2 active:scale-95">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.52 3.44A11.95 11.95 0 0 0 12.06 0a12 12 0 0 0-10.3 17.89L0 24l6.27-1.63a11.98 11.98 0 0 0 5.79 1.49h.01a12 12 0 0 0 12.06-12 11.95 11.95 0 0 0-3.61-8.42Z"/></svg>
                                        Chat WhatsApp Admin
                                    </a>
                                    <div class="flex items-center gap-3 my-1">
                                        <div class="flex-1 h-px bg-slate-200"></div>
                                        <span class="text-[10px] text-slate-500 font-bold uppercase tracking-wider">Atau</span>
                                        <div class="flex-1 h-px bg-slate-200"></div>
                                    </div>
                                    <a href="{{ route('register') }}" class="w-full py-3 bg-blue-600/20 hover:bg-blue-600 text-blue-400 hover:text-slate-900 border border-blue-500/30 rounded-xl font-bold transition-all text-center">
                                        Daftar Akun Gratis
                                    </a>
                                    <p class="text-xs text-slate-500 mt-1">Sudah punya akun? <a href="{{ route('login') }}" class="text-blue-400 font-bold hover:text-slate-900 transition-colors">Masuk di sini</a></p>
                                </div>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-white py-12 border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                <div class="flex items-center gap-3 group">
                    <div
                        class="relative w-10 h-10 rounded-[10px] bg-gradient-to-b from-blue-500 to-blue-700 flex items-center justify-center overflow-hidden border-t border-blue-400/50 shadow-lg shadow-blue-500/20">
                        <div class="absolute inset-x-0 top-0 h-1/2 bg-gradient-to-b from-white/30 to-transparent"></div>
                        <svg class="w-5 h-5 text-slate-900 relative z-10" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 11h16a1 1 0 0 1 1 1v3a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4v-3a1 1 0 0 1 1-1Z" />
                            <path d="M4 11V7a2 2 0 0 1 2-2h10a4 4 0 0 1 4 4v4" />
                            <circle cx="8" cy="16" r="2" fill="currentColor" stroke="none" />
                            <circle cx="16" cy="16" r="2" fill="currentColor" stroke="none" />
                            <path d="M20 11h-4V7h4v4Z" fill="currentColor" opacity="0.3" stroke="none" />
                            <path d="M14 11H8V7h6v4Z" fill="currentColor" opacity="0.1" stroke="none" />
                        </svg>
                    </div>
                    <div class="flex flex-col justify-center text-left">
                        <span class="font-bold tracking-tight text-slate-900 leading-none text-lg">Bus<span
                                class="text-cyan-400">Ticket</span></span>
                        <span
                            class="text-[8px] uppercase font-bold tracking-[0.2em] text-slate-500 leading-none mt-1">Nusa
                            Premium</span>
                    </div>
                </div>
                <div class="text-slate-500 text-sm text-center md:text-left">
                </div>
                <div class="flex gap-5 text-slate-600">
                    <a href="#" class="hover:text-blue-500 transition-colors cursor-pointer" aria-label="Facebook">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill-rule="evenodd"
                                d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"
                                clip-rule="evenodd" />
                        </svg>
                    </a>
                    <a href="#" class="hover:text-pink-500 transition-colors cursor-pointer" aria-label="Instagram">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill-rule="evenodd"
                                d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z"
                                clip-rule="evenodd" />
                        </svg>
                    </a>
                    <a href="#" class="hover:text-emerald-500 transition-colors cursor-pointer" aria-label="WhatsApp">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill-rule="evenodd"
                                d="M20.52 3.44A11.95 11.95 0 0 0 12.06 0a12 12 0 0 0-10.3 17.89L0 24l6.27-1.63a11.98 11.98 0 0 0 5.79 1.49h.01a12 12 0 0 0 12.06-12 11.95 11.95 0 0 0-3.61-8.42ZM12.06 19.83a9.98 9.98 0 0 1-5.1-1.39l-.37-.22-3.8.1.99-3.7-.24-.39a9.96 9.96 0 0 1 18.52 5.05A10.02 10.02 0 0 1 12.05 19.83ZM17.5 12.4c-.3-.15-1.78-.88-2.06-.98-.28-.1-.49-.15-.7.15s-.78.98-.95 1.18-.35.23-.65.08c-.3-.15-1.27-.47-2.42-1.5-.9-.8-1.5-1.8-1.68-2.1s-.02-.45.13-.6c.14-.14.3-.35.45-.53.15-.17.2-.3.3-.5.1-.2.05-.38-.02-.53-.08-.15-.7-1.7-.96-2.33-.25-.61-.51-.53-.7-.54l-.6-.01c-.22 0-.58.08-.88.4A2.7 2.7 0 0 0 5.1 8c0 1.63 1.16 3.2 1.32 3.42.15.2 2.33 3.56 5.65 5 1.06.46 1.88.74 2.53.94 1.05.34 2.01.29 2.76.18.84-.13 2.58-1.05 2.94-2.08.36-1.02.36-1.9.25-2.08-.1-.18-.38-.28-.68-.43Z"
                                clip-rule="evenodd" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Scroll Animation Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const nav = document.getElementById('main-nav');
            const mobileToggle = document.getElementById('mobile-menu-toggle');
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileContainer = document.getElementById('mobile-menu-container');
            const mobileClose = document.getElementById('mobile-menu-close');
            const mobileOverlay = document.getElementById('mobile-menu-overlay');

            // Navbar Glass effect on scroll
            window.addEventListener('scroll', () => {
                if (window.scrollY > 50) {
                    nav.classList.remove('navbar-transparent', 'border-transparent');
                    nav.classList.add('bg-white/90', 'backdrop-blur-xl', 'border-slate-200', 'shadow-2xl');
                } else {
                    nav.classList.add('navbar-transparent', 'border-transparent');
                    nav.classList.remove('bg-white/90', 'backdrop-blur-xl', 'border-slate-200', 'shadow-2xl');
                }
            });

            // Mobile Menu Logic
            const openMenu = () => {
                mobileMenu.classList.remove('hidden');
                setTimeout(() => {
                    mobileContainer.classList.remove('translate-x-full');
                }, 10);
                document.body.style.overflow = 'hidden';
            };

            const closeMenu = () => {
                mobileContainer.classList.add('translate-x-full');
                setTimeout(() => {
                    mobileMenu.classList.add('hidden');
                }, 500);
                document.body.style.overflow = 'auto';
            };

            mobileToggle.addEventListener('click', openMenu);
            mobileClose.addEventListener('click', closeMenu);
            mobileOverlay.addEventListener('click', closeMenu);

            // Reveal animations
            const reveals = document.querySelectorAll('.reveal');
            const revealOnScroll = () => {
                const windowHeight = window.innerHeight;
                reveals.forEach(reveal => {
                    const revealTop = reveal.getBoundingClientRect().top;
                    const revealPoint = 100;
                    if (revealTop < windowHeight - revealPoint) {
                        reveal.classList.add('active');
                    }
                });
            }
            window.addEventListener('scroll', revealOnScroll);
            revealOnScroll(); // Trigger immediately

            // Antigravity Particle System
            const initParticles = () => {
                const canvas = document.getElementById('particle-canvas');
                if (!canvas) return;
                const ctx = canvas.getContext('2d');
                let width = canvas.width = window.innerWidth;
                let height = canvas.height = window.innerHeight;
                let particles = [];
                let mousePos = { x: -1000, y: -1000 };

                window.addEventListener('mousemove', (e) => {
                    mousePos.x = e.clientX;
                    mousePos.y = e.clientY;
                });

                window.addEventListener('resize', () => {
                    width = canvas.width = window.innerWidth;
                    height = canvas.height = window.innerHeight;
                });

                class Particle {
                    constructor() {
                        this.x = Math.random() * width;
                        this.y = Math.random() * height;
                        this.vx = (Math.random() - 0.5) * 0.8;
                        this.vy = (Math.random() - 0.5) * 0.8;
                        this.radius = Math.random() * 2.5 + 1.5;
                        // Use elegant purple/blue tints - thickened for visibility
                        const colors = ['rgba(139, 92, 246, 0.8)', 'rgba(59, 130, 246, 0.8)', 'rgba(99, 102, 241, 0.8)'];
                        this.color = colors[Math.floor(Math.random() * colors.length)];
                    }
                    update() {
                        this.x += this.vx;
                        this.y += this.vy;

                        // Mouse interaction
                        const dx = this.x - mousePos.x;
                        const dy = this.y - mousePos.y;
                        const distance = Math.sqrt(dx * dx + dy * dy);
                        if (distance < 200) {
                            const force = (200 - distance) / 200;
                            this.x += dx * force * 0.05;
                            this.y += dy * force * 0.05;
                        }

                        if (this.x < 0 || this.x > width) this.vx = -this.vx;
                        if (this.y < 0 || this.y > height) this.vy = -this.vy;
                    }
                    draw() {
                        ctx.beginPath();
                        ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
                        ctx.fillStyle = this.color;
                        ctx.fill();
                    }
                }

                for (let i = 0; i < 70; i++) {
                    particles.push(new Particle());
                }

                const animate = () => {
                    ctx.clearRect(0, 0, width, height);
                    for (let i = 0; i < particles.length; i++) {
                        particles[i].update();
                        particles[i].draw();
                        // Draw connecting lines
                        for (let j = i; j < particles.length; j++) {
                            const dx = particles[i].x - particles[j].x;
                            const dy = particles[i].y - particles[j].y;
                            const distance = Math.sqrt(dx * dx + dy * dy);
                            if (distance < 150) {
                                ctx.beginPath();
                                ctx.strokeStyle = `rgba(139, 92, 246, ${0.4 * (1 - distance/150)})`;
                                ctx.lineWidth = 1.2;
                                ctx.moveTo(particles[i].x, particles[i].y);
                                ctx.lineTo(particles[j].x, particles[j].y);
                                ctx.stroke();
                            }
                        }
                    }
                    requestAnimationFrame(animate);
                };
                animate();
            };
            initParticles();

            // Advanced True Antigravity Mesh Logic
            const cursorGlow = document.getElementById('glow-inner');
            const glowWrapper = document.getElementById('cursor-glow');
            const blobs = [
                { el: document.getElementById('blob-1'), x: 0, y: 0, tx: 0, ty: 0, lerp: 0.02, offset: {x: -200, y: -200} },
                { el: document.getElementById('blob-2'), x: 0, y: 0, tx: 0, ty: 0, lerp: 0.015, offset: {x: 400, y: 200} },
                { el: document.getElementById('blob-3'), x: 0, y: 0, tx: 0, ty: 0, lerp: 0.01, offset: {x: -300, y: 500} },
                { el: document.getElementById('blob-4'), x: 0, y: 0, tx: 0, ty: 0, lerp: 0.025, offset: {x: 200, y: -300} }
            ];

            let mX = window.innerWidth / 2;
            let mY = window.innerHeight / 2;
            let tX = mX;
            let tY = mY;

            document.addEventListener('mousemove', (e) => {
                tX = e.clientX;
                tY = e.clientY;
                if (glowWrapper.classList.contains('opacity-0')) {
                    glowWrapper.classList.remove('opacity-0');
                    glowWrapper.classList.add('opacity-100');
                }
            });

            const updateMesh = () => {
                // Smooth spotlight
                mX += (tX - mX) * 0.08;
                mY += (tY - mY) * 0.08;
                cursorGlow.style.transform = `translate(${mX}px, ${mY}px) translate(-50%, -50%)`;

                // Organic blob movement
                const time = Date.now() * 0.001;
                blobs.forEach((blob, i) => {
                    // Floating base movement
                    const driftX = Math.sin(time * 0.5 + i) * 100;
                    const driftY = Math.cos(time * 0.4 + i) * 100;

                    // Follow cursor gently
                    blob.tx = tX + blob.offset.x + driftX;
                    blob.ty = tY + blob.offset.y + driftY;

                    blob.x += (blob.tx - blob.x) * blob.lerp;
                    blob.y += (blob.ty - blob.y) * blob.lerp;

                    blob.el.style.transform = `translate(${blob.x}px, ${blob.y}px)`;
                });

                requestAnimationFrame(updateMesh);
            };
            updateMesh();
        });
    </script>
    <!-- Modal Armada -->
    <div id="armadaModal"
        class="fixed inset-0 z-[100] hidden items-center justify-center p-4 sm:p-6 opacity-0 transition-opacity duration-300">
        <div class="absolute inset-0 bg-white/80 backdrop-blur-sm" onclick="closeArmadaModal()"></div>
        <div class="relative w-full max-w-5xl bg-white border border-slate-300 rounded-2xl shadow-2xl z-10 transform scale-95 transition-transform duration-300 flex flex-col max-h-[90vh]"
            id="armadaModalContainer">
            <div id="armadaModalContent" class="p-6 overflow-y-auto"></div>
        </div>
    </div>

    <!-- Armada Modal Script -->
    <script>
        const groupedBuses = {!! isset($groupedBuses) ? $groupedBuses->toJson() : '{}' !!};

        function openArmadaModal(type) {
            const modal = document.getElementById('armadaModal');
            const container = document.getElementById('armadaModalContainer');
            const content = document.getElementById('armadaModalContent');

            // Allow fallback classes if 'business' is empty
            let buses = groupedBuses[type] || [];
            if (type === 'business' && buses.length === 0) {
                buses = groupedBuses['standard'] || groupedBuses['vip'] || groupedBuses['economy'] || [];
            }

            let title = type === 'sleeper' ? 'Sleeper Class - Kabin Pribadi' :
                type === 'executive' ? 'Executive Class - Luxury Seating' :
                    'Business Class - Standard Plus';

            let html = `
                <div class="flex justify-between items-center mb-6 sticky top-0 bg-white z-10 pb-4 border-b border-slate-200">
                    <h3 class="text-2xl font-bold text-slate-900">${title}</h3>
                    <button onclick="closeArmadaModal()" class="text-slate-600 hover:text-slate-900 bg-slate-100 hover:bg-red-500 rounded-full p-2 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            `;

            if (buses.length === 0) {
                html += `<div class="text-center py-10 text-slate-600">Belum ada armada aktif untuk kelas ini.</div>`;
            } else {
                html += `<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 pb-6">`;
                buses.forEach(bus => {
                    let imgUrl = bus.image ? '/storage/' + bus.image : 'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?auto=format&fit=crop&q=80&w=400';
                    html += `
                        <div class="bg-slate-100 border border-slate-300 rounded-xl overflow-hidden flex flex-col hover:border-slate-500 transition-colors shadow-lg shadow-black/50">
                            <img src="${imgUrl}" class="w-full h-48 object-cover" alt="Foto ${bus.name}">
                            <div class="p-5 flex flex-col flex-1">
                                <h4 class="text-xl font-bold text-slate-900 mb-2">${bus.name}</h4>
                                <div class="flex flex-wrap gap-2 mb-4">
                                    <span class="px-2.5 py-1 bg-slate-200 text-slate-700 text-xs font-semibold rounded-md border border-slate-600">${bus.plate_number}</span>
                                    <span class="px-2.5 py-1 bg-blue-900/50 text-blue-300 text-xs font-semibold rounded-md border border-blue-800/50">${bus.total_seats} Kursi</span>
                                </div>
                                <div class="text-sm text-slate-600 mb-5 flex-1 break-words">
                                    <span class="block font-medium text-slate-700 mb-1">Fasilitas:</span>
                                    ${bus.facilities ? bus.facilities.replace(/\\n/g, '<br>') : 'Fasilitas standar tersedia.'}
                                </div>
                                <a href="/search" class="text-center w-full py-2.5 bg-blue-600/20 hover:bg-blue-600 text-blue-400 hover:text-slate-900 border border-blue-500/50 rounded-xl text-sm font-bold transition-all">Cari Jadwal Perjalanan</a>
                            </div>
                        </div>
                    `;
                });
                html += `</div>`;
            }

            content.innerHTML = html;
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            // trigger reflow
            void modal.offsetWidth;
            modal.classList.remove('opacity-0');
            container.classList.remove('scale-95');
            container.classList.add('scale-100');

            document.body.style.overflow = 'hidden';
        }

        function closeArmadaModal() {
            const modal = document.getElementById('armadaModal');
            const container = document.getElementById('armadaModalContainer');

            modal.classList.add('opacity-0');
            container.classList.remove('scale-100');
            container.classList.add('scale-95');

            setTimeout(() => {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }, 300);
        }
    </script>

    <!-- Back to Top Button -->
    <button id="backToTop"
        class="fixed bottom-8 right-8 z-[90] p-3.5 rounded-2xl bg-gradient-to-b from-blue-500 to-blue-700 text-slate-900 shadow-[0_0_20px_rgba(59,130,246,0.5)] border-t border-blue-400/50 opacity-0 translate-y-10 group transition-all duration-500 hover:shadow-[0_0_25px_rgba(34,211,238,0.6)] hover:-translate-y-1"
        style="pointer-events: none;" aria-label="Kembali ke atas">
        <svg class="w-6 h-6 transform group-hover:-translate-y-1 transition-transform duration-300 drop-shadow-md"
            fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" stroke-linecap="round"
            stroke-linejoin="round">
            <path d="M5 15l7-7 7 7" />
        </svg>
    </button>

    <script>
        // Back to Top Logic
        const backToTop = document.getElementById('backToTop');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 400) {
                backToTop.classList.remove('opacity-0', 'translate-y-10');
                backToTop.classList.add('opacity-100', 'translate-y-0');
                backToTop.style.pointerEvents = 'auto';
            } else {
                backToTop.classList.add('opacity-0', 'translate-y-10');
                backToTop.classList.remove('opacity-100', 'translate-y-0');
                backToTop.style.pointerEvents = 'none';
            }
        });
        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    </script>
</body>

</html>