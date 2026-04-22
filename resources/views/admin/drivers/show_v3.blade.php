@extends('layouts.app')
@section('title', 'LIVE TRACKING V3 - [FORCE UPDATE]')
@section('content')
<div class="min-h-screen bg-slate-950 text-white pt-24 pb-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">
        
        {{-- 1. HEADER (STAYS ON TOP) --}}
        <div class="bg-indigo-600 rounded-2xl p-6 mb-6 shadow-xl flex flex-col md:flex-row justify-between items-center gap-4">
            <div>
                <h1 class="text-2xl font-black uppercase tracking-tight">{{ $driver->user->name }}</h1>
                <p class="text-indigo-200 text-xs font-bold uppercase tracking-widest mt-1 italic">Sopir Bus Nusa Premium</p>
            </div>
            <div class="bg-white/20 px-6 py-2 rounded-xl border border-white/30 text-center">
                <span class="text-[10px] block font-black text-indigo-100 uppercase mb-0.5">TUJUAN AKHIR</span>
                <span class="text-xl font-black italic tracking-widest">PALU</span>
            </div>
        </div>

        {{-- 2. MAP (SIMPLE & LARGE) --}}
        <div class="bg-slate-900 border-4 border-slate-800 rounded-3xl overflow-hidden shadow-2xl mb-6">
            <div id="map-v3" class="w-full h-[500px]"></div>
        </div>

        {{-- 3. CONTROLS (DIRECTLY BELOW MAP) --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- SIMULATION BUTTONS --}}
            <div class="md:col-span-1 bg-slate-900 p-6 rounded-3xl border border-white/5 flex flex-col justify-center items-center gap-4">
                <button id="btnStart" class="w-full py-4 bg-emerald-600 hover:bg-emerald-500 text-white font-black uppercase text-sm rounded-2xl shadow-xl shadow-emerald-600/20 cursor-pointer transition-all active:scale-95 border-b-4 border-emerald-800 hover:border-b-2">
                    START TRACKING
                </button>
                <button id="btnStop" class="hidden w-full py-4 bg-rose-600 hover:bg-rose-500 text-white font-black uppercase text-sm rounded-2xl shadow-xl cursor-pointer">
                    BERHENTI
                </button>
                <p class="text-[10px] text-slate-500 text-center font-bold uppercase tracking-widest">Klik "Start" untuk mulai melacak bus Pak Budi</p>
            </div>

            {{-- TRACKING LOGS --}}
            <div class="md:col-span-2 bg-slate-900 p-6 rounded-3xl border border-white/5 h-[160px] flex flex-col">
                <div class="flex items-center gap-2 mb-3">
                    <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest">Live GPS Engine Output</h3>
                </div>
                <div id="log-v3" class="flex-1 font-mono text-[10px] text-emerald-400/80 space-y-1 overflow-y-auto scrollbar-hide bg-black/40 p-4 rounded-xl border border-white/5">
                    > SYSTEM READY. WAITING FOR START SIGNAL...
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Assets --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
    .leaflet-container { background: #020617 !important; }
    .scrollbar-hide::-webkit-scrollbar { display: none; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const map = L.map('map-v3', { zoomControl: true, attributionControl: false }).setView([-5.148, 119.432], 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
        setTimeout(() => { map.invalidateSize(); }, 500);

        const busIcon = L.divIcon({
            className: 'bus-marker',
            html: `<div class="w-12 h-12 bg-indigo-600 rounded-full border-4 border-white shadow-2xl flex items-center justify-center relative">
                    <span class="text-2xl">🚌</span>
                    <div class="absolute -top-1 -right-1 w-4 h-4 bg-emerald-500 rounded-full animate-ping border-2 border-slate-950"></div>
                   </div>`,
            iconSize: [48, 48],
            iconAnchor: [24, 24]
        });

        const marker = L.marker([-5.148, 119.432], {icon: busIcon}).addTo(map);
        let curLat = -5.148, curLng = 119.432, animId, simInt, routeLine;

        function addLog(msg) {
            const log = document.getElementById('log-v3');
            log.innerHTML = `<div>> ${msg}</div>` + log.innerHTML;
        }

        // Fungsi Animasi Mulus Tanpa Jitter (Menempel di Jalur Ungu)
        function moveSmoothly(data) {
            addLog(`GPS SYNC: [${data.latitude.toFixed(4)}, ${data.longitude.toFixed(4)}] | GOAL: ${data.target}`);
            
            // Gambar rute jalan raya asli jika belum ada (OSRM)
            if (!routeLine && data.route) {
                const waypoints = data.route.map(p => `${p.lng},${p.lat}`).join(';');
                fetch(`https://router.project-osrm.org/route/v1/driving/${waypoints}?overview=full&geometries=geojson`)
                    .then(r => r.json()).then(res => {
                        if (res.routes && res.routes[0]) {
                            const road = res.routes[0].geometry.coordinates.map(c => [c[1], c[0]]);
                            if (routeLine) map.removeLayer(routeLine);
                            routeLine = L.polyline(road, {color: '#6366f1', weight: 6, opacity: 0.6}).addTo(map);
                            
                            // Zoom otomatis pada awal simulasi untuk melihat jalur
                            if (data.debug && data.debug.dist_to_target > 0.1) {
                                map.fitBounds(routeLine.getBounds(), {padding: [50, 50]});
                            }
                        }
                    });
            }

            const startLat = curLat, startLng = curLng, targetLat = data.latitude, targetLng = data.longitude;
            const startTime = performance.now();
            
            function step(now) {
                const t = Math.min((now - startTime) / 1900, 1); 
                curLat = startLat + (targetLat - startLat) * t;
                curLng = startLng + (targetLng - startLng) * t;
                marker.setLatLng([curLat, curLng]);
                
                // Fokus otomatis ke bus secara halus
                map.setView([curLat, curLng], map.getZoom(), {animate: false});
                
                if (t < 1) animId = requestAnimationFrame(step);
            }
            cancelAnimationFrame(animId);
            animId = requestAnimationFrame(step);
        }

        document.getElementById('btnStart').onclick = function() {
            this.classList.add('hidden');
            document.getElementById('btnStop').classList.remove('hidden');
            addLog("ENGINE START: TRACKING ROAD GEOMETRY...");
            
            // LAKUKAN SIMULASI & LANGSUNG UPDATE DARI RESPONSE (Menghilangkan Jitter bolak-balik)
            fetch("{{ route('admin.drivers.simulate', $driver->id) }}?reset=1", {method: 'POST', headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}})
                .then(r => r.json()).then(data => {
                    moveSmoothly(data);
                    simInt = setInterval(() => {
                        fetch("{{ route('admin.drivers.simulate', $driver->id) }}", {method: 'POST', headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}})
                            .then(r => r.json()).then(newData => moveSmoothly(newData));
                    }, 2000);
                });
        };

        document.getElementById('btnStop').onclick = () => {
            clearInterval(simInt);
            location.reload();
        };
    });
</script>
@endsection
