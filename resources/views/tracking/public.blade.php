@extends('layouts.app', ['title' => __('app.public_hero_title')])

@section('content')
<div class="max-w-4xl mx-auto space-y-8 my-4">
    <!-- Hero & Search Box -->
    <div class="text-center space-y-4 max-w-2xl mx-auto">
        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-black tracking-wide bg-sky-500/10 text-sky-400 border border-sky-500/30">
            <span class="w-2 h-2 rounded-full bg-cyan-400 animate-ping"></span>
            {{ __('app.public_hero_badge') }}
        </span>
        <h1 class="text-3xl sm:text-5xl font-black text-white tracking-tight leading-tight">
            {{ __('app.public_hero_title') }}
        </h1>
        <p class="text-xs sm:text-sm text-slate-400">
            {{ __('app.public_hero_subtitle') }}
        </p>

        <!-- Search Bar -->
        <form method="GET" action="{{ route('track.public') }}" class="relative max-w-xl mx-auto">
            <div class="flex items-center rounded-2xl border-2 border-sky-500/70 bg-slate-900/90 p-1.5 shadow-2xl shadow-sky-500/10 focus-within:ring-4 focus-within:ring-sky-500/20 transition">
                <div class="pl-3.5 text-sky-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" name="number" value="{{ $number }}" required placeholder="Masukkan nomor resi (contoh: CT-202611-A8912)"
                    class="w-full px-3 py-2.5 text-sm font-bold text-white placeholder-slate-500 bg-transparent focus:outline-none uppercase font-mono">
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-sky-600 to-cyan-600 hover:from-sky-500 hover:to-cyan-500 text-white font-black text-xs rounded-xl shadow-lg transition">
                    {{ __('app.public_search_btn') }}
                </button>
            </div>
        </form>

        <!-- Quick Demo Tracking Numbers -->
        <div class="pt-2 text-xs text-slate-400 flex flex-wrap items-center justify-center gap-2">
            <span>{{ __('app.demo_samples') }}</span>
            <a href="{{ route('track.public', ['number' => 'CT-202611-A8912']) }}" class="font-mono font-bold px-2.5 py-1 rounded-lg bg-slate-900 border border-slate-700 text-sky-400 hover:border-sky-500 hover:bg-slate-800 transition">
                CT-202611-A8912 (Grup A)
            </a>
            <a href="{{ route('track.public', ['number' => 'CT-202611-B4421']) }}" class="font-mono font-bold px-2.5 py-1 rounded-lg bg-slate-900 border border-slate-700 text-sky-400 hover:border-sky-500 hover:bg-slate-800 transition">
                CT-202611-B4421 (Grup B)
            </a>
            <a href="{{ route('track.public', ['number' => 'CT-202611-C7733']) }}" class="font-mono font-bold px-2.5 py-1 rounded-lg bg-slate-900 border border-slate-700 text-emerald-400 hover:border-emerald-500 hover:bg-slate-800 transition">
                CT-202611-C7733 (Grup C)
            </a>
        </div>
    </div>

    <!-- Tracking Results Section -->
    @if($number && !$shipment)
    <div class="glass-panel p-8 rounded-2xl shadow-xl text-center max-w-lg mx-auto space-y-3 border border-slate-800">
        <svg class="w-12 h-12 mx-auto text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <h2 class="text-base font-bold text-white">{{ __('app.not_found_title') }}</h2>
        <p class="text-xs text-slate-400">
            {{ __('app.not_found_desc') }} <code class="font-mono text-sky-400 font-bold">{{ $number }}</code>.
        </p>
    </div>
    @elseif($shipment)
    <div class="space-y-6">
        <!-- Overview Card -->
        <div class="glass-panel p-6 rounded-2xl border border-slate-800 shadow-2xl space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-3 border-b border-slate-800">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Nomor Pengiriman Resmi</span>
                    <h2 class="text-2xl sm:text-3xl font-black text-white font-mono">{{ $shipment->shipment_number }}</h2>
                    <p class="text-xs text-slate-400">Operator: <strong class="text-slate-200">{{ $shipment->carrier->name ?? 'Carrier' }}</strong> ({{ $shipment->carrier->code ?? '' }})</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3.5 py-1 rounded-full text-xs font-black uppercase tracking-wider
                        @if($shipment->current_status === 'DELIVERED') bg-emerald-500/20 text-emerald-300 border border-emerald-500/40
                        @elseif($shipment->current_status === 'IN_TRANSIT') bg-sky-500/20 text-sky-300 border border-sky-500/40
                        @elseif($shipment->current_status === 'PICKED_UP') bg-indigo-500/20 text-indigo-300 border border-indigo-500/40
                        @elseif($shipment->current_status === 'BOOKED') bg-blue-500/20 text-blue-300 border border-blue-500/40
                        @else bg-slate-800 text-slate-300 border border-slate-700 @endif">
                        {{ __('app.status_' . strtolower($shipment->current_status)) ?? str_replace('_', ' ', $shipment->current_status) }}
                    </span>

                    @if($shipment->delay_status === 'DELAYED')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-500/20 text-rose-300 border border-rose-500/40 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span>
                        TERLAMBAT (+{{ round($shipment->delay_duration_minutes / 60, 1) }} jam)
                    </span>
                    @else
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/40">
                        {{ __('app.on_schedule') }}
                    </span>
                    @endif
                </div>
            </div>

            <!-- Route Details -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                <div class="bg-slate-900/60 p-3.5 rounded-xl border border-slate-800">
                    <div class="text-[10px] text-slate-400 uppercase font-bold">{{ __('app.origin_hub') }}</div>
                    <div class="font-extrabold text-white text-sm mt-0.5">{{ $shipment->origin->name ?? '-' }}</div>
                    <div class="text-slate-400 text-[11px]">{{ $shipment->origin->city }}, {{ $shipment->origin->country }}</div>
                    <div class="text-[10px] font-mono text-slate-400 mt-1">Berangkat: {{ $shipment->expected_departure->format('d M Y') }}</div>
                </div>

                <div class="bg-slate-900/60 p-3.5 rounded-xl border border-slate-800">
                    <div class="text-[10px] text-slate-400 uppercase font-bold">{{ __('app.current_position') }}</div>
                    <div class="font-extrabold text-sky-400 text-sm mt-0.5">{{ $shipment->currentLocation->name ?? 'Titik Checkpoint Transit' }}</div>
                    @if($shipment->current_latitude && $shipment->current_longitude)
                    <div class="text-[10px] font-mono text-slate-400 mt-0.5">
                        {{ round($shipment->current_latitude, 4) }}&deg;, {{ round($shipment->current_longitude, 4) }}&deg;
                    </div>
                    @endif
                </div>

                <div class="bg-slate-900/60 p-3.5 rounded-xl border border-slate-800">
                    <div class="text-[10px] text-slate-400 uppercase font-bold">{{ __('app.destination_hub') }}</div>
                    <div class="font-extrabold text-white text-sm mt-0.5">{{ $shipment->destination->name ?? '-' }}</div>
                    <div class="text-slate-400 text-[11px]">{{ $shipment->destination->city }}, {{ $shipment->destination->country }}</div>
                    <div class="text-[10px] font-mono font-bold {{ $shipment->delay_status === 'DELAYED' ? 'text-rose-400' : 'text-slate-400' }} mt-1">
                        ETA: {{ $shipment->estimated_arrival ? $shipment->estimated_arrival->format('d M Y H:i') : $shipment->expected_arrival->format('d M Y H:i') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- 3D Realistic Globe / 2D Tactical Map Card -->
        <div class="glass-panel rounded-2xl shadow-2xl overflow-hidden border border-slate-800">
            <div class="px-5 py-3 border-b border-slate-800 flex items-center justify-between bg-slate-900/80">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
                    <span class="text-xs font-bold uppercase tracking-wider text-white" id="pubMapTitle">{{ __('app.globe_title') }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="pubSwitchMap('3d')" id="pubBtn3D" class="px-2.5 py-1 rounded-lg bg-sky-600 text-white text-[11px] font-bold shadow-sm">
                        {{ __('app.map_toggle_3d') }}
                    </button>
                    <button type="button" onclick="pubSwitchMap('2d')" id="pubBtn2D" class="px-2.5 py-1 rounded-lg text-slate-400 hover:text-white text-[11px] font-bold">
                        {{ __('app.map_toggle_2d') }}
                    </button>
                </div>
            </div>

            <!-- 3D Globe -->
            <div id="pubGlobeContainer" class="globe-container">
                <div id="pubGlobeViz" class="w-full h-full cursor-grab active:cursor-grabbing"></div>
                <div class="absolute bottom-3 left-3 bg-slate-950/80 backdrop-blur-md px-3 py-1.5 rounded-xl border border-slate-800 text-[10px] text-slate-400 pointer-events-none">
                    {{ __('app.globe_rotate_hint') }}
                </div>
            </div>

            <!-- 2D Leaflet Map -->
            <div id="pubLeafletContainer" class="hidden w-full h-[480px]">
                <div id="publicMap" class="w-full h-full z-10"></div>
            </div>
        </div>

        <!-- Weather Widget -->
        @if($weatherData)
        <div class="p-4 rounded-2xl glass-panel border border-sky-500/30 flex items-center justify-between text-xs shadow-xl">
            <div>
                <span class="text-[10px] uppercase font-bold text-sky-400">{{ __('app.weather_telemetry') }}</span>
                <div class="text-base font-extrabold text-white">{{ $shipment->currentLocation->name ?? $shipment->origin->name }}</div>
                <div class="text-sky-300 text-[11px]">{{ $weatherData['condition'] }} • Wind: {{ $weatherData['windspeed_kmh'] }} km/h</div>
            </div>
            <div class="text-3xl font-black text-transparent bg-clip-text bg-gradient-to-r from-sky-300 to-cyan-300">
                {{ $weatherData['temperature_c'] }} &deg;C
            </div>
        </div>
        @endif

        <!-- Checkpoints Timeline -->
        <div class="glass-panel rounded-2xl border border-slate-800 shadow-xl p-6 space-y-4">
            <h3 class="text-sm font-extrabold text-white uppercase tracking-wider pb-2 border-b border-slate-800">
                {{ __('app.tracking_timeline') }}
            </h3>

            <ol class="relative border-l-2 border-slate-800 ml-3 space-y-4">
                @foreach($shipment->trackingEvents as $ev)
                <li class="ml-6">
                    <span class="absolute -left-[9px] mt-1.5 flex h-4 w-4 items-center justify-center rounded-full
                        {{ $ev->is_exception ? 'bg-rose-500' : 'bg-sky-500' }}"></span>
                    <div class="text-xs space-y-0.5">
                        <div class="flex items-center gap-2">
                            <span class="font-extrabold text-white">{{ str_replace('_', ' ', $ev->status) }}</span>
                            <span class="text-[10px] text-slate-500 font-mono">{{ $ev->event_time->format('d M Y H:i') }}</span>
                        </div>
                        <div class="text-sky-400 font-semibold">{{ $ev->location_name }}</div>
                        <p class="text-slate-400 text-[11px]">{{ $ev->description }}</p>
                    </div>
                </li>
                @endforeach
            </ol>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
@if($shipment)
<script>
    const pubWaypoints = @json($shipment->getMapWaypoints());
    let pubGlobeInstance = null;
    let pubLeafletMap = null;

    function pubSwitchMap(mode) {
        const globeC = document.getElementById('pubGlobeContainer');
        const leafletC = document.getElementById('pubLeafletContainer');
        const btn3D = document.getElementById('pubBtn3D');
        const btn2D = document.getElementById('pubBtn2D');
        const title = document.getElementById('pubMapTitle');

        if (mode === '3d') {
            globeC.classList.remove('hidden');
            leafletC.classList.add('hidden');
            btn3D.className = 'px-2.5 py-1 rounded-lg bg-sky-600 text-white text-[11px] font-bold shadow-sm';
            btn2D.className = 'px-2.5 py-1 rounded-lg text-slate-400 hover:text-white text-[11px] font-bold';
            title.innerText = @json(__('app.globe_title'));
        } else {
            globeC.classList.add('hidden');
            leafletC.classList.remove('hidden');
            btn2D.className = 'px-2.5 py-1 rounded-lg bg-sky-600 text-white text-[11px] font-bold shadow-sm';
            btn3D.className = 'px-2.5 py-1 rounded-lg text-slate-400 hover:text-white text-[11px] font-bold';
            title.innerText = @json(__('app.map_toggle_2d'));
            setTimeout(function() {
                initPubLeaflet();
            }, 100);
        }
    }

    function initPubLeaflet() {
        const mapContainer = document.getElementById('publicMap');
        if (!mapContainer || typeof L === 'undefined' || pubWaypoints.length === 0) return;

        if (pubLeafletMap) {
            pubLeafletMap.invalidateSize();
            if (pubWaypoints.length > 1) {
                const bounds = L.latLngBounds(pubWaypoints.map(p => [p.lat, p.lng]));
                pubLeafletMap.fitBounds(bounds, { padding: [40, 40] });
            }
            return;
        }

        pubLeafletMap = L.map('publicMap', { attributionControl: false }).setView([pubWaypoints[0].lat, pubWaypoints[0].lng], 4);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19,
        }).addTo(pubLeafletMap);

        const latLngs = [];
        pubWaypoints.forEach(pt => {
            const latLng = [pt.lat, pt.lng];
            latLngs.push(latLng);

            let color = pt.type === 'origin' ? '#10b981' : (pt.type === 'destination' ? '#9333ea' : '#0284c7');
            const marker = L.circleMarker(latLng, {
                radius: 7,
                fillColor: color,
                color: '#ffffff',
                weight: 2,
                fillOpacity: 0.95
            }).addTo(pubLeafletMap);

            marker.bindPopup(`<strong>${pt.name}</strong><br/>${pt.status || ''}`);
        });

        if (latLngs.length > 1) {
            const polyline = L.polyline(latLngs, {
                color: '#0284c7',
                weight: 3.5,
                opacity: 0.85,
                dashArray: '5, 5'
            }).addTo(pubLeafletMap);

            pubLeafletMap.fitBounds(polyline.getBounds(), { padding: [40, 40] });
        }

        setTimeout(function() {
            if (pubLeafletMap) pubLeafletMap.invalidateSize();
        }, 200);
    }
    }

    document.addEventListener("DOMContentLoaded", function () {
        // 1. Globe.GL
        const globeElem = document.getElementById('pubGlobeViz');
        if (globeElem && typeof Globe !== 'undefined' && pubWaypoints.length > 0) {
            const pointsData = pubWaypoints.map(pt => ({
                lat: pt.lat,
                lng: pt.lng,
                size: pt.type === 'origin' || pt.type === 'destination' ? 0.7 : 0.45,
                color: pt.type === 'origin' ? '#10b981' : (pt.type === 'destination' ? '#c084fc' : (pt.type === 'exception' ? '#ef4444' : '#38bdf8')),
                name: pt.name,
                label: pt.label || pt.name,
            }));

            const arcsData = [];
            for (let i = 0; i < pubWaypoints.length - 1; i++) {
                arcsData.push({
                    startLat: pubWaypoints[i].lat,
                    startLng: pubWaypoints[i].lng,
                    endLat: pubWaypoints[i + 1].lat,
                    endLng: pubWaypoints[i + 1].lng,
                    color: ['#0284c7', '#38bdf8']
                });
            }

            const lastPt = pubWaypoints[pubWaypoints.length - 1];
            const ringsData = [{
                lat: lastPt.lat,
                lng: lastPt.lng,
                maxR: 4,
                propagationSpeed: 1.5,
                repeatPeriod: 1200
            }];

            pubGlobeInstance = Globe()(globeElem)
                .globeImageUrl('//unpkg.com/three-globe/example/img/earth-night.jpg')
                .bumpImageUrl('//unpkg.com/three-globe/example/img/earth-topology.png')
                .backgroundImageUrl('//unpkg.com/three-globe/example/img/night-sky.png')
                .showAtmosphere(true)
                .atmosphereColor('#0ea5e9')
                .atmosphereAltitude(0.22)
                .pointsData(pointsData)
                .pointColor('color')
                .pointRadius('size')
                .pointLabel('label')
                .arcsData(arcsData)
                .arcColor('color')
                .arcAltitude(0.25)
                .arcStroke(1.2)
                .arcDashLength(0.4)
                .arcDashGap(0.15)
                .arcDashAnimateTime(2500)
                .ringsData(ringsData)
                .ringColor(() => '#06b6d4');

            const centerPt = pubWaypoints[Math.floor(pubWaypoints.length / 2)];
            pubGlobeInstance.pointOfView({ lat: centerPt.lat, lng: centerPt.lng, altitude: 2.2 }, 1500);
            pubGlobeInstance.controls().autoRotate = true;
            pubGlobeInstance.controls().autoRotateSpeed = 0.55;
        }
    });
</script>
@endif
@endpush
