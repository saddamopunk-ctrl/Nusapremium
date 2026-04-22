@extends('layouts.app')
@section('title', 'Detail Supir armada - [LIVE]')
@section('content')
<div class="relative min-h-[85vh] overflow-hidden bg-slate-950">
    {{-- Animasi Background Premium --}}
    <div class="absolute inset-0 z-0 pointer-events-none">
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-indigo-600/20 rounded-full mix-blend-screen filter blur-3xl opacity-50 animate-pulse"></div>
        <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-blue-600/10 rounded-full mix-blend-screen filter blur-3xl opacity-30"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 pt-32 pb-12">
        <a href="{{ route('admin.drivers.index') }}" class="px-5 py-2 bg-white/5 hover:bg-white/10 text-slate-300 hover:text-white rounded-2xl text-xs font-bold border border-white/10 transition-all flex items-center gap-2 mb-8 group w-fit backdrop-blur-md shadow-2xl">
            <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"></path>
            </svg>
            KEMBALI KE DAFTAR
        </a>

        <div class="bg-slate-900/80 backdrop-blur-2xl border border-white/10 rounded-[2.5rem] shadow-3xl p-10 mb-8 overflow-hidden relative">
            <div class="flex flex-col md:flex-row items-start justify-between gap-6 relative z-10">
                <div class="flex items-center gap-6">
                    <div class="w-20 h-20 bg-gradient-to-br from-indigo-500 to-blue-600 rounded-3xl flex items-center justify-center text-3xl shadow-lg shadow-indigo-500/20 rotate-3">
                        👤
                    </div>
                    <div>
                        <h1 class="text-4xl font-black text-white tracking-tight mb-2">{{ $driver->user->name }}</h1>
                        <p class="text-slate-400 flex items-center gap-2 font-medium">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            DIKEMUDIKAN OLEH SUPIR PROFESIONAL
                        </p>
                    </div>
                </div>
                
                <div class="flex flex-col items-end gap-3">
                    @php
                        $statusBadge = match($driver->status) {
                            'siap' => 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30',
                            'berangkat' => 'bg-indigo-500/20 text-indigo-400 border-indigo-500/30',
                            'kendala' => 'bg-rose-500/20 text-rose-400 border-rose-500/30',
                            default => 'bg-slate-500/20 text-slate-400 border-white/10',
                        };
                    @endphp
                    <div class="px-6 py-2.5 rounded-2xl border {{ $statusBadge }} uppercase font-black text-xs tracking-[0.2em] shadow-xl">
                        STATUS: {{ $driver->status }}
                    </div>
                    
                    {{-- Ultra-Modern Debug Log --}}
                    <div id="simDebug" class="bg-black/40 backdrop-blur-md rounded-2xl border border-white/5 p-4 w-72 h-32 hidden">
                        <div class="flex justify-between items-center mb-2 border-b border-white/10 pb-2">
                            <span class="text-[9px] font-black text-indigo-400 tracking-widest uppercase">Live Tracking Engine</span>
                            <span id="logTime" class="text-[9px] text-slate-500 font-mono">--:--:--</span>
                        </div>
                        <div id="logContent" class="text-[10px] font-mono text-emerald-400/90 space-y-1 overflow-y-auto h-16 scrollbar-hide">
                            > SYSTEM READY...
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12 pt-10 border-t border-white/5">
                <div class="p-6 bg-white/5 rounded-[2rem] border border-white/5 hover:bg-white/10 transition-colors">
                    <h3 class="text-[10px] text-indigo-400 font-black uppercase tracking-widest mb-3">ARMADA BUS</h3>
                    <div class="text-xl text-white font-bold tracking-tight">{{ $driver->bus->name ?? 'Aneka' }}</div>
                    <div class="text-xs text-slate-500 mt-1">Nusa Premium Transport</div>
                </div>
                <div class="p-6 bg-white/5 rounded-[2rem] border border-white/5 hover:bg-white/10 transition-colors">
                    <h3 class="text-[10px] text-indigo-400 font-black uppercase tracking-widest mb-3">LOKASI & TUJUAN</h3>
                    <div id="display-location" class="text-xl text-white font-bold tracking-tight bg-gradient-to-r from-white to-slate-400 bg-clip-text text-transparent italic">Menuju Palu</div>
                    <div class="text-xs text-slate-500 mt-1">Update Real-Time Terdeteksi</div>
                </div>
                <div class="p-6 bg-white/5 rounded-[2rem] border border-white/5 hover:bg-white/10 transition-colors">
                    <h3 class="text-[10px] text-indigo-400 font-black uppercase tracking-widest mb-3">LAST SEEN</h3>
                    <div class="text-xl text-white font-bold tracking-tight">{{ $driver->last_reported_at ? \Carbon\Carbon::parse($driver->last_reported_at)->diffForHumans() : 'Baru saja' }}</div>
                    <div class="text-xs text-slate-500 mt-1">GPS Heartbeat Active</div>
                </div>
            </div>
        </div>

        {{-- Map Section with Glassmorphism --}}
        <div class="bg-slate-900/50 backdrop-blur-xl border border-white/10 rounded-[3rem] p-2 relative shadow-4xl group">
            {{-- Title Overlay --}}
            <div class="absolute top-8 left-8 z-50 bg-black/80 backdrop-blur-xl px-6 py-3 rounded-2xl border border-white/20">
                <h3 class="text-[10px] font-black text-indigo-400 uppercase tracking-[0.3em] flex items-center gap-3">
                    <span class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                    </span>
                    LIVE TRACKING (GPS)
                </h3>
            </div>

            {{-- Controls Overlay --}}
            <div class="absolute top-8 right-8 z-50 flex gap-3">
                <button id="startSimulation" class="px-8 py-4 bg-indigo-600 hover:bg-indigo-500 hover:scale-105 hover:ring-4 hover:ring-indigo-500/20 text-white text-xs font-black uppercase tracking-widest rounded-2xl transition-all shadow-2xl shadow-indigo-600/40 cursor-pointer active:scale-95">Mulai Simulasi</button>
                <button id="stopSimulation" class="hidden px-8 py-4 bg-rose-600 hover:bg-rose-500 text-white text-xs font-black uppercase tracking-widest rounded-2xl transition-all shadow-2xl shadow-rose-600/40 cursor-pointer">Berhenti</button>
                
                <div class="flex items-center gap-3 px-4 py-3 bg-black/80 backdrop-blur-xl rounded-2xl border border-white/20">
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Focus</span>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" id="autoFocusToggle" class="sr-only peer" checked>
                        <div class="w-10 h-5 bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[4px] after:left-[4px] after:bg-slate-400 after:rounded-full after:h-3 after:w-3 after:transition-all peer-checked:bg-indigo-500 after:peer-checked:bg-white text-white"></div>
                    </label>
                </div>
            </div>
            
            <div id="driver-map" class="w-full h-[650px] rounded-[2.8rem] z-0 grayscale-[0.2] brightness-[0.9]"></div>
        </div>
    </div>
