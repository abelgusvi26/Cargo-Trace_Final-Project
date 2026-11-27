@extends('layouts.app', ['title' => __('app.public_hero_title')])

@section('content')
<div class="max-w-4xl mx-auto space-y-6 my-4">
    <!-- Hero & Search Box -->
    <div class="text-center space-y-3 max-w-2xl mx-auto">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-red-950/70 text-rose-300 border border-red-800/40 shadow-xs">
            <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
            {{ __('app.public_hero_badge') }}
        </span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
            {{ __('app.public_hero_title') }}
        </h1>
        <p class="text-xs sm:text-sm text-slate-400">
            {{ __('app.public_hero_subtitle') }}
        </p>

        <!-- Search Bar -->
        <form method="GET" action="{{ route('track.public') }}" class="relative max-w-xl mx-auto pt-1">
            <div class="flex items-center rounded-xl border border-red-950/60 bg-[#0e1017] p-1.5 shadow-xl focus-within:border-red-600 focus-within:ring-2 focus-within:ring-red-950/50 transition">
                <div class="pl-3 text-rose-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" name="number" value="{{ $number }}" required placeholder="{{ __('app.tracking_input_placeholder') }}"
                    class="w-full px-3 py-2 text-xs sm:text-sm font-semibold text-white placeholder-slate-500 bg-transparent focus:outline-none uppercase font-mono">
                <button type="submit" class="px-5 py-2 bg-gradient-to-r from-red-600 via-rose-700 to-red-800 hover:from-red-500 hover:to-rose-600 text-white font-bold text-xs rounded-lg transition shadow-md shadow-red-950/50 border border-red-500/30">
                    {{ __('app.public_search_btn') }}
                </button>
            </div>
        </form>

        <!-- Quick Demo Tracking Numbers -->
        <div class="pt-2 text-xs text-slate-400 flex flex-wrap items-center justify-center gap-2">
            <span>{{ __('app.demo_samples') }}</span>
            <a href="{{ route('track.public', ['number' => 'CT-202611-TBYKLG']) }}" class="font-mono font-medium px-2.5 py-1 rounded-lg bg-[#0e1017] border border-red-950/60 text-rose-300 hover:bg-red-950/30 hover:border-red-600 transition shadow-xs">
                CT-202611-TBYKLG (Teluk Bayur &rarr; Port Klang)
            </a>
            <a href="{{ route('track.public', ['number' => 'CT-202611-BIMKUL']) }}" class="font-mono font-medium px-2.5 py-1 rounded-lg bg-[#0e1017] border border-red-950/60 text-rose-300 hover:bg-red-950/30 hover:border-red-600 transition shadow-xs">
                CT-202611-BIMKUL (BIM &rarr; KLIA)
            </a>
            <a href="{{ route('track.public', ['number' => 'CT-202611-A8912']) }}" class="font-mono font-medium px-2.5 py-1 rounded-lg bg-[#0e1017] border border-red-950/60 text-rose-300 hover:bg-red-950/30 hover:border-red-600 transition shadow-xs">
                CT-202611-A8912 (Laut - Weather Hold)
            </a>
            <a href="{{ route('track.public', ['number' => 'CT-202611-B4421']) }}" class="font-mono font-medium px-2.5 py-1 rounded-lg bg-[#0e1017] border border-red-950/60 text-rose-300 hover:bg-red-950/30 hover:border-red-600 transition shadow-xs">
                CT-202611-B4421 (Udara)
            </a>
        </div>
    </div>

    <!-- Tracking Results Section -->
    @if($number && !$shipment)
    <div class="bg-white p-8 rounded-xl shadow-sm text-center max-w-lg mx-auto space-y-3 border border-slate-200">
        <svg class="w-12 h-12 mx-auto text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <h2 class="text-base font-bold text-slate-900">{{ __('app.not_found_title') }}</h2>
        <p class="text-xs text-slate-500">
            {{ __('app.not_found_desc') }} <code class="font-mono text-blue-600 font-bold">{{ $number }}</code>.
        </p>
    </div>
    @elseif($shipment)
    <div class="space-y-6">
        <!-- Overview Card -->
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-3 border-b border-slate-100">
                <div>
                    <div class="flex items-center gap-2 mb-1">
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded text-[11px] font-semibold uppercase {{ $shipment->isAir() ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-cyan-50 text-cyan-700 border border-cyan-200' }}">
                            <span>{{ $shipment->getTransportIcon() }}</span>
                            <span>{{ $shipment->getTransportModeLabel() }}</span>
                        </span>
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">• {{ __('app.public_receipt_label') }}</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 font-mono">{{ $shipment->shipment_number }}</h2>
                    <p class="text-xs text-slate-500">{{ __('app.col_carrier') }}: <strong class="text-slate-700">{{ $shipment->carrier->name ?? 'Carrier' }}</strong> ({{ $shipment->carrier->code ?? '' }})</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <!-- Status Perjalanan Cuaca -->
                    <span class="px-2.5 py-1 rounded text-xs font-medium flex items-center gap-1.5 {{ $shipment->isWeatherHold() ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                        <span class="w-2 h-2 rounded-full {{ $shipment->isWeatherHold() ? 'bg-amber-500' : 'bg-emerald-500' }}"></span>
                        <span>{{ $shipment->isWeatherHold() ? __('app.weather_delayed_tag') : __('app.weather_normal_tag') }}</span>
                    </span>

                    <span class="px-2.5 py-1 rounded text-xs font-semibold uppercase tracking-wide
                        @if($shipment->current_status === 'DELIVERED') bg-emerald-50 text-emerald-700 border border-emerald-200
                        @elseif($shipment->current_status === 'IN_TRANSIT') bg-blue-50 text-blue-700 border border-blue-200
                        @elseif($shipment->current_status === 'PICKED_UP') bg-indigo-50 text-indigo-700 border border-indigo-200
                        @elseif($shipment->current_status === 'BOOKED') bg-slate-100 text-slate-700 border border-slate-200
                        @else bg-slate-100 text-slate-700 border border-slate-200 @endif">
                        {{ __('app.status_' . strtolower($shipment->current_status)) ?? str_replace('_', ' ', $shipment->current_status) }}
                    </span>

                    @if($shipment->delay_status === 'DELAYED')
                    <span class="px-2.5 py-1 rounded text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                        {{ __('app.delayed') }} (+{{ round($shipment->delay_duration_minutes / 60, 1) }} {{ __('app.hours_abbr') }})
                    </span>
                    @else
                    <span class="px-2.5 py-1 rounded text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        {{ __('app.on_schedule') }}
                    </span>
                    @endif
                </div>
            </div>

            <!-- Route Details -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                <div class="bg-slate-50 p-3.5 rounded-lg border border-slate-200">
                    <div class="text-[10px] text-slate-500 uppercase font-bold">{{ __('app.origin_hub') }}</div>
                    <div class="font-bold text-slate-900 text-sm mt-0.5">{{ $shipment->origin->name ?? '-' }}</div>
                    <div class="text-slate-500 text-[11px]">{{ $shipment->origin->city }}, {{ $shipment->origin->country }}</div>
                    <div class="text-[10px] font-mono text-slate-500 mt-1">{{ __('app.departure_label') }} {{ $shipment->expected_departure->format('d M Y') }}</div>
                </div>

                <div class="bg-slate-50 p-3.5 rounded-lg border border-slate-200">
                    <div class="text-[10px] text-slate-500 uppercase font-bold">{{ __('app.current_position') }}</div>
                    <div class="font-bold text-blue-600 text-sm mt-0.5">{{ $shipment->currentLocation->name ?? 'Titik Checkpoint Transit' }}</div>
                    @if($shipment->current_latitude && $shipment->current_longitude)
                    <div class="text-[10px] font-mono text-slate-500 mt-0.5">
                        {{ round($shipment->current_latitude, 4) }}&deg;, {{ round($shipment->current_longitude, 4) }}&deg;
                    </div>
                    @endif
                </div>

                <div class="bg-slate-50 p-3.5 rounded-lg border border-slate-200">
                    <div class="text-[10px] text-slate-500 uppercase font-bold">{{ __('app.destination_hub') }}</div>
                    <div class="font-bold text-slate-900 text-sm mt-0.5">{{ $shipment->destination->name ?? '-' }}</div>
                    <div class="text-slate-500 text-[11px]">{{ $shipment->destination->city }}, {{ $shipment->destination->country }}</div>
                    <div class="text-[10px] font-mono font-bold {{ $shipment->delay_status === 'DELAYED' ? 'text-rose-600' : 'text-slate-500' }} mt-1">
                        ETA: {{ $shipment->estimated_arrival ? $shipment->estimated_arrival->format('d M Y H:i') : $shipment->expected_arrival->format('d M Y H:i') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- 3D Realistic Globe / 2D Tactical Map Card -->
        <div class="bg-white rounded-xl overflow-hidden border border-slate-200 shadow-sm">
            <div class="px-4 py-2.5 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-800" id="pubMapTitle">{{ __('app.globe_title') }}</span>
                    <span class="text-[10px] px-2 py-0.5 rounded font-semibold {{ $shipment->isAir() ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-cyan-50 text-cyan-700 border border-cyan-200' }}">
                        {{ $shipment->isAir() ? __('app.transport_mode_air') : __('app.transport_mode_sea') }}
                    </span>
                </div>
                <div class="flex items-center gap-1.5">
                    <button type="button" onclick="pubSwitchMap('3d')" id="pubBtn3D" class="px-2.5 py-1 rounded bg-blue-600 text-white text-xs font-medium shadow-xs">
                        {{ __('app.map_toggle_3d') }}
                    </button>
                    <button type="button" onclick="pubSwitchMap('2d')" id="pubBtn2D" class="px-2.5 py-1 rounded bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-medium shadow-xs">
                        {{ __('app.map_toggle_2d') }}
                    </button>
                </div>
            </div>

            <!-- 3D Globe -->
            <div id="pubGlobeContainer" class="globe-container relative">
                <div id="pubGlobeViz" class="w-full h-full cursor-grab active:cursor-grabbing"></div>
                <div class="absolute bottom-3 left-3 bg-white/90 backdrop-blur-xs px-3 py-1.5 rounded-lg border border-slate-200 text-[10px] text-slate-600 pointer-events-none shadow-xs">
                    {{ __('app.globe_rotate_hint') }} • {{ __('app.route_anim_prefix') }} {{ $shipment->isAir() ? __('app.plane_flying') : __('app.ship_sailing') }}
                </div>
            </div>

            <!-- 2D Leaflet Map -->
            <div id="pubLeafletContainer" class="hidden w-full relative">
                <!-- 2D Layer Switcher Bar -->
                <div class="px-4 py-2 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2 text-xs">
                    <div class="flex items-center gap-2">
                        <span class="text-slate-500 font-medium text-xs">{{ __('app.map_view_label') }}</span>
                        <button type="button" onclick="setPubLeafletLayer('satellite')" id="btnPubSat" class="px-2.5 py-1 rounded bg-blue-600 text-white font-medium text-xs shadow-xs">
                            {{ __('app.layer_sat_btn') }}
                        </button>
                        <button type="button" onclick="setPubLeafletLayer('osm')" id="btnPubOsm" class="px-2.5 py-1 rounded bg-white text-slate-700 border border-slate-200 hover:bg-slate-100 font-medium text-xs shadow-xs">
                            {{ __('app.layer_osm_btn') }}
                        </button>
                        <button type="button" onclick="setPubLeafletLayer('streets')" id="btnPubStr" class="px-2.5 py-1 rounded bg-white text-slate-700 border border-slate-200 hover:bg-slate-100 font-medium text-xs shadow-xs">
                            {{ __('app.layer_streets_btn') }}
                        </button>
                    </div>
                </div>
                <div id="publicMap" class="w-full h-[480px] z-10"></div>
            </div>
        </div>

        <!-- Weather Telemetry & Travel Safety Card -->
        @if($weatherData)
        <div class="p-5 rounded-xl bg-white border border-slate-200 text-xs space-y-3 shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <span class="text-[11px] uppercase font-semibold text-slate-400">{{ __('app.weather_open_meteo') }}</span>
                    <div class="text-base font-bold text-slate-900 mt-0.5">{{ $shipment->currentLocation->name ?? $shipment->origin->name }}</div>
                    <div class="text-slate-500 text-xs">{{ $weatherData['condition'] }} • {{ __('app.wind_label') }}: {{ $weatherData['windspeed_kmh'] }} km/{{ __('app.hours_abbr') }}</div>
                </div>
                <div class="text-2xl font-bold text-slate-900">
                    {{ $weatherData['temperature_c'] }} &deg;C
                </div>
            </div>

            <!-- Dynamic Decision Banner -->
            <div class="p-3.5 rounded-lg border {{ $shipment->isWeatherHold() ? 'bg-amber-50 border-amber-200 text-amber-800' : 'bg-emerald-50 border-emerald-200 text-emerald-800' }}">
                <div class="flex items-center gap-2 font-semibold text-xs">
                    <span class="w-2 h-2 rounded-full {{ $shipment->isWeatherHold() ? 'bg-amber-500' : 'bg-emerald-500' }}"></span>
                    <span>{{ $shipment->isWeatherHold() ? __('app.weather_hold_banner') : __('app.weather_safe_banner') }}</span>
                </div>
                <p class="text-xs mt-1 text-slate-600 leading-relaxed">
                    {{ $shipment->weather_note ?? ($shipment->isWeatherHold() ? __('app.weather_hold_note_default') : __('app.weather_note_default')) }}
                </p>
            </div>
        </div>
        @endif

        <!-- Checkpoints Timeline -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 space-y-4">
            <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-100">
                {{ __('app.tracking_timeline') }}
            </h3>

            <ol class="relative border-l-2 border-slate-200 ml-3 space-y-4">
                @foreach($shipment->trackingEvents as $ev)
                <li class="ml-6">
                    <span class="absolute -left-[9px] mt-1.5 flex h-4 w-4 items-center justify-center rounded-full
                        {{ $ev->is_exception ? 'bg-rose-500' : 'bg-blue-600' }}"></span>
                    <div class="text-xs space-y-0.5">
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-slate-900">{{ str_replace('_', ' ', $ev->status) }}</span>
                            <span class="text-[10px] text-slate-400 font-mono">{{ $ev->event_time->format('d M Y H:i') }}</span>
                        </div>
                        <div class="text-blue-600 font-medium">{{ $ev->location_name }}</div>
                        <p class="text-slate-500 text-[11px]">{{ $ev->description }}</p>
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
    const pubTransportMode = '{{ $shipment->transport_mode ?? 'SEA' }}';
    const pubCarrierName = @json($shipment->carrier->name ?? 'Armada');
    const pubIsWeatherHold = {{ $shipment->isWeatherHold() ? 'true' : 'false' }};

    let pubGlobeInstance = null;
    let pubLeafletMap = null;
    let pubTileLayers = {};
    let pubActiveTile = 'satellite';

    let pubMovingMarker = null;
    let pubAnimProgress = 0.0;
    let pubRouteCoords = pubWaypoints.map(p => [p.lat, p.lng]);
    let pubGlobeVehicle = [{ lat: pubWaypoints[0]?.lat || 0, lng: pubWaypoints[0]?.lng || 0, name: pubCarrierName }];

    function pubSwitchMap(mode) {
        const globeC = document.getElementById('pubGlobeContainer');
        const leafletC = document.getElementById('pubLeafletContainer');
        const btn3D = document.getElementById('pubBtn3D');
        const btn2D = document.getElementById('pubBtn2D');
        const title = document.getElementById('pubMapTitle');

        if (mode === '3d') {
            globeC.classList.remove('hidden');
            leafletC.classList.add('hidden');
            btn3D.className = 'px-2.5 py-1 rounded bg-blue-600 text-white text-xs font-medium shadow-xs';
            btn2D.className = 'px-2.5 py-1 rounded bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-medium shadow-xs';
            title.innerText = @json(__('app.globe_title'));
        } else {
            globeC.classList.add('hidden');
            leafletC.classList.remove('hidden');
            btn2D.className = 'px-2.5 py-1 rounded bg-blue-600 text-white text-xs font-medium shadow-xs';
            btn3D.className = 'px-2.5 py-1 rounded bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-medium shadow-xs';
            title.innerText = @json(__('app.map_toggle_2d'));
            setTimeout(function() {
                initPubLeaflet();
            }, 100);
        }
    }

    function setPubLeafletLayer(layerKey) {
        if (!pubLeafletMap || !pubTileLayers[layerKey]) return;
        if (pubTileLayers[pubActiveTile]) {
            pubLeafletMap.removeLayer(pubTileLayers[pubActiveTile]);
        }
        pubTileLayers[layerKey].addTo(pubLeafletMap);
        pubActiveTile = layerKey;

        ['Sat', 'Osm', 'Str'].forEach(k => {
            const btn = document.getElementById('btnPub' + k);
            if (btn) {
                if (k.toLowerCase() === layerKey.slice(0, 3)) {
                    btn.className = 'px-2.5 py-1 rounded bg-blue-600 text-white font-medium text-xs shadow-xs';
                } else {
                    btn.className = 'px-2.5 py-1 rounded bg-white text-slate-700 border border-slate-200 hover:bg-slate-100 font-medium text-xs shadow-xs';
                }
            }
        });
    }

    function initPubLeaflet() {
        const mapContainer = document.getElementById('publicMap');
        if (!mapContainer || typeof L === 'undefined' || pubWaypoints.length === 0) return;

        if (pubLeafletMap) {
            pubLeafletMap.invalidateSize();
            if (pubRouteCoords.length > 1) {
                pubLeafletMap.fitBounds(L.latLngBounds(pubRouteCoords), { padding: [40, 40] });
            }
            return;
        }

        pubLeafletMap = L.map('publicMap', { attributionControl: false }).setView([pubWaypoints[0].lat, pubWaypoints[0].lng], 4);

        pubTileLayers = {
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
            streets: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 19,
                attribution: '&copy; Esri Streets'
            })
        };

        // Default Satelit
        pubTileLayers[pubActiveTile].addTo(pubLeafletMap);

        pubWaypoints.forEach(pt => {
            let color = pt.type === 'origin' ? '#10b981' : (pt.type === 'destination' ? '#9333ea' : '#0284c7');
            const marker = L.circleMarker([pt.lat, pt.lng], {
                radius: 7,
                fillColor: color,
                color: '#ffffff',
                weight: 2,
                fillOpacity: 0.95
            }).addTo(pubLeafletMap);

            marker.bindPopup(`<strong>${pt.name}</strong><br/>${pt.status || pt.type.toUpperCase()}`);
        });

        if (pubRouteCoords.length > 1) {
            const polyline = L.polyline(pubRouteCoords, {
                color: pubTransportMode === 'AIR' ? '#38bdf8' : '#06b6d4',
                weight: 3.5,
                opacity: 0.85,
                dashArray: pubTransportMode === 'AIR' ? '8, 8' : '5, 5'
            }).addTo(pubLeafletMap);

            pubLeafletMap.fitBounds(polyline.getBounds(), { padding: [40, 40] });

            // Moving Vehicle
            setupPubMovingVehicle();
        }

        setTimeout(function() {
            if (pubLeafletMap) pubLeafletMap.invalidateSize();
        }, 200);
    }

    function setupPubMovingVehicle() {
        if (!pubLeafletMap || pubRouteCoords.length < 2) return;

        const isAir = (pubTransportMode === 'AIR');
        const symbol = isAir ? '✈️' : '🚢';
        const color = isAir ? '#0284c7' : '#0891b2';
        const glow = isAir ? '#38bdf8' : '#22d3ee';

        const vehicleIcon = L.divIcon({
            className: 'pub-vehicle-icon',
            html: `
                <div style="position: relative; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;">
                    <div style="position: absolute; width: 36px; height: 36px; border-radius: 50%; background: ${glow}; opacity: 0.35; animation: ping 1.5s cubic-bezier(0, 0, 0.2, 1) infinite;"></div>
                    <div id="pubIconBody" style="position: relative; width: 28px; height: 28px; border-radius: 50%; background: ${color}; border: 2px solid #ffffff; box-shadow: 0 0 10px ${glow}; display: flex; align-items: center; justify-content: center; font-size: 14px; transform: rotate(0deg);">
                        ${symbol}
                    </div>
                </div>
            `,
            iconSize: [36, 36],
            iconAnchor: [18, 18]
        });

        pubMovingMarker = L.marker(pubRouteCoords[0], { icon: vehicleIcon, zIndexOffset: 2000 }).addTo(pubLeafletMap);

        function animPub() {
            if (!pubIsWeatherHold) {
                pubAnimProgress += 0.0012;
                if (pubAnimProgress > 1.0) pubAnimProgress = 0.0;
            }

            // Simple linear interpolation
            const totalSegs = pubRouteCoords.length - 1;
            const segIdx = Math.min(Math.floor(pubAnimProgress * totalSegs), totalSegs - 1);
            const segT = (pubAnimProgress * totalSegs) - segIdx;

            const p1 = pubRouteCoords[segIdx];
            const p2 = pubRouteCoords[segIdx + 1];
            const curLat = p1[0] + (p2[0] - p1[0]) * segT;
            const curLng = p1[1] + (p2[1] - p1[1]) * segT;

            if (pubMovingMarker) {
                pubMovingMarker.setLatLng([curLat, curLng]);
            }

            if (pubGlobeInstance) {
                pubGlobeVehicle[0].lat = curLat;
                pubGlobeVehicle[0].lng = curLng;
                pubGlobeInstance.htmlElementsData([...pubGlobeVehicle]);
            }

            requestAnimationFrame(animPub);
        }
        animPub();
    }

    document.addEventListener("DOMContentLoaded", function () {
        // 1. Globe.GL
        const globeElem = document.getElementById('pubGlobeViz');
        if (globeElem && typeof Globe !== 'undefined' && pubWaypoints.length > 0) {
            const isAir = (pubTransportMode === 'AIR');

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
                    color: isAir ? ['#38bdf8', '#c084fc'] : ['#06b6d4', '#10b981']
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

            const pubWorldPlaces = [
                { name: "INDONESIA", city: "Jakarta", lat: -6.2088, lng: 106.8456, size: 1.2, color: '#38bdf8' },
                { name: "SINGAPORE", city: "Singapore Port", lat: 1.3521, lng: 103.8198, size: 1.2, color: '#38bdf8' },
                { name: "NETHERLANDS", city: "Rotterdam", lat: 51.9244, lng: 4.4777, size: 1.2, color: '#38bdf8' },
                { name: "AUSTRALIA", city: "Sydney", lat: -33.8688, lng: 151.2093, size: 1.2, color: '#38bdf8' },
                { name: "UAE", city: "Dubai Hub", lat: 25.2048, lng: 55.2708, size: 1.2, color: '#38bdf8' },
                { name: "CHINA", city: "Shanghai", lat: 31.2304, lng: 121.4737, size: 1.2, color: '#38bdf8' },
                { name: "USA", city: "Los Angeles", lat: 34.0522, lng: -118.2437, size: 1.2, color: '#38bdf8' },
                { name: "UK", city: "London", lat: 51.5074, lng: -0.1278, size: 1.2, color: '#38bdf8' }
            ];
            pubWaypoints.forEach(wp => {
                pubWorldPlaces.push({
                    name: wp.name,
                    city: wp.label || 'Waypoint',
                    lat: wp.lat,
                    lng: wp.lng,
                    size: 1.3,
                    color: wp.type === 'origin' ? '#34d399' : (wp.type === 'destination' ? '#d8b4fe' : '#fbbf24')
                });
            });

            pubGlobeInstance = Globe()(globeElem)
                .globeImageUrl('//unpkg.com/three-globe/example/img/earth-blue-marble.jpg')
                .bumpImageUrl('//unpkg.com/three-globe/example/img/earth-topology.png')
                .backgroundImageUrl('//unpkg.com/three-globe/example/img/night-sky.png')
                .showAtmosphere(true)
                .atmosphereColor(isAir ? '#38bdf8' : '#06b6d4')
                .atmosphereAltitude(0.24)
                .pointsData(pointsData)
                .pointColor('color')
                .pointRadius('size')
                .pointLabel('label')
                .labelsData(pubWorldPlaces)
                .labelText(d => `${d.name}\n${d.city}`)
                .labelSize('size')
                .labelDotRadius(0.3)
                .labelColor('color')
                .labelResolution(2)
                .labelAltitude(0.012)
                .arcsData(arcsData)
                .arcColor('color')
                .arcAltitude(isAir ? 0.32 : 0.08)
                .arcStroke(1.5)
                .arcDashLength(0.5)
                .arcDashGap(0.2)
                .arcDashAnimateTime(isAir ? 1800 : 2800)
                .ringsData(ringsData)
                .ringColor(() => isAir ? '#38bdf8' : '#06b6d4')
                .htmlElementsData(pubGlobeVehicle)
                .htmlElement(d => {
                    const el = document.createElement('div');
                    el.innerHTML = `
                        <div style="position: relative; display: flex; align-items: center; justify-content: center;">
                            <span style="position: absolute; width: 28px; height: 28px; border-radius: 50%; background: ${isAir ? '#38bdf8' : '#22d3ee'}; opacity: 0.4; animation: ping 1.5s cubic-bezier(0,0,0.2,1) infinite;"></span>
                            <span style="position: relative; padding: 2px 7px; border-radius: 9999px; font-size: 10px; font-weight: 800; background: ${isAir ? '#0284c7' : '#0891b2'}; color: #fff; border: 1px solid #fff; box-shadow: 0 0 8px rgba(0,0,0,0.5);">
                                ${isAir ? '✈️' : '🚢'} ${d.name}
                            </span>
                        </div>
                    `;
                    return el;
                });

            const centerPt = pubWaypoints[Math.floor(pubWaypoints.length / 2)];
            pubGlobeInstance.pointOfView({ lat: centerPt.lat, lng: centerPt.lng, altitude: 2.2 }, 1500);
            pubGlobeInstance.controls().autoRotate = true;
            pubGlobeInstance.controls().autoRotateSpeed = 0.55;
        }
    });
</script>
@endif
@endpush
