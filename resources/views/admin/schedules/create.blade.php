@extends('layouts.app')
@section('title', 'Buat Jadwal')
@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300 tracking-tight mb-8">Buat Jadwal Keberangkatan</h1>
    <form method="POST" action="{{ route('admin.schedules.store') }}" class="bg-white/90 backdrop-blur-xl border border-slate-300/50 rounded-3xl p-8 shadow-2xl space-y-5"
          x-data="scheduleForm()">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Bus <span class="text-red-400">*</span></label>
            <select name="bus_id" required class="w-full bg-white/50 border border-slate-200 focus:border-blue-500/50 focus:ring-blue-500/20 text-slate-900 rounded-xl px-4 py-3 transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                <option value="">Pilih Bus</option>
                @foreach($buses as $bus)
                    <option value="{{ $bus->id }}" {{ old('bus_id') == $bus->id ? 'selected' : '' }}>
                        {{ $bus->name }} ({{ $bus->plate_number }}) — {{ $bus->total_seats }} kursi
                    </option>
                @endforeach
            </select>
            @error('bus_id')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        {{-- Rute Awal & Rute Tujuan --}}
        <div class="space-y-4">
            <div class="flex items-center gap-2 mb-1">
                <div class="w-2 h-2 rounded-full bg-emerald-400"></div>
                <span class="text-sm font-medium text-slate-700">Pilih Rute Perjalanan</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                {{-- Rute Awal (Origin) --}}
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1.5">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block"></span>
                            Rute Awal <span class="text-red-400">*</span>
                        </span>
                    </label>
                    <select name="origin" x-model="selectedOrigin" @change="onSelectionChange()" required
                            class="w-full bg-white/50 border border-slate-200 focus:border-blue-500/50 focus:ring-blue-500/20 text-slate-900 rounded-xl px-4 py-3 transition-all focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm"
                            :class="selectedOrigin ? 'border-emerald-700/50' : ''">
                        <option value="">Pilih Kota Asal</option>
                        @foreach($citiesGrouped as $province => $cities)
                            <optgroup label="── {{ $province }}">
                                @foreach($cities as $city)
                                    <option value="{{ $city['name'] }}" {{ old('origin') == $city['name'] ? 'selected' : '' }}>
                                        {{ $city['name'] }}
                                        @if($city['type'] === 'kabupaten') (Kab.)
                                        @elseif($city['type'] === 'kecamatan') (Kec.)
                                        @endif
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    @error('origin')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                {{-- Rute Tujuan (Destination) --}}
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1.5">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-blue-500 inline-block"></span>
                            Rute Tujuan <span class="text-red-400">*</span>
                        </span>
                    </label>
                    <select name="destination" x-model="selectedDestination" @change="onSelectionChange()" required
                            class="w-full bg-white/50 border border-slate-200 focus:border-blue-500/50 focus:ring-blue-500/20 text-slate-900 rounded-xl px-4 py-3 transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
                            :class="selectedDestination ? 'border-blue-700/50' : ''">
                        <option value="">Pilih Kota Tujuan</option>
                        @foreach($citiesGrouped as $province => $cities)
                            <optgroup label="── {{ $province }}">
                                @foreach($cities as $city)
                                    <option value="{{ $city['name'] }}" {{ old('destination') == $city['name'] ? 'selected' : '' }}
                                            :disabled="selectedOrigin === '{{ $city['name'] }}'">
                                        {{ $city['name'] }}
                                        @if($city['type'] === 'kabupaten') (Kab.)
                                        @elseif($city['type'] === 'kecamatan') (Kec.)
                                        @endif
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    @error('destination')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Route Info Card --}}
            <div x-show="selectedOrigin && selectedDestination && selectedOrigin !== selectedDestination" x-cloak x-transition class="relative">
                {{-- Loading State --}}
                <template x-if="isCalculating">
                    <div class="bg-slate-50/50 border border-slate-300 rounded-xl p-4 animate-pulse">
                        <div class="flex items-center gap-3">
                            <div class="w-5 h-5 border-2 border-blue-400 border-t-transparent rounded-full animate-spin"></div>
                            <span class="text-slate-600 text-sm">Menghitung jarak & estimasi harga...</span>
                        </div>
                    </div>
                </template>

                {{-- Route Found --}}
                <template x-if="!isCalculating && routeInfo.distance > 0">
                    <div class="bg-gradient-to-r from-emerald-950/40 via-slate-900 to-blue-950/40 border border-slate-300/50 rounded-xl p-4">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center gap-3">
                                <div class="flex items-center gap-2">
                                    <span class="w-3 h-3 rounded-full bg-emerald-500 ring-2 ring-emerald-500/30"></span>
                                    <span class="text-sm font-semibold text-emerald-300" x-text="selectedOrigin"></span>
                                </div>
                                <div class="flex items-center gap-1">
                                    <div class="w-8 h-0.5 bg-gradient-to-r from-emerald-500 to-blue-500 rounded"></div>
                                    <svg class="w-3 h-3 text-blue-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="w-3 h-3 rounded-full bg-blue-500 ring-2 ring-blue-500/30"></span>
                                    <span class="text-sm font-semibold text-blue-300" x-text="selectedDestination"></span>
                                </div>
                            </div>
                            <template x-if="existingRoute">
                                <span class="text-xs px-2 py-0.5 bg-emerald-900/50 text-emerald-300 rounded-lg font-medium">✓ Rute Tersedia</span>
                            </template>
                            <template x-if="!existingRoute">
                                <span class="text-xs px-2 py-0.5 bg-amber-900/50 text-amber-300 rounded-lg font-medium">+ Rute Baru</span>
                            </template>
                        </div>
                        <div class="flex items-center gap-5 text-sm">
                            <div class="flex items-center gap-2 text-slate-700">
                                <span>📏</span>
                                <span x-text="routeInfo.distance + ' km'"></span>
                            </div>
                            <div class="flex items-center gap-2 text-slate-700">
                                <span>⏱️</span>
                                <span x-text="formatDuration(routeInfo.duration)"></span>
                            </div>
                            <div class="flex items-center gap-2 text-emerald-400 font-bold ml-auto bg-emerald-950/30 px-3 py-1.5 rounded-lg border border-emerald-500/20 shadow-sm">
                                <span>💰</span>
                                <span>Patokan: Rp <span x-text="Number(basePrice).toLocaleString('id')"></span></span>
                            </div>
                        </div>
                    </div>
                </template>

                {{-- Error --}}
                <template x-if="!isCalculating && calcError">
                    <div class="bg-red-950/30 border border-red-800/40 rounded-xl p-4">
                        <div class="flex items-center gap-3">
                            <span class="text-lg">⚠️</span>
                            <div>
                                <p class="text-red-300 text-sm font-medium">Gagal menghitung rute</p>
                                <p class="text-red-400/70 text-xs mt-0.5" x-text="calcError"></p>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Waktu Berangkat <span class="text-red-400">*</span></label>
                <input type="datetime-local" name="departure_time" x-model="departureTime" @change="checkHoliday()" required
                    class="w-full bg-white/50 border border-slate-200 focus:border-blue-500/50 focus:ring-blue-500/20 text-slate-900 rounded-xl px-4 py-3 transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                @error('departure_time')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Waktu Tiba <span class="text-red-400">*</span></label>
                <input type="datetime-local" name="arrival_time" value="{{ old('arrival_time') }}" required
                    class="w-full bg-white/50 border border-slate-200 focus:border-blue-500/50 focus:ring-blue-500/20 text-slate-900 rounded-xl px-4 py-3 transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                @error('arrival_time')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- Holiday Surge Pricing Alert --}}
        <template x-if="holiday.is_holiday">
            <div x-transition class="rounded-2xl overflow-hidden">
                {{-- Lebaran / Hari Raya --}}
                <template x-if="holiday.type === 'hari_raya'">
                    <div class="bg-gradient-to-r from-amber-950/70 to-orange-950/50 border border-amber-700/50 p-5">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-12 h-12 rounded-xl bg-amber-900/50 border border-amber-700 flex items-center justify-center text-2xl flex-shrink-0">🕌</div>
                            <div>
                                <h3 class="text-amber-300 font-bold text-sm" x-text="'🔥 Musim ' + holiday.name"></h3>
                                <p class="text-amber-400/70 text-xs">Harga tiket naik di periode hari raya</p>
                            </div>
                            <span class="ml-auto px-3 py-1 bg-amber-600 text-white text-sm font-bold rounded-lg" x-text="'+' + surchargePercent + '%'"></span>
                        </div>
                        <div class="grid grid-cols-3 gap-3 text-center">
                            <div class="bg-black/20 rounded-lg p-2.5 border border-amber-800/30">
                                <p class="text-xs text-slate-600">Harga Normal</p>
                                <p class="text-sm text-slate-700 line-through" x-text="'Rp ' + Number(basePrice).toLocaleString('id')"></p>
                            </div>
                            <div class="bg-black/20 rounded-lg p-2.5 border border-amber-800/30">
                                <p class="text-xs text-slate-600">Kenaikan</p>
                                <p class="text-sm text-amber-400 font-bold" x-text="'+Rp ' + Number(surchargeAmount).toLocaleString('id')"></p>
                            </div>
                            <div class="bg-amber-900/40 rounded-lg p-2.5 border border-amber-600/50">
                                <p class="text-xs text-amber-300">Harga Saran</p>
                                <p class="text-sm text-slate-900 font-bold" x-text="'Rp ' + Number(suggestedPrice).toLocaleString('id')"></p>
                            </div>
                        </div>
                        <button type="button" @click="price = suggestedPrice"
                                class="mt-3 w-full py-2 bg-amber-600 hover:bg-amber-500 text-white text-sm font-semibold rounded-lg transition-colors flex items-center justify-center gap-2">
                            🔥 Pakai Harga Hari Raya
                        </button>
                    </div>
                </template>

                {{-- Libur Nasional --}}
                <template x-if="holiday.type === 'libur_nasional'">
                    <div class="bg-gradient-to-r from-rose-950/50 to-pink-950/40 border border-rose-700/40 p-5">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-xl bg-rose-900/50 border border-rose-700 flex items-center justify-center text-xl flex-shrink-0">🎄</div>
                            <div>
                                <h3 class="text-rose-300 font-bold text-sm" x-text="'📅 Periode ' + holiday.name"></h3>
                                <p class="text-rose-400/70 text-xs">Kenaikan harga musim libur nasional</p>
                            </div>
                            <span class="ml-auto px-3 py-1 bg-rose-600 text-white text-sm font-bold rounded-lg" x-text="'+' + surchargePercent + '%'"></span>
                        </div>
                        <div class="flex items-center gap-3 mt-2">
                            <span class="text-sm text-slate-700 line-through" x-text="'Rp ' + Number(basePrice).toLocaleString('id')"></span>
                            <span class="text-slate-500">→</span>
                            <span class="text-sm text-slate-900 font-bold" x-text="'Rp ' + Number(suggestedPrice).toLocaleString('id')"></span>
                            <button type="button" @click="price = suggestedPrice"
                                    class="ml-auto text-xs text-rose-300 hover:text-rose-200 font-semibold">
                                🔄 Pakai Harga Libur
                            </button>
                        </div>
                    </div>
                </template>

                {{-- Peak Season --}}
                <template x-if="holiday.type === 'peak_season'">
                    <div class="bg-gradient-to-r from-violet-950/50 to-purple-950/40 border border-violet-700/40 p-4">
                        <div class="flex items-center gap-3">
                            <span class="text-xl">📚</span>
                            <div>
                                <h3 class="text-violet-300 font-bold text-sm" x-text="holiday.name"></h3>
                                <p class="text-violet-400/70 text-xs">Permintaan tinggi di periode ini</p>
                            </div>
                            <span class="ml-auto px-2 py-0.5 bg-violet-800 text-violet-200 text-xs font-bold rounded" x-text="'+' + surchargePercent + '%'"></span>
                        </div>
                        <div class="flex items-center gap-3 mt-2">
                            <span class="text-sm text-slate-600" x-text="'Normal: Rp ' + Number(basePrice).toLocaleString('id')"></span>
                            <span class="text-sm text-slate-900 font-semibold" x-text="'→ Rp ' + Number(suggestedPrice).toLocaleString('id')"></span>
                            <button type="button" @click="price = suggestedPrice"
                                    class="ml-auto text-xs text-violet-300 hover:text-violet-200 font-semibold">Pakai ↗</button>
                        </div>
                    </div>
                </template>

                {{-- Weekend --}}
                <template x-if="holiday.type === 'weekend'">
                    <div class="bg-slate-50/50 border border-slate-300 p-4 rounded-xl">
                        <div class="flex items-center gap-3">
                            <span class="text-lg">📆</span>
                            <p class="text-slate-700 text-sm">Jadwal <strong class="text-blue-300">akhir pekan</strong> — saran harga +<span x-text="surchargePercent"></span>%</p>
                            <span class="text-sm text-slate-900 font-semibold ml-auto" x-text="'Rp ' + Number(suggestedPrice).toLocaleString('id')"></span>
                            <button type="button" @click="price = suggestedPrice"
                                    class="text-xs text-blue-400 hover:text-blue-300 font-semibold">Pakai</button>
                        </div>
                    </div>
                </template>
            </div>
        </template>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Harga per Kursi (Rp) <span class="text-red-400">*</span></label>
            <div class="relative">
                <input type="number" name="price" x-model="price" required min="0" step="1000"
                    class="w-full bg-white/50 border border-slate-200 focus:border-blue-500/50 focus:ring-blue-500/20 text-slate-900 rounded-xl px-4 py-3 transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm" placeholder="150000"
                    :class="holiday.is_holiday && price >= suggestedPrice ? 'border-amber-600' : ''">
                <template x-if="holiday.is_holiday && price >= suggestedPrice">
                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs px-2 py-0.5 bg-amber-900/50 text-amber-300 rounded" x-text="'+' + surchargePercent + '%'"></span>
                </template>
            </div>
            @error('price')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror

            {{-- Quick price buttons --}}
            <div x-show="basePrice > 0" x-cloak class="flex flex-wrap gap-2 mt-2">
                <button type="button" @click="price = basePrice"
                        class="text-xs px-3 py-1 rounded-lg transition-colors"
                        :class="price == basePrice ? 'bg-blue-600 text-white' : 'bg-slate-50 text-slate-600 hover:text-slate-900 border border-slate-300'">
                    Normal
                </button>
                <button type="button" @click="price = Math.round(basePrice * 1.15 / 1000) * 1000"
                        class="text-xs px-3 py-1 rounded-lg transition-colors"
                        :class="price == Math.round(basePrice * 1.15 / 1000) * 1000 ? 'bg-violet-600 text-white' : 'bg-slate-50 text-slate-600 hover:text-slate-900 border border-slate-300'">
                    +15% Peak
                </button>
                <button type="button" @click="price = Math.round(basePrice * 1.25 / 1000) * 1000"
                        class="text-xs px-3 py-1 rounded-lg transition-colors"
                        :class="price == Math.round(basePrice * 1.25 / 1000) * 1000 ? 'bg-rose-600 text-white' : 'bg-slate-50 text-slate-600 hover:text-slate-900 border border-slate-300'">
                    +25% Libur
                </button>
                <button type="button" @click="price = Math.round(basePrice * 1.50 / 1000) * 1000"
                        class="text-xs px-3 py-1 rounded-lg transition-colors"
                        :class="price == Math.round(basePrice * 1.50 / 1000) * 1000 ? 'bg-amber-600 text-white' : 'bg-slate-50 text-slate-600 hover:text-slate-900 border border-slate-300'">
                    +50% Lebaran
                </button>
            </div>
        </div>
        <div class="flex gap-3 pt-2">
            <a href="{{ route('admin.schedules.index') }}" class="flex-1 py-2.5 text-center border border-slate-300 text-slate-700 rounded-xl text-sm hover:bg-slate-50 transition-colors">Batal</a>
            <button type="submit" class="flex-1 py-2.5 bg-blue-600 hover:bg-blue-500 text-white font-semibold rounded-xl text-sm transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                    :disabled="!routeInfo.distance || isCalculating">Simpan Jadwal</button>
        </div>
    </form>
