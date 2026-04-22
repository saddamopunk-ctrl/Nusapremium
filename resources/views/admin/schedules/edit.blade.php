@extends('layouts.app')
@section('title', 'Edit Jadwal')
@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300 tracking-tight mb-8">Edit Jadwal</h1>
    <form method="POST" action="{{ route('admin.schedules.update', $schedule) }}" class="bg-white/90 backdrop-blur-xl border border-slate-300/50 rounded-3xl p-8 shadow-2xl space-y-5"
          x-data="editScheduleForm()">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Bus</label>
            <select name="bus_id" required class="w-full bg-white/50 border border-slate-200 focus:border-blue-500/50 focus:ring-blue-500/20 text-slate-900 rounded-xl px-4 py-3 transition-all text-sm">
                @foreach($buses as $bus)
                    <option value="{{ $bus->id }}" {{ old('bus_id', $schedule->bus_id) == $bus->id ? 'selected' : '' }}>
                        {{ $bus->name }} ({{ $bus->plate_number }}) — {{ $bus->total_seats }} kursi
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Rute Awal & Rute Tujuan --}}
        <div class="space-y-4">
            <div class="flex items-center gap-2 mb-1">
                <div class="w-2 h-2 rounded-full bg-emerald-400"></div>
                <span class="text-sm font-medium text-slate-700">Rute Perjalanan</span>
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
                                    <option value="{{ $city['name'] }}">
                                        {{ $city['name'] }}
                                        @if($city['type'] === 'kabupaten') (Kab.)
                                        @elseif($city['type'] === 'kecamatan') (Kec.)
                                        @endif
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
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
                                    <option value="{{ $city['name'] }}"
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
                </div>
            </div>

            {{-- Route Info Card --}}
            <div x-show="selectedOrigin && selectedDestination && selectedOrigin !== selectedDestination && routeInfo.distance > 0" x-cloak x-transition
                 class="bg-gradient-to-r from-emerald-950/40 via-slate-900 to-blue-950/40 border border-slate-300/50 rounded-xl p-4">
                <div class="flex items-center justify-between">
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
                    <div class="flex items-center gap-4 text-xs text-slate-600">
                        <span x-text="routeInfo.distance + ' km'"></span>
                        <span x-text="formatDuration(routeInfo.duration)"></span>
                        <div class="flex items-center gap-2 text-emerald-400 font-bold bg-emerald-950/30 px-2 py-1 rounded border border-emerald-500/20 ml-2">
                             <span>💰 Patokan: Rp <span x-text="Number(basePrice).toLocaleString('id')"></span></span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Loading --}}
            <div x-show="isCalculating" x-cloak class="bg-slate-50/50 border border-slate-300 rounded-xl p-4 animate-pulse">
                <div class="flex items-center gap-3">
                    <div class="w-5 h-5 border-2 border-blue-400 border-t-transparent rounded-full animate-spin"></div>
                    <span class="text-slate-600 text-sm">Menghitung jarak...</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Waktu Berangkat</label>
                <input type="datetime-local" name="departure_time" value="{{ old('departure_time', $schedule->departure_time->format('Y-m-d\TH:i')) }}" required
                    class="w-full bg-white/50 border border-slate-200 focus:border-blue-500/50 focus:ring-blue-500/20 text-slate-900 rounded-xl px-4 py-3 transition-all text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Waktu Tiba</label>
                <input type="datetime-local" name="arrival_time" value="{{ old('arrival_time', $schedule->arrival_time->format('Y-m-d\TH:i')) }}" required
                    class="w-full bg-white/50 border border-slate-200 focus:border-blue-500/50 focus:ring-blue-500/20 text-slate-900 rounded-xl px-4 py-3 transition-all text-sm">
            </div>
        </div>
        <div class="grid grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price', $schedule->price) }}" required
                    class="w-full bg-white/50 border border-slate-200 focus:border-blue-500/50 focus:ring-blue-500/20 text-slate-900 rounded-xl px-4 py-3 transition-all text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Status</label>
                <select name="status" class="w-full bg-white/50 border border-slate-200 focus:border-blue-500/50 focus:ring-blue-500/20 text-slate-900 rounded-xl px-4 py-3 transition-all text-sm">
                    @foreach(['scheduled','departed','arrived','cancelled'] as $s)
                        <option value="{{ $s }}" {{ old('status', $schedule->status) === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="flex gap-3 pt-2">
            <a href="{{ route('admin.schedules.index') }}" class="flex-1 py-2.5 text-center border border-slate-300 text-slate-700 rounded-xl text-sm hover:bg-slate-50 transition-colors">Batal</a>
            <button type="submit" class="flex-1 py-2.5 bg-blue-600 hover:bg-blue-500 text-white font-semibold rounded-xl text-sm transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                    :disabled="!routeInfo.distance || isCalculating">Update Jadwal</button>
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
    function editScheduleForm() {
        const existingRoutes = @json($routesJson);
        const calcDistanceUrl = '{{ route("admin.calculate-distance") }}';

        const pricePerKm = {{ $pricePer250km / 250 }};

        return {
            selectedOrigin: '{{ old("origin", $schedule->route->origin) }}',
            selectedDestination: '{{ old("destination", $schedule->route->destination) }}',
            isCalculating: false,
            routeInfo: { distance: {{ $schedule->route->distance_km }}, duration: {{ $schedule->route->duration_minutes }} },
            basePrice: Math.round({{ $schedule->route->distance_km }} * pricePerKm / 1000) * 1000,

            async onSelectionChange() {
                this.routeInfo = { distance: 0, duration: 0 };
                this.basePrice = 0;

                if (!this.selectedOrigin || !this.selectedDestination || this.selectedOrigin === this.selectedDestination) {
                    return;
                }

                // Check existing routes first
                const found = existingRoutes.find(
                    r => r.origin === this.selectedOrigin && r.destination === this.selectedDestination
                );

                if (found) {
                    this.routeInfo = { distance: found.distance_km, duration: found.duration_minutes };
                    this.basePrice = Math.round(found.distance_km * pricePerKm / 1000) * 1000;
                } else {
                    // Calculate via API
                    this.isCalculating = true;
                    try {
                        const url = `${calcDistanceUrl}?origin=${encodeURIComponent(this.selectedOrigin)}&destination=${encodeURIComponent(this.selectedDestination)}`;
                        const res = await fetch(url);
                        if (res.ok) {
                            const data = await res.json();
                            this.routeInfo = { distance: data.distance_km, duration: data.duration_minutes };
                            this.basePrice = data.estimated_price;
                        }
                    } catch (e) {
                        console.error(e);
                    } finally {
                        this.isCalculating = false;
                    }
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