</div>

{{-- Leaflet Assets --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
    .leaflet-container { background: #020617 !important; }
    .custom-bus-marker div { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    .scrollbar-hide::-webkit-scrollbar { display: none; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const lat = {{ $driver->latitude ?? -5.148 }};
        const lng = {{ $driver->longitude ?? 119.432 }};
        
        const map = L.map('driver-map', { 
            zoomControl: false,
            attributionControl: false
        }).setView([lat, lng], 14);

        // Menggunakan server peta Dark Mode yang lebih stabil
        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; CartoDB',
            subdomains: 'abcd',
            maxZoom: 20
        }).addTo(map);

        // Perbaikan vital untuk peta yang muncul putih (blank)
        setTimeout(() => { map.invalidateSize(); }, 500);

        const busIcon = L.divIcon({
            className: 'custom-bus-marker',
            html: `<div class="w-14 h-14 flex items-center justify-center bg-indigo-600 border-4 border-white rounded-full shadow-2xl relative">
                    <span class="text-3xl">🚌</span>
                    <div class="absolute -top-1 -right-1 w-4 h-4 bg-emerald-500 border-2 border-slate-900 rounded-full animate-pulse"></div>
                   </div>`,
            iconSize: [56, 56],
            iconAnchor: [28, 28]
        });

        const marker = L.marker([lat, lng], {icon: busIcon}).addTo(map)
            .bindPopup(`
                <div class="p-2 text-center min-w-[120px]">
                    <div class="text-[10px] font-black text-indigo-500 uppercase tracking-tighter mb-1">{{ $driver->bus->name ?? 'Aneka' }}</div>
                    <div class="text-xs font-bold text-slate-800" id="current-status">Menuju Palu</div>
                </div>
            `).openPopup();
        
        let currentLat = lat;
        let currentLng = lng;
        let animationFrame;
        let routeLine;

        function animateMarker(targetLat, targetLng, duration = 2000) {
            const startLat = currentLat;
            const startLng = currentLng;
            const startTime = performance.now();

            function step(now) {
                const elapsed = now - startTime;
                const t = Math.min(elapsed / duration, 1);
                currentLat = startLat + (targetLat - startLat) * t;
                currentLng = startLng + (targetLng - startLng) * t;
                marker.setLatLng([currentLat, currentLng]);
                if (document.getElementById('autoFocusToggle').checked) map.panTo([currentLat, currentLng], { animate: false });
                if (t < 1) animationFrame = requestAnimationFrame(step);
            }
            cancelAnimationFrame(animationFrame);
            animationFrame = requestAnimationFrame(step);
        }

        function addLog(msg) {
            const content = document.getElementById('logContent');
            const div = document.createElement('div');
            div.textContent = "> " + msg;
            content.prepend(div);
            if (content.children.length > 8) content.lastChild.remove();
        }

        function refreshPos(isReset = false) {
            fetch("{{ route('admin.drivers.position', $driver->id) }}?t=" + Date.now())
                .then(r => r.json())
                .then(data => {
                    addLog(`BUS POSITION: ${data.latitude.toFixed(4)}, ${data.longitude.toFixed(4)} | KE: ${data.target}`);
                    
                    // Update UI Display Real-Time
                    const locDisplay = document.getElementById('display-location');
                    if (locDisplay) locDisplay.textContent = data.location;
                    
                    const markerPopup = document.getElementById('current-status');
                    if (markerPopup) markerPopup.textContent = data.location;

                    if (data.route && !routeLine) {
                        const wayString = data.route.map(p => `${p.lng},${p.lat}`).join(';');
                        fetch(`https://router.project-osrm.org/route/v1/driving/${wayString}?overview=full&geometries=geojson`)
                            .then(r => r.json()).then(o => {
                                if (o.routes && o.routes[0]) {
                                    const road = o.routes[0].geometry.coordinates.map(c => [c[1], c[0]]);
                                    routeLine = L.polyline(road, {color: '#6366f1', weight: 6, opacity: 0.8}).addTo(map);
                                    map.fitBounds(routeLine.getBounds(), {padding: [100, 100]});
                                }
                            });
                    }
                    if (isReset) {
                        currentLat = data.latitude; currentLng = data.longitude;
                        marker.setLatLng([data.latitude, data.longitude]);
                    } else {
                        animateMarker(data.latitude, data.longitude, 2000);
                    }
                });
        }

        let simInt;
        document.getElementById('startSimulation').onclick = () => {
            document.getElementById('startSimulation').classList.add('hidden');
            document.getElementById('stopSimulation').classList.remove('hidden');
            document.getElementById('simDebug').classList.remove('hidden');
            
            fetch("{{ route('admin.drivers.simulate', $driver->id) }}?reset=1", {method: 'POST', headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}})
                .then(() => { refreshPos(true); simInt = setInterval(() => {
                    fetch("{{ route('admin.drivers.simulate', $driver->id) }}", {method: 'POST', headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}})
                        .then(() => refreshPos(false));
                }, 2000); });
        };

        document.getElementById('stopSimulation').onclick = () => {
            clearInterval(simInt);
            location.reload();
        };
    });
</script>
@endsection
