@extends('layouts.app')
@section('title', 'Detail Supir armada')
@section('content')
<div class="relative min-h-[85vh] overflow-hidden">
    <div class="absolute inset-0 z-0 pointer-events-none">
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-blue-900/20 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob"></div>
    </div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 pt-32 pb-12">
        <a href="{{ route('admin.drivers.index') }}" class="px-4 py-1.5 bg-slate-50/80 hover:bg-slate-100 text-slate-700 hover:text-slate-900 rounded-full text-xs font-bold border border-slate-300 transition-all flex items-center gap-2 mb-6 group w-fit shadow-lg backdrop-blur-sm">
            <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"></path>
            </svg>
            Kembali
        </a>

        <div class="bg-white/90 backdrop-blur-xl border border-slate-300/50 rounded-3xl shadow-2xl p-8 mb-8">
            <div class="flex items-start justify-between">
                <div>
                    <h1 class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300 tracking-tight">{{ $driver->user->name }}</h1>
                    <p class="text-slate-600 mt-2 flex items-center gap-2">
                        <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2... // dll</path></svg>
                        {{ $driver->user->phone ?? 'Tidak ada nomor' }} 
                    </p>
                </div>
                <div class="text-right">
                    @php
                        $statusBadge = match($driver->status) {
                            'siap' => 'bg-emerald-900/50 text-emerald-300 border-emerald-700',
                            'menunggu' => 'bg-blue-900/50 text-blue-300 border-blue-700',
                            'berangkat' => 'bg-purple-900/50 text-purple-300 border-purple-700',
                            'kendala' => 'bg-red-900/50 text-red-300 border-red-700',
                            'istirahat' => 'bg-slate-100 text-slate-700 border-slate-300',
                            default => 'bg-slate-100 text-slate-700 border-slate-300',
                        };
                    @endphp
                    <div class="px-4 py-2 rounded-full border {{ $statusBadge }} inline-block uppercase font-bold tracking-wide">
                        Status: {{ ucfirst($driver->status) }}
                    </div>
                    <div id="simDebug" class="mt-4 p-3 bg-indigo-900 rounded-xl border border-indigo-700 font-mono text-[10px] text-emerald-400 hidden">
                        <div class="flex justify-between border-b border-indigo-800 pb-1 mb-1">
                            <span>LIVE TRACKING ENGINE (V2.1)</span>
                            <span id="logTime">--:--:--</span>
                        </div>
                        <div id="logContent" class="max-h-[60px] overflow-y-auto">
                            > Waiting for simulation...
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8 p-6 bg-slate-50/40 rounded-xl border border-slate-300/50">
                <div>
                    <h3 class="text-xs text-slate-500 uppercase tracking-wider mb-1">Armada</h3>
                    <div class="text-lg text-slate-900 font-medium">{{ $driver->bus->name ?? 'Belum Ditugaskan' }}</div>
                </div>
                <div>
                    <h3 class="text-xs text-slate-500 uppercase tracking-wider mb-1">Lokasi Terakhir</h3>
                    <div class="text-lg text-slate-900 font-medium">
                        {{ $driver->location ?? '-' }}
                        @if($driver->latitude && $driver->longitude)
                           <a href="https://maps.google.com/?q={{ $driver->latitude }},{{ $driver->longitude }}" target="_blank" class="text-sm text-blue-400 hover:text-blue-300 block mt-1">(Buka di Google Maps)</a>
                        @endif
                    </div>
                </div>
                <div>
                    <h3 class="text-xs text-slate-500 uppercase tracking-wider mb-1">Terakhir Laporan</h3>
                    <div class="text-lg text-slate-900 font-medium">{{ $driver->last_reported_at ? \Carbon\Carbon::parse($driver->last_reported_at)->timezone('Asia/Jakarta')->format('d M Y, H:i') : '-' }}</div>
                </div>
            </div>

            {{-- Mini Peta Lokasi --}}
            @if($driver->latitude && $driver->longitude)
                <div class="mt-10 p-5 border border-blue-900/40 bg-white rounded-3xl relative group transition-all duration-500 hover:border-blue-500/50 hover:shadow-[0_0_40px_rgba(59,130,246,0.2)]">
                    <div class="flex items-center justify-between mb-4 px-2">
                        <h3 class="text-sm font-bold text-blue-400 uppercase tracking-widest flex items-center gap-3">
                            <span class="relative flex h-3 w-3">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                            </span>
                            Live Traffic & Tracker (GPS)
                        </h3>
                        <div class="flex items-center gap-4">
                            {{-- Simulation Controls --}}
                             <div class="flex items-center gap-2">
                                <button id="startSimulation" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-[10px] font-bold uppercase tracking-widest rounded-xl transition-all shadow-lg shadow-blue-500/20 active:scale-95">Mulai Simulasi Jalan</button>
                                <button id="stopSimulation" class="hidden px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-[10px] font-bold uppercase tracking-widest rounded-xl transition-all shadow-lg shadow-rose-500/20 active:scale-95">Berhenti</button>
                            </div>
                            
                            {{-- Auto-Center Toggle --}}
                            <div class="flex items-center gap-2 px-3 py-1.5 bg-slate-100 rounded-xl border border-slate-300 shadow-sm">
                                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-widest">Focus Mode</span>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" id="autoFocusToggle" class="sr-only peer" checked>
                                    <div class="w-8 h-4 bg-slate-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-3 after:w-3 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                            <a href="https://maps.google.com/?q={{ $driver->latitude }},{{ $driver->longitude }}" target="_blank" class="text-xs bg-cyan-900/30 text-cyan-400 hover:bg-cyan-600 hover:text-white px-4 py-2 rounded-xl border border-cyan-800/50 font-bold tracking-wide transition-colors flex items-center gap-2">
                                Buka di Google Maps
                            </a>
                        </div>
                    </div>
                    
                    {{-- Container Map lebih besar --}}
                    <div class="relative w-full overflow-hidden rounded-2xl border-2 border-slate-300/60 shadow-2xl">
                        <div id="driver-map" class="w-full h-[500px] z-0"></div>
                        <div class="absolute inset-0 pointer-events-none rounded-2xl shadow-[inset_0_0_50px_rgba(0,0,0,0.5)] z-10"></div>
                    </div>
                </div>

                {{-- Leaflet CSS & JS --}}
                <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
                <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        var lat = {{ $driver->latitude }};
                        var lng = {{ $driver->longitude }};
                        
                        // Inisialisasi peta ke koordinat supir dengan zoom level lebih dekat (15)
                        var map = L.map('driver-map', { zoomControl: false }).setView([lat, lng], 15);
                        
                        // Tambahkan kembali zoom control ke sisi bawah kanan agar lebih ergonomis
                        L.control.zoom({ position: 'bottomright' }).addTo(map);

                        // Menggunakan tiles standar OpenStreetMap agar jalan dan wilayah terlihat sangat terang dan jelas
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                            maxZoom: 19
                        }).addTo(map);

                        // Icon Custom untuk Marker Bus
                        var busIcon = L.divIcon({
                            className: 'custom-bus-marker',
                            html: `<div class="w-12 h-12 flex items-center justify-center bg-blue-600 border-4 border-white rounded-full shadow-[0_0_15px_rgba(59,130,246,0.8)] animate-pulse"><span class="text-2xl">🚌</span></div>`,
                            iconSize: [48, 48],
                            iconAnchor: [24, 24],
                            popupAnchor: [0, -20]
                        });

                        // Pin/Marker
                        var marker = L.marker([lat, lng], {icon: busIcon}).addTo(map)
                            .bindPopup(`
                                <div class='text-center p-2 min-w-[150px]'>
                                    <div class='font-black text-slate-800 text-sm uppercase mb-1'>{{ $driver->bus->name ?? 'Armada' }}</div>
                                    <div class='text-blue-600 font-bold mb-1' id="popup-name">{{ $driver->user->name }}</div>
                                    <div class='text-xs text-slate-500 font-medium' id="popup-location">{{ $driver->location ?? "Berada di koordinat ini" }}</div>
                                </div>
                            `)
                            .openPopup();

                        // Enforce numeric types for initial coordinates
                        var lat = Number({{ $driver->latitude ?? -5.148 }});
                        var lng = Number({{ $driver->longitude ?? 119.432 }});

                        // ─── LIVE TRACKING LOGIC (GOJEK STYLE) ───
                        let currentLat = lat;
                        let currentLng = lng;
                        let targetLat = lat;
                        let targetLng = lng;
                        let animationFrame;
                        let routeLine; // Polyline untuk tracing rute

                        // Linear Interpolation Function - Enforce Numbers
                        function interpolate(start, end, t) {
                            return Number(start) + (Number(end) - Number(start)) * t;
                        }

                        function animateMarker(targetLat, targetLng, duration = 2000) {
                            const startLat = currentLat;
                            const startLng = currentLng;
                            const startTime = performance.now();

                            function step(now) {
                                const elapsed = now - startTime;
                                const t = Math.min(elapsed / duration, 1);
                                
                                // Linear easing for seamless, continuous motion (Gojek Style)
                                const easeT = t; 

                                currentLat = interpolate(startLat, targetLat, easeT);
                                currentLng = interpolate(startLng, targetLng, easeT);

                                marker.setLatLng([currentLat, currentLng]);
                                
                                if (document.getElementById('autoFocusToggle').checked) {
                                    map.panTo([currentLat, currentLng], { animate: false });
                                }

                                if (t < 1) {
                                    animationFrame = requestAnimationFrame(step);
                                }
                            }
                            
                            cancelAnimationFrame(animationFrame);
                            animationFrame = requestAnimationFrame(step);
                        }

                        function addLog(msg) {
                            const logBox = document.getElementById('simDebug');
                            const logContent = document.getElementById('logContent');
                            const logTime = document.getElementById('logTime');
                            
                            logBox.classList.remove('hidden');
                            logTime.textContent = new Date().toLocaleTimeString();
                            
                            const div = document.createElement('div');
                            div.textContent = "> " + msg;
                            logContent.prepend(div);
                            
                            if (logContent.children.length > 5) logContent.lastChild.remove();
                        }

                        function fetchLatestPosition(isReset = false) {
                            const url = "{{ route('admin.drivers.position', $driver->id) }}?t=" + new Date().getTime();
                            
                            fetch(url)
                                .then(response => response.json())
                                .then(data => {
                                    if (data.latitude && data.longitude) {
                                        const newLat = parseFloat(data.latitude);
                                        const newLng = parseFloat(data.longitude);
                                        
                                        const distToTarget = data.debug ? data.debug.dist_to_target.toFixed(4) : '?';
                                        
                                        addLog(`BUS POSITION: ${newLat.toFixed(4)}, ${newLng.toFixed(4)} | KE: ${data.target} (Via: ${data.next_waypoint || '...'})`);

                                        // Update Polyline dengan ROUTING JALAN (OSRM)
                                        if (data.route && data.route.length > 1) {
                                            const waypointString = data.route.map(pt => `${pt.lng},${pt.lat}`).join(';');
                                            const osrmUrl = `https://router.project-osrm.org/route/v1/driving/${waypointString}?overview=full&geometries=geojson`;

                                            fetch(osrmUrl)
                                                .then(res => res.json())
                                                .then(osrmData => {
                                                    if (osrmData.routes && osrmData.routes[0]) {
                                                        const geojson = osrmData.routes[0].geometry;
                                                        // Konversi [lng, lat] ke [lat, lng] untuk Leaflet
                                                        const roadCoords = geojson.coordinates.map(c => [c[1], c[0]]);
                                                        
                                                        if (!routeLine) {
                                                            routeLine = L.polyline(roadCoords, {
                                                                color: '#2563eb', // Royal Blue
                                                                weight: 5,
                                                                opacity: 0.8,
                                                                lineJoin: 'round'
                                                            }).addTo(map);
                                                            map.fitBounds(routeLine.getBounds(), { padding: [50, 50] });
                                                        } else {
                                                            routeLine.setLatLngs(roadCoords);
                                                        }
                                                        addLog("Road Routing Updated (OSRM)");
                                                    }
                                                })
                                                .catch(err => addLog("OSRM Error: " + err.message));
                                        }

                                        if (isReset) {
                                            targetLat = newLat; targetLng = newLng;
                                            currentLat = newLat; currentLng = newLng;
                                            marker.setLatLng([newLat, newLng]);
                                            if (routeLine) {
                                                map.fitBounds(routeLine.getBounds(), { padding: [50, 50] });
                                            } else {
                                                map.setView([newLat, newLng], 14);
                                            }
                                        } else {
                                            // Gojek Style: Selalu gerakkan marker secara mulus tiap 2 detik
                                            targetLat = newLat;
                                            targetLng = newLng;
                                            animateMarker(targetLat, targetLng, 2000); 
                                        }
                                        document.getElementById('popup-location').textContent = data.location || "Lokasi terdeteksi";
                                    }
                                })
                                .catch(err => addLog("Pos Error: " + err.message));
                        }

                        // --- SIMULATION LOGIC ---
                        let simulationInterval;
                        const startBtn = document.getElementById('startSimulation');
                        const stopBtn = document.getElementById('stopSimulation');

                        function performSimStep(isReset = 0) {
                            let simUrl = "{{ route('admin.drivers.simulate', $driver->id) }}";
                            if (isReset) simUrl += "?reset=1";

                            fetch(simUrl, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                }
                            })
                            .then(res => res.json())
                            .then(data => {
                                if (data.success) {
                                    fetchLatestPosition(isReset === 1);
                                } else {
                                    addLog("Sim Logic: " + data.message);
                                }
                            })
                            .catch(err => addLog("Sim Error: " + err.message));
                        }

                        startBtn.addEventListener('click', function() {
                            startBtn.classList.add('hidden');
                            stopBtn.classList.remove('hidden');
                            document.getElementById('simDebug').classList.remove('hidden');
                            addLog("Starting Unified Sim...");
                            
                            // Langkah awal (Reset)
                            performSimStep(1);
                            
                            // Interval selanjutnya
                            simulationInterval = setInterval(() => performSimStep(0), 2000); 
                        });

                        stopBtn.addEventListener('click', function() {
                            stopBtn.classList.add('hidden');
                            startBtn.classList.remove('hidden');
                            clearInterval(simulationInterval);
                        });
                    });
                </script>
            @endif
        </div>
    </div>
</div>
@endsection
