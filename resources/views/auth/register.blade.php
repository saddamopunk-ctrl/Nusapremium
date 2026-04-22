@extends('layouts.app')

@section('title', 'Daftar Akun Baru')

@section('content')
<div class="min-h-[90vh] flex items-center justify-center px-4 py-12 sm:px-6 lg:px-8 relative overflow-hidden">
    {{-- Background Decoration --}}
    <div class="fixed inset-0 z-0 pointer-events-none">
        <div class="absolute -top-40 -right-40 w-[500px] h-[500px] bg-blue-600/20 rounded-full mix-blend-screen filter blur-[120px] animate-blob"></div>
        <div class="absolute top-40 -left-40 w-[500px] h-[500px] bg-indigo-600/20 rounded-full mix-blend-screen filter blur-[120px] animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-40 left-20 w-[600px] h-[600px] bg-emerald-600/10 rounded-full mix-blend-screen filter blur-[120px] animate-blob animation-delay-4000"></div>
    </div>

    <div class="w-full sm:max-w-xl space-y-6 bg-white backdrop-blur-3xl border border-slate-900/10 p-8 sm:p-10 rounded-[2.5rem] shadow-[0_20px_60px_rgba(0,0,0,0.6)] z-10 relative transition-all duration-300">
        
        {{-- Header Singkat --}}
        <div class="text-center">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-[1.5rem] bg-gradient-to-br from-emerald-600 to-teal-700 p-0.5 mb-6 shadow-2xl shadow-emerald-500/30">
                <div class="w-full h-full bg-white/90 rounded-[1.4rem] flex items-center justify-center text-4xl">📝</div>
            </div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tighter mb-2 leading-none">Buat Akun</h2>
            <p class="text-slate-600 font-bold uppercase tracking-[0.15em] text-[10px] opacity-80">Ayo mulai petualangan Anda hari ini</p>
        </div>

        {{-- Form Register Utama --}}
        <form class="mt-8 space-y-8" method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
            @csrf

            {{-- Avatar Upload & Personal Info --}}
            <div class="flex flex-col md:flex-row gap-8 items-center md:items-start border-b border-white/5 pb-8">
                <div class="flex flex-col items-center shrink-0">
                    <div class="relative w-24 h-24 mb-3 group cursor-pointer" onclick="document.getElementById('avatar').click()">
                        <div class="absolute inset-0 rounded-full bg-white/60 border-2 border-dashed border-slate-300 group-hover:border-emerald-500/80 transition-all flex flex-col items-center justify-center overflow-hidden shadow-inner group-hover:shadow-[0_0_40px_rgba(16,185,129,0.2)]">
                            <img id="avatar-preview" class="w-full h-full object-cover hidden scale-100 group-hover:scale-110 transition-transform duration-500" alt="Avatar Preview">
                            <div id="avatar-placeholder" class="flex flex-col items-center text-slate-600 group-hover:text-emerald-400 transition-colors">
                                <svg class="w-8 h-8 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <span class="text-[8px] font-black uppercase tracking-widest opacity-60">Upload</span>
                            </div>
                        </div>
                        <div class="absolute bottom-1 right-1 bg-emerald-600 rounded-full p-2 ring-4 ring-slate-900 shadow-xl group-hover:scale-110 group-hover:bg-emerald-500 transition-all duration-300">
                            <svg class="w-3 h-3 text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                        </div>
                    </div>
                    <input id="avatar" name="avatar" type="file" accept="image/*" class="hidden" onchange="previewAvatar(event)">
                    <label class="text-[9px] font-black text-emerald-400 uppercase tracking-[0.2em]">Foto Profil <span class="text-slate-600 capitalize font-medium ml-1">(Opsi)</span></label>
                    <x-input-error :messages="$errors->get('avatar')" class="mt-2 text-red-400 text-[10px] font-bold uppercase tracking-wider text-center" />
                </div>

                <div class="flex-1 w-full space-y-5">
                    {{-- Name --}}
                    <div class="group">
                        <label for="name" class="block text-[10px] font-black text-emerald-500 uppercase tracking-[0.25em] ml-2 mb-3">Nama Lengkap</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none group-focus-within:text-emerald-400 transition-all z-20">
                                <svg class="h-5 w-5 text-slate-600 group-focus-within:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            </div>
                            <input id="name" name="name" type="text" autocomplete="name" required autofocus value="{{ old('name') }}"
                                class="appearance-none block w-full pl-20 pr-6 py-4 bg-white/40 border border-slate-200 text-slate-900 rounded-2xl focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500/50 transition-all text-sm placeholder:text-slate-700 font-medium relative z-10"
                                placeholder="Ketik nama lengkap Anda">
                        </div>
                        <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-400 text-[10px] font-bold uppercase tracking-wider ml-2" />
                    </div>

                    {{-- WhatsApp --}}
                    <div class="group">
                        <label for="whatsapp" class="block text-[10px] font-black text-emerald-500 uppercase tracking-[0.25em] ml-2 mb-3">WhatsApp</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none group-focus-within:text-emerald-400 transition-all z-20">
                                <svg class="h-5 w-5 text-slate-600 group-focus-within:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                            </div>
                            <input id="whatsapp" name="whatsapp" type="text" autocomplete="tel" required value="{{ old('whatsapp') }}"
                                class="appearance-none block w-full pl-20 pr-6 py-4 bg-white/40 border border-slate-200 text-slate-900 rounded-2xl focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500/50 transition-all text-sm placeholder:text-slate-700 font-medium relative z-10"
                                placeholder="Contoh: 08123456789">
                        </div>
                        <x-input-error :messages="$errors->get('whatsapp')" class="mt-2 text-red-400 text-[10px] font-bold uppercase tracking-wider ml-2" />
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Email Address --}}
                <div class="group">
                    <label for="email" class="block text-[10px] font-black text-emerald-500 uppercase tracking-[0.25em] ml-2 mb-3">Email / Akun</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none group-focus-within:text-emerald-400 transition-all z-20">
                            <svg class="h-5 w-5 text-slate-600 group-focus-within:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" /></svg>
                        </div>
                        <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}"
                            class="appearance-none block w-full pl-20 pr-4 py-4 bg-white/40 border border-slate-200 text-slate-900 rounded-2xl focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500/50 transition-all text-sm placeholder:text-slate-700 font-medium relative z-10"
                            placeholder="nama@email.com">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400 text-[10px] font-bold uppercase tracking-wider ml-2" />
                </div>

                {{-- Password Section --}}
                <div class="group">
                    <label for="password" class="block text-[10px] font-black text-emerald-500 uppercase tracking-[0.25em] ml-2 mb-3">Kata Sandi</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none group-focus-within:text-emerald-400 transition-all z-20">
                            <svg class="h-5 w-5 text-slate-600 group-focus-within:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                        </div>
                        <input id="password" name="password" type="password" autocomplete="new-password" required
                            class="appearance-none block w-full pl-20 pr-10 py-4 bg-white/40 border border-slate-200 text-slate-900 rounded-2xl focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500/50 transition-all text-sm placeholder:text-slate-700 font-medium relative z-10"
                            placeholder="••••••••">
                        <button type="button" onclick="togglePassword('password', 'eye-password', 'eye-slash-password')" class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-500 hover:text-slate-900 transition-colors focus:outline-none z-20">
                            <svg id="eye-password" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                            <svg id="eye-slash-password" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400 text-[10px] font-bold uppercase tracking-wider ml-2" />
                </div>
            </div>

            {{-- Confirm Password --}}
            <div class="group">
                <label for="password_confirmation" class="block text-[10px] font-black text-emerald-500 uppercase tracking-[0.25em] ml-2 mb-3">Konfirmasi Sandi</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none group-focus-within:text-emerald-400 transition-all z-20">
                        <svg class="h-5 w-5 text-slate-600 group-focus-within:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                    </div>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required
                        class="appearance-none block w-full pl-20 pr-10 py-4 bg-white/40 border border-slate-200 text-slate-900 rounded-2xl focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500/50 transition-all text-sm placeholder:text-slate-700 font-medium relative z-10"
                        placeholder="Ulangi kata sandi Anda">
                </div>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-400 text-[10px] font-bold uppercase tracking-wider ml-2" />
            </div>

            <div class="mt-8 flex flex-col gap-3">
                <button type="submit"
                    class="group relative w-full flex justify-center py-4 px-6 border border-transparent text-xs font-black uppercase tracking-[0.2em] rounded-2xl text-slate-900 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-slate-950 focus:ring-emerald-500 active:scale-[0.98] transition-all shadow-2xl shadow-emerald-600/30">
                    Daftar Sekarang
                </button>
                <a href="{{ url('/') }}"
                    class="w-full text-center py-3.5 px-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-500 hover:text-slate-900 transition-all bg-white/40 hover:bg-white border border-slate-200 rounded-2xl active:scale-[0.98]">
                    Batalkan
                </a>
            </div>
            
            <p class="text-center text-[10px] text-slate-500 font-bold uppercase tracking-wider pt-2 pb-2">
                Sudah terdaftar? 
                <a href="{{ route('login') }}" class="text-emerald-400 hover:text-slate-900 ml-2 font-black transition-all border-b border-blue-400/20 hover:border-white">Masuk di sini</a>
            </p>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function previewAvatar(event) {
        const input = event.target;
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('avatar-preview');
                const placeholder = document.getElementById('avatar-placeholder');
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
                // Animation effect
                preview.classList.add('animate-in', 'fade-in', 'zoom-in', 'duration-500');
            }
            reader.readAsDataURL(input.files[0]);
        }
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
    /* Custom Animations for gradient blobs */
    @keyframes blob {
        0% { transform: translate(0px, 0px) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
        100% { transform: translate(0px, 0px) scale(1); }
    }
    .animate-blob {
        animation: blob 7s infinite;
    }
    .animation-delay-2000 {
        animation-delay: 2s;
    }
    .animation-delay-4000 {
        animation-delay: 4s;
    }
</style>
@endpush