</div>
@endsection

@php
    $routesJson = $routes->map(function($r) {
        return [
            'id' => $r->id,
            'origin' => $r->origin,
            'destination' => $r->destination,
            'distance_km' => $r->distance_km,
            'duration_minutes' => $r->duration_minutes,
        ];
    })->values();
@endphp

@push('scripts')
<script>
    function scheduleForm() {
        const existingRoutes = @json($routesJson);
        const calcDistanceUrl = '{{ route("admin.calculate-distance") }}';
        const checkHolidayUrl = '{{ route("admin.check-holiday-price") }}';

        return {
            selectedOrigin: '{{ old("origin", "") }}',
            selectedDestination: '{{ old("destination", "") }}',
            existingRoute: null,
            isCalculating: false,
            calcError: null,
            departureTime: '{{ old("departure_time") }}',
            price: {{ old('price', 0) }},
            routeInfo: { distance: 0, duration: 0 },
            basePrice: 0,
            suggestedPrice: 0,
            surchargeAmount: 0,
            surchargePercent: 0,
            holiday: { is_holiday: false, name: null, multiplier: 1.0, type: null },

            async onSelectionChange() {
                this.existingRoute = null;
                this.routeInfo = { distance: 0, duration: 0 };
                this.basePrice = 0;
                this.calcError = null;

                if (!this.selectedOrigin || !this.selectedDestination || this.selectedOrigin === this.selectedDestination) {
                    return;
                }

                // 1. Check if existing route exists
                const found = existingRoutes.find(
                    r => r.origin === this.selectedOrigin && r.destination === this.selectedDestination
                );

                if (found) {
                    this.existingRoute = found;
                    this.routeInfo = { distance: found.distance_km, duration: found.duration_minutes };
                    const pricePerKm = {{ $pricePer250km / 250 }};
                    this.basePrice = Math.round(found.distance_km * pricePerKm / 1000) * 1000;
                    this.price = this.basePrice;
                } else {
                    // 2. Calculate via API
                    this.isCalculating = true;
                    try {
                        const url = `${calcDistanceUrl}?origin=${encodeURIComponent(this.selectedOrigin)}&destination=${encodeURIComponent(this.selectedDestination)}`;
                        const res = await fetch(url);
                        if (res.ok) {
                            const data = await res.json();
                            this.routeInfo = { distance: data.distance_km, duration: data.duration_minutes };
                            this.basePrice = data.estimated_price;
                            this.price = this.basePrice;
                        } else {
                            const err = await res.json();
                            this.calcError = err.error || 'Gagal menghitung jarak';
                        }
                    } catch (e) {
                        this.calcError = 'Gagal menghubungi server';
                        console.error(e);
                    } finally {
                        this.isCalculating = false;
                    }
                }

                // Re-check holiday
                if (this.departureTime) this.checkHoliday();
            },

            async checkHoliday() {
                if (!this.departureTime || this.basePrice <= 0) return;

                try {
                    const url = `${checkHolidayUrl}?date=${encodeURIComponent(this.departureTime)}&base_price=${this.basePrice}`;
                    const res = await fetch(url);
                    if (res.ok) {
                        const data = await res.json();
                        this.holiday = data.holiday;
                        this.suggestedPrice = data.final_price;
                        this.surchargeAmount = data.surcharge;
                        this.surchargePercent = data.percentage;
                    }
                } catch (e) {
                    console.error('Gagal cek hari libur:', e);
                }
            },

            formatDuration(mins) {
                if (!mins) return '-';
                const h = Math.floor(mins / 60);
                const m = mins % 60;
                if (h > 0 && m > 0) return h + 'j ' + m + 'm';
                if (h > 0) return h + ' jam';
                return m + ' menit';
            },

            init() {
                if (this.selectedOrigin && this.selectedDestination) {
                    this.$nextTick(() => this.onSelectionChange());
                }
            }
        }
    }
</script>
@endpush
