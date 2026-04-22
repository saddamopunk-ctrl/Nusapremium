@extends('layouts.app')
@section('title', 'Edit Rute')
@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="text-2xl font-bold text-slate-900 mb-2">Edit Rute</h1>
    <p class="text-slate-600 text-sm mb-6">Pulau Sulawesi — kota, kabupaten & kecamatan</p>

    <form method="POST" action="{{ route('admin.routes.update', $route) }}" class="bg-white/90 backdrop-blur-xl border border-slate-300/50 rounded-3xl p-8 shadow-2xl space-y-5"
          x-data="routeForm()">
        @csrf @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            {{-- Kota Asal --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Kota Asal <span class="text-red-400">*</span></label>
                <div class="relative" x-data="{ open: false, search: origin }" @click.away="open = false">
                    <input type="text" x-model="search" @focus="open = true"
                           placeholder="Cari kota / kabupaten..."
                           autocomplete="off"
                           class="w-full bg-white/50 border border-slate-200 focus:border-blue-500/50 focus:ring-blue-500/20 text-slate-900 rounded-xl px-4 py-3 transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
                           :class="origin ? 'border-emerald-600' : ''">
                    <input type="hidden" name="origin" x-model="origin">

                    <div x-show="open" x-cloak
                         class="absolute z-30 mt-1 w-full max-h-64 overflow-y-auto bg-slate-50 border border-slate-300 rounded-xl shadow-2xl">
                        <template x-for="city in filteredCities(search, destination)" :key="city">
                            <button type="button"
                                    @click="origin = city; search = city; open = false; calculate()"
                                    class="w-full text-left px-4 py-2 text-sm text-slate-700 hover:bg-blue-600 hover:text-white transition-colors flex items-center justify-between gap-2"
                                    :class="origin === city ? 'bg-blue-900/50 text-blue-300' : ''">
                                <span x-text="city"></span>
                                <span class="text-[10px] px-1.5 py-0.5 rounded flex-shrink-0"
                                      :class="citiesData[city]?.type === 'kota' ? 'bg-blue-900/60 text-blue-300' : (citiesData[city]?.type === 'kabupaten' ? 'bg-purple-900/60 text-purple-300' : 'bg-slate-100 text-slate-600')"
                                      x-text="citiesData[city]?.type || ''"></span>
                            </button>
                        </template>
                        <div x-show="filteredCities(search, destination).length === 0" class="px-4 py-3 text-sm text-slate-500 text-center">
                            Lokasi tidak ditemukan
                        </div>
                    </div>
                </div>
                @error('origin')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            {{-- Kota Tujuan --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Kota Tujuan <span class="text-red-400">*</span></label>
                <div class="relative" x-data="{ open: false, search: destination }" @click.away="open = false">
                    <input type="text" x-model="search" @focus="open = true"
                           placeholder="Cari kota / kabupaten..."
                           autocomplete="off"
                           class="w-full bg-white/50 border border-slate-200 focus:border-blue-500/50 focus:ring-blue-500/20 text-slate-900 rounded-xl px-4 py-3 transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
                           :class="destination ? 'border-emerald-600' : ''">
                    <input type="hidden" name="destination" x-model="destination">

                    <div x-show="open" x-cloak
                         class="absolute z-30 mt-1 w-full max-h-64 overflow-y-auto bg-slate-50 border border-slate-300 rounded-xl shadow-2xl">
                        <template x-for="city in filteredCities(search, origin)" :key="city">
                            <button type="button"
                                    @click="destination = city; search = city; open = false; calculate()"
                                    class="w-full text-left px-4 py-2 text-sm text-slate-700 hover:bg-blue-600 hover:text-white transition-colors flex items-center justify-between gap-2"
                                    :class="destination === city ? 'bg-blue-900/50 text-blue-300' : ''">
                                <span x-text="city"></span>
                                <span class="text-[10px] px-1.5 py-0.5 rounded flex-shrink-0"
                                      :class="citiesData[city]?.type === 'kota' ? 'bg-blue-900/60 text-blue-300' : (citiesData[city]?.type === 'kabupaten' ? 'bg-purple-900/60 text-purple-300' : 'bg-slate-100 text-slate-600')"
                                      x-text="citiesData[city]?.type || ''"></span>
                            </button>
                        </template>
                        <div x-show="filteredCities(search, origin).length === 0" class="px-4 py-3 text-sm text-slate-500 text-center">
                            Lokasi tidak ditemukan
                        </div>
                    </div>
                </div>
                @error('destination')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- Swap Button --}}
        <div class="flex justify-center -mt-2 -mb-2" x-show="origin && destination">
            <button type="button" @click="swapCities()"
                    class="p-2 bg-slate-50 border border-slate-300 hover:border-blue-500 rounded-full text-slate-600 hover:text-blue-400 transition-all hover:rotate-180 duration-300"
                    title="Tukar kota asal & tujuan">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
            </button>
        </div>

        {{-- Province info --}}
        <div x-show="origin && destination && originProv && destProv" x-cloak x-transition class="flex items-center gap-2 text-xs">
            <span class="text-slate-500">📍</span>
            <span class="text-slate-600" x-text="originProv"></span>
            <span class="text-slate-600">→</span>
            <span class="text-slate-600" x-text="destProv"></span>
            <template x-if="originProv !== destProv">
                <span class="text-amber-500 ml-1">(lintas provinsi)</span>
            </template>
        </div>

        {{-- Auto-calculated result card --}}
        <div x-show="showEstimate" x-cloak x-transition class="bg-gradient-to-r from-blue-950/60 to-slate-900 border border-blue-800/40 rounded-2xl p-5">
            <div class="flex items-center gap-2 mb-3">
                <span class="text-blue-400">📊</span>
                <h3 class="text-sm font-semibold text-blue-300">Estimasi Baru</h3>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <div class="bg-slate-50/60 rounded-xl p-3 text-center border border-slate-300/50">
                    <p class="text-2xl font-bold text-slate-900" x-text="Number(calc_distance).toLocaleString('id') + ' km'"></p>
                    <p class="text-xs text-slate-600 mt-1">Jarak</p>
                </div>
                <div class="bg-slate-50/60 rounded-xl p-3 text-center border border-slate-300/50">
                    <p class="text-2xl font-bold text-slate-900" x-text="formatDuration(calc_duration)"></p>
                    <p class="text-xs text-slate-600 mt-1">Durasi</p>
                </div>
                <div class="bg-slate-50/60 rounded-xl p-3 text-center border border-slate-300/50">
                    <p class="text-2xl font-bold text-emerald-400" x-text="'Rp ' + Number(calc_price).toLocaleString('id')"></p>
                    <p class="text-xs text-slate-600 mt-1">Harga/Kursi</p>
                </div>
            </div>
            <button type="button" @click="distance_km = calc_distance; duration_minutes = calc_duration; showEstimate = false;"
                    class="mt-3 text-xs text-blue-400 hover:text-blue-300 font-semibold transition-colors">
                🔄 Pakai Estimasi Baru
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Jarak (km) <span class="text-red-400">*</span></label>
                <input type="number" name="distance_km" x-model="distance_km" required min="1"
                    class="w-full bg-white/50 border border-slate-200 focus:border-blue-500/50 focus:ring-blue-500/20 text-slate-900 rounded-xl px-4 py-3 transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                @error('distance_km')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Durasi (menit) <span class="text-red-400">*</span></label>
                <input type="number" name="duration_minutes" x-model="duration_minutes" required min="1"
                    class="w-full bg-white/50 border border-slate-200 focus:border-blue-500/50 focus:ring-blue-500/20 text-slate-900 rounded-xl px-4 py-3 transition-all focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                @error('duration_minutes')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="flex items-center gap-3">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" {{ $route->is_active ? 'checked' : '' }} class="w-4 h-4 accent-blue-500">
            <label class="text-sm text-slate-700">Rute Aktif</label>
        </div>
        <div class="flex gap-3 pt-2">
            <a href="{{ route('admin.routes.index') }}" class="flex-1 py-2.5 text-center border border-slate-300 text-slate-700 rounded-xl text-sm hover:bg-slate-50 transition-colors">Batal</a>
            <button type="submit" class="flex-1 py-2.5 bg-blue-600 hover:bg-blue-500 text-white font-semibold rounded-xl text-sm transition-colors">Update Rute</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function routeForm() {
        return {
            cities: @json($cities),
            citiesData: @json($citiesData),
            origin: '{{ old("origin", $route->origin) }}',
            destination: '{{ old("destination", $route->destination) }}',
            distance_km: {{ old('distance_km', $route->distance_km) }},
            duration_minutes: {{ old('duration_minutes', $route->duration_minutes) }},
            calc_distance: 0,
            calc_duration: 0,
            calc_price: 0,
            showEstimate: false,
            isCalculating: false,

            get originProv() {
                return this.citiesData[this.origin]?.provinsi || '';
            },
            get destProv() {
                return this.citiesData[this.destination]?.provinsi || '';
            },

            filteredCities(search, exclude) {
                let list = this.cities.filter(c => c !== exclude);
                if (search) {
                    const q = search.toLowerCase();
                    list = list.filter(c => c.toLowerCase().includes(q));
                }
                const typeOrder = { 'kota': 0, 'kabupaten': 1, 'kecamatan': 2 };
                list.sort((a, b) => {
                    const ta = typeOrder[this.citiesData[a]?.type] ?? 3;
                    const tb = typeOrder[this.citiesData[b]?.type] ?? 3;
                    return ta !== tb ? ta - tb : a.localeCompare(b);
                });
                return list;
            },

            swapCities() {
                const temp = this.origin;
                this.origin = this.destination;
                this.destination = temp;
            },

            async calculate() {
                if (!this.origin || !this.destination || this.origin === this.destination) return;

                this.isCalculating = true;
                this.showEstimate = false;
                try {
                    const res = await fetch(`{{ route('admin.calculate-distance') }}?origin=${encodeURIComponent(this.origin)}&destination=${encodeURIComponent(this.destination)}`);
                    if (res.ok) {
                        const data = await res.json();
                        this.calc_distance = data.distance_km;
                        this.calc_duration = data.duration_minutes;
                        this.calc_price = data.estimated_price;
                        this.showEstimate = true;
                    }
                } catch (e) {
                    console.error('Gagal menghitung jarak:', e);
                } finally {
                    this.isCalculating = false;
                }
            },

            formatDuration(mins) {
                if (!mins) return '-';
                const h = Math.floor(mins / 60);
                const m = mins % 60;
                if (h > 0 && m > 0) return h + 'j ' + m + 'm';
                if (h > 0) return h + ' jam';
                return m + ' menit';
            }
        }
    }
</script>
@endpush
