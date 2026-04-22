@extends('layouts.app')

@section('title', 'Lupa Sandi — Nusa Premium Transport')

@section('content')
    <div class="min-h-screen flex items-center justify-center px-4 py-20 relative overflow-hidden bg-slate-50/50">
        {{-- Animated Background Blobs --}}
        <div class="fixed inset-0 z-0 pointer-events-none">
            <div
                class="absolute -top-40 -right-40 w-[500px] h-[500px] bg-blue-600/10 rounded-full mix-blend-screen filter blur-[120px] animate-blob">
            </div>
            <div
                class="absolute top-40 -left-40 w-[500px] h-[500px] bg-indigo-600/10 rounded-full mix-blend-screen filter blur-[120px] animate-blob animation-delay-2000">
            </div>
        </div>

        <div
            class="w-full sm:max-w-md bg-white/90 backdrop-blur-3xl border border-white/40 p-10 sm:p-14 rounded-[3.5rem] shadow-[0_30px_120px_-20px_rgba(0,0,0,0.18)] z-10 relative group hover:border-blue-500/30 transition-all duration-700">
            {{-- Header Section --}}
            <div class="text-center mb-10 relative">
                {{-- Glowing Icon Container --}}
                <div class="relative inline-flex items-center justify-center w-24 h-24 mb-6">
                    <div class="absolute inset-0 bg-blue-500/20 blur-2xl rounded-full animate-pulse"></div>
                    <div
                        class="relative w-full h-full rounded-[2rem] bg-gradient-to-br from-blue-600/10 to-indigo-700/10 border border-blue-500/20 flex items-center justify-center shadow-inner group-hover:scale-110 transition-transform duration-500">
                        <svg class="w-10 h-10 text-blue-500 drop-shadow-[0_0_15px_rgba(59,130,246,0.3)]" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                </div>

                <h2 class="text-3xl font-black text-slate-900 tracking-tighter mb-3 leading-none">Lupa Sandi?</h2>
                <p class="text-slate-500 font-medium text-[11px] leading-relaxed max-w-[260px] mx-auto opacity-80">
                    Masukkan nomor WhatsApp terdaftar untuk menerima tautan pemulihan akun Anda.
                </p>
            </div>

            {{-- Session Status --}}
            @if(session('status'))
                <div
                    class="mb-8 text-blue-600 text-[10px] font-black uppercase tracking-widest bg-blue-500/5 p-4 rounded-2xl border border-blue-500/10 text-center animate-fadeIn">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Recovery Form --}}
            <form method="POST" action="{{ route('password.email') }}" class="space-y-8">
                @csrf

                {{-- WhatsApp Field --}}
                <div class="group/field relative">
                    <label for="whatsapp"
                        class="block text-[10px] font-bold text-slate-400 uppercase tracking-[0.25em] ml-2 mb-3 group-focus-within/field:text-blue-500 transition-colors">Nomor
                        WhatsApp</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-7 flex items-center pointer-events-none z-20">
                            <svg class="w-5 h-5 text-slate-300 group-focus-within/field:text-blue-500 transition-all group-focus-within/field:scale-110"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <input id="whatsapp" name="whatsapp" type="tel" autofocus required value="{{ old('whatsapp') }}"
                            class="appearance-none block w-full pl-16 pr-6 py-5 bg-slate-50/30 border border-slate-200 text-slate-900 rounded-2xl focus:outline-none focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500/40 transition-all text-sm placeholder:text-slate-400 font-bold tracking-wide relative z-10"
                            placeholder="Contoh: 08123456789">
                    </div>
                    <x-input-error :messages="$errors->get('whatsapp')"
                        class="mt-2 text-red-500 text-[10px] font-bold tracking-tight ml-2 animate-shake" />
                </div>

                <div class="flex flex-col gap-5 pt-2">
                    {{-- Submit Button with Shine effect --}}
                    <button type="submit"
                        class="group/btn relative w-full flex justify-center py-5 px-8 rounded-2xl text-[12px] font-black uppercase tracking-[0.25em] text-white bg-gradient-to-br from-blue-600 to-indigo-700 hover:from-blue-500 hover:to-indigo-600 active:scale-[0.98] transition-all duration-500 shadow-[0_20px_40px_-10px_rgba(59,130,246,0.5)] overflow-hidden border border-white/10">
                        <span class="relative z-10 flex items-center gap-2">
                            <span class="text-white">Kirim ke WhatsApp</span>
                            <svg class="w-4 h-4 text-white group-hover/btn:translate-x-1 transition-transform" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                    d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </span>
                        <div
                            class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/20 to-white/0 -translate-x-full group-hover/btn:translate-x-full transition-transform duration-1000">
                        </div>
                    </button>

                    {{-- Back Link --}}
                    <a href="{{ route('login') }}"
                        class="w-full text-center py-4 text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400 hover:text-slate-900 transition-all bg-slate-50/50 hover:bg-white border border-slate-200/60 rounded-2xl active:scale-[0.98]">
                        Kembali ke Login
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <style>
        @keyframes blob {

            0%,
            100% {
                transform: translate(0, 0) scale(1);
            }

            33% {
                transform: translate(40px, -50px) scale(1.1);
            }

            66% {
                transform: translate(-30px, 30px) scale(0.9);
            }
        }

        .animate-blob {
            animation: blob 15s infinite cubic-bezier(0.4, 0, 0.2, 1);
        }

        .animation-delay-2000 {
            animation-delay: 2s;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.6s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-4px);
            }

            75% {
                transform: translateX(4px);
            }
        }

        .animate-shake {
            animation: shake 0.4s ease-in-out;
        }
    </style>
@endpush