@extends('layouts.app', ['title' => 'Pengiriman ' . $shipment->shipment_number])

@section('content')
<div class="space-y-6">
    <!-- Header with Breadcrumb & Quick Actions -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-4 border-b border-slate-800">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 mb-1.5 font-mono">
                <a href="{{ route('shipments.index') }}" class="hover:text-sky-400 transition">{{ __('app.nav_shipments') }}</a>
                <span class="text-slate-600">/</span>
                <span class="text-sky-400 font-bold">{{ $shipment->shipment_number }}</span>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight font-mono">{{ $shipment->shipment_number }}</h1>

                <!-- Status Pill -->
                <span class="px-3.5 py-1 rounded-full text-xs font-black uppercase tracking-wider shadow-sm
                    @if($shipment->current_status === 'DELIVERED') bg-emerald-500/20 text-emerald-300 border border-emerald-500/40
                    @elseif($shipment->current_status === 'IN_TRANSIT') bg-sky-500/20 text-sky-300 border border-sky-500/40
                    @elseif($shipment->current_status === 'PICKED_UP') bg-indigo-500/20 text-indigo-300 border border-indigo-500/40
                    @elseif($shipment->current_status === 'BOOKED') bg-blue-500/20 text-blue-300 border border-blue-500/40
                    @elseif($shipment->current_status === 'CANCELLED') bg-rose-500/20 text-rose-300 border border-rose-500/40
                    @else bg-slate-800 text-slate-300 border border-slate-700 @endif">
                    {{ __('app.status_' . strtolower($shipment->current_status)) ?? str_replace('_', ' ', $shipment->current_status) }}
                </span>

                <!-- Delay Tag -->
                @if($shipment->delay_status === 'DELAYED')
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-500/20 text-rose-300 border border-rose-500/40 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
                    {{ __('app.delayed') }} (+{{ round($shipment->delay_duration_minutes / 60, 1) }} jam • {{ $shipment->delay_severity }})
                </span>
                @elseif($shipment->delay_status === 'EARLY')
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-sky-500/20 text-sky-300 border border-sky-500/40">
                    {{ __('app.ahead_schedule') }}
                </span>
                @else
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/40">
                    {{ __('app.on_schedule') }}
                </span>
                @endif
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center gap-2.5">
            @if(auth()->user()->canManageShipments())
            <a href="{{ route('shipments.edit', $shipment->id) }}" class="px-3.5 py-2 rounded-xl border border-slate-700 bg-slate-900/80 hover:bg-slate-800 text-slate-200 text-xs font-bold transition shadow-sm">
                {{ __('app.btn_edit') }}
            </a>
            @endif
            @if(auth()->user()->isAdmin())
            <form method="POST" action="{{ route('shipments.destroy', $shipment->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pengiriman ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3.5 py-2 rounded-xl border border-rose-500/30 text-rose-400 bg-rose-950/30 hover:bg-rose-900/40 text-xs font-bold transition shadow-sm">
                    {{ __('app.btn_delete') }}
                </button>
            </form>
            @endif
        </div>
    </div>

    <!-- Progress Flow Pipeline -->
    @php
        $flowStages = ['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED'];
        $currentIdx = array_search($shipment->current_status, $flowStages);
        if ($currentIdx === false) { $currentIdx = 0; }
    @endphp
    <div class="glass-panel p-5 rounded-2xl shadow-xl">
        <div class="text-[10px] font-bold uppercase tracking-widest text-slate-400 mb-3">{{ __('app.lifecycle_progression') }}</div>
        <div class="grid grid-cols-5 gap-2 relative">
            @foreach($flowStages as $idx => $stage)
            <div class="text-center">
                <div class="flex items-center justify-center w-9 h-9 mx-auto rounded-full text-xs font-black transition
                    {{ $idx < $currentIdx ? 'bg-emerald-500 text-slate-950 shadow-lg shadow-emerald-500/25 ring-2 ring-emerald-400/50' : ($idx === $currentIdx ? 'bg-sky-500 text-white ring-4 ring-sky-500/30 shadow-lg shadow-sky-500/30' : 'bg-slate-800 text-slate-500 border border-slate-700') }}">
                    @if($idx < $currentIdx)
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                    @else
                    {{ $idx + 1 }}
                    @endif
                </div>
                <div class="mt-2 text-xs font-bold {{ $idx <= $currentIdx ? 'text-white' : 'text-slate-500' }}">
                    {{ __('app.status_' . strtolower($stage)) ?? str_replace('_', ' ', $stage) }}
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- 1. CENTERED FULL-WIDTH 3D REALISTIC GLOBE / 2D TACTICAL MAP HERO -->
    <div class="glass-panel rounded-2xl shadow-2xl overflow-hidden border border-slate-800 w-full">
        <div class="px-5 py-4 border-b border-slate-800/80 flex flex-wrap items-center justify-between gap-3 bg-slate-900/70">
            <div class="flex items-center gap-3 flex-wrap">
                <!-- Transport Mode Badge (Laut vs Udara) -->
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-black uppercase tracking-wider shadow-sm {{ $shipment->isAir() ? 'bg-sky-500/20 text-sky-300 border border-sky-500/40' : 'bg-cyan-500/20 text-cyan-300 border border-cyan-500/40' }}">
                    <span class="text-base">{{ $shipment->getTransportIcon() }}</span>
                    <span>{{ $shipment->getTransportModeLabel() }}</span>
                </span>

                <!-- Realtime Moving Vehicle Status Indicator -->
                <span id="vehicleStatusPill" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-extrabold uppercase tracking-wider shadow-sm {{ $shipment->isWeatherHold() ? 'bg-amber-500/20 text-amber-300 border border-amber-500/40' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40' }}">
                    <span class="w-2 h-2 rounded-full {{ $shipment->isWeatherHold() ? 'bg-amber-400' : 'bg-emerald-400 animate-ping' }}"></span>
                    <span id="vehicleStatusText">{{ $shipment->isWeatherHold() ? '⏸️ PERJALANAN DITUNDA (PENDING CUACA)' : ($shipment->isAir() ? '✈️ PESAWAT SEDANG TERBANG (EN ROUTE)' : '🚢 KAPAL SEDANG BERLAYAR (UNDERWAY)') }}</span>
                </span>
            </div>

            <!-- View Mode Toggle: 3D Globe vs 2D Tactical Map -->
            <div class="flex items-center gap-2.5">
                <button type="button" id="btnToggleAutoRotate" onclick="toggleAutoRotate()"
                    class="px-3 py-1.5 rounded-xl border border-slate-700 bg-slate-800 text-xs font-bold text-cyan-400 hover:text-white transition flex items-center gap-1.5 shadow-sm">
                    <svg class="w-3.5 h-3.5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    <span>{{ __('app.globe_autorotate') }}</span>
                </button>

                <div class="bg-slate-950 p-1 rounded-xl border border-slate-800 flex items-center text-xs font-bold shadow-inner">
                    <button type="button" onclick="switchMapView('3d')" id="btnView3D"
                        class="px-3.5 py-1 rounded-lg bg-sky-600 text-white shadow-sm transition">
                        {{ __('app.map_toggle_3d') }}
                    </button>
                    <button type="button" onclick="switchMapView('2d')" id="btnView2D"
                        class="px-3.5 py-1 rounded-lg text-slate-400 hover:text-white transition">
                        {{ __('app.map_toggle_2d') }}
                    </button>
                </div>
            </div>
        </div>

        <!-- 3D Globe Container (Centered with responsive height) -->
        <div id="globe3DContainer" class="globe-container relative">
            <div id="globeViz" class="w-full h-full cursor-grab active:cursor-grabbing flex items-center justify-center"></div>
            <!-- 3D Controls Overlay Hint -->
            <div class="absolute bottom-3 left-4 bg-slate-950/85 backdrop-blur-md px-3.5 py-2 rounded-xl border border-slate-800 text-[11px] text-slate-300 flex items-center gap-2 shadow-lg pointer-events-none">
                <svg class="w-4 h-4 text-sky-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"/></svg>
                <span>Putar globe 360&deg; bebas • Titik bergerak mensimulasikan {{ $shipment->isAir() ? 'penerbangan pesawat kargo' : 'pelayaran kapal peti kemas' }}</span>
            </div>
        </div>

        <!-- 2D Leaflet Tactical Map Container (Hidden by default, toggleable) -->
        <div id="leaflet2DContainer" class="hidden w-full relative">
            <!-- 2D Layer Switcher Bar -->
            <div class="px-5 py-2.5 bg-slate-950/90 border-b border-slate-800 flex flex-wrap items-center justify-between gap-2 text-xs">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="text-slate-400 font-bold text-[11px]">Tampilan Peta:</span>
                    <button type="button" onclick="setLeafletLayer('satellite')" id="btnLayerSat" class="px-2.5 py-1 rounded-lg bg-sky-600 text-white font-bold transition text-[11px] shadow-sm">
                        🛰️ Satelit Asli + Label Negara & Kota
                    </button>
                    <button type="button" onclick="setLeafletLayer('osm')" id="btnLayerOsm" class="px-2.5 py-1 rounded-lg bg-slate-800 text-slate-300 hover:text-white font-bold transition text-[11px]">
                        🗺️ Detail Wilayah, Kecamatan & Desa (OSM)
                    </button>
                    <button type="button" onclick="setLeafletLayer('voyager')" id="btnLayerVoy" class="px-2.5 py-1 rounded-lg bg-slate-800 text-slate-300 hover:text-white font-bold transition text-[11px]">
                        🌍 Atlas Kartografi Dunia (CartoDB)
                    </button>
                    <button type="button" onclick="setLeafletLayer('streets')" id="btnLayerStr" class="px-2.5 py-1 rounded-lg bg-slate-800 text-slate-300 hover:text-white font-bold transition text-[11px]">
                        🏙️ Peta Jalan & Pelabuhan (Esri)
                    </button>
                    <button type="button" onclick="setLeafletLayer('topo')" id="btnLayerTop" class="px-2.5 py-1 rounded-lg bg-slate-800 text-slate-300 hover:text-white font-bold transition text-[11px]">
                        🏔️ Relief Topografi 3D
                    </button>
                </div>
                <div class="text-[11px] text-emerald-400 font-mono font-bold flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                    Label nama kota, provinsi & negara aktif
                </div>
            </div>
            <div id="shipmentMap" class="w-full h-[520px] z-10"></div>
        </div>

        <!-- Waypoints Legend Bar -->
        <div class="px-5 py-3 bg-slate-950/95 text-xs text-slate-400 flex flex-wrap items-center justify-between border-t border-slate-800">
            <div class="flex items-center gap-4 flex-wrap">
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-400 shadow-sm shadow-emerald-400/50"></span> {{ __('app.legend_origin') }}</span>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-sky-400 shadow-sm shadow-sky-400/50"></span> {{ __('app.legend_checkpoints') }}</span>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-rose-500 shadow-sm shadow-rose-500/50 animate-pulse"></span> {{ __('app.legend_exception') }}</span>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-purple-400 shadow-sm shadow-purple-400/50"></span> {{ __('app.legend_destination') }}</span>
                <span class="flex items-center gap-1.5 text-white font-bold"><span class="text-base">{{ $shipment->getTransportIcon() }}</span> {{ $shipment->getVehicleName() }} Bergerak</span>
            </div>
            <div class="text-slate-400 font-mono text-[11px] mt-1 sm:mt-0">
                {{ __('app.coordinates_label') }}: <span class="text-sky-400 font-bold">{{ round($shipment->current_latitude ?? ($shipment->origin->latitude ?? 0), 3) }}&deg;, {{ round($shipment->current_longitude ?? ($shipment->origin->longitude ?? 0), 3) }}&deg;</span>
            </div>
        </div>
    </div>

    <!-- 2. TWO-COLUMN BALANCED TELEMETRY & OPERATIONS GRID -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
        <!-- Left Column: Cuaca, Kronologi Perjalanan, Manifest Barang -->
        <div class="space-y-6">
            <!-- Weather Forecast & Travel Safety Decision Engine Card -->
            <div class="rounded-2xl p-5 glass-panel border border-white/[0.08] bg-slate-900/50 shadow-sm relative overflow-hidden">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-white/[0.06] relative z-10">
                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-widest text-sky-400 flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span>
                            Telemetri Cuaca & Keselamatan Rute (Open-Meteo)
                        </div>
                        <h3 class="text-xl font-bold text-white mt-1">{{ $shipment->currentLocation->name ?? $shipment->origin->name }}</h3>
                        <p class="text-xs text-slate-400">{{ $shipment->currentLocation->city ?? $shipment->origin->city }}, {{ $shipment->currentLocation->country ?? $shipment->origin->country }}</p>
                    </div>
                    <div class="text-right">
                        <div id="weatherTempText" class="text-3xl font-bold text-white font-mono">
                            {{ $weatherData['temperature_c'] ?? '28' }} &deg;C
                        </div>
                        <div id="weatherConditionText" class="text-xs font-medium text-slate-400 mt-0.5">
                            {{ $weatherData['condition'] ?? 'Cuaca Cerah' }}
                        </div>
                    </div>
                </div>

                <!-- Dynamic Safety Decision Banner (Pending vs Lanjut) -->
                <div id="weatherSafetyBanner" class="mt-4 p-3.5 rounded-xl border relative z-10 transition-all duration-300 {{ $shipment->isWeatherHold() ? 'bg-amber-500/10 border-amber-500/30 text-amber-200' : 'bg-emerald-500/10 border-emerald-500/30 text-emerald-200' }}">
                    <div class="flex items-start gap-3">
                        <span id="weatherSafetyIcon" class="text-2xl flex-shrink-0 mt-0.5">{{ $shipment->isWeatherHold() ? '⚠️' : '🟢' }}</span>
                        <div class="flex-1">
                            <div class="flex items-center justify-between flex-wrap gap-2">
                                <span id="weatherSafetyTitle" class="text-xs font-bold uppercase tracking-wider">
                                    {{ $shipment->isWeatherHold() ? 'STATUS: PERJALANAN DITUNDA SEMENTARA (PENDING CUACA EKSTREM)' : 'STATUS: CUACA AMAN — PERJALANAN DILANJUTKAN' }}
                                </span>
                                <span class="text-[10px] px-2 py-0.5 rounded font-mono font-medium bg-slate-950/80 text-slate-300 border border-white/[0.08]">
                                    Mode: {{ $shipment->isAir() ? 'Jalur Udara ✈️' : 'Jalur Laut 🚢' }}
                                </span>
                            </div>
                            <p id="weatherSafetyDesc" class="text-xs mt-1.5 opacity-90 leading-relaxed text-slate-300">
                                {{ $shipment->weather_note ?? ($shipment->isWeatherHold() ? 'Peringatan cuaca buruk: angin kencang / badai terdeteksi. Perjalanan di-pending sementara di pelabuhan/bandara aman demi keselamatan kargo dan awak.' : 'Kondisi cuaca mendukung perjalanan. Kapal / Pesawat melaju aktif menuju checkpoint berikutnya sesuai jadwal.') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Weather Telemetry Data Grid -->
                <div class="grid grid-cols-3 gap-2.5 pt-4 text-xs relative z-10">
                    <div class="bg-slate-950/60 p-3 rounded-xl border border-white/[0.06]">
                        <div class="text-slate-400 text-[10px] uppercase font-medium">Kecepatan Angin</div>
                        <div id="weatherWindText" class="font-bold text-white text-sm font-mono mt-0.5">{{ $weatherData['windspeed_kmh'] ?? '14' }} km/jam</div>
                    </div>
                    <div class="bg-slate-950/60 p-3 rounded-xl border border-white/[0.06]">
                        <div class="text-slate-400 text-[10px] uppercase font-medium">Toleransi Aman</div>
                        <div class="font-bold text-slate-300 text-sm font-mono mt-0.5">&le; {{ $shipment->isAir() ? '50' : '45' }} km/jam</div>
                    </div>
                    <div class="bg-slate-950/60 p-3 rounded-xl border border-white/[0.06]">
                        <div class="text-slate-400 text-[10px] uppercase font-medium">Status Sensor</div>
                        <div id="weatherSensorText" class="font-bold text-emerald-400 text-sm mt-0.5">{{ ($weatherData['status'] ?? '') === 'success' ? 'Live Satelit' : 'Model Prediksi' }}</div>
                    </div>
                </div>
                    </div>
                    <div class="bg-slate-900/60 p-3 rounded-xl border border-slate-800">
                        <div class="text-slate-400 text-[10px] uppercase font-bold">Toleransi Aman</div>
                        <div class="font-extrabold text-slate-300 text-sm mt-0.5">&le; {{ $shipment->isAir() ? '50' : '45' }} km/jam</div>
                    </div>
                    <div class="bg-slate-900/60 p-3 rounded-xl border border-slate-800">
                        <div class="text-slate-400 text-[10px] uppercase font-bold">Status Sensor</div>
                        <div id="weatherSensorText" class="font-extrabold text-emerald-400 text-sm mt-0.5">{{ ($weatherData['status'] ?? '') === 'success' ? 'Live Satelit' : 'Model Prediksi' }}</div>
                    </div>
                </div>

                <!-- Weather Simulation & Interactive Decision Buttons (UAS Showcase) -->
                <div class="mt-4 pt-3 border-t border-slate-800/80 flex flex-wrap items-center justify-between gap-2 text-xs relative z-10">
                    <span class="text-[11px] font-bold text-slate-400">Simulasi Kondisi Cuaca:</span>
                    <div class="flex items-center gap-2 flex-wrap">
                        <button type="button" onclick="simulateWeather('clear')" class="px-3 py-1.5 rounded-lg bg-emerald-600/80 hover:bg-emerald-500 text-white font-bold transition flex items-center gap-1 shadow-sm">
                            <span>☀️</span> Cuaca Bagus (Lanjut)
                        </button>
                        <button type="button" onclick="simulateWeather('storm')" class="px-3 py-1.5 rounded-lg bg-amber-600/80 hover:bg-amber-500 text-white font-bold transition flex items-center gap-1 shadow-sm">
                            <span>⛈️</span> Badai Buruk (Pending)
                        </button>
                        <button type="button" onclick="simulateWeather('live')" class="px-2.5 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold transition flex items-center gap-1">
                            <span>🔄</span> Live Satelit
                        </button>
                    </div>
                </div>
            </div>

            <!-- Chronological Tracking Timeline -->
            <div class="glass-panel rounded-2xl shadow-xl overflow-hidden border border-slate-800">
                <div class="px-5 py-4 border-b border-slate-800/80 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-extrabold text-white uppercase tracking-wider">{{ __('app.tracking_timeline') }}</h2>
                        <p class="text-xs text-slate-400">Milestone checkpoint kronologis berurutan dengan koordinat</p>
                    </div>
                    <span class="text-xs font-mono font-bold px-2.5 py-0.5 rounded-lg bg-slate-800 text-sky-400 border border-slate-700">
                        {{ $shipment->trackingEvents->count() }} Checkpoint
                    </span>
                </div>

                <div class="p-6">
                    <ol class="relative border-l-2 border-slate-800 ml-3 space-y-6">
                        @forelse($shipment->trackingEvents as $event)
                        <li class="ml-6">
                            <!-- Dot -->
                            <span class="absolute -left-[9px] mt-1.5 flex h-4 w-4 items-center justify-center rounded-full
                                {{ $event->is_exception ? 'bg-rose-500 ring-4 ring-rose-500/20' : ($event->status === 'DELIVERED' ? 'bg-emerald-400 ring-4 ring-emerald-400/20' : 'bg-sky-500 ring-4 ring-sky-500/20') }}">
                            </span>

                            <div class="p-4 rounded-xl border {{ $event->is_exception ? 'border-rose-500/30 bg-rose-950/20' : 'border-slate-800/80 bg-slate-900/50' }} shadow-sm">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 mb-1">
                                    <span class="font-extrabold text-xs uppercase tracking-wider {{ $event->is_exception ? 'text-rose-400' : 'text-white' }}">
                                        {{ __('app.status_' . strtolower($event->status)) ?? str_replace('_', ' ', $event->status) }}
                                        @if($event->is_exception)
                                        <span class="ml-1.5 text-[9px] font-black px-1.5 py-0.5 rounded bg-rose-500/30 text-rose-300 uppercase border border-rose-500/40">GANGGUAN</span>
                                        @endif
                                    </span>
                                    <time class="text-[11px] font-mono text-slate-400">{{ $event->event_time->format('d M Y, H:i') }} WIB</time>
                                </div>

                                <div class="text-xs font-semibold text-slate-300 flex items-center gap-1.5 mb-1.5">
                                    <svg class="w-3.5 h-3.5 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span>{{ $event->location_name }}</span>
                                    @if($event->latitude && $event->longitude)
                                    <span class="text-slate-500 font-mono text-[10px]">({{ round($event->latitude, 3) }}&deg;, {{ round($event->longitude, 3) }}&deg;)</span>
                                    @endif
                                </div>

                                <p class="text-xs text-slate-400 leading-relaxed">{{ $event->description }}</p>

                                @if($event->creator)
                                <div class="mt-2 text-[10px] text-slate-500 font-mono">
                                    Dicatat oleh: <span class="text-slate-400">{{ $event->creator->name }}</span>
                                </div>
                                @endif
                            </div>
                        </li>
                        @empty
                        <li class="ml-6 text-xs text-slate-500">Belum ada titik checkpoint tercatat untuk pengiriman ini.</li>
                        @endforelse
                    </ol>
                </div>
            </div>

            <!-- Consignment Items Table (Manifest) -->
            <div class="glass-panel rounded-2xl shadow-xl overflow-hidden border border-slate-800">
                <div class="px-5 py-4 border-b border-slate-800/80">
                    <h2 class="text-sm font-extrabold text-white uppercase tracking-wider">{{ __('app.items_manifest') }}</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-900 text-slate-400 uppercase font-semibold border-b border-slate-800">
                            <tr>
                                <th class="px-5 py-3">{{ __('app.lbl_item_name') }}</th>
                                <th class="px-4 py-3">{{ __('app.lbl_hs_code') }}</th>
                                <th class="px-4 py-3 text-right">{{ __('app.lbl_quantity') }}</th>
                                <th class="px-4 py-3 text-right">Berat (kg)</th>
                                <th class="px-4 py-3 text-right">Volume (m³)</th>
                                <th class="px-4 py-3">Dimensi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800 text-slate-300">
                            @forelse($shipment->items as $item)
                            <tr class="hover:bg-slate-900/40 transition">
                                <td class="px-5 py-3 font-bold text-white">{{ $item->item_name }}</td>
                                <td class="px-4 py-3 font-mono text-[11px] text-slate-400">{{ $item->hs_code ?? '-' }}</td>
                                <td class="px-4 py-3 text-right font-bold text-sky-400">{{ $item->quantity }}</td>
                                <td class="px-4 py-3 text-right font-mono">{{ $item->weight ? number_format($item->weight, 2) : '-' }}</td>
                                <td class="px-4 py-3 text-right font-mono">{{ $item->volume ? number_format($item->volume, 2) : '-' }}</td>
                                <td class="px-4 py-3 text-slate-400">{{ $item->dimensions ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-5 py-4 text-center text-slate-500">Tidak ada rincian barang khusus terdaftar.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Column: Rincian Pengiriman, Analisis ETA, Kontrol Operator, Gangguan -->
        <div class="space-y-6">

            <!-- Tagihan & Status Pembayaran Kargo (Terhubung Langsung ke Operator) -->
            <div class="glass-panel p-5 rounded-2xl border border-white/[0.08] bg-slate-900/50 shadow-sm space-y-4">
                <div class="flex items-center justify-between pb-2 border-b border-white/[0.06]">
                    <div class="flex items-center gap-2">
                        <span class="text-base">{{ $shipment->isPaid() ? '✅' : '💳' }}</span>
                        <h2 class="text-xs font-bold text-white uppercase tracking-wider">Tagihan & Pembayaran</h2>
                    </div>
                    {!! $shipment->payment_status_badge !!}
                </div>

                <div class="space-y-3 text-xs">
                    <div class="flex items-baseline justify-between">
                        <span class="text-slate-400 font-medium">Total Biaya Pengiriman:</span>
                        <span class="text-lg font-bold text-white font-mono">{{ $shipment->formatted_total_cost }}</span>
                    </div>

                    <div class="p-3 rounded-xl bg-slate-950/60 border border-white/[0.06] text-[11px] space-y-1">
                        <div class="flex justify-between text-slate-400">
                            <span>Jalur Angkutan:</span>
                            <span class="font-medium text-white">{{ $shipment->isAir() ? 'Udara (Rp 85.000/kg)' : 'Laut (Rp 25.000/kg)' }}</span>
                        </div>
                        <div class="flex justify-between text-slate-400">
                            <span>Berat Muatan:</span>
                            <span class="font-medium text-white font-mono">{{ number_format($shipment->weight, 2) }} kg</span>
                        </div>
                        @if($shipment->isPaid())
                        <div class="flex justify-between text-emerald-400 pt-1 border-t border-white/[0.06]">
                            <span>Metode Pembayaran:</span>
                            <span class="font-bold">{{ $shipment->payment_method }}</span>
                        </div>
                        <div class="flex justify-between text-slate-400">
                            <span>No. Referensi:</span>
                            <span class="font-mono text-slate-300 font-medium">{{ $shipment->payment_reference ?? '-' }}</span>
                        </div>
                        <div class="flex justify-between text-slate-400">
                            <span>Waktu Pembayaran:</span>
                            <span class="text-emerald-300 font-mono">{{ $shipment->paid_at ? $shipment->paid_at->format('d M Y H:i') . ' WIB' : '-' }}</span>
                        </div>
                        @endif
                    </div>

                    @if($shipment->isPaid())
                    <div class="p-3 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-300 text-[11px] flex items-start gap-2.5">
                        <span class="text-sm flex-shrink-0">⚡</span>
                        <div>
                            <b class="text-emerald-200">Terhubung Langsung ke Operator:</b>
                            <p class="text-emerald-300/80 mt-0.5">Pembayaran Anda telah lunas dan otomatis diteruskan ke Operator Logistik untuk persiapan keberangkatan armada.</p>
                        </div>
                    </div>
                    @else
                    <div class="p-3 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-300 text-[11px] flex items-start gap-2.5">
                        <span class="text-sm flex-shrink-0">⚠️</span>
                        <div>
                            <b class="text-amber-200">Menunggu Pembayaran Pelanggan:</b>
                            <p class="text-amber-300/80 mt-0.5">Selesaikan pembayaran sekarang agar pesanan langsung masuk ke sistem operator dan siap diberangkatkan.</p>
                        </div>
                    </div>

                    @auth
                    <button type="button" onclick="openPaymentModal()"
                        class="w-full py-2.5 px-4 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs shadow-sm transition active:scale-[0.99] flex items-center justify-center gap-2">
                        <span>💳</span>
                        <span>Bayar Sekarang ({{ $shipment->formatted_total_cost }})</span>
                    </button>
                    @endauth
                    @endif
                </div>
            </div>

            <!-- Consignment Summary Card -->
            <div class="glass-panel p-5 rounded-2xl border border-slate-800 shadow-xl space-y-4">
                <h2 class="text-sm font-extrabold text-white uppercase tracking-wider pb-2 border-b border-slate-800">
                    {{ __('app.consignment_details') }}
                </h2>

                <div class="space-y-3 text-xs">
                    <div>
                        <div class="text-slate-400 text-[10px] uppercase font-bold">{{ __('app.col_carrier') }}</div>
                        <div class="font-extrabold text-white text-sm mt-0.5">{{ $shipment->carrier->name ?? 'N/A' }}</div>
                        <div class="text-slate-400 text-[11px]">Kode: {{ $shipment->carrier->code ?? '-' }} • {{ $shipment->carrier->contact_email ?? '' }}</div>
                    </div>

                    <div>
                        <div class="text-slate-400 text-[10px] uppercase font-bold">{{ __('app.col_customer') }}</div>
                        <div class="font-bold text-white mt-0.5">{{ $shipment->customer->name ?? 'N/A' }}</div>
                        <div class="text-slate-400 text-[11px]">{{ $shipment->customer->company ?? '' }} ({{ $shipment->customer->email ?? '' }})</div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-800/80">
                        <div>
                            <div class="text-slate-400 text-[10px] uppercase font-bold">{{ __('app.origin_hub') }}</div>
                            <div class="font-bold text-slate-200 mt-0.5">{{ $shipment->origin->name ?? '-' }}</div>
                            <div class="text-slate-400 text-[11px]">{{ $shipment->origin->city ?? '' }}, {{ $shipment->origin->country ?? '' }}</div>
                        </div>
                        <div>
                            <div class="text-slate-400 text-[10px] uppercase font-bold">{{ __('app.destination_hub') }}</div>
                            <div class="font-bold text-slate-200 mt-0.5">{{ $shipment->destination->name ?? '-' }}</div>
                            <div class="text-slate-400 text-[11px]">{{ $shipment->destination->city ?? '' }}, {{ $shipment->destination->country ?? '' }}</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-800/80">
                        <div>
                            <div class="text-slate-400 text-[10px] uppercase font-bold">{{ __('app.cargo_weight') }}</div>
                            <div class="font-extrabold text-white mt-0.5 font-mono">{{ number_format($shipment->weight, 2) }} kg</div>
                        </div>
                        <div>
                            <div class="text-slate-400 text-[10px] uppercase font-bold">{{ __('app.cargo_type') }}</div>
                            <div class="font-extrabold text-white mt-0.5">{{ $shipment->cargo_type }}</div>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-slate-800/80 space-y-1 font-mono text-[11px]">
                        <div class="flex justify-between">
                            <span class="text-slate-400">{{ __('app.expected_departure') }}:</span>
                            <span class="font-bold text-slate-200">{{ $shipment->expected_departure->format('d M Y H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">{{ __('app.expected_arrival') }}:</span>
                            <span class="font-bold text-slate-200">{{ $shipment->expected_arrival->format('d M Y H:i') }}</span>
                        </div>
                        @if($shipment->actual_departure)
                        <div class="flex justify-between text-slate-400">
                            <span class="text-slate-400">Realisasi Berangkat:</span>
                            <span>{{ $shipment->actual_departure->format('d M Y H:i') }}</span>
                        </div>
                        @endif
                        @if($shipment->actual_arrival)
                        <div class="flex justify-between text-emerald-400">
                            <span class="text-slate-400">Realisasi Tiba:</span>
                            <span class="font-bold">{{ $shipment->actual_arrival->format('d M Y H:i') }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- ETA & Delay Analysis Card -->
            <div class="glass-panel p-5 rounded-2xl border {{ $shipment->delay_status === 'DELAYED' ? 'border-rose-500/40 bg-rose-950/20' : 'border-slate-800' }} shadow-xl space-y-3">
                <div class="flex items-center justify-between pb-2 border-b border-slate-800">
                    <h2 class="text-sm font-extrabold text-white uppercase tracking-wider">{{ __('app.eta_analysis') }}</h2>
                    <span class="text-[10px] px-2 py-0.5 rounded font-mono font-black uppercase
                        {{ $shipment->delay_status === 'DELAYED' ? 'bg-rose-500/30 text-rose-300 border border-rose-500/40' : 'bg-emerald-500/30 text-emerald-300 border border-emerald-500/40' }}">
                        {{ __('app.' . strtolower($shipment->delay_status)) ?? $shipment->delay_status }}
                    </span>
                </div>

                <div class="space-y-2 text-xs">
                    <div class="flex justify-between">
                        <span class="text-slate-400">{{ __('app.estimated_arrival') }}:</span>
                        <span class="font-bold text-white font-mono">{{ $shipment->estimated_arrival ? $shipment->estimated_arrival->format('d M Y H:i') : 'Menunggu' }}</span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-slate-400">{{ __('app.delay_duration') }}:</span>
                        <span class="font-bold font-mono {{ $shipment->delay_duration_minutes > 0 ? 'text-rose-400' : 'text-emerald-400' }}">
                            {{ $shipment->delay_duration_minutes > 0 ? '+' . round($shipment->delay_duration_minutes / 60, 1) . ' jam' : '0 jam' }}
                        </span>
                    </div>

                    @if($shipment->delay_severity)
                    <div class="flex justify-between">
                        <span class="text-slate-400">{{ __('app.delay_severity') }}:</span>
                        <span class="font-black px-2 py-0.5 rounded text-[10px] uppercase
                            {{ $shipment->delay_severity === 'HIGH' ? 'bg-rose-500/30 text-rose-300 border border-rose-500/40' : ($shipment->delay_severity === 'MEDIUM' ? 'bg-amber-500/30 text-amber-300 border border-amber-500/40' : 'bg-yellow-500/30 text-yellow-300 border border-yellow-500/40') }}">
                            {{ __('app.severity_' . strtolower($shipment->delay_severity)) ?? $shipment->delay_severity }}
                        </span>
                    </div>
                    @endif

                    <div class="p-3 rounded-xl bg-slate-900/70 border border-slate-800 text-[11px] text-slate-300 leading-snug">
                        <strong class="text-sky-400">Penyebab / Alasan:</strong> {{ $shipment->delay_reason ?? 'Beroperasi sesuai jadwal pelayaran normal.' }}
                    </div>

                    <div class="text-[10px] text-slate-500">
                        Batas toleransi keterlambatan sistem: <strong class="text-slate-400">{{ config('cargotrace.delay_threshold_hours') }} jam</strong>
                    </div>
                </div>
            </div>

            <!-- Operator Action Controls: Lifecycle Status Transition & Tracking -->
            @if(auth()->user()->canManageShipments())
            <div class="glass-panel p-5 rounded-2xl border border-slate-800 shadow-xl space-y-4">
                <h2 class="text-sm font-extrabold text-white uppercase tracking-wider pb-2 border-b border-slate-800">
                    {{ __('app.operator_controls') }}
                </h2>

                <!-- 1. Transition Status Form -->
                @if(!$shipment->isTerminal())
                <div>
                    <h3 class="text-xs font-bold text-slate-300 uppercase mb-2">{{ __('app.advance_status') }}</h3>
                    <form method="POST" action="{{ route('shipments.status', $shipment->id) }}" class="space-y-2.5">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-0.5">Status Tujuan Selanjutnya</label>
                            <select name="status" required class="w-full p-2 rounded-lg bg-slate-900 border border-slate-700 text-xs font-bold text-sky-400 focus:ring-2 focus:ring-sky-500">
                                @forelse($allowedTransitions as $nextStatus)
                                <option value="{{ $nextStatus }}">&rarr; {{ __('app.status_' . strtolower($nextStatus)) ?? str_replace('_', ' ', $nextStatus) }}</option>
                                @empty
                                <option disabled>Tidak ada transisi lanjutan yang valid</option>
                                @endforelse
                            </select>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-0.5">Lokasi / Pelabuhan</label>
                            <select name="location_id" class="w-full p-2 rounded-lg bg-slate-900 border border-slate-700 text-xs text-slate-200">
                                <option value="">Otomatis (Gunakan Lokasi Saat Ini)</option>
                                @foreach($locations as $loc)
                                <option value="{{ $loc->id }}">{{ $loc->name }} ({{ $loc->city }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-0.5">Revisi Estimasi Kedatangan (ETA Baru, Opsional)</label>
                            <input type="datetime-local" name="estimated_arrival" class="w-full p-2 rounded-lg bg-slate-900 border border-slate-700 text-xs text-slate-200">
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase mb-0.5">Catatan Operasional</label>
                            <input type="text" name="description" placeholder="Contoh: Kapal sandar di terminal peti kemas" class="w-full p-2 rounded-lg bg-slate-900 border border-slate-700 text-xs text-slate-200">
                        </div>

                        <button type="submit" class="w-full py-2.5 bg-gradient-to-r from-sky-600 to-cyan-600 hover:from-sky-500 hover:to-cyan-500 text-white font-extrabold rounded-xl text-xs shadow-md transition">
                            Terapkan Transisi Status
                        </button>
                    </form>
                </div>
                @else
                <div class="p-3.5 rounded-xl bg-slate-900/80 border border-slate-800 text-slate-400 text-xs text-center font-semibold">
                    Pengiriman berada pada status terminal (<strong>{{ $shipment->current_status }}</strong>). Siklus hidup telah terkunci permanen.
                </div>
                @endif

                <!-- 2. Add Tracking Checkpoint Form -->
                <div class="pt-3 border-t border-slate-800">
                    <button type="button" onclick="document.getElementById('addCheckpointForm').classList.toggle('hidden')"
                        class="w-full py-2 px-3 rounded-xl border border-sky-500/40 text-sky-300 bg-sky-950/20 hover:bg-sky-900/30 text-xs font-bold transition">
                        + {{ __('app.add_checkpoint') }}
                    </button>

                    <div id="addCheckpointForm" class="hidden mt-3 p-3.5 rounded-xl border border-sky-500/30 bg-slate-900/80 text-xs space-y-2.5">
                        <form method="POST" action="{{ route('shipments.tracking.store', $shipment->id) }}" class="space-y-2.5">
                            @csrf
                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase">Hub / Lokasi Singgah</label>
                                <select name="location_id" class="w-full p-2 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white" onchange="autoFillCoords(this)">
                                    <option value="">Pilih Hub atau Masukkan Manual</option>
                                    @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}" data-lat="{{ $loc->latitude }}" data-lng="{{ $loc->longitude }}" data-name="{{ $loc->name }}">
                                        {{ $loc->name }} ({{ $loc->city }})
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase">Nama Lokasi</label>
                                <input type="text" id="chkLocationName" name="location_name" required placeholder="Contoh: Selat Malaka / Gerbang Transit" class="w-full p-2 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase">Latitude</label>
                                    <input type="number" step="0.0001" id="chkLat" name="latitude" placeholder="20.50" class="w-full p-2 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase">Longitude</label>
                                    <input type="number" step="0.0001" id="chkLng" name="longitude" placeholder="38.50" class="w-full p-2 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                                </div>
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold text-slate-400 uppercase">Catatan Checkpoint</label>
                                <textarea name="description" required rows="2" placeholder="Keterangan kondisi kargo di checkpoint ini..." class="w-full p-2 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white"></textarea>
                            </div>

                            <button type="submit" class="w-full py-2 bg-sky-600 hover:bg-sky-500 text-white rounded-lg font-bold text-xs transition">
                                Simpan Checkpoint
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endif

            <!-- Operational Exceptions Card -->
            <div class="glass-panel p-5 rounded-2xl border border-slate-800 shadow-xl space-y-3">
                <div class="flex items-center justify-between pb-2 border-b border-slate-800">
                    <h2 class="text-sm font-extrabold text-white uppercase tracking-wider">{{ __('app.nav_exceptions') }}</h2>
                    <span class="text-xs text-rose-400 font-bold font-mono">{{ $shipment->exceptions->where('status', '!=', 'RESOLVED')->count() }} Aktif</span>
                </div>

                <div class="space-y-3">
                    @forelse($shipment->exceptions as $exc)
                    <div class="p-3.5 rounded-xl border {{ $exc->status === 'RESOLVED' ? 'border-slate-800 bg-slate-900/40' : 'border-rose-500/40 bg-rose-950/25' }} text-xs space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-white">{{ str_replace('_', ' ', $exc->exception_type) }}</span>
                            <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase
                                {{ $exc->status === 'RESOLVED' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40' : 'bg-rose-500/20 text-rose-300 border border-rose-500/40' }}">
                                {{ $exc->status }}
                            </span>
                        </div>
                        <p class="text-slate-400 text-[11px] leading-relaxed">{{ $exc->description }}</p>

                        @if($exc->resolution_notes)
                        <div class="p-2.5 rounded-lg bg-emerald-950/30 text-emerald-300 text-[10px] border border-emerald-500/30">
                            <strong>Penyelesaian:</strong> {{ $exc->resolution_notes }}
                        </div>
                        @endif

                        <div class="pt-1.5 flex items-center justify-between text-[10px] text-slate-500 border-t border-slate-800">
                            <span>Terdeteksi: {{ $exc->detected_at->format('d M H:i') }}</span>
                            @if(auth()->user()->canManageExceptions() && $exc->status !== 'RESOLVED')
                            <button type="button" onclick="document.getElementById('resolveModal-{{ $exc->id }}').classList.toggle('hidden')" class="text-sky-400 font-bold hover:underline">
                                Selesaikan &rarr;
                            </button>
                            @endif
                        </div>

                        <!-- Resolve Modal inline form -->
                        @if(auth()->user()->canManageExceptions() && $exc->status !== 'RESOLVED')
                        <div id="resolveModal-{{ $exc->id }}" class="hidden pt-2 border-t border-slate-800">
                            <form method="POST" action="{{ route('exceptions.update', $exc->id) }}" class="space-y-2">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="RESOLVED">
                                <textarea name="resolution_notes" required rows="2" placeholder="Tuliskan tindakan mitigasi dan penyelesaian..." class="w-full p-2 bg-slate-900 border border-slate-700 text-slate-200 rounded-lg text-xs"></textarea>
                                <button type="submit" class="w-full py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white rounded-lg font-bold text-xs transition">
                                    Tandai Sebagai Selesai
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>
                    @empty
                    <div class="text-center py-4 text-xs text-slate-500">Tidak ada gangguan operasional untuk pengiriman ini.</div>
                    @endforelse
                </div>

                @if(auth()->user()->canManageExceptions())
                <button type="button" onclick="document.getElementById('logExceptionForm').classList.toggle('hidden')"
                    class="w-full py-2 px-3 rounded-xl border border-rose-500/40 text-rose-300 bg-rose-950/20 hover:bg-rose-900/30 text-xs font-bold transition">
                    + {{ __('app.report_exception') }}
                </button>

                <div id="logExceptionForm" class="hidden p-3.5 rounded-xl border border-rose-500/40 bg-slate-900/80 space-y-2.5 text-xs">
                    <form method="POST" action="{{ route('shipments.exceptions.store', $shipment->id) }}" class="space-y-2.5">
                        @csrf
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase">Jenis Gangguan</label>
                            <select name="exception_type" required class="w-full p-2 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                                @foreach(config('cargotrace.exception_types') as $k => $v)
                                <option value="{{ $k }}">{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase">Tingkat Keparahan</label>
                            <select name="severity" required class="w-full p-2 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                                <option value="LOW">Rendah (LOW)</option>
                                <option value="MEDIUM" selected>Sedang (MEDIUM)</option>
                                <option value="HIGH">Tinggi (HIGH)</option>
                                <option value="CRITICAL">Kritis (CRITICAL)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase">Deskripsi Permasalahan</label>
                            <textarea name="description" required rows="2" placeholder="Rincian permasalahan gangguan operasional..." class="w-full p-2 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white"></textarea>
                        </div>

                        <button type="submit" class="w-full py-2 bg-rose-600 hover:bg-rose-500 text-white rounded-lg font-bold text-xs shadow-md transition">
                            Kirim Laporan Gangguan
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    <!-- Interactive Payment Checkout Modal (Customer to Operator) -->
    <div id="paymentModal" class="fixed inset-0 z-50 hidden bg-slate-950/80 backdrop-blur-md flex items-center justify-center p-4 overflow-y-auto">
        <div class="glass-panel p-6 sm:p-8 rounded-3xl border border-amber-500/50 shadow-2xl max-w-lg w-full bg-slate-900/95 space-y-5">
            <!-- Modal Header -->
            <div class="flex items-center justify-between pb-3 border-b border-slate-800">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-xl bg-amber-500/20 text-amber-300 border border-amber-500/40 flex items-center justify-center text-xl">
                        💳
                    </span>
                    <div>
                        <h3 class="text-base font-black text-white">Pembayaran Pengiriman Kargo</h3>
                        <p class="text-xs text-slate-400 font-mono">{{ $shipment->shipment_number }}</p>
                    </div>
                </div>
                <button type="button" onclick="closePaymentModal()" class="text-slate-400 hover:text-white p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Amount Banner -->
            <div class="p-4 rounded-2xl bg-gradient-to-r from-amber-950/60 via-slate-950 to-slate-900 border border-amber-500/30 flex items-center justify-between">
                <div>
                    <div class="text-[10px] uppercase font-bold text-slate-400">Total Tagihan Ongkos Kirim</div>
                    <div class="text-2xl font-black text-amber-300 font-mono mt-0.5">{{ $shipment->formatted_total_cost }}</div>
                </div>
                <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-amber-500/20 text-amber-300 border border-amber-500/40">
                    {{ $shipment->isAir() ? '✈️ Jalur Udara' : '🚢 Jalur Laut' }}
                </span>
            </div>

            <!-- Form Payment Submission -->
            <form method="POST" action="{{ route('shipments.pay', $shipment->id) }}" id="paymentForm" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase mb-2">Pilih Saluran Pembayaran:</label>
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <label class="payment-option cursor-pointer p-3 rounded-xl border border-amber-500/50 bg-amber-950/30 flex items-center gap-2.5 hover:bg-slate-800 transition">
                            <input type="radio" name="payment_method" value="QRIS" checked onchange="switchPayMethod('QRIS')" class="text-amber-500 focus:ring-amber-500">
                            <div>
                                <div class="font-bold text-white">QRIS Instan</div>
                                <div class="text-[10px] text-slate-400">BCA, Livin, GoPay, OVO</div>
                            </div>
                        </label>

                        <label class="payment-option cursor-pointer p-3 rounded-xl border border-slate-800 bg-slate-950/60 flex items-center gap-2.5 hover:bg-slate-800 transition">
                            <input type="radio" name="payment_method" value="VA_BCA" onchange="switchPayMethod('VA_BCA')" class="text-amber-500 focus:ring-amber-500">
                            <div>
                                <div class="font-bold text-white">BCA Virtual Account</div>
                                <div class="text-[10px] text-slate-400">Transfer Otomatis</div>
                            </div>
                        </label>

                        <label class="payment-option cursor-pointer p-3 rounded-xl border border-slate-800 bg-slate-950/60 flex items-center gap-2.5 hover:bg-slate-800 transition">
                            <input type="radio" name="payment_method" value="VA_MANDIRI" onchange="switchPayMethod('VA_MANDIRI')" class="text-amber-500 focus:ring-amber-500">
                            <div>
                                <div class="font-bold text-white">Mandiri VA</div>
                                <div class="text-[10px] text-slate-400">Livin by Mandiri</div>
                            </div>
                        </label>

                        <label class="payment-option cursor-pointer p-3 rounded-xl border border-slate-800 bg-slate-950/60 flex items-center gap-2.5 hover:bg-slate-800 transition">
                            <input type="radio" name="payment_method" value="CREDIT_CARD" onchange="switchPayMethod('CREDIT_CARD')" class="text-amber-500 focus:ring-amber-500">
                            <div>
                                <div class="font-bold text-white">Kartu Debit/Kredit</div>
                                <div class="text-[10px] text-slate-400">Visa, Mastercard, JCB</div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Simulation Visual Details -->
                <div id="payDetailsBox" class="p-4 rounded-2xl bg-slate-950 border border-slate-800 text-center space-y-2">
                    <div id="qrisSection">
                        <div class="text-[11px] font-bold text-slate-300 mb-2">Pindai Kode QRIS untuk Menyelesaikan Pembayaran:</div>
                        <div class="inline-block p-2 bg-white rounded-xl shadow-md">
                            <svg class="w-28 h-28 text-slate-950" viewBox="0 0 100 100" fill="currentColor">
                                <rect width="100" height="100" fill="white"/>
                                <rect x="5" y="5" width="25" height="25" fill="#0f172a"/>
                                <rect x="10" y="10" width="15" height="15" fill="white"/>
                                <rect x="13" y="13" width="9" height="9" fill="#0f172a"/>
                                <rect x="70" y="5" width="25" height="25" fill="#0f172a"/>
                                <rect x="75" y="10" width="15" height="15" fill="white"/>
                                <rect x="78" y="13" width="9" height="9" fill="#0f172a"/>
                                <rect x="5" y="70" width="25" height="25" fill="#0f172a"/>
                                <rect x="10" y="75" width="15" height="15" fill="white"/>
                                <rect x="13" y="78" width="9" height="9" fill="#0f172a"/>
                                <rect x="35" y="35" width="30" height="30" fill="#0284c7"/>
                                <circle cx="50" cy="50" r="8" fill="white"/>
                                <path d="M40 10h10v10h-10zM55 10h10v10h-10zM10 40h10v10h-10zM10 55h10v10h-10zM70 40h10v10h-10zM80 50h10v10h-10zM40 75h10v10h-10zM55 75h10v10h-10z" fill="#0f172a"/>
                            </svg>
                        </div>
                        <div class="text-[10px] text-slate-400 mt-2 font-mono">Kode QR Statis & Dinamis Terverifikasi Otomatis</div>
                    </div>

                    <div id="vaSection" class="hidden text-left space-y-2">
                        <div class="text-[11px] text-slate-400">Nomor Virtual Account Pembayaran:</div>
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-900 border border-slate-700">
                            <span id="vaNumberText" class="font-mono text-base font-black text-amber-300">880128912300045</span>
                            <span id="vaBankBadge" class="text-[10px] font-bold text-slate-300 bg-slate-800 px-2 py-1 rounded">BCA</span>
                        </div>
                        <p class="text-[10px] text-slate-400">Setelah transfer berhasil, status pembayaran akan langsung terverifikasi seketika.</p>
                    </div>

                    <div id="ccSection" class="hidden text-left space-y-2">
                        <div class="text-[11px] text-slate-400">Simulasi Kartu Kredit / Debit Online:</div>
                        <div class="p-3 rounded-xl bg-slate-900 border border-slate-700 font-mono text-xs text-white flex justify-between">
                            <span>•••• •••• •••• 4242</span>
                            <span class="text-amber-400">12/28</span>
                        </div>
                    </div>
                </div>

                <!-- Notice: Direct connection to Operator -->
                <div class="p-3 rounded-xl bg-emerald-950/40 border border-emerald-500/30 text-emerald-300 text-xs flex items-center gap-2">
                    <span class="text-lg flex-shrink-0">⚡</span>
                    <span><b>Otomatis & Terhubung ke Operator:</b> Begitu dikonfirmasi, pesanan Anda langsung masuk ke konsol Operator Logistik untuk persiapan keberangkatan.</span>
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="button" onclick="closePaymentModal()"
                        class="flex-1 py-2.5 px-4 rounded-xl border border-slate-700 bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold text-xs transition">
                        Batal
                    </button>
                    <button type="submit"
                        class="flex-1 py-2.5 px-4 rounded-xl bg-gradient-to-r from-emerald-600 via-emerald-500 to-cyan-500 hover:from-emerald-500 hover:to-cyan-400 text-white font-black text-xs shadow-lg shadow-emerald-500/25 transition flex items-center justify-center gap-1.5">
                        <span>Konfirmasi & Bayar Sekarang</span>
                        <span>&rarr;</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openPaymentModal() {
        const modal = document.getElementById('paymentModal');
        if (modal) {
            modal.classList.remove('hidden');
        }
    }

    function closePaymentModal() {
        const modal = document.getElementById('paymentModal');
        if (modal) {
            modal.classList.add('hidden');
        }
    }

    function switchPayMethod(method) {
        const qris = document.getElementById('qrisSection');
        const va = document.getElementById('vaSection');
        const cc = document.getElementById('ccSection');
        const vaNum = document.getElementById('vaNumberText');
        const vaBadge = document.getElementById('vaBankBadge');

        // Reset highlights
        document.querySelectorAll('.payment-option').forEach(el => {
            el.classList.remove('border-amber-500/50', 'bg-amber-950/30');
            el.classList.add('border-slate-800', 'bg-slate-950/60');
        });

        const activeRadio = document.querySelector(`input[name="payment_method"][value="${method}"]`);
        if (activeRadio) {
            const parentLabel = activeRadio.closest('.payment-option');
            if (parentLabel) {
                parentLabel.classList.add('border-amber-500/50', 'bg-amber-950/30');
                parentLabel.classList.remove('border-slate-800', 'bg-slate-950/60');
            }
        }

        if (qris) qris.classList.add('hidden');
        if (va) va.classList.add('hidden');
        if (cc) cc.classList.add('hidden');

        if (method === 'QRIS' && qris) {
            qris.classList.remove('hidden');
        } else if (method === 'VA_BCA' && va) {
            va.classList.remove('hidden');
            if (vaNum) vaNum.innerText = '88012' + Math.floor(1000000000 + Math.random() * 9000000000);
            if (vaBadge) vaBadge.innerText = 'BCA';
        } else if (method === 'VA_MANDIRI' && va) {
            va.classList.remove('hidden');
            if (vaNum) vaNum.innerText = '89022' + Math.floor(1000000000 + Math.random() * 9000000000);
            if (vaBadge) vaBadge.innerText = 'MANDIRI';
        } else if (method === 'CREDIT_CARD' && cc) {
            cc.classList.remove('hidden');
        }
    }

    function autoFillCoords(selectEl) {
        const option = selectEl.options[selectEl.selectedIndex];
        if (option && option.dataset.lat) {
            document.getElementById('chkLat').value = option.dataset.lat;
            document.getElementById('chkLng').value = option.dataset.lng;
            document.getElementById('chkLocationName').value = option.dataset.name;
        }
    }

    const waypoints = @json($mapWaypoints);
    const transportMode = '{{ $shipment->transport_mode ?? 'SEA' }}';
    const vehicleCarrierName = @json($shipment->carrier->name ?? 'Armada');
    let weatherSafetyStatus = '{{ $shipment->weather_safety_status ?? 'CLEAR_TO_PROCEED' }}';
    let isWeatherHold = (weatherSafetyStatus === 'WEATHER_HOLD');

    let globeInstance = null;
    let leafletMapInstance = null;
    let leafletTileLayers = {};
    let activeTileKey = 'satellite';
    let isAutoRotating = true;

    // Moving Vehicle Animation State
    let movingVehicleMarker = null;
    let vehicleAnimProgress = 0.0;
    let vehicleHeading = 0;
    let routeCoords = waypoints.map(p => [p.lat, p.lng]);
    let vehicleAnimFrame = null;
    let globeVehicleData = [{ lat: waypoints[0]?.lat || 0, lng: waypoints[0]?.lng || 0, name: vehicleCarrierName }];

    // Switch between 3D Globe and 2D Leaflet map
    function switchMapView(mode) {
        const globeContainer = document.getElementById('globe3DContainer');
        const leafletContainer = document.getElementById('leaflet2DContainer');
        const btn3D = document.getElementById('btnView3D');
        const btn2D = document.getElementById('btnView2D');

        if (mode === '3d') {
            globeContainer.classList.remove('hidden');
            leafletContainer.classList.add('hidden');
            btn3D.className = 'px-3.5 py-1 rounded-lg bg-sky-600 text-white shadow-sm transition';
            btn2D.className = 'px-3.5 py-1 rounded-lg text-slate-400 hover:text-white transition';
        } else {
            globeContainer.classList.add('hidden');
            leafletContainer.classList.remove('hidden');
            btn2D.className = 'px-3.5 py-1 rounded-lg bg-sky-600 text-white shadow-sm transition';
            btn3D.className = 'px-3.5 py-1 rounded-lg text-slate-400 hover:text-white transition';

            setTimeout(function() {
                initLeafletMap();
            }, 100);
        }
    }

    // Switch Leaflet 2D Base Tile Layers (Satelit Hybrid Asli vs OSM Detail vs Voyager Atlas vs Streets vs Topo)
    function setLeafletLayer(layerKey) {
        if (!leafletMapInstance || !leafletTileLayers[layerKey]) return;

        // Remove active layer
        if (leafletTileLayers[activeTileKey]) {
            leafletMapInstance.removeLayer(leafletTileLayers[activeTileKey]);
        }

        // Add requested layer
        leafletTileLayers[layerKey].addTo(leafletMapInstance);
        activeTileKey = layerKey;

        // Update button highlight
        const btnMap = {
            satellite: 'btnLayerSat',
            osm: 'btnLayerOsm',
            voyager: 'btnLayerVoy',
            streets: 'btnLayerStr',
            topo: 'btnLayerTop'
        };

        Object.keys(btnMap).forEach(k => {
            const btn = document.getElementById(btnMap[k]);
            if (btn) {
                if (k === layerKey) {
                    btn.className = 'px-2.5 py-1 rounded-lg bg-sky-600 text-white font-bold transition text-[11px] shadow-sm';
                } else {
                    btn.className = 'px-2.5 py-1 rounded-lg bg-slate-800 text-slate-300 hover:text-white font-bold transition text-[11px]';
                }
            }
        });
    }

    // ----------------------------------------------------
    // 2. Initialize Leaflet 2D Tactical Map with Realistic Hybrid Tiles & Animated Convoy
    // ----------------------------------------------------
    let followerVehicleMarker = null;

    function initLeafletMap() {
        const mapElem = document.getElementById('shipmentMap');
        if (!mapElem || typeof L === 'undefined') return;

        if (leafletMapInstance) {
            leafletMapInstance.invalidateSize();
            if (routeCoords.length > 1) {
                leafletMapInstance.fitBounds(L.latLngBounds(routeCoords), { padding: [50, 50] });
            }
            return;
        }

        leafletMapInstance = L.map('shipmentMap', {
            scrollWheelZoom: true,
            attributionControl: false
        }).setView([1.3521, 103.8198], 3);

        // 5 High-Definition Layer Providers (Lengkap dengan Nama Negara, Provinsi, Kota & Desa)
        leafletTileLayers = {
            // 1. Satelit Hybrid Asli (Citra Satelit Bumi + Label Batas Negara, Provinsi, Kota & Samudra Lengkap)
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
            // 2. Peta Wilayah Detail hingga Provinsi, Kota, Kecamatan & Desa (OpenStreetMap)
            osm: L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }),
            // 3. Atlas Kartografi Dunia Berwarna (CartoDB Voyager)
            voyager: L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                subdomains: 'abcd',
                maxZoom: 19,
                attribution: '&copy; CartoDB &copy; OpenStreetMap'
            }),
            // 4. Peta Jalan & Pelabuhan Global (Esri Streets)
            streets: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 19,
                attribution: '&copy; Esri Streets'
            }),
            // 5. Relief Topografi 3D Permukaan Bumi (OpenTopoMap)
            topo: L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
                maxZoom: 17,
                attribution: '&copy; OpenTopoMap'
            })
        };

        // Default: Satelit Hybrid (Satelit Bumi Asli + Label Nama Negara, Provinsi & Kota)
        leafletTileLayers[activeTileKey].addTo(leafletMapInstance);

        // Plot Waypoint Markers
        waypoints.forEach((pt) => {
            let iconColor = '#0284c7';
            if (pt.type === 'origin') iconColor = '#10b981';
            if (pt.type === 'destination') iconColor = '#c084fc';
            if (pt.type === 'exception') iconColor = '#ef4444';

            const customMarker = L.divIcon({
                className: 'custom-map-pin',
                html: `<div style="background-color: ${iconColor}; width: 14px; height: 14px; border-radius: 50%; border: 2.5px solid #fff; box-shadow: 0 0 10px ${iconColor};"></div>`,
                iconSize: [14, 14],
                iconAnchor: [7, 7]
            });

            L.marker([pt.lat, pt.lng], { icon: customMarker })
                .addTo(leafletMapInstance)
                .bindPopup(`
                    <div style="font-size: 11px; font-family: inherit; min-width: 140px; color: #0f172a;">
                        <strong style="color: #0284c7;">${pt.name}</strong><br>
                        <span style="color: #64748b;">${pt.label || pt.type.toUpperCase()}</span><br>
                        <span style="font-family: monospace; font-size: 10px; color: #475569;">${pt.lat.toFixed(3)}&deg;, ${pt.lng.toFixed(3)}&deg;</span>
                    </div>
                `);
        });

        // Draw Polyline Route Connector
        if (routeCoords.length > 1) {
            const polylineColor = transportMode === 'AIR' ? '#38bdf8' : '#06b6d4';
            const polyline = L.polyline(routeCoords, {
                color: polylineColor,
                weight: 3.5,
                opacity: 0.9,
                dashArray: transportMode === 'AIR' ? '8, 8' : '5, 5',
                smoothFactor: 1
            }).addTo(leafletMapInstance);

            leafletMapInstance.fitBounds(polyline.getBounds(), { padding: [60, 60] });
        } else if (routeCoords.length === 1) {
            leafletMapInstance.setView(routeCoords[0], 5);
        }

        // Initialize Animated Moving Vehicles on Leaflet (Kapal 🚢 atau Pesawat ✈️ Secara Berturut-turut)
        setupLeafletMovingVehicles();

        setTimeout(function() {
            if (leafletMapInstance) leafletMapInstance.invalidateSize();
        }, 200);
    }

    // Realistic Vehicle HTML Builders
    function createShipVehicleHtml(carrierTitle, isHold, isLead) {
        return `
            <div style="position: relative; width: 72px; height: 72px; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                <!-- Telemetry HUD Label -->
                <div style="position: absolute; top: -16px; left: 50%; transform: translateX(-50%); white-space: nowrap; background: rgba(15, 23, 42, 0.9); border: 1px solid ${isHold ? '#f59e0b' : '#38bdf8'}; color: #fff; padding: 1px 6px; border-radius: 6px; font-size: 9px; font-weight: 800; font-family: monospace; box-shadow: 0 2px 6px rgba(0,0,0,0.5); pointer-events: none;">
                    ${isHold ? '⚠️ TERTUNDA' : (isLead ? '🚢 ' + carrierTitle : '🚢 KONVOI 2')}
                </div>

                <!-- Water Wake / Anchored Pulse -->
                ${!isHold ? `
                <div class="water-wake-spray" style="position: absolute; bottom: 8px; left: 50%; transform: translateX(-50%); width: 22px; height: 28px; pointer-events: none; opacity: 0.85;">
                    <svg viewBox="0 0 40 50" width="22" height="28">
                        <defs>
                            <linearGradient id="wakeG" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#ffffff" stop-opacity="0.95"/>
                                <stop offset="50%" stop-color="#38bdf8" stop-opacity="0.7"/>
                                <stop offset="100%" stop-color="#0284c7" stop-opacity="0"/>
                            </linearGradient>
                        </defs>
                        <path d="M 20 4 L 6 36 L 2 46 M 20 4 L 34 36 L 38 46" stroke="url(#wakeG)" stroke-width="3" stroke-linecap="round" fill="none"/>
                        <circle cx="20" cy="30" r="3" fill="#ffffff" opacity="0.6"/>
                    </svg>
                </div>
                ` : `
                <div style="position: absolute; width: 44px; height: 44px; border-radius: 50%; background: #f59e0b; opacity: 0.35; animation: ping 1.5s cubic-bezier(0, 0, 0.2, 1) infinite;"></div>
                `}

                <!-- Real Container Ship Vessel -->
                <div class="vehicle-body-rotator" style="position: relative; width: 26px; height: 54px; transform: rotate(0deg); filter: drop-shadow(0 3px 8px rgba(0,0,0,0.7));">
                    <svg viewBox="0 0 60 120" width="26" height="54">
                        <!-- Dark Navy Hull -->
                        <path d="M 30 2 C 16 16, 12 38, 12 95 C 12 110, 18 116, 30 116 C 42 116, 48 110, 48 95 C 48 38, 44 16, 30 2 Z" fill="#0f172a" stroke="${isHold ? '#f59e0b' : '#38bdf8'}" stroke-width="2.5"/>
                        <!-- Forecastle Bow -->
                        <path d="M 30 6 C 22 20, 18 30, 18 34 L 42 34 C 42 30, 38 20, 30 6 Z" fill="#1e293b"/>
                        <!-- Cargo Containers (TEU Stacks) -->
                        <rect x="18" y="37" width="10" height="11" rx="1" fill="#ef4444"/>
                        <rect x="32" y="37" width="10" height="11" rx="1" fill="#0284c7"/>
                        <rect x="18" y="51" width="10" height="11" rx="1" fill="#f59e0b"/>
                        <rect x="32" y="51" width="10" height="11" rx="1" fill="#10b981"/>
                        <rect x="18" y="65" width="10" height="11" rx="1" fill="#06b6d4"/>
                        <rect x="32" y="65" width="10" height="11" rx="1" fill="#ef4444"/>
                        <rect x="18" y="79" width="10" height="11" rx="1" fill="#f59e0b"/>
                        <rect x="32" y="79" width="10" height="11" rx="1" fill="#38bdf8"/>
                        <!-- White Superstructure & Bridge Tower -->
                        <rect x="20" y="94" width="20" height="13" rx="2" fill="#f8fafc" stroke="#475569" stroke-width="1"/>
                        <line x1="22" y1="98" x2="38" y2="98" stroke="#0284c7" stroke-width="2"/>
                        <circle cx="30" cy="103" r="2" fill="#ef4444"/>
                    </svg>
                </div>
            </div>
        `;
    }

    function createPlaneVehicleHtml(carrierTitle, isHold, isLead) {
        return `
            <div style="position: relative; width: 72px; height: 72px; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                <!-- Telemetry HUD Label -->
                <div style="position: absolute; top: -16px; left: 50%; transform: translateX(-50%); white-space: nowrap; background: rgba(15, 23, 42, 0.9); border: 1px solid ${isHold ? '#f59e0b' : '#38bdf8'}; color: #fff; padding: 1px 6px; border-radius: 6px; font-size: 9px; font-weight: 800; font-family: monospace; box-shadow: 0 2px 6px rgba(0,0,0,0.5); pointer-events: none;">
                    ${isHold ? '⚠️ TERTUNDA' : (isLead ? '✈️ ' + carrierTitle : '✈️ FLIGHT 2')}
                </div>

                <!-- 3D Altitude Drop Shadow -->
                <div style="position: absolute; transform: translate(7px, 10px) rotate(0deg); opacity: 0.35; filter: blur(3px); pointer-events: none;">
                    <svg viewBox="0 0 100 100" width="38" height="38">
                        <path d="M 50 10 L 53 38 L 88 56 L 88 64 L 53 54 L 52 82 L 64 91 L 64 96 L 50 93 L 36 96 L 36 91 L 48 82 L 47 54 L 12 64 L 12 56 L 47 38 Z" fill="#000000"/>
                    </svg>
                </div>

                <!-- Jet Vapor Contrails -->
                ${!isHold ? `
                <div class="jet-contrails" style="position: absolute; bottom: 6px; left: 50%; transform: translateX(-50%); width: 44px; height: 28px; pointer-events: none; opacity: 0.85;">
                    <svg viewBox="0 0 60 40" width="44" height="28">
                        <defs>
                            <linearGradient id="contG" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#ffffff" stop-opacity="0.95"/>
                                <stop offset="40%" stop-color="#38bdf8" stop-opacity="0.75"/>
                                <stop offset="100%" stop-color="#ffffff" stop-opacity="0"/>
                            </linearGradient>
                        </defs>
                        <line x1="22" y1="2" x2="16" y2="38" stroke="url(#contG)" stroke-width="2.5" stroke-linecap="round"/>
                        <line x1="38" y1="2" x2="44" y2="38" stroke="url(#contG)" stroke-width="2.5" stroke-linecap="round"/>
                    </svg>
                </div>
                ` : `
                <div style="position: absolute; width: 44px; height: 44px; border-radius: 50%; background: #f59e0b; opacity: 0.35; animation: ping 1.5s cubic-bezier(0, 0, 0.2, 1) infinite;"></div>
                `}

                <!-- Real Airplane Freighter Body -->
                <div class="vehicle-body-rotator" style="position: relative; width: 44px; height: 44px; transform: rotate(0deg); filter: drop-shadow(0 0 10px rgba(56,189,248,0.4));">
                    <svg viewBox="0 0 100 100" width="44" height="44">
                        <!-- Fuselage -->
                        <path d="M 50 8 C 53 8, 55 18, 55 45 L 54 84 C 54 89, 52 92, 50 94 C 48 92, 46 89, 46 84 L 45 45 C 45 18, 47 8, 50 8 Z" fill="#f8fafc" stroke="#94a3b8" stroke-width="1"/>
                        <!-- Cockpit -->
                        <path d="M 47 18 L 53 18 L 54 22 L 46 22 Z" fill="#0284c7"/>
                        <!-- Swept Wings -->
                        <path d="M 53 38 L 92 58 C 94 59, 94 62, 92 63 L 88 64 L 54 52 Z" fill="#e2e8f0" stroke="#cbd5e1" stroke-width="1"/>
                        <path d="M 47 38 L 8 58 C 6 59, 6 62, 8 63 L 12 64 L 46 52 Z" fill="#e2e8f0" stroke="#cbd5e1" stroke-width="1"/>
                        <!-- Jet Turbofan Engines -->
                        <rect x="64" y="47" width="7" height="14" rx="3" fill="#334155" stroke="#38bdf8" stroke-width="1"/>
                        <rect x="29" y="47" width="7" height="14" rx="3" fill="#334155" stroke="#38bdf8" stroke-width="1"/>
                        <circle cx="67.5" cy="61" r="2.5" fill="#38bdf8"/>
                        <circle cx="32.5" cy="61" r="2.5" fill="#38bdf8"/>
                        <!-- Stabilizers -->
                        <path d="M 52 82 L 72 92 L 70 95 L 51 88 Z" fill="#cbd5e1"/>
                        <path d="M 48 82 L 28 92 L 30 95 L 49 88 Z" fill="#cbd5e1"/>
                        <!-- Strobe Lights -->
                        <circle cx="8" cy="61" r="2" fill="#ef4444"/>
                        <circle cx="92" cy="61" r="2" fill="#10b981"/>
                        <circle cx="50" cy="92" r="1.5" fill="#ffffff"/>
                    </svg>
                </div>
            </div>
        `;
    }

    // Create & Animate Moving Vehicles (Secara Berturut-turut di Jalur Rute)
    function setupLeafletMovingVehicles() {
        if (!leafletMapInstance || routeCoords.length < 2) return;

        const isAir = (transportMode === 'AIR');
        const carrierShort = vehicleCarrierName.split(' ')[0] || 'Cargo';

        // 1. Lead Vehicle (Armada Utama Pengiriman Ini)
        const leadIcon = L.divIcon({
            className: 'lead-vehicle-marker',
            html: isAir ? createPlaneVehicleHtml(carrierShort, isWeatherHold, true) : createShipVehicleHtml(carrierShort, isWeatherHold, true),
            iconSize: [72, 72],
            iconAnchor: [36, 36]
        });

        if (movingVehicleMarker) movingVehicleMarker.remove();
        movingVehicleMarker = L.marker(routeCoords[0], { icon: leadIcon, zIndexOffset: 2500 }).addTo(leafletMapInstance);

        movingVehicleMarker.bindPopup(`
            <div style="font-size: 11px; font-family: inherit; color: #0f172a; min-width: 170px;">
                <strong style="color: ${isAir ? '#0284c7' : '#0891b2'};">${isAir ? '✈️ Pesawat Kargo Utama' : '🚢 Kapal Peti Kemas Utama'}</strong><br/>
                <span style="font-weight: 700;">${vehicleCarrierName}</span><br/>
                <span id="popupVehicleStatus" style="color: ${isWeatherHold ? '#b45309' : '#047857'}; font-weight: 800;">
                    ${isWeatherHold ? '⚠️ DITUNDA (Pending Cuaca)' : '🟢 AKTIF BERLAYAR / TERBANG'}
                </span>
            </div>
        `);

        // 2. Follower Vehicle (Armada Konvoi Menyusul Berturut-turut)
        const followerIcon = L.divIcon({
            className: 'follower-vehicle-marker',
            html: isAir ? createPlaneVehicleHtml('KONVOI 2', isWeatherHold, false) : createShipVehicleHtml('KONVOI 2', isWeatherHold, false),
            iconSize: [72, 72],
            iconAnchor: [36, 36]
        });

        if (followerVehicleMarker) followerVehicleMarker.remove();
        followerVehicleMarker = L.marker(routeCoords[0], { icon: followerIcon, zIndexOffset: 2400 }).addTo(leafletMapInstance);

        // Start Continuous Animation Loop
        animateMovingVehicles();
    }

    // Helper: Compute Interpolated LatLng along multi-segment polyline at progress [0.0 ... 1.0]
    function getInterpolatedPosition(coords, t) {
        if (coords.length < 2) return { lat: coords[0][0], lng: coords[0][1], bearing: 0 };

        let totalDist = 0;
        const segmentDists = [];
        for (let i = 0; i < coords.length - 1; i++) {
            const dLat = coords[i + 1][0] - coords[i][0];
            const dLng = coords[i + 1][1] - coords[i][1];
            const dist = Math.hypot(dLat, dLng);
            segmentDists.push(dist);
            totalDist += dist;
        }

        if (totalDist === 0) return { lat: coords[0][0], lng: coords[0][1], bearing: 0 };

        let targetDist = t * totalDist;
        let accumulated = 0;

        for (let i = 0; i < segmentDists.length; i++) {
            if (accumulated + segmentDists[i] >= targetDist || i === segmentDists.length - 1) {
                const segT = (targetDist - accumulated) / (segmentDists[i] || 1);
                const lat = coords[i][0] + (coords[i + 1][0] - coords[i][0]) * segT;
                const lng = coords[i][1] + (coords[i + 1][1] - coords[i][1]) * segT;

                // Bearing in degrees
                const dLngRad = (coords[i + 1][1] - coords[i][1]) * (Math.PI / 180);
                const lat1Rad = coords[i][0] * (Math.PI / 180);
                const lat2Rad = coords[i + 1][0] * (Math.PI / 180);
                const y = Math.sin(dLngRad) * Math.cos(lat2Rad);
                const x = Math.cos(lat1Rad) * Math.sin(lat2Rad) - Math.sin(lat1Rad) * Math.cos(lat2Rad) * Math.cos(dLngRad);
                const bearing = (Math.atan2(y, x) * (180 / Math.PI) + 360) % 360;

                return { lat, lng, bearing };
            }
            accumulated += segmentDists[i];
        }

        return { lat: coords[coords.length - 1][0], lng: coords[coords.length - 1][1], bearing: 0 };
    }

    // Animation loop: Both vehicles advance along the route sequentially
    function animateMovingVehicles() {
        if (routeCoords.length >= 2) {
            if (!isWeatherHold) {
                vehicleAnimProgress += 0.0012; // Cruising speed
                if (vehicleAnimProgress > 1.0) {
                    vehicleAnimProgress = 0.0;
                }
            }

            // Lead Unit Position & Bearing
            const leadPos = getInterpolatedPosition(routeCoords, vehicleAnimProgress);
            if (movingVehicleMarker) {
                movingVehicleMarker.setLatLng([leadPos.lat, leadPos.lng]);
                const el = movingVehicleMarker.getElement();
                if (el) {
                    const rotator = el.querySelector('.vehicle-body-rotator');
                    if (rotator) rotator.style.transform = `rotate(${leadPos.bearing}deg)`;
                }
            }

            // Follower Unit Position & Bearing (Following behind in sequence: ~30% behind)
            const followerProgress = (vehicleAnimProgress - 0.30 + 1.0) % 1.0;
            const followerPos = getInterpolatedPosition(routeCoords, followerProgress);
            if (followerVehicleMarker) {
                followerVehicleMarker.setLatLng([followerPos.lat, followerPos.lng]);
                const fel = followerVehicleMarker.getElement();
                if (fel) {
                    const frotator = fel.querySelector('.vehicle-body-rotator');
                    if (frotator) frotator.style.transform = `rotate(${followerPos.bearing}deg)`;
                }
            }

            // Also update 3D Globe vehicle beacon coordinates
            if (globeInstance) {
                globeVehicleData[0].lat = leadPos.lat;
                globeVehicleData[0].lng = leadPos.lng;
                globeInstance.htmlElementsData([...globeVehicleData]);
            }
        }

        vehicleAnimFrame = requestAnimationFrame(animateMovingVehicles);
    }

    function toggleAutoRotate() {
        if (!globeInstance) return;
        isAutoRotating = !isAutoRotating;
        globeInstance.controls().autoRotate = isAutoRotating;
        const btn = document.getElementById('btnToggleAutoRotate');
        if (isAutoRotating) {
            btn.classList.add('text-cyan-400');
            btn.classList.remove('text-slate-400');
        } else {
            btn.classList.remove('text-cyan-400');
            btn.classList.add('text-slate-400');
        }
    }

    // ----------------------------------------------------
    // 3. Interactive Weather Forecast & Travel Safety Engine
    // ----------------------------------------------------
    function simulateWeather(type) {
        const isAir = (transportMode === 'AIR');
        const vehicleName = isAir ? 'Pesawat Kargo' : 'Kapal Peti Kemas';

        const tempEl = document.getElementById('weatherTempText');
        const condEl = document.getElementById('weatherConditionText');
        const windEl = document.getElementById('weatherWindText');
        const sensorEl = document.getElementById('weatherSensorText');
        const bannerEl = document.getElementById('weatherSafetyBanner');
        const iconEl = document.getElementById('weatherSafetyIcon');
        const titleEl = document.getElementById('weatherSafetyTitle');
        const descEl = document.getElementById('weatherSafetyDesc');
        const headerPill = document.getElementById('vehicleStatusPill');
        const headerText = document.getElementById('vehicleStatusText');

        if (type === 'storm') {
            // Bad Weather Scenario: Storm / Gale / High Sea Swell
            isWeatherHold = true;
            weatherSafetyStatus = 'WEATHER_HOLD';

            tempEl.innerText = '21.5 °C';
            condEl.innerText = isAir ? 'Badai Petir & Turbulensi Parah (Thunderstorm)' : 'Badai Laut & Gelombang Tinggi (High Swell)';
            windEl.innerText = isAir ? '64.0 km/jam' : '56.5 km/jam';
            sensorEl.innerText = 'Simulasi Badai';

            bannerEl.className = 'mt-4 p-4 rounded-xl border relative z-10 transition-all duration-300 bg-amber-950/50 border-amber-500/50 text-amber-200';
            iconEl.innerText = '⚠️';
            titleEl.innerText = 'STATUS: PERJALANAN DITUNDA SEMENTARA (PENDING CUACA EKSTREM)';
            descEl.innerText = `Peringatan cuaca ekstrem: Kecepatan angin melebihi ambang batas toleransi aman (${isAir ? '64 km/jam > 50 km/jam' : '56 km/jam > 45 km/jam'}). ${vehicleName} berhenti berlabuh sementara di hub transit terdekat demi keselamatan awak dan muatan kargo.`;

            headerPill.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-extrabold uppercase tracking-wider shadow-sm bg-amber-500/20 text-amber-300 border border-amber-500/40';
            headerText.innerText = '⏸️ PERJALANAN DITUNDA (PENDING CUACA)';

            // Re-render Leaflet vehicles with Weather Hold styling
            setupLeafletMovingVehicles();

        } else if (type === 'clear') {
            // Good Weather Scenario: Clear skies / Calm wind
            isWeatherHold = false;
            weatherSafetyStatus = 'CLEAR_TO_PROCEED';

            tempEl.innerText = '28.0 °C';
            condEl.innerText = 'Langit Cerah & Angin Tenang (Clear Sky)';
            windEl.innerText = '14.2 km/jam';
            sensorEl.innerText = 'Simulasi Cerah';

            bannerEl.className = 'mt-4 p-4 rounded-xl border relative z-10 transition-all duration-300 bg-emerald-950/40 border-emerald-500/40 text-emerald-200';
            iconEl.innerText = '🟢';
            titleEl.innerText = 'STATUS: CUACA AMAN — PERJALANAN DILANJUTKAN';
            descEl.innerText = `Kondisi atmosfer dan angin (14.2 km/jam) sangat mendukung navigasi. ${vehicleName} ${vehicleCarrierName} melaju aktif menyusuri lintasan menuju destinasi berikutnya sesuai jadwal.`;

            headerPill.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-extrabold uppercase tracking-wider shadow-sm bg-emerald-500/20 text-emerald-300 border border-emerald-500/40';
            headerText.innerText = isAir ? '✈️ PESAWAT SEDANG TERBANG (EN ROUTE)' : '🚢 KAPAL SEDANG BERLAYAR (UNDERWAY)';

            // Re-render Leaflet vehicles with Clear to Proceed styling
            setupLeafletMovingVehicles();

        } else if (type === 'live') {
            location.reload();
        }
    }

    document.addEventListener("DOMContentLoaded", function () {
        // ----------------------------------------------------
        // 1. Initialize Realistic 3D Interactive Earth Globe (Globe.gl) with Country & City Labels
        // ----------------------------------------------------
        const globeElem = document.getElementById('globeViz');
        if (globeElem && typeof Globe !== 'undefined') {
            const isAir = (transportMode === 'AIR');

            const pointsData = waypoints.map(pt => ({
                lat: pt.lat,
                lng: pt.lng,
                size: pt.type === 'origin' || pt.type === 'destination' ? 0.85 : 0.6,
                color: pt.type === 'origin' ? '#10b981' : (pt.type === 'destination' ? '#c084fc' : (pt.type === 'exception' ? '#ef4444' : '#38bdf8')),
                name: pt.name,
                label: pt.label || pt.name
            }));

            // Comprehensive World Places: Countries, Major Global Cities & Trade Hubs
            const worldPlaces = [
                { name: "INDONESIA", city: "Jakarta", lat: -6.2088, lng: 106.8456, size: 1.25, color: '#38bdf8' },
                { name: "Indonesia", city: "Surabaya", lat: -7.2575, lng: 112.7521, size: 0.9, color: '#67e8f9' },
                { name: "Indonesia", city: "Medan", lat: 3.5952, lng: 98.6722, size: 0.85, color: '#94a3b8' },
                { name: "Indonesia", city: "Makassar", lat: -5.1477, lng: 119.4327, size: 0.85, color: '#94a3b8' },
                { name: "SINGAPORE", city: "Singapore Port", lat: 1.3521, lng: 103.8198, size: 1.25, color: '#38bdf8' },
                { name: "MALAYSIA", city: "Kuala Lumpur", lat: 3.1390, lng: 101.6869, size: 0.95, color: '#94a3b8' },
                { name: "NETHERLANDS", city: "Rotterdam", lat: 51.9244, lng: 4.4777, size: 1.25, color: '#38bdf8' },
                { name: "Netherlands", city: "Amsterdam", lat: 52.3676, lng: 4.9041, size: 0.95, color: '#67e8f9' },
                { name: "AUSTRALIA", city: "Sydney", lat: -33.8688, lng: 151.2093, size: 1.2, color: '#38bdf8' },
                { name: "Australia", city: "Melbourne", lat: -37.8136, lng: 144.9631, size: 0.9, color: '#94a3b8' },
                { name: "UAE", city: "Dubai Hub", lat: 25.2048, lng: 55.2708, size: 1.2, color: '#38bdf8' },
                { name: "CHINA", city: "Shanghai Port", lat: 31.2304, lng: 121.4737, size: 1.2, color: '#38bdf8' },
                { name: "China", city: "Beijing", lat: 39.9042, lng: 116.4074, size: 0.9, color: '#94a3b8' },
                { name: "JAPAN", city: "Tokyo", lat: 35.6762, lng: 139.6503, size: 1.15, color: '#38bdf8' },
                { name: "USA", city: "Los Angeles", lat: 34.0522, lng: -118.2437, size: 1.2, color: '#38bdf8' },
                { name: "USA", city: "New York", lat: 40.7128, lng: -74.0060, size: 1.2, color: '#38bdf8' },
                { name: "UK", city: "London", lat: 51.5074, lng: -0.1278, size: 1.2, color: '#38bdf8' },
                { name: "GERMANY", city: "Hamburg Port", lat: 53.5511, lng: 9.9937, size: 1.0, color: '#94a3b8' },
                { name: "EGYPT", city: "Suez Canal", lat: 30.5852, lng: 32.2654, size: 1.1, color: '#fbbf24' },
                { name: "SOUTH KOREA", city: "Incheon", lat: 37.4563, lng: 126.7052, size: 1.0, color: '#94a3b8' },
                { name: "INDIA", city: "Mumbai Port", lat: 19.0760, lng: 72.8777, size: 1.05, color: '#94a3b8' },
                { name: "FRANCE", city: "Paris", lat: 48.8566, lng: 2.3522, size: 1.0, color: '#94a3b8' },
                { name: "PHILIPPINES", city: "Manila", lat: 14.5995, lng: 120.9842, size: 0.95, color: '#94a3b8' },
                { name: "THAILAND", city: "Bangkok", lat: 13.7563, lng: 100.5018, size: 0.95, color: '#94a3b8' },
                { name: "HONG KONG", city: "Hong Kong", lat: 22.3193, lng: 114.1694, size: 1.1, color: '#38bdf8' }
            ];

            // Add Waypoints to world places so they have prominent labels
            waypoints.forEach(wp => {
                worldPlaces.push({
                    name: wp.name,
                    city: wp.label || 'Waypoint',
                    lat: wp.lat,
                    lng: wp.lng,
                    size: 1.3,
                    color: wp.type === 'origin' ? '#34d399' : (wp.type === 'destination' ? '#d8b4fe' : '#fbbf24')
                });
            });

            // 3D Parabolic Trajectory Arcs
            const arcAltitudeVal = isAir ? 0.32 : 0.07;
            const arcColorVal = isAir ? ['#38bdf8', '#c084fc'] : ['#06b6d4', '#10b981'];

            const arcsData = [];
            for (let i = 0; i < waypoints.length - 1; i++) {
                arcsData.push({
                    startLat: waypoints[i].lat,
                    startLng: waypoints[i].lng,
                    endLat: waypoints[i + 1].lat,
                    endLng: waypoints[i + 1].lng,
                    color: arcColorVal
                });
            }

            // Rings data at active destination
            const lastPt = waypoints[waypoints.length - 1] || { lat: 0, lng: 0 };
            const ringsData = [{
                lat: lastPt.lat,
                lng: lastPt.lng,
                maxR: 4,
                propagationSpeed: 1.5,
                repeatPeriod: 1200
            }];

            globeInstance = Globe()(globeElem)
                .globeImageUrl('//unpkg.com/three-globe/example/img/earth-blue-marble.jpg')
                .bumpImageUrl('//unpkg.com/three-globe/example/img/earth-topology.png')
                .backgroundImageUrl('//unpkg.com/three-globe/example/img/night-sky.png')
                .showAtmosphere(true)
                .atmosphereColor(isAir ? '#38bdf8' : '#06b6d4')
                .atmosphereAltitude(0.24)
                .pointsData(pointsData)
                .pointColor('color')
                .pointAltitude(0.04)
                .pointRadius('size')
                .pointLabel(d => `
                    <div style="background: rgba(15, 23, 42, 0.94); color: #fff; padding: 6px 12px; border-radius: 8px; font-family: inherit; font-size: 11px; border: 1px solid rgba(56, 189, 248, 0.4); box-shadow: 0 4px 12px rgba(0,0,0,0.6);">
                        <strong style="color: #38bdf8;">${d.name}</strong><br/>
                        <span style="color: #94a3b8; font-size: 10px;">${d.label}</span>
                    </div>
                `)
                // World Country and City Labels rendered on Globe
                .labelsData(worldPlaces)
                .labelText(d => `${d.name}\n${d.city}`)
                .labelSize('size')
                .labelDotRadius(0.3)
                .labelColor('color')
                .labelResolution(2)
                .labelAltitude(0.012)
                // 3D Parabolic Trajectory Arcs
                .arcsData(arcsData)
                .arcColor('color')
                .arcAltitude(arcAltitudeVal)
                .arcStroke(1.8)
                .arcDashLength(0.5)
                .arcDashGap(0.25)
                .arcDashAnimateTime(isAir ? 1800 : 2800)
                .ringsData(ringsData)
                .ringColor(() => isAir ? '#38bdf8' : '#06b6d4')
                .ringMaxRadius('maxR')
                .ringPropagationSpeed('propagationSpeed')
                .ringRepeatPeriod('repeatPeriod')
                .htmlElementsData(globeVehicleData)
                .htmlElement(d => {
                    const el = document.createElement('div');
                    el.innerHTML = `
                        <div style="position: relative; display: flex; align-items: center; justify-content: center; pointer-events: auto; cursor: pointer;">
                            <span style="position: absolute; width: 34px; height: 34px; border-radius: 50%; background: ${isAir ? '#38bdf8' : '#22d3ee'}; opacity: 0.4; animation: ping 1.5s cubic-bezier(0, 0, 0.2, 1) infinite;"></span>
                            <span style="position: relative; padding: 3px 8px; border-radius: 9999px; font-size: 11px; font-weight: 800; background: ${isAir ? '#0284c7' : '#0891b2'}; color: #ffffff; border: 1.5px solid #ffffff; box-shadow: 0 0 10px rgba(0,0,0,0.5); display: flex; align-items: center; gap: 4px;">
                                <span>${isAir ? '✈️' : '🚢'}</span>
                                <span style="font-size: 9px; text-transform: uppercase;">${d.name}</span>
                            </span>
                        </div>
                    `;
                    return el;
                });

            // Responsive sizing to container
            function resizeGlobe() {
                const container = document.getElementById('globe3DContainer');
                if (container && globeInstance) {
                    globeInstance.width(container.clientWidth);
                    globeInstance.height(container.clientHeight);
                }
            }
            resizeGlobe();
            window.addEventListener('resize', resizeGlobe);

            // Configure smooth controls
            const controls = globeInstance.controls();
            controls.autoRotate = isAutoRotating;
            controls.autoRotateSpeed = 0.6;
            controls.enableDamping = true;
            controls.dampingFactor = 0.05;

            // Center initial viewpoint on route centroid
            if (waypoints.length > 0) {
                const avgLat = waypoints.reduce((acc, p) => acc + p.lat, 0) / waypoints.length;
                const avgLng = waypoints.reduce((acc, p) => acc + p.lng, 0) / waypoints.length;
                globeInstance.pointOfView({ lat: avgLat, lng: avgLng, altitude: 2.2 }, 1000);
            }
        }
    });
</script>
@endpush
