@extends('layouts.app')

@section('title', __('Cari Tiket Bus'))
@section('meta_description', 'Cari dan pesan tiket bus dengan mudah. Pilih rute, tanggal, dan kursi favorit Anda.')

@section('content')
@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">
<style>
    .flatpickr-calendar {
        background: #0f172a;
        border: 1px solid #1e293b;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5), 0 10px 10px -5px rgba(0, 0, 0, 0.2);
        z-index: 999999 !important;
    }
    .flatpickr-day.selected {
        background-color: #2563eb !important;
        border-color: #2563eb !important;
    }
</style>
@endpush
<style>
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #475569; border-radius: 20px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background-color: #64748b; }
    .city-dropdown { scrollbar-gutter: stable; }
</style>
<div x-data="{ zoomOpen: false, zoomImage: '', zoomAlt: '' }" class="max-w-7xl mx-auto px-4 pt-32 pb-12 md:pt-36 md:pb-16">
    @if(auth()->check() && auth()->user()->isAdmin())
        <a href="{{ route('admin.dashboard') }}" class="text-blue-400 hover:text-blue-300 transition-all flex items-center gap-2 mb-6 group font-medium w-fit">
            <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"></path>
            </svg>
            Kembali ke Dashboard Admin
        </a>
    @endif

    {{-- ─── Hero search card ────────────────────────────────────────── --}}
    <div class="relative bg-white backdrop-blur-3xl border border-slate-900/10 rounded-[2.5rem] p-8 md:p-12 mb-12 shadow-2xl overflow-visible group">
        {{-- Background Blobs (overflow-hidden wrapper so blobs don't leak but dropdowns can) --}}
        <div class="absolute inset-0 rounded-[2.5rem] overflow-hidden pointer-events-none">
            <div class="absolute -top-24 -right-24 w-64 h-64 bg-blue-600/10 rounded-full blur-3xl group-hover:bg-blue-600/20 transition-colors duration-700"></div>
            <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-indigo-600/10 rounded-full blur-3xl group-hover:bg-indigo-600/20 transition-colors duration-700"></div>
        </div>
        
        <div class="relative z-10">
            <div class="mb-10 text-center md:text-left">
                <h1 class="text-4xl md:text-6xl font-black text-slate-900 tracking-tighter mb-4 leading-[1.1]">
                    {{ __('Mau Pergi Ke Mana') }}<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-400">{{ __('Hari Ini?') }}</span>
                </h1>
                <p class="text-slate-600 font-medium max-w-2xl text-lg">{{ __('Pilih rute terbaik, nikmati fasilitas premium, dan dapatkan harga termurah hanya di BusTicket Nusa.') }}</p>
            </div>

            <form method="GET" action="{{ route('search.index') }}" x-data="searchForm()" 
                  class="flex flex-col lg:flex-row bg-white/95 backdrop-blur-3xl border border-slate-200 rounded-3xl lg:rounded-[3rem] p-3 shadow-[0_20px_50px_rgba(0,0,0,0.08)] items-stretch relative gap-2 lg:gap-0 mt-8">
                
                {{-- Asal --}}
                <div class="flex-1 px-4 lg:px-6 py-3 lg:py-2 hover:bg-white/5 rounded-2xl lg:rounded-l-[2.5rem] lg:rounded-r-2xl transition-colors cursor-pointer group relative" x-data="{ open: false, search: '{{ request('origin') }}', inputEl: null }" @click.away="open = false" x-init="inputEl = $refs.originInput">
                    <label class="block text-[10px] font-black text-blue-400 uppercase tracking-widest mb-1.5 ml-1">{{ __('Asal Keberangkatan') }}</label>
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-slate-500 group-focus-within:text-blue-400 transition-colors shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <input type="text" x-model="search" x-ref="originInput"
                               @focus="open = true; $nextTick(() => $refs.originInput.select())"
                               @input="open = true"
                               @keydown.escape="open = false"
                               @keydown.tab="open = false"
                               placeholder="{{ __('Cari kota asal...') }}"
                               autocomplete="off"
                               class="bg-transparent border-none focus:ring-0 text-slate-900 font-bold text-base md:text-lg p-0 w-full placeholder:text-slate-600 outline-none placeholder:font-medium text-ellipsis overflow-hidden whitespace-nowrap">
                        
                        {{-- Clear button --}}
                        <button type="button" x-show="search.length > 0" x-cloak
                                @click="search = ''; origin = ''; $refs.originInput.focus()"
                                class="text-slate-500 hover:text-slate-900 transition-colors shrink-0 p-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    <input type="hidden" name="origin" x-model="origin" required>

                    {{-- Dropdown --}}
                    <div x-show="open" x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-2"
                         class="absolute left-0 right-0 top-[110%] bg-white/98 backdrop-blur-3xl border border-slate-900/10 rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.5)] z-[60] overflow-hidden">
                        {{-- Search count header --}}
                        <div class="px-4 py-2 border-b border-slate-200/50 flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">
                                <span x-text="filteredCities(search, destination).length" class="text-blue-400"></span> kota ditemukan

                            <span x-show="search.length > 0" class="text-[10px] text-slate-600">Ketik untuk filter...</span>
                        </div>
                        <div class="max-h-72 overflow-y-auto custom-scrollbar city-dropdown pb-2">
                            <template x-for="city in filteredCities(search, destination)" :key="city">
                                <button type="button" @click="origin = city; search = city; open = false;"
                                        class="w-full px-5 py-2.5 text-left hover:bg-blue-500/10 flex items-center justify-between transition-colors group/item">
                                    <div class="flex flex-col">
                                        <span x-text="city" class="text-sm font-bold text-slate-900 group-hover/item:text-blue-300 transition-colors"></span>
                                        <span x-text="citiesData[city]?.provinsi" class="text-[10px] text-slate-500"></span>
                                    </div>
                                    <span class="text-[9px] font-black uppercase tracking-widest px-2 py-0.5 rounded-md bg-slate-50 text-slate-600 border border-slate-300" x-text="citiesData[city]?.type"></span>
                                </button>
                            </template>
                            <div x-show="filteredCities(search, destination).length === 0" class="px-5 py-6 text-center">
                                <p class="text-slate-500 text-sm">{{ __('Kota tidak ditemukan') }}</p>
                                <p class="text-slate-600 text-xs mt-1">{{ __('Coba kata kunci lain') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Divider Desktop --}}
                <div class="hidden lg:block w-px bg-slate-200 my-4 mx-1"></div>

                {{-- Tujuan --}}
                <div class="flex-1 px-4 lg:px-6 py-3 lg:py-2 hover:bg-white/5 rounded-2xl transition-colors cursor-pointer group relative" x-data="{ open: false, search: '{{ request('destination') }}', inputEl: null }" @click.away="open = false" x-init="inputEl = $refs.destInput">
                    <label class="block text-[10px] font-black text-blue-400 uppercase tracking-widest mb-1.5 ml-1">{{ __('Kota Tujuan') }}</label>
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-slate-500 group-focus-within:text-blue-400 transition-colors shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"/></svg>
                        <input type="text" x-model="search" x-ref="destInput"
                               @focus="open = true; $nextTick(() => $refs.destInput.select())"
                               @input="open = true"
                               @keydown.escape="open = false"
                               @keydown.tab="open = false"
                               placeholder="{{ __('Cari kota tujuan...') }}"
                               autocomplete="off"
                               class="bg-transparent border-none focus:ring-0 text-slate-900 font-black text-base md:text-xl p-0 w-full placeholder:text-slate-600 outline-none placeholder:font-bold text-ellipsis overflow-hidden whitespace-nowrap transition-all focus:placeholder:opacity-0">
                        
                        {{-- Clear button --}}
                        <button type="button" x-show="search.length > 0" x-cloak
                                @click="search = ''; destination = ''; $refs.destInput.focus()"
                                class="text-slate-500 hover:text-slate-900 transition-colors shrink-0 p-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    <input type="hidden" name="destination" x-model="destination" required>

                    {{-- Dropdown --}}
                    <div x-show="open" x-cloak
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 -translate-y-2"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-2"
                         class="absolute left-0 right-0 top-[110%] bg-white/98 backdrop-blur-3xl border border-slate-900/10 rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.5)] z-[50] overflow-hidden">
                        {{-- Search count header --}}
                        <div class="px-4 py-2 border-b border-slate-200/50 flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">
                                <span x-text="filteredCities(search, origin).length" class="text-blue-400"></span> kota ditemukan

                            <span x-show="search.length > 0" class="text-[10px] text-slate-600">Ketik untuk filter...</span>
                        </div>
                        <div class="max-h-72 overflow-y-auto custom-scrollbar city-dropdown pb-2">
                            <template x-for="city in filteredCities(search, origin)" :key="city">
                                <button type="button" @click="destination = city; search = city; open = false;"
                                        class="w-full px-5 py-2.5 text-left hover:bg-blue-500/10 flex items-center justify-between transition-colors group/item">
                                    <div class="flex flex-col">
                                        <span x-text="city" class="text-sm font-bold text-slate-900 group-hover/item:text-blue-300 transition-colors"></span>
                                        <span x-text="citiesData[city]?.provinsi" class="text-[10px] text-slate-500"></span>
                                    </div>
                                    <span class="text-[9px] font-black uppercase tracking-widest px-2 py-0.5 rounded-md bg-slate-50 text-slate-600 border border-slate-300" x-text="citiesData[city]?.type"></span>
                                </button>
                            </template>
                            <div x-show="filteredCities(search, origin).length === 0" class="px-5 py-6 text-center">
                                <p class="text-slate-500 text-sm">Kota tidak ditemukan</p>
                                <p class="text-slate-600 text-xs mt-1">Coba kata kunci lain</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Divider Desktop --}}
                <div class="hidden lg:block w-px bg-slate-200 my-4 mx-1"></div>

                {{-- Tanggal --}}
                <div class="flex-1 px-4 lg:px-6 py-3 lg:py-2 hover:bg-white/5 rounded-2xl lg:rounded-none transition-colors cursor-pointer group">
                    <label class="block text-[10px] font-black text-blue-400 uppercase tracking-widest mb-1.5 ml-1">{{ __('Waktu Berangkat') }}</label>
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-slate-500 group-focus-within:text-blue-400 transition-colors shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <input type="text" name="date" id="date" required
                               x-init="flatpickr($el, { minDate: 'today', dateFormat: 'Y-m-d', defaultDate: '{{ request('date', date('Y-m-d')) }}' })"
                               placeholder="{{ __('Pilih Tanggal Berangkat...') }}"
                               class="bg-transparent border-none focus:ring-0 text-slate-900 font-black text-base md:text-xl p-0 w-full placeholder:text-slate-600 outline-none placeholder:font-bold cursor-pointer text-ellipsis overflow-hidden whitespace-nowrap">
                    </div>
                </div>

                {{-- Submit --}}
                <div class="mt-2 lg:mt-0 lg:ml-2">
                    <button type="submit"
                            class="w-full lg:w-auto h-full px-8 py-4 lg:py-0 min-h-[60px] bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 active:scale-95 text-slate-900 font-black rounded-2xl lg:rounded-[2.5rem] transition-all shadow-[0_0_20px_rgba(37,99,235,0.3)] shadow-blue-500/20 flex items-center justify-center gap-2 group/btn">
                        <svg class="w-5 h-5 group-hover/btn:animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <span>{{ __('Cari') }}</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ─── Hasil Pencarian ─────────────────────────────────────────── --}}
    @if(request()->filled('origin'))
        <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4 px-4">
            <div>
                <h2 class="text-3xl font-black text-slate-900 tracking-tighter">
                    {{ request('origin') }} 
                    <span class="text-blue-500 mx-2">→</span> 
                    {{ request('destination') }}
                </h2>
                <p class="text-slate-500 font-bold uppercase tracking-widest text-[11px] mt-1">{{ \Carbon\Carbon::parse(request('date'))->translatedFormat('l, d F Y') }}</p>
            </div>
            <div class="px-5 py-2 bg-white border border-slate-200 rounded-full text-[11px] font-black text-slate-600 uppercase tracking-widest">
                <span class="text-blue-400 text-sm mr-1">{{ $schedules->count() }}</span> {{ __('Jadwal Tersedia') }}
            </div>
        </div>
    @else
        <div class="mb-8 flex items-center justify-between px-4">
            <h2 class="text-2xl font-black text-slate-900 tracking-tighter">{{ __('Jadwal Mendatang') }}</h2>
            <span class="px-4 py-1.5 bg-white border border-slate-200 rounded-full text-[10px] font-black text-slate-500 uppercase tracking-widest">{{ __('Semua Jadwal') }}</span>
        </div>
    @endif

    @if($schedules->isEmpty())
        <div class="text-center py-24 bg-white/50 rounded-[2.5rem] border border-slate-300 shadow-inner">
            <div class="text-7xl mb-6">🏜️</div>
            <h3 class="text-2xl font-black text-slate-900 mb-2 tracking-tight">Rute Belum Tersedia</h3>
            <p class="text-slate-500 max-w-sm mx-auto">Kami belum memiliki jadwal untuk rute dan tanggal tersebut. Silakan coba rute atau tanggal lainnya.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach($schedules as $schedule)
                <div class="group relative bg-white/80 backdrop-blur-3xl border border-slate-200 hover:border-blue-500/50 rounded-2xl md:rounded-[1.75rem] p-5 md:p-6 transition-all duration-500 hover:shadow-[0_8px_40px_rgba(37,99,235,0.12)] overflow-hidden">
                    {{-- Decorative Glow --}}
                    <div class="absolute -right-10 -top-10 w-40 h-40 bg-blue-600/5 blur-3xl group-hover:bg-blue-600/10 transition-colors duration-700"></div>
                    
                    <div class="relative z-10 grid grid-cols-1 md:grid-cols-[140px_1fr_auto_auto] items-center gap-5 md:gap-6">

                        {{-- Col 1: Bus Thumbnail --}}
                        <div class="shrink-0 w-[140px] h-[90px] mx-auto md:mx-0">
                            @if($schedule->bus->image)
                                <div @click="zoomImage = '{{ Storage::url($schedule->bus->image) }}'; zoomAlt = 'Foto {{ $schedule->bus->name }}'; zoomOpen = true" 
                                     class="w-full h-full rounded-xl overflow-hidden border border-slate-200/80 relative group/img cursor-zoom-in shadow-lg transition-all duration-500 hover:border-blue-500/50">
                                    <img src="{{ Storage::url($schedule->bus->image) }}" alt="Foto {{ $schedule->bus->name }}" 
                                         class="w-full h-full object-cover transition-transform duration-700 group-hover/img:scale-110">
                                    <div class="absolute inset-0 bg-white/50 opacity-0 group-hover/img:opacity-100 transition-opacity flex items-center justify-center">
                                        <svg class="w-5 h-5 text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                                    </div>
                                </div>
                            @else
                                <div class="w-full h-full rounded-xl bg-white flex flex-col items-center justify-center border border-slate-200/80 text-slate-700">
                                    <span class="text-2xl mb-1">🚌</span>
                                    <span class="text-[8px] font-black uppercase tracking-widest text-slate-600">No Image</span>
                                </div>
                            @endif
                        </div>

                        {{-- Col 2: Bus Details & Features --}}
                        <div class="text-center md:text-left space-y-2.5 min-w-0">
                            <div>
                                <h3 class="text-base font-extrabold text-slate-900 tracking-tight leading-snug truncate">{{ $schedule->bus->name }}</h3>
                                <span class="inline-block mt-1.5 px-2.5 py-0.5 text-[8px] font-black uppercase tracking-[0.2em] rounded-md
                                    {{ $schedule->bus->type === 'sleeper' ? 'bg-purple-500/10 text-purple-400 border border-purple-500/20' : 'bg-blue-500/10 text-blue-400 border border-blue-500/20' }}">
                                    {{ ucfirst($schedule->bus->type) }}
                                </span>
                            </div>
                            <div class="flex flex-wrap justify-center md:justify-start gap-3">
                                <div class="flex items-center gap-1.5" title="Air Conditioner">
                                    <svg class="w-3 h-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    <span class="text-[9px] font-bold text-slate-600 uppercase tracking-wider">AC</span>
                                </div>
                                <div class="flex items-center gap-1.5" title="USB Charging">
                                    <svg class="w-3 h-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                    <span class="text-[9px] font-bold text-slate-600 uppercase tracking-wider">USB</span>
                                </div>
                                <div class="flex items-center gap-1.5" title="Complimentary Snack">
                                    <svg class="w-3 h-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span class="text-[9px] font-bold text-slate-600 uppercase tracking-wider">Snack</span>
                                </div>
                            </div>
                        </div>

                        {{-- Col 3: Schedule Path --}}
                        <div class="flex items-center justify-center gap-3 px-2 md:px-4 min-w-[240px] max-w-[320px]">
                            <div class="text-right shrink-0">
                                <p class="text-xl font-black text-slate-900 leading-none mb-1">{{ $schedule->departure_time->format('H:i') }}</p>
                                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">{{ Str::limit($schedule->route->origin, 12) }}</p>
                                <p class="text-[9px] font-medium text-slate-600 mt-1">{{ \Carbon\Carbon::parse($schedule->departure_time)->translatedFormat('d M Y') }}</p>
                            </div>
                            <div class="flex flex-col items-center w-[80px] shrink-0">
                                <div class="w-full flex items-center">
                                    <div class="w-2 h-2 rounded-full bg-blue-500 border-2 border-blue-400 shrink-0"></div>
                                    <div class="flex-1 h-px bg-gradient-to-r from-blue-500/60 via-slate-700 to-indigo-500/60 relative">
                                        <div class="absolute -top-2 left-1/2 -translate-x-1/2 text-[9px]">🚌</div>
                                    </div>
                                    <div class="w-2 h-2 rounded-full bg-indigo-500 border-2 border-indigo-400 shrink-0"></div>
                                </div>
                                <span class="text-[8px] font-bold text-slate-600 uppercase tracking-widest mt-1.5 whitespace-nowrap">{{ $schedule->route->duration_formatted }}</span>
                            </div>
                            <div class="text-left shrink-0">
                                <p class="text-xl font-black text-slate-900 leading-none mb-1">{{ $schedule->arrival_time->format('H:i') }}</p>
                                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">{{ Str::limit($schedule->route->destination, 12) }}</p>
                                <p class="text-[9px] font-medium text-slate-600 mt-1">{{ \Carbon\Carbon::parse($schedule->arrival_time)->translatedFormat('d M Y') }}</p>
                            </div>
                        </div>

                        {{-- Col 4: Pricing & Action --}}
                        <div class="flex flex-col items-center md:items-end gap-2 md:pl-6 md:border-l border-slate-200 min-w-[160px]">
                            <div class="text-center md:text-right">
                                <p class="text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] mb-0.5">{{ __('Mulai Dari') }}</p>
                                <p class="text-2xl font-black text-blue-400 tracking-tighter leading-none">
                                    <span class="text-xs font-bold mr-0.5 text-blue-400/70">Rp</span>{{ number_format($schedule->price, 0, ',', '.') }}
                                </p>
                            </div>
                            
                            @if($schedule->available_seats > 0)
                                <div class="flex items-center gap-1.5">
                                    <div class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></div>
                                    <span class="text-[9px] font-black text-emerald-500 uppercase tracking-widest">{{ $schedule->available_seats }} {{ __('Kursi') }}</span>
                                </div>
                                
                                <a href="{{ route('seats.show', $schedule) }}"
                                   class="group/btn relative block w-full text-center py-2.5 px-6 bg-gradient-to-r from-blue-600 to-indigo-600 text-slate-900 text-[10px] font-black uppercase tracking-[0.15em] rounded-xl hover:from-blue-500 hover:to-indigo-500 transition-all duration-300 shadow-lg shadow-blue-500/15 active:scale-95 overflow-hidden">
                                    <span class="relative z-10 flex items-center justify-center gap-2">
                                        {{ __('Pesan Kursi') }}
                                        <svg class="w-3.5 h-3.5 group-hover/btn:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                    </span>
                                </a>
                            @else
                                <div class="flex items-center gap-1.5">
                                    <div class="w-1.5 h-1.5 rounded-full bg-red-500/50"></div>
                                    <span class="text-[9px] font-black text-red-500/80 uppercase tracking-widest">{{ __('Habis') }}</span>
                                </div>
                                <button disabled class="w-full text-center py-2.5 px-6 bg-slate-100 text-slate-400 text-[10px] font-black uppercase tracking-widest rounded-xl border border-slate-200 cursor-not-allowed">
                                    Sold Out
                                </button>
                            @endif
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- ─── AlpineJS Zoom Modal ─────────────────────────────────────── --}}
    <div x-show="zoomOpen" style="display: none;" 
         class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 backdrop-blur-none"
         x-transition:enter-end="opacity-100 backdrop-blur-md"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 backdrop-blur-md"
         x-transition:leave-end="opacity-0 backdrop-blur-none">
         
        {{-- Latar Belakang Gelap --}}
        <div class="absolute inset-0 bg-white/80" @click="zoomOpen = false"></div>
        
        {{-- Gambar Utama --}}
        <div class="relative w-full max-w-5xl mx-auto z-10 flex flex-col items-center" 
             @click.stop
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 translate-y-8 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-8 scale-95">
            
            <button @click="zoomOpen = false" class="absolute -top-12 md:-top-4 md:-right-16 right-0 text-slate-600 hover:text-white transition-colors bg-slate-50/80 hover:bg-red-600 p-2.5 rounded-full shadow-lg border border-slate-300 hover:border-red-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
            <img :src="zoomImage" :alt="zoomAlt" class="w-full h-auto max-h-[85vh] object-contain rounded-2xl shadow-2xl border border-slate-300 bg-white block">
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    function searchForm() {
        return {
            cities: @json($cities),
            citiesData: @json($citiesData),
            origin: '{{ request("origin") }}',
            destination: '{{ request("destination") }}',

            filteredCities(search, exclude) {
                let list = this.cities.filter(c => c !== exclude);
                if (search) {
                    const q = search.toLowerCase();
                    list = list.filter(c => c.toLowerCase().includes(q));
                }
                
                // Prioritize kota over kabupaten inside the dropdown filter
                const typeOrder = { 'kota': 0, 'kabupaten': 1 };
                list.sort((a, b) => {
                    const ta = typeOrder[this.citiesData[a]?.type] ?? 2;
                    const tb = typeOrder[this.citiesData[b]?.type] ?? 2;
                    return ta !== tb ? ta - tb : a.localeCompare(b);
                });
                return list;
            }
        }
    }
</script>
@endpush
