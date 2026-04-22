@extends('layouts.app')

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

@section('title', 'Pemesanan Manual (Loket)')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 mt-16" x-data="manualBooking()">
    <div class="flex items-center gap-4 mb-8">
        <div class="w-12 h-12 rounded-xl bg-blue-500/10 flex items-center justify-center border border-blue-500/20 shadow-inner">
            <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Pemesanan Tiket Manual</h1>
            <p class="text-slate-600 text-sm">Pelayanan loket / pemesanan langsung oleh Admin</p>
        </div>
    </div>

    {{-- Progress Steps --}}
    <div class="mb-8">
        <div class="flex items-center justify-between relative">
            <div class="absolute left-0 top-1/2 -translate-y-1/2 w-full h-1 bg-slate-50 rounded-full z-0"></div>
            <div class="absolute left-0 top-1/2 -translate-y-1/2 h-1 bg-blue-500 rounded-full z-0 transition-all duration-300" :style="'width: ' + ((step - 1) / 3 * 100) + '%'"></div>
            
            <template x-for="i in 4" :key="i">
                <div class="relative z-10 flex flex-col items-center gap-2">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm transition-colors duration-300 border-2"
                         :class="step >= i ? 'bg-blue-600 border-blue-500 text-white shadow-[0_0_15px_rgba(59,130,246,0.5)]' : 'bg-white border-slate-300 text-slate-500'">
                        <span x-text="i"></span>
                    </div>
                </div>
            </template>
        </div>
        <div class="flex justify-between mt-2 text-xs font-semibold text-slate-600 px-1">
            <span>Pilih Rute</span>
            <span>Pilih Jadwal</span>
            <span>Pilih Kursi</span>
            <span>Konfirmasi & Bayar</span>
        </div>
    </div>

    <div class="bg-white/80 backdrop-blur-xl border border-slate-200 rounded-2xl p-6 md:p-8 shadow-2xl relative overflow-hidden min-h-[400px]">
        
        {{-- Loader --}}
        <div x-show="loading" class="absolute inset-0 z-50 bg-white backdrop-blur-sm flex flex-col items-center justify-center">
            <div class="w-12 h-12 border-4 border-slate-300 border-t-blue-500 rounded-full animate-spin"></div>
            <p class="mt-4 text-blue-400 font-bold animate-pulse">Memproses Data...</p>
        </div>

        {{-- Error Container --}}
        <div x-show="errorMessage" class="mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20 flex items-start gap-3" style="display: none;">
            <svg class="w-5 h-5 text-red-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <p class="text-sm text-red-300" x-text="errorMessage"></p>
        </div>

        {{-- STEP 1: Search Route --}}
        <div x-show="step === 1" x-transition.opacity.duration.300ms>
            <h2 class="text-xl font-bold text-slate-900 mb-6">Penentuan Rute & Tanggal</h2>
            <div class="grid md:grid-cols-3 gap-6">
                <!-- Asal -->
                <div>
                    <label class="block text-sm font-semibold text-slate-600 mb-2">Kota Asal</label>
                    <select x-model="search.origin" class="w-full bg-white/50 border border-slate-300 text-slate-900 rounded-xl px-4 py-3.5 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 appearance-none">
                        <option value="">Pilih Asal</option>
                        @foreach($cities as $city)
                            <option value="{{ $city }}">{{ $city }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Tujuan -->
                <div>
                    <label class="block text-sm font-semibold text-slate-600 mb-2">Kota Tujuan</label>
                    <select x-model="search.destination" class="w-full bg-white/50 border border-slate-300 text-slate-900 rounded-xl px-4 py-3.5 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 appearance-none">
                        <option value="">Pilih Tujuan</option>
                        @foreach($cities as $city)
                            <option value="{{ $city }}">{{ $city }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Tanggal -->
                <div>
                    <label class="block text-sm font-semibold text-slate-600 mb-2">Tanggal Berangkat</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-slate-600 group-focus-within:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                        <input type="text" x-model="search.date" 
                            x-init="flatpickr($el, { minDate: 'today', dateFormat: 'Y-m-d', defaultDate: search.date, onChange: (d, str) => { search.date = str } })"
                            placeholder="Pilih Tanggal Berangkat..."
                            class="w-full bg-white/50 border border-slate-300 text-slate-900 rounded-xl pl-11 pr-4 py-3.5 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 cursor-pointer hover:bg-white transition-colors">
                    </div>
                </div>
            </div>
            
            <div class="mt-8 flex justify-end">
                <button @click="fetchSchedules()" type="button" :disabled="!isSearchValid()"
                    class="px-6 py-3 bg-blue-600 hover:bg-blue-500 disabled:opacity-50 disabled:cursor-not-allowed text-white rounded-xl font-bold transition-colors flex items-center gap-2">
                    Lanjut Cari Jadwal
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
            </div>

            {{-- Quick Info: Today's & Tomorrow's Schedules --}}
            @if(($todaysSchedules && $todaysSchedules->count() > 0) || ($tomorrowSchedules && $tomorrowSchedules->count() > 0))
            <div class="mt-12 pt-8 border-t border-slate-200 relative z-10" x-data="{ activeQuickTab: 'today' }">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-8">
                    <h3 class="text-xl font-black text-slate-900 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center border border-emerald-500/20">
                            <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        {{ __('Informasi Keberangkatan Terdekat') }}
                    </h3>

                    <div class="flex p-1 bg-white/50 border border-slate-200 rounded-xl w-fit">
                        <button @click="activeQuickTab = 'today'" 
                                :class="activeQuickTab === 'today' ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/20' : 'text-slate-500 hover:text-slate-700'"
                                class="px-5 py-2 rounded-lg text-xs font-black uppercase tracking-widest transition-all">
                            {{ __('Hari Ini') }}
                        </button>
                        <button @click="activeQuickTab = 'tomorrow'" 
                                :class="activeQuickTab === 'tomorrow' ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/20' : 'text-slate-500 hover:text-slate-700'"
                                class="px-5 py-2 rounded-lg text-xs font-black uppercase tracking-widest transition-all">
                            {{ __('Besok') }}
                        </button>
                    </div>
                </div>

                {{-- Today Content --}}
                <div x-show="activeQuickTab === 'today'" x-transition.opacity.duration.300ms>
                    @if($todaysSchedules->count() > 0)
                        <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                            @foreach($todaysSchedules as $sched)
                            <div class="bg-white border border-slate-300/50 rounded-xl p-4 flex flex-col hover:border-emerald-500/50 transition-colors shadow-lg group">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="px-2 py-1 bg-slate-50 text-slate-700 text-[10px] font-bold rounded border border-slate-300">{{ $sched->bus->name }}</span>
                                    <span class="text-xs font-bold text-emerald-400 text-right">{{ 'Rp ' . number_format($sched->price, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center mb-3 text-slate-800">
                                    <div class="text-xs">
                                        <p class="text-lg font-black text-slate-900 leading-none mb-1">{{ \Carbon\Carbon::parse($sched->departure_time)->format('H:i') }}</p>
                                        <p class="text-slate-600 truncate w-16" title="{{ $sched->route->origin }}">{{ $sched->route->origin }}</p>
                                    </div>
                                    <div class="flex-1 px-2 flex items-center justify-center">
                                        <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                                    </div>
                                    <div class="text-xs text-right">
                                        <p class="text-lg font-black text-slate-900 leading-none mb-1">{{ \Carbon\Carbon::parse($sched->arrival_time)->format('H:i') }}</p>
                                        <p class="text-slate-600 truncate w-16" title="{{ $sched->route->destination }}">{{ $sched->route->destination }}</p>
                                    </div>
                                </div>
                                <div class="mt-auto pt-3 border-t border-slate-200 flex items-center justify-between">
                                    <span class="text-[11px] {!! $sched->available_seats > 0 ? 'text-emerald-500 font-semibold' : 'text-rose-500 font-semibold' !!}">
                                        Sisa {{ $sched->available_seats }} {{ __('Kursi') }}
                                    </span>
                                    <button type="button" @click="fetchSeats({{ $sched->id }})" class="text-xs bg-slate-50 group-hover:bg-emerald-600 text-slate-700 group-hover:text-white font-bold py-1.5 px-3 rounded-lg transition-colors shadow shadow-black/20">
                                        {{ __('Pilih') }}
                                    </button>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="py-12 text-center border border-dashed border-slate-200 rounded-2xl">
                            <p class="text-slate-500 font-medium">{{ __('Tidak ada jadwal keberangkatan untuk hari ini.') }}</p>
                        </div>
                    @endif
                </div>

                {{-- Tomorrow Content --}}
                <div x-show="activeQuickTab === 'tomorrow'" x-transition.opacity.duration.300ms style="display: none;">
                    @if($tomorrowSchedules->count() > 0)
                        <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                            @foreach($tomorrowSchedules as $sched)
                            <div class="bg-white border border-slate-300/50 rounded-xl p-4 flex flex-col hover:border-blue-500/50 transition-colors shadow-lg group">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="px-2 py-1 bg-slate-50 text-slate-700 text-[10px] font-bold rounded border border-slate-300">{{ $sched->bus->name }}</span>
                                    <span class="text-xs font-bold text-blue-400 text-right">{{ 'Rp ' . number_format($sched->price, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between items-center mb-3 text-slate-800">
                                    <div class="text-xs">
                                        <p class="text-lg font-black text-slate-900 leading-none mb-1">{{ \Carbon\Carbon::parse($sched->departure_time)->format('H:i') }}</p>
                                        <p class="text-slate-600 truncate w-16" title="{{ $sched->route->origin }}">{{ $sched->route->origin }}</p>
                                    </div>
                                    <div class="flex-1 px-2 flex items-center justify-center">
                                        <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                                    </div>
                                    <div class="text-xs text-right">
                                        <p class="text-lg font-black text-slate-900 leading-none mb-1">{{ \Carbon\Carbon::parse($sched->arrival_time)->format('H:i') }}</p>
                                        <p class="text-slate-600 truncate w-16" title="{{ $sched->route->destination }}">{{ $sched->route->destination }}</p>
                                    </div>
                                </div>
                                <div class="mt-auto pt-3 border-t border-slate-200 flex items-center justify-between">
                                    <span class="text-[11px] {!! $sched->available_seats > 0 ? 'text-blue-500 font-semibold' : 'text-rose-500 font-semibold' !!}">
                                        Sisa {{ $sched->available_seats }} {{ __('Kursi') }}
                                    </span>
                                    <button type="button" @click="fetchSeats({{ $sched->id }})" class="text-xs bg-slate-50 group-hover:bg-blue-600 text-slate-700 group-hover:text-white font-bold py-1.5 px-3 rounded-lg transition-colors shadow shadow-black/20">
                                        {{ __('Pilih') }}
                                    </button>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="py-12 text-center border border-dashed border-slate-200 rounded-2xl">
                            <p class="text-slate-500 font-medium">{{ __('Tidak ada jadwal keberangkatan untuk besok.') }}</p>
                        </div>
                    @endif
                </div>
            </div>
            @endif
        </div>

        {{-- STEP 2: Schedules --}}
        <div x-show="step === 2" x-transition.opacity.duration.300ms style="display: none;">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-slate-900">Pilih Jadwal Keberangkatan</h2>
                <button @click="step = 1" class="text-sm text-slate-600 hover:text-slate-900 flex items-center gap-1 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    Ubah Rute
                </button>
            </div>

            <template x-if="schedules.length === 0 && !loading">
                <div class="text-center py-12 border border-slate-200 rounded-xl bg-white/30">
                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Jadwal Tidak Ditemukan</h3>
                    <p class="text-slate-600">Tidak ada jadwal bus untuk rute dan tanggal tersebut.</p>
                </div>
            </template>

            <div class="space-y-4 max-h-[60vh] overflow-y-auto pr-2 custom-scrollbar">
                <template x-for="sched in schedules" :key="sched.id">
                    <div class="bg-slate-50 border border-slate-300 hover:border-blue-500 rounded-xl p-5 flex flex-col md:flex-row gap-6 md:items-center justify-between transition-colors shadow-lg cursor-pointer"
                         @click="fetchSeats(sched.id)">
                        <div class="flex-1">
                            <div class="flex items-center gap-3 mb-3">
                                <span class="px-2.5 py-1 bg-white text-slate-700 text-xs font-bold rounded-md border border-slate-300" x-text="sched.bus.name"></span>
                                <span class="text-sm text-blue-400 font-semibold" x-text="formatCurrency(sched.price)"></span>
                            </div>
                            <div class="flex items-center gap-4">
                                <div>
                                    <p class="text-2xl font-black text-slate-900" x-text="formatTime(sched.departure_time)"></p>
                                    <p class="text-xs text-slate-600 mt-1" x-text="sched.route.origin"></p>
                                </div>
                                <div class="flex-1 flex items-center gap-2 px-4">
                                    <div class="w-2 h-2 rounded-full border-2 border-slate-300 bg-white"></div>
                                    <div class="flex-1 border-t-2 border-dashed border-slate-300"></div>
                                    <svg class="w-5 h-5 text-slate-500 shrink-0 mx-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                                    <div class="flex-1 border-t-2 border-dashed border-slate-300"></div>
                                    <div class="w-2 h-2 rounded-full bg-slate-500"></div>
                                </div>
                                <div>
                                    <p class="text-2xl font-black text-slate-900" x-text="formatTime(sched.arrival_time)"></p>
                                    <p class="text-xs text-slate-600 mt-1 text-right" x-text="sched.route.destination"></p>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col items-end gap-3 md:pl-6 md:border-l md:border-slate-300">
                            <div class="text-right">
                                <p class="text-xs text-slate-600 mb-1">Ketersediaan Kursi</p>
                                <p class="text-lg font-bold" :class="sched.available_seats > 5 ? 'text-emerald-400' : 'text-amber-400'" x-text="sched.available_seats + ' Kursi'"></p>
                            </div>
                            <button type="button" class="w-full md:w-auto px-6 py-2.5 bg-blue-600/10 hover:bg-blue-600 text-blue-400 hover:text-white border border-blue-500/30 rounded-xl text-sm font-bold transition-all">
                                Pilih Jadwal
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- STEP 3: Seat Selection --}}
        <div x-show="step === 3" x-transition.opacity.duration.300ms style="display: none;">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Pemilihan Kursi</h2>
                    <p class="text-sm text-slate-600 mt-1" x-text="'Armada: ' + (activeScheduleData?.bus?.name || '')"></p>
                </div>
                <button @click="step = 2" class="text-sm text-slate-600 hover:text-slate-900 flex items-center gap-1 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    Ubah Jadwal
                </button>
            </div>

            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Seat Map -->
                <div class="bg-white border border-slate-200 rounded-3xl p-8 mx-auto w-full max-w-sm flex-shrink-0 relative shadow-[inset_0_0_50px_rgba(0,0,0,0.5)]">
                    <div class="absolute inset-x-8 top-0 h-4 bg-gradient-to-b from-blue-900/20 to-transparent rounded-t-3xl border-t-2 border-blue-500/20"></div>
                    
                    {{-- Front Frame --}}
                    <div class="flex flex-col items-center mb-8">
                        <div class="w-full h-8 bg-gradient-to-b from-slate-800/80 to-slate-900/60 border border-slate-300/30 rounded-t-[1.5rem] flex items-center justify-center">
                            <span class="text-[7px] font-black text-slate-600 uppercase tracking-[0.4em]">Kaca Depan Bus</span>
                        </div>
                        <div class="flex items-center gap-4 justify-center w-full px-4 mt-2">
                            {{-- Kernet --}}
                            <div class="w-12 h-12 rounded-xl bg-white/80 border border-slate-200/50 flex items-center justify-center shadow-lg">
                                <span class="text-xl">👷</span>
                            </div>
                            
                            {{-- Dashboard/Entry Space --}}
                            <div class="flex-1 h-12 rounded-xl border border-dashed border-slate-200/30 flex items-center justify-center">
                                <span class="text-[8px] text-slate-700 font-bold tracking-widest uppercase">Pintu</span>
                            </div>

                            {{-- Supir --}}
                            <div class="w-12 h-12 rounded-xl bg-blue-600/10 border border-blue-500/20 flex items-center justify-center shadow-lg">
                                <span class="text-xl">👨‍✈️</span>
                            </div>
                        </div>
                    </div>

                    {{-- Kursi Grid --}}
                    <div class="space-y-3">
                        <template x-for="(rowSeats, rowNum) in groupedSeats" :key="rowNum">
                            <div class="flex items-center gap-3 justify-center">
                                {{-- Row label --}}
                                <div class="w-5 text-[9px] font-bold text-slate-700 text-center select-none tabular-nums" x-text="String(rowNum).padStart(2, '0')"></div>
                                
                                {{-- Left seats (A, B) --}}
                                <div class="flex gap-1.5">
                                    <template x-for="col in ['A', 'B']" :key="col">
                                        <div>
                                            <template x-if="getSeatAt(rowSeats, col)">
                                                <button type="button"
                                                    @click="toggleSeat(getSeatAt(rowSeats, col))"
                                                    :disabled="!getSeatAt(rowSeats, col).is_available"
                                                    class="relative w-11 h-12 rounded-lg text-[10px] font-black tracking-wide transition-all border-b-4 disabled:opacity-50 disabled:cursor-not-allowed group"
                                                    :class="getSeatClasses(getSeatAt(rowSeats, col))">
                                                    <span class="relative z-10" x-text="getSeatAt(rowSeats, col).seat_number"></span>
                                                </button>
                                            </template>
                                            <template x-if="!getSeatAt(rowSeats, col)">
                                                <div class="w-11 h-12"></div>
                                            </template>
                                        </div>
                                    </template>
                                </div>

                                {{-- Lorong --}}
                                <div class="w-6 flex items-center justify-center">
                                    <div class="w-px h-6 bg-slate-50/40"></div>
                                </div>

                                {{-- Right seats (C, D) --}}
                                <div class="flex gap-1.5">
                                    <template x-for="col in ['C', 'D']" :key="col">
                                        <div>
                                            <template x-if="getSeatAt(rowSeats, col)">
                                                <button type="button"
                                                    @click="toggleSeat(getSeatAt(rowSeats, col))"
                                                    :disabled="!getSeatAt(rowSeats, col).is_available"
                                                    class="relative w-11 h-12 rounded-lg text-[10px] font-black tracking-wide transition-all border-b-4 disabled:opacity-50 disabled:cursor-not-allowed group"
                                                    :class="getSeatClasses(getSeatAt(rowSeats, col))">
                                                    <span class="relative z-10" x-text="getSeatAt(rowSeats, col).seat_number"></span>
                                                </button>
                                            </template>
                                            <template x-if="!getSeatAt(rowSeats, col)">
                                                <div class="w-11 h-12"></div>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                    
                    {{-- Back of bus --}}
                    <div class="mt-8 h-5 w-full bg-white/80 border border-slate-200/30 rounded-b-[1.5rem]"></div>
                </div>

                <!-- Legend & Summary -->
                <div class="flex-1 flex flex-col">
                    <div class="flex flex-wrap gap-4 mb-8 p-4 bg-white/80 rounded-xl border border-slate-200">
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded bg-slate-50 border border-slate-300"></div>
                            <span class="text-xs text-slate-600">Tersedia</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded bg-blue-600 border border-blue-500 shadow-[0_0_10px_rgba(37,99,235,0.5)]"></div>
                            <span class="text-xs text-slate-600">Dipilih</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded bg-red-900/50 border border-red-900 text-red-500 flex items-center justify-center"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg></div>
                            <span class="text-xs text-slate-600">Terisi</span>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-xl mt-auto">
                        <h3 class="text-lg font-bold text-slate-900 mb-4">Ringkasan Pilihan</h3>
                        <div class="flex justify-between text-sm mb-2 text-slate-600">
                            <span>Total Kursi</span>
                            <span class="font-bold text-slate-900 px-2 py-0.5 bg-slate-50 rounded-md" x-text="selectedSeats.length"></span>
                        </div>
                        <div class="flex justify-between text-sm mb-4 text-slate-600">
                            <span>Kursi: </span>
                            <span class="font-medium text-slate-900 truncate max-w-[200px]" x-text="selectedSeats.map(s => s.seat_number).join(', ') || '-'"></span>
                        </div>
                        
                        <div class="flex justify-between text-xs mb-1 text-slate-500">
                            <span>Harga Tiket (<span x-text="selectedSeats.length"></span>x)</span>
                            <span x-text="formatCurrency(selectedSeats.length * (activeScheduleData?.price || 0))"></span>
                        </div>
                        <div class="flex justify-between text-xs mb-4 text-blue-400 font-bold">
                            <span>+ Admin Loket (Rp 20rb &times; <span x-text="selectedSeats.length"></span>)</span>
                            <span x-text="formatCurrency(selectedSeats.length * 20000)"></span>
                        </div>
                        
                        <div class="flex justify-between items-end border-t border-slate-300 pt-4 mb-6">
                            <span class="text-sm font-semibold text-slate-600">Total Harga</span>
                            <span class="text-2xl font-black text-blue-400" x-text="formatCurrency(totalPrice)"></span>
                        </div>

                        <button @click="proceedToCheckout()" :disabled="selectedSeats.length === 0"
                                class="w-full py-3.5 bg-blue-600 hover:bg-blue-500 disabled:bg-slate-50 disabled:text-slate-500 disabled:cursor-not-allowed text-white rounded-xl font-bold transition-all disabled:opacity-50 disabled:shadow-none shadow-lg shadow-blue-500/20 active:scale-95 flex items-center justify-center gap-2">
                            Lanjut Isi Data
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- STEP 4: Checkout Data --}}
        <div x-show="step === 4" x-transition.opacity.duration.300ms style="display: none;">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Data Penumpang & Pembayaran</h2>
                    <p class="text-sm text-slate-600 mt-1">Pembayaran otomatis diset Kasir/Tunai</p>
                </div>
                <button @click="step = 3" class="text-sm text-slate-600 hover:text-slate-900 flex items-center gap-1 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    Ubah Kursi
                </button>
            </div>

            <div class="grid lg:grid-cols-3 gap-8">
                {{-- Form Info --}}
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-slate-50/50 p-6 rounded-2xl border border-slate-300">
                        <h3 class="text-base font-bold text-slate-900 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            Informasi Pemesan Utama
                        </h3>
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Lengkap</label>
                                <input type="text" x-model="customer.name" placeholder="John Doe"
                                    class="w-full bg-white border border-slate-300 text-slate-900 rounded-xl px-4 py-3 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nomor WhatsApp Aktif</label>
                                <input type="text" x-model="customer.phone" placeholder="081234567890" maxlength="15"
                                    class="w-full bg-white border border-slate-300 text-slate-900 rounded-xl px-4 py-3 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                            </div>
                        </div>
                    </div>

                    {{-- Dynamic Passenger Data (Optional config UI) --}}
                    <!-- Simplify to use customer info for all tickets unless strictly needed -->
                </div>

                {{-- Final Summary Sidebar --}}
                <div class="bg-indigo-900/20 rounded-2xl p-6 border border-indigo-500/30 shadow-xl h-fit">
                    <h3 class="text-lg font-bold text-slate-900 mb-4">Total Pembayaran</h3>
                    
                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-600">Harga per Tiket</span>
                            <span class="text-slate-700 font-medium" x-text="formatCurrency(activeScheduleData?.price || 0)"></span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-600">Jumlah Kursi</span>
                            <span class="text-slate-700 font-medium" x-text="selectedSeats.length + ' Kursi'"></span>
                        </div>
                        <div class="h-px bg-slate-100"></div>
                        <div class="flex justify-between font-bold">
                            <span class="text-slate-700">Total Tagihan</span>
                            <span class="text-blue-400 text-lg" x-text="formatCurrency(totalPrice)"></span>
                        </div>
                    </div>

                    <div class="bg-indigo-500/10 border border-indigo-500/20 rounded-xl p-3 flex items-start gap-3 mb-6">
                        <div class="mt-0.5 shrink-0 text-indigo-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="text-xs text-indigo-300 font-medium leading-relaxed">
                            <p class="font-bold mb-1 uppercase tracking-widest text-[9px]">Detail Tagihan Manual:</p>
                            <div class="flex justify-between mb-1">
                                <span>Tiket:</span>
                                <span x-text="formatCurrency(selectedSeats.length * activeScheduleData?.price)"></span>
                            </div>
                            <div class="flex justify-between text-emerald-400 bg-emerald-500/10 px-2 py-1 rounded border border-emerald-500/20 mb-2">
                                <span>Fee Loket:</span>
                                <span x-text="formatCurrency(selectedSeats.length * 20000)"></span>
                            </div>
                            <div class="h-px bg-slate-100 my-2"></div>
                            <p>Order akan dibuat. Bukti pembayaran diset ke <strong>Cash/Loket</strong>. E-Ticket akan otomatis terkirim.</p>
                        </div>
                    </div>

                    <button @click="submitBooking()" :disabled="!isCheckoutValid()"
                            class="w-full py-4 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 disabled:from-slate-700 disabled:to-slate-800 text-slate-900 rounded-xl font-bold shadow-lg shadow-emerald-500/20 transition-all active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed">
                        Konfirmasi Pembayaran
                    </button>
                </div>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    function manualBooking() {
        return {
            step: 1,
            loading: false,
            errorMessage: '',
            
            search: { origin: '', destination: '', date: '' },
            schedules: [],
            
            activeScheduleId: null,
            activeScheduleData: null,
            activeSeats: [],
            selectedSeats: [],

            customer: { name: '', phone: '' },

            isSearchValid() {
                return this.search.origin && this.search.destination && this.search.date;
            },

            formatCurrency(value) {
                return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(value);
            },
            
            formatTime(datetimeStr) {
                if(!datetimeStr) return '';
                const date = new Date(datetimeStr);
                return date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            },

            async fetchSchedules() {
                this.loading = true;
                this.errorMessage = '';
                this.schedules = [];
                try {
                    const params = new URLSearchParams(this.search);
                    const res = await fetch(`/admin/manual-booking/schedules?${params}`);
                    if (!res.ok) throw new Error('Gagal mengambil data jadwal.');
                    this.schedules = await res.json();
                    this.step = 2;
                } catch (e) {
                    this.errorMessage = e.message;
                } finally {
                    this.loading = false;
                }
            },

            async fetchSeats(scheduleId) {
                this.loading = true;
                this.errorMessage = '';
                this.selectedSeats = [];
                this.activeScheduleId = scheduleId;
                try {
                    const res = await fetch(`/admin/manual-booking/schedules/${scheduleId}/seats`);
                    if (!res.ok) throw new Error('Gagal mengambil data kursi.');
                    const data = await res.json();
                    this.activeScheduleData = { schedule: data.schedule, bus: data.bus, price: data.schedule.price };
                    this.activeSeats = data.seats;
                    this.step = 3;
                } catch (e) {
                    this.errorMessage = e.message;
                } finally {
                    this.loading = false;
                }
            },

            get groupedSeats() {
                if (!this.activeSeats || this.activeSeats.length === 0) return {};
                
                const groups = {};
                this.activeSeats.forEach(seat => {
                    // Extract row number (e.g. '1A' -> 1, '10B' -> 10)
                    const rowNum = parseInt(seat.seat_number.replace(/[A-Z]/g, ''));
                    if (!groups[rowNum]) groups[rowNum] = [];
                    groups[rowNum].push(seat);
                });

                return groups;
            },

            getSeatAt(rowSeats, col) {
                if (!rowSeats) return null;
                return rowSeats.find(s => s.seat_number.includes(col));
            },

            toggleSeat(seat) {
                if (!seat.is_available) return;
                const index = this.selectedSeats.findIndex(s => s.id === seat.id);
                if (index > -1) {
                    this.selectedSeats.splice(index, 1);
                } else {
                    if (this.selectedSeats.length >= 6) {
                        alert('Maksimal 6 kursi untuk satu pesanan.');
                        return;
                    }
                    this.selectedSeats.push(seat);
                }
            },

            getSeatClasses(seat) {
                if (!seat.is_available) {
                    return 'bg-red-900/30 border-red-900 text-red-500 shadow-[inset_0_4px_10px_rgba(0,0,0,0.5)]';
                }
                const isSelected = this.selectedSeats.some(s => s.id === seat.id);
                if (isSelected) {
                    return 'bg-blue-600 border-blue-800 text-white shadow-[0_0_15px_rgba(37,99,235,0.6),inset_0__4px_0_rgba(30,58,138,0.5)] scale-105';
                }
                return 'bg-slate-50 hover:bg-slate-100 border-slate-900 text-slate-700 hover:text-slate-900 shadow-[inset_0_-4px_0_rgba(15,23,42,0.5)] group-hover:scale-105 hover:border-slate-500';
            },

            get totalPrice() {
                if (!this.activeScheduleData) return 0;
                const base = this.selectedSeats.length * this.activeScheduleData.price;
                const fee = this.selectedSeats.length * 20000;
                return base + fee;
            },

            proceedToCheckout() {
                this.step = 4;
            },

            isCheckoutValid() {
                return this.customer.name.trim().length > 0 && this.customer.phone.trim().length >= 10 && this.selectedSeats.length > 0;
            },

            async submitBooking() {
                if (!this.isCheckoutValid()) return;
                
                this.loading = true;
                this.errorMessage = '';

                // Generate CSRF token manually from meta or we can use form. For fetch, we need CSRF.
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') 
                            || document.querySelector('input[name="_token"]')?.value 
                            || '{{ csrf_token() }}';

                try {
                    const res = await fetch(`/admin/manual-booking/store`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': token,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            schedule_id: this.activeScheduleId,
                            seat_ids: this.selectedSeats.map(s => s.id),
                            customer_name: this.customer.name,
                            customer_phone: this.customer.phone
                        })
                    });

                    const json = await res.json();
                    
                    if (!res.ok) {
                        throw new Error(json.message || 'Terjadi kesalahan saat memproses data.');
                    }
                    
                    if(json.success) {
                        window.location.href = json.redirect_url;
                    }
                } catch (e) {
                    this.errorMessage = e.message;
                    this.loading = false;
                }
            }
        };
    }
</script>
@endpush
@endsection
