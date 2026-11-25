@extends('layouts.app', ['title' => 'Hub ' . $location->name])

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div class="flex items-center justify-between pb-3 border-b border-slate-800">
        <div>
            <div class="text-xs text-slate-400 mb-1 font-mono flex items-center gap-2">
                <a href="{{ route('locations.index') }}" class="text-sky-400 hover:underline flex items-center gap-1">
                    <span>&larr;</span> <span>{{ __('app.nav_locations') }}</span>
                </a>
                <span>/</span>
                <span class="text-slate-300 font-bold">{{ $location->code }}</span>
            </div>
            <h1 class="text-2xl font-black text-white tracking-tight flex items-center gap-2.5">
                <span class="text-2xl">{{ $location->type === 'port' ? '🚢' : ($location->type === 'airport' ? '✈️' : '⚓') }}</span>
                <span>{{ $location->name }}</span>
            </h1>
            <p class="text-xs text-slate-400 mt-0.5">
                {{ $location->city }}, {{ $location->country }} • Tipe Fasilitas: 
                <span class="uppercase font-bold text-sky-400">
                    {{ $location->type === 'port' ? 'Pelabuhan Laut' : ($location->type === 'airport' ? 'Bandara Kargo' : 'Koridor Transit') }}
                </span>
            </p>
        </div>
        <a href="{{ route('locations.index') }}" class="px-3 py-1.5 rounded-xl border border-slate-700 bg-slate-900 text-xs font-bold text-sky-400 hover:text-white transition flex items-center gap-1.5 shadow-sm">
            <span>&larr;</span> <span>Kembali ke Direktori Hub</span>
        </a>
    </div>

    <!-- Weather Widget -->
    <div class="rounded-2xl p-6 glass-panel border border-sky-500/30 bg-gradient-to-br from-sky-950/70 via-slate-900/80 to-slate-950 shadow-2xl relative overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-sky-800/40">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-widest text-sky-400 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-cyan-400 animate-ping"></span>
                    {{ __('app.weather_telemetry') }} (Open-Meteo)
                </span>
                <h2 class="text-xl font-extrabold text-white mt-1">{{ $location->name }}</h2>
                <p class="text-xs text-slate-300 font-mono">
                    Koordinat: <span class="text-sky-300">{{ $location->latitude }}&deg; N, {{ $location->longitude }}&deg; E</span>
                </p>
            </div>
            <div class="text-right">
                <div class="text-4xl font-black text-transparent bg-clip-text bg-gradient-to-r from-sky-300 to-cyan-300">{{ $weather['temperature_c'] ?? '--' }} &deg;C</div>
                <div class="text-xs text-sky-300 font-semibold mt-0.5">{{ $weather['condition'] ?? 'Cuaca Cerah' }}</div>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-3 pt-4 text-xs">
            <div class="bg-slate-900/60 p-3 rounded-xl border border-slate-800">
                <div class="text-[10px] text-slate-400 uppercase font-bold">{{ __('app.wind_velocity') }}</div>
                <div class="font-extrabold text-sky-200 text-sm mt-0.5">{{ $weather['windspeed_kmh'] ?? '-' }} km/jam</div>
            </div>
            <div class="bg-slate-900/60 p-3 rounded-xl border border-slate-800">
                <div class="text-[10px] text-slate-400 uppercase font-bold">{{ __('app.service_engine') }}</div>
                <div class="font-extrabold text-sky-200 text-sm mt-0.5">{{ $weather['provider'] ?? 'Open-Meteo' }}</div>
            </div>
            <div class="bg-slate-900/60 p-3 rounded-xl border border-slate-800">
                <div class="text-[10px] text-slate-400 uppercase font-bold">{{ __('app.signal_state') }}</div>
                <div class="font-extrabold text-emerald-400 text-sm mt-0.5">{{ ($weather['status'] ?? '') === 'success' ? __('app.live_satellite') : __('app.estimate_mode') }}</div>
            </div>
        </div>
    </div>

    <!-- Map of Location with Multi-Layer Satellite Switcher -->
    <div class="glass-panel rounded-2xl border border-slate-800 shadow-xl overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-800 bg-slate-900/70 flex flex-wrap items-center justify-between gap-2 text-xs">
            <div class="flex items-center gap-2">
                <span class="font-bold text-white uppercase tracking-wider text-[11px]">Peta Citra Satelit Hub:</span>
                <button type="button" onclick="setSingleLocLayer('satellite')" id="btnSingleSat" class="px-2.5 py-1 rounded-lg bg-sky-600 text-white font-bold transition text-[11px] shadow-sm">
                    🛰️ Satelit Asli + Label
                </button>
                <button type="button" onclick="setSingleLocLayer('osm')" id="btnSingleOsm" class="px-2.5 py-1 rounded-lg bg-slate-800 text-slate-300 hover:text-white font-bold transition text-[11px]">
                    🗺️ Detail Jalan & Dermaga (OSM)
                </button>
                <button type="button" onclick="setSingleLocLayer('voyager')" id="btnSingleVoy" class="px-2.5 py-1 rounded-lg bg-slate-800 text-slate-300 hover:text-white font-bold transition text-[11px]">
                    🌍 Atlas Kartografi
                </button>
            </div>
            <div class="text-[11px] text-emerald-400 font-mono font-bold flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                Zoom presisi ke fasilitas terminal
            </div>
        </div>
        <div id="singleLocationMap" class="w-full h-96 z-10"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let singleMap = null;
    let singleLayers = {};
    let singleActiveLayer = 'satellite';

    function setSingleLocLayer(key) {
        if (!singleMap || !singleLayers[key]) return;
        if (singleLayers[singleActiveLayer]) singleMap.removeLayer(singleLayers[singleActiveLayer]);
        singleLayers[key].addTo(singleMap);
        singleActiveLayer = key;

        ['Sat', 'Osm', 'Voy'].forEach(k => {
            const btn = document.getElementById('btnSingle' + k);
            if (btn) {
                if (k.toLowerCase() === key.slice(0, 3)) {
                    btn.className = 'px-2.5 py-1 rounded-lg bg-sky-600 text-white font-bold transition text-[11px] shadow-sm';
                } else {
                    btn.className = 'px-2.5 py-1 rounded-lg bg-slate-800 text-slate-300 hover:text-white font-bold transition text-[11px]';
                }
            }
        });
    }

    document.addEventListener("DOMContentLoaded", function () {
        const lat = {{ $location->latitude }};
        const lng = {{ $location->longitude }};
        const isPort = ('{{ $location->type }}' === 'port');
        const isAirport = ('{{ $location->type }}' === 'airport');
        const symbol = isPort ? '🚢' : (isAirport ? '✈️' : '⚓');
        const color = isPort ? '#06b6d4' : (isAirport ? '#38bdf8' : '#f59e0b');

        singleMap = L.map('singleLocationMap', { attributionControl: false }).setView([lat, lng], 13);

        singleLayers = {
            satellite: L.layerGroup([
                L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                    maxZoom: 19,
                    attribution: '&copy; Esri World Imagery'
                }),
                L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {
                    maxZoom: 19,
                    opacity: 0.95
                }),
                L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Transportation/MapServer/tile/{z}/{y}/{x}', {
                    maxZoom: 19,
                    opacity: 0.8
                })
            ]),
            osm: L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }),
            voyager: L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                subdomains: 'abcd',
                maxZoom: 19,
                attribution: '&copy; CartoDB &copy; OpenStreetMap'
            })
        };

        singleLayers[singleActiveLayer].addTo(singleMap);

        const customPin = L.divIcon({
            className: 'hub-detail-pin',
            html: `
                <div style="position: relative; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                    <div style="position: absolute; width: 44px; height: 44px; border-radius: 50%; background: ${color}; opacity: 0.35; animation: ping 1.5s cubic-bezier(0, 0, 0.2, 1) infinite;"></div>
                    <div style="position: relative; width: 34px; height: 34px; border-radius: 50%; background: #0f172a; border: 2.5px solid ${color}; box-shadow: 0 0 14px ${color}; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                        ${symbol}
                    </div>
                </div>
            `,
            iconSize: [44, 44],
            iconAnchor: [22, 22]
        });

        const marker = L.marker([lat, lng], { icon: customPin }).addTo(singleMap);
        marker.bindPopup(`
            <div style="font-size: 12px; font-family: inherit; color: #0f172a; min-width: 160px;">
                <strong style="color: ${color}; font-size: 13px;">${symbol} {{ $location->name }}</strong><br/>
                <span style="font-weight: 800; font-family: monospace; color: #0284c7;">KODE: {{ $location->code }}</span><br/>
                <span style="color: #475569;">{{ $location->city }}, {{ $location->country }}</span><br/>
                <span style="font-family: monospace; font-size: 10px; color: #64748b;">${lat.toFixed(4)}&deg;, ${lng.toFixed(4)}&deg;</span>
            </div>
        `).openPopup();
    });
</script>
@endpush