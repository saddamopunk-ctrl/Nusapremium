@extends('layouts.app')

@section('title', 'Masuk ke Akun Anda')

@section('content')
<div class="min-h-[90vh] flex items-center justify-center px-4 py-12 sm:px-6 lg:px-8 relative overflow-hidden">
    {{-- Background Decoration --}}
    <div class="fixed inset-0 z-0 pointer-events-none">
        <div class="absolute -top-40 -right-40 w-[500px] h-[500px] bg-blue-600/15 rounded-full mix-blend-screen filter blur-[120px] animate-blob"></div>
        <div class="absolute top-40 -left-40 w-[500px] h-[500px] bg-indigo-600/15 rounded-full mix-blend-screen filter blur-[120px] animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-40 left-20 w-[600px] h-[600px] bg-purple-600/8 rounded-full mix-blend-screen filter blur-[120px] animate-blob animation-delay-4000"></div>
    </div>

    <div class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-2 gap-0 z-10 relative">
        
        {{-- Left Panel: Branding & Illustration --}}
        <div class="hidden lg:flex flex-col justify-center items-center bg-gradient-to-br from-blue-600/10 to-indigo-600/10 backdrop-blur-3xl border border-white/[0.06] rounded-l-[2.5rem] p-12 relative overflow-hidden">
            {{-- Decorative elements --}}
            <div class="absolute inset-0 pointer-events-none">
                <div class="absolute top-10 right-10 w-32 h-32 border border-white/[0.04] rounded-full"></div>
                <div class="absolute top-14 right-14 w-24 h-24 border border-white/[0.04] rounded-full"></div>
                <div class="absolute bottom-10 left-10 w-20 h-20 border border-white/[0.04] rounded-full"></div>
                <div class="absolute -bottom-10 -right-10 w-48 h-48 bg-blue-600/8 rounded-full blur-3xl"></div>
                <div class="absolute -top-10 -left-10 w-40 h-40 bg-indigo-600/8 rounded-full blur-3xl"></div>
            </div>

            <div class="relative z-10 text-center space-y-8">
                {{-- Bus illustration --}}
                <div class="relative mx-auto w-40 h-40">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-500/20 to-indigo-500/20 rounded-full blur-2xl animate-pulse"></div>
                    <div class="relative w-full h-full rounded-full bg-white/80 border border-white/[0.06] flex items-center justify-center">
                        <svg class="w-20 h-20 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 17h.01M16 17h.01M4 12h16M4 8h16M7 4h10a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z"/>
                            <circle cx="8" cy="17" r="1.5" fill="currentColor" opacity="0.5"/>
                            <circle cx="16" cy="17" r="1.5" fill="currentColor" opacity="0.5"/>
                        </svg>
                    </div>
                </div>

                <div>
                    <h1 class="text-3xl font-black text-slate-900 tracking-tight mb-3">TicketBus<span class="text-blue-400">Nusa</span></h1>
                    <p class="text-slate-600 text-sm leading-relaxed max-w-xs mx-auto">Platform pemesanan tiket bus premium dengan rute terlengkap di Nusantara</p>
                </div>

                {{-- Feature badges --}}
                <div class="flex flex-col gap-3 mt-6">
                    <div class="flex items-center gap-3 bg-white/[0.03] border border-white/[0.05] rounded-xl px-4 py-3">
                        <div class="w-8 h-8 rounded-lg bg-blue-500/15 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div class="text-left">
                            <p class="text-xs font-bold text-slate-900">Pembayaran Aman</p>
                            <p class="text-[10px] text-slate-500">Terenkripsi & terlindungi</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 bg-white/[0.03] border border-white/[0.05] rounded-xl px-4 py-3">
                        <div class="w-8 h-8 rounded-lg bg-emerald-500/15 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div class="text-left">
                            <p class="text-xs font-bold text-slate-900">Booking Real-time</p>
                            <p class="text-[10px] text-slate-500">Jadwal selalu up-to-date</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 bg-white/[0.03] border border-white/[0.05] rounded-xl px-4 py-3">
                        <div class="w-8 h-8 rounded-lg bg-purple-500/15 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <div class="text-left">
                            <p class="text-xs font-bold text-slate-900">E-Ticket via WhatsApp</p>
                            <p class="text-[10px] text-slate-500">Langsung ke HP Anda</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Panel: Login Form --}}
        <div class="bg-white/80 backdrop-blur-3xl border border-white/[0.08] lg:border-l-0 p-8 sm:p-10 rounded-[2.5rem] lg:rounded-l-none lg:rounded-r-[2.5rem] shadow-[0_20px_60px_rgba(0,0,0,0.5)] relative overflow-hidden">
            {{-- Subtle glow --}}
            <div class="absolute -top-16 -right-16 w-32 h-32 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative z-10">
                {{-- Header --}}
                <div class="text-center lg:text-left mb-8">
                    {{-- Mobile only: logo --}}
                    <div class="lg:hidden flex justify-center mb-5">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-600 flex items-center justify-center shadow-lg shadow-blue-500/30">
                            <svg class="w-7 h-7 text-slate-900" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 17h.01M16 17h.01M4 12h16M4 8h16M7 4h10a2 2 0 012 2v10a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z"/>
                            </svg>
                        </div>
                    </div>
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight mb-1.5">Selamat Datang</h2>
                    <p class="text-slate-500 text-xs font-medium">Masuk untuk melanjutkan perjalanan Anda</p>
                </div>

                {{-- Session Status --}}
                <x-auth-session-status class="mb-4" :status="session('status')" />

                {{-- Form --}}
                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    {{-- Email --}}
                    <div class="group">
                        <label for="email" class="block text-[10px] font-bold text-slate-600 uppercase tracking-wider ml-1 mb-2">Email / Akun</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none z-20">
                                <svg class="h-4.5 w-4.5 text-slate-600 group-focus-within:text-blue-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                            </div>
                            <input id="email" name="email" type="email" autocomplete="email" required autofocus value="{{ old('email') }}"
                                class="w-full pl-12 pr-4 py-3.5 bg-white/50 border border-slate-200/80 text-slate-900 rounded-xl text-sm placeholder:text-slate-700 font-medium focus:outline-none focus:ring-2 focus:ring-blue-500/25 focus:border-blue-500/40 transition-all"
                                placeholder="nama@email.com">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-red-400 text-[10px] font-bold ml-1" />
                    </div>

                    {{-- Password --}}
                    <div class="group">
                        <label for="password" class="block text-[10px] font-bold text-slate-600 uppercase tracking-wider ml-1 mb-2">Kata Sandi</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none z-20">
                                <svg class="h-4.5 w-4.5 text-slate-600 group-focus-within:text-blue-400 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </div>
                            <input id="password" name="password" type="password" autocomplete="current-password" required
                                class="w-full pl-12 pr-12 py-3.5 bg-white/50 border border-slate-200/80 text-slate-900 rounded-xl text-sm placeholder:text-slate-700 font-medium focus:outline-none focus:ring-2 focus:ring-blue-500/25 focus:border-blue-500/40 transition-all"
                                placeholder="••••••••">
                            <button type="button" onclick="togglePassword('password', 'eye-password', 'eye-slash-password')" 
                                class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-600 hover:text-blue-400 transition-colors z-20 group/eye">
                                <svg id="eye-password" class="h-4 w-4 transition-transform group-hover/eye:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg id="eye-slash-password" class="h-4 w-4 hidden transition-transform group-hover/eye:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-red-400 text-[10px] font-bold ml-1" />
                    </div>

                    {{-- Remember & Forgot --}}
                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2 cursor-pointer group">
                            <input id="remember_me" name="remember" type="checkbox"
                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-slate-300 bg-white rounded transition-all cursor-pointer">
                            <span class="text-xs text-slate-500 group-hover:text-slate-700 transition-colors font-medium">Ingat saya</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs font-semibold text-blue-400 hover:text-blue-300 transition-colors">
                                Lupa sandi?
                            </a>
                        @endif
                    </div>

                    {{-- Submit --}}
                    <button type="submit"
                        class="w-full py-3.5 text-sm font-bold rounded-xl text-slate-900 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 active:scale-[0.98] transition-all shadow-lg shadow-blue-600/25 hover:shadow-blue-600/40 flex items-center justify-center gap-2">
                        <span>Masuk ke Sistem</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </button>
                    
                    <p class="text-center text-xs text-slate-500 font-medium">
                        Belum punya akun? 
                        <a href="{{ route('register') }}" class="text-blue-400 hover:text-blue-300 font-semibold transition-colors ml-1">Daftar Sekarang</a>
                    </p>
                </form>

                {{-- Assistance & Quick Access --}}
                <div class="mt-8 pt-6 border-t border-white/[0.05] relative">
                    <span class="absolute -top-2.5 left-1/2 -translate-x-1/2 bg-white px-3 text-[9px] text-slate-600 font-bold uppercase tracking-wider whitespace-nowrap">Bantuan & Akses Cepat</span>
                    
                    {{-- WhatsApp Booking Option --}}
                    <a href="https://wa.me/6282338346184?text={{ urlencode('Halo Admin BusTicket Nusa, saya butuh bantuan untuk memesan tiket bus secara manual.') }}"
                       target="_blank" rel="noopener noreferrer"
                       class="w-full flex items-center justify-center gap-2 py-3.5 mb-4 bg-emerald-500/10 hover:bg-emerald-500/20 text-emerald-400 hover:text-emerald-300 border border-emerald-500/30 rounded-xl font-bold transition-all shadow-lg shadow-emerald-500/10 active:scale-[0.98]">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.52 3.44A11.95 11.95 0 0 0 12.06 0a12 12 0 0 0-10.3 17.89L0 24l6.27-1.63a11.98 11.98 0 0 0 5.79 1.49h.01a12 12 0 0 0 12.06-12 11.95 11.95 0 0 0-3.61-8.42ZM12.06 19.83a9.98 9.98 0 0 1-5.1-1.39l-.37-.22-3.8.1.99-3.7-.24-.39a9.96 9.96 0 0 1 18.52 5.05A10.02 10.02 0 0 1 12.05 19.83ZM17.5 12.4c-.3-.15-1.78-.88-2.06-.98-.28-.1-.49-.15-.7.15s-.78.98-.95 1.18-.35.23-.65.08c-.3-.15-1.27-.47-2.42-1.5-.9-.8-1.5-1.8-1.68-2.1s-.02-.45.13-.6c.14-.14.3-.35.45-.53.15-.17.2-.3.3-.5.1-.2.05-.38-.02-.53-.08-.15-.7-1.7-.96-2.33-.25-.61-.51-.53-.7-.54l-.6-.01c-.22 0-.58.08-.88.4A2.7 2.7 0 0 0 5.1 8c0 1.63 1.16 3.2 1.32 3.42.15.2 2.33 3.56 5.65 5 1.06.46 1.88.74 2.53.94 1.05.34 2.01.29 2.76.18.84-.13 2.58-1.05 2.94-2.08.36-1.02.36-1.9.25-2.08-.1-.18-.38-.28-.68-.43Z"/></svg>
                        Pesan Tiket via WhatsApp
                    </a>

                    <div class="grid grid-cols-2 gap-2.5">
                        <button type="button" onclick="fillLogin('user@busticket.com', 'password')"
                            class="group flex items-center gap-3 py-3 px-4 bg-white/30 hover:bg-blue-500/8 border border-slate-200/60 hover:border-blue-500/25 rounded-xl transition-all duration-300">
                            <div class="w-9 h-9 rounded-lg bg-blue-500/10 border border-blue-500/15 flex items-center justify-center shrink-0 group-hover:bg-blue-500/20 transition-colors">
                                <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                            <div class="text-left">
                                <p class="text-[11px] font-bold text-slate-700 group-hover:text-blue-300 transition-colors leading-tight">Penumpang</p>
                                <p class="text-[9px] text-slate-600 leading-tight">Demo User</p>
                            </div>
                        </button>
                        <button type="button" onclick="fillLogin('admin@busticket.com', 'password')"
                            class="group flex items-center gap-3 py-3 px-4 bg-white/30 hover:bg-indigo-500/8 border border-slate-200/60 hover:border-indigo-500/25 rounded-xl transition-all duration-300">
                            <div class="w-9 h-9 rounded-lg bg-indigo-500/10 border border-indigo-500/15 flex items-center justify-center shrink-0 group-hover:bg-indigo-500/20 transition-colors">
                                <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div class="text-left">
                                <p class="text-[11px] font-bold text-slate-700 group-hover:text-indigo-300 transition-colors leading-tight">Admin</p>
                                <p class="text-[9px] text-slate-600 leading-tight">Kendali Sistem</p>
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function fillLogin(email, password) {
        const emailInput = document.getElementById('email');
        const passInput = document.getElementById('password');
        emailInput.value = email;
        passInput.value = password;
        // Pulse feedback
        [emailInput, passInput].forEach(el => {
            el.style.transition = 'all 0.3s';
            el.style.borderColor = 'rgba(59, 130, 246, 0.5)';
            el.style.boxShadow = '0 0 0 3px rgba(59, 130, 246, 0.15)';
            setTimeout(() => {
                el.style.borderColor = '';
                el.style.boxShadow = '';
            }, 800);
        });
    }

    function togglePassword(inputId, eyeId, eyeSlashId) {
        const input = document.getElementById(inputId);
        const eye = document.getElementById(eyeId);
        const eyeSlash = document.getElementById(eyeSlashId);
        if (input.type === 'password') {
            input.type = 'text';
            eye.classList.add('hidden');
            eyeSlash.classList.remove('hidden');
        } else {
            input.type = 'password';
            eye.classList.remove('hidden');
            eyeSlash.classList.add('hidden');
        }
    }
</script>

<style>
    @keyframes blob {
        0% { transform: translate(0px, 0px) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
        100% { transform: translate(0px, 0px) scale(1); }
    }
    .animate-blob { animation: blob 7s infinite; }
    .animation-delay-2000 { animation-delay: 2s; }
    .animation-delay-4000 { animation-delay: 4s; }
</style>
@endpush
