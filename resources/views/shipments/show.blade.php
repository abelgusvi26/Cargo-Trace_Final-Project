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
                <div class="flex items-center gap-2">
                    <span class="text-slate-400 font-bold text-[11px]">Tampilan Peta:</span>
                    <button type="button" onclick="setLeafletLayer('satellite')" id="btnLayerSat" class="px-2.5 py-1 rounded-lg bg-sky-600 text-white font-bold transition text-[11px]">
                        🛰️ Satelit Realistis (Bumi Nyata)
                    </button>
                    <button type="button" onclick="setLeafletLayer('osm')" id="btnLayerOsm" class="px-2.5 py-1 rounded-lg bg-slate-800 text-slate-300 hover:text-white font-bold transition text-[11px]">
                        🗺️ Detail Provinsi, Kota & Desa
                    </button>
                    <button type="button" onclick="setLeafletLayer('streets')" id="btnLayerStr" class="px-2.5 py-1 rounded-lg bg-slate-800 text-slate-300 hover:text-white font-bold transition text-[11px]">
                        🏙️ Peta Jalan Global
                    </button>
                    <button type="button" onclick="setLeafletLayer('topo')" id="btnLayerTop" class="px-2.5 py-1 rounded-lg bg-slate-800 text-slate-300 hover:text-white font-bold transition text-[11px]">
                        🏔️ Relief Topografi 3D
                    </button>
                </div>
                <div class="text-[11px] text-slate-400 font-mono">
                    Zoom detail hingga level kecamatan & pemukiman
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
            <div class="rounded-2xl p-6 glass-panel border border-sky-500/30 bg-gradient-to-br from-sky-950/70 via-slate-900/80 to-slate-950 shadow-2xl relative overflow-hidden">
                <div class="absolute -right-8 -bottom-8 w-40 h-40 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-sky-800/40 relative z-10">
                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-widest text-sky-400 flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 animate-ping"></span>
                            Telemetri Cuaca & Keselamatan Rute (Open-Meteo)
                        </div>
                        <h3 class="text-xl font-extrabold text-white mt-1">{{ $shipment->currentLocation->name ?? $shipment->origin->name }}</h3>
                        <p class="text-xs text-slate-400">{{ $shipment->currentLocation->city ?? $shipment->origin->city }}, {{ $shipment->currentLocation->country ?? $shipment->origin->country }}</p>
                    </div>
                    <div class="text-right">
                        <div id="weatherTempText" class="text-4xl font-black text-transparent bg-clip-text bg-gradient-to-r from-sky-300 to-cyan-200">
                            {{ $weatherData['temperature_c'] ?? '28' }} &deg;C
                        </div>
                        <div id="weatherConditionText" class="text-xs font-semibold text-sky-300/80 mt-0.5">
                            {{ $weatherData['condition'] ?? 'Cuaca Cerah' }}
                        </div>
                    </div>
                </div>

                <!-- Dynamic Safety Decision Banner (Pending vs Lanjut) -->
                <div id="weatherSafetyBanner" class="mt-4 p-4 rounded-xl border relative z-10 transition-all duration-300 {{ $shipment->isWeatherHold() ? 'bg-amber-950/40 border-amber-500/40 text-amber-200' : 'bg-emerald-950/40 border-emerald-500/40 text-emerald-200' }}">
                    <div class="flex items-start gap-3">
                        <span id="weatherSafetyIcon" class="text-2xl flex-shrink-0 mt-0.5">{{ $shipment->isWeatherHold() ? '⚠️' : '🟢' }}</span>
                        <div class="flex-1">
                            <div class="flex items-center justify-between flex-wrap gap-2">
                                <span id="weatherSafetyTitle" class="text-xs font-black uppercase tracking-wider">
                                    {{ $shipment->isWeatherHold() ? 'STATUS: PERJALANAN DITUNDA SEMENTARA (PENDING CUACA EKSTREM)' : 'STATUS: CUACA AMAN — PERJALANAN DILANJUTKAN' }}
                                </span>
                                <span class="text-[10px] px-2 py-0.5 rounded font-mono font-bold bg-slate-900/80 text-slate-300 border border-slate-700">
                                    Mode: {{ $shipment->isAir() ? 'Jalur Udara ✈️' : 'Jalur Laut 🚢' }}
                                </span>
                            </div>
                            <p id="weatherSafetyDesc" class="text-xs mt-1.5 opacity-90 leading-relaxed">
                                {{ $shipment->weather_note ?? ($shipment->isWeatherHold() ? 'Peringatan cuaca buruk: angin kencang / badai terdeteksi. Perjalanan di-pending sementara di pelabuhan/bandara aman demi keselamatan kargo dan awak.' : 'Kondisi cuaca mendukung perjalanan. Kapal / Pesawat melaju aktif menuju checkpoint berikutnya sesuai jadwal.') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Weather Telemetry Data Grid -->
                <div class="grid grid-cols-3 gap-3 pt-4 text-xs relative z-10">
                    <div class="bg-slate-900/60 p-3 rounded-xl border border-slate-800">
                        <div class="text-slate-400 text-[10px] uppercase font-bold">Kecepatan Angin</div>
                        <div id="weatherWindText" class="font-extrabold text-sky-200 text-sm mt-0.5">{{ $weatherData['windspeed_kmh'] ?? '14' }} km/jam</div>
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
    </div>
</div>
@endsection

@push('scripts')
<script>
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

    // Switch Leaflet 2D Base Tile Layers (Satelit Asli vs OpenStreetMap Detail vs Streets vs Topo)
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
        const btnKeys = ['satellite', 'osm', 'streets', 'topo'];
        btnKeys.forEach(k => {
            const btn = document.getElementById('btnLayer' + k.charAt(0).toUpperCase() + k.slice(1, 3));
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
    // 2. Initialize Leaflet 2D Tactical Map with Realistic Tiles & Animated Vehicle
    // ----------------------------------------------------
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

        // 4 High-Definition Layer Providers
        leafletTileLayers = {
            // 1. Citra Satelit Bumi Asli Beresolusi Tinggi (Esri World Imagery)
            satellite: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 19,
                attribution: '&copy; Esri World Imagery'
            }),
            // 2. Peta Wilayah Detail hingga Provinsi, Kota, Kecamatan & Desa (OpenStreetMap)
            osm: L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }),
            // 3. Peta Jalan & Kartografi Global (Esri Streets)
            streets: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 19,
                attribution: '&copy; Esri Streets'
            }),
            // 4. Relief Topografi 3D Permukaan Bumi (OpenTopoMap)
            topo: L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
                maxZoom: 17,
                attribution: '&copy; OpenTopoMap'
            })
        };

        // Default: Satelit Realistis (Esri World Imagery)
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

        // Initialize Animated Moving Vehicle on Leaflet (Kapal 🚢 atau Pesawat ✈️)
        setupLeafletMovingVehicle();

        setTimeout(function() {
            if (leafletMapInstance) leafletMapInstance.invalidateSize();
        }, 200);
    }

    // Create & Animate Moving Vehicle (Kapal Laut / Pesawat Udara) along route
    function setupLeafletMovingVehicle() {
        if (!leafletMapInstance || routeCoords.length < 2) return;

        const isAir = (transportMode === 'AIR');
        const vehicleSymbol = isAir ? '✈️' : '🚢';
        const vehicleTheme = isAir ? '#0284c7' : '#0891b2';
        const vehicleGlow = isAir ? '#38bdf8' : '#22d3ee';

        const vehicleDiv = L.divIcon({
            className: 'animated-vehicle-marker',
            html: `
                <div id="leafletVehicleWrapper" style="position: relative; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                    <div id="vehiclePulseWave" style="position: absolute; width: 40px; height: 40px; border-radius: 50%; background: ${vehicleGlow}; opacity: 0.35; animation: ping 1.5s cubic-bezier(0, 0, 0.2, 1) infinite;"></div>
                    <div id="vehicleIconBody" style="position: relative; width: 30px; height: 30px; border-radius: 50%; background: ${vehicleTheme}; border: 2.5px solid #ffffff; box-shadow: 0 0 14px ${vehicleGlow}; display: flex; align-items: center; justify-content: center; font-size: 16px; transform: rotate(0deg); transition: transform 0.2s ease;">
                        ${vehicleSymbol}
                    </div>
                </div>
            `,
            iconSize: [40, 40],
            iconAnchor: [20, 20]
        });

        if (movingVehicleMarker) {
            movingVehicleMarker.remove();
        }

        movingVehicleMarker = L.marker(routeCoords[0], { icon: vehicleDiv, zIndexOffset: 2000 }).addTo(leafletMapInstance);

        movingVehicleMarker.bindPopup(`
            <div style="font-size: 11px; font-family: inherit; color: #0f172a; min-width: 160px;">
                <strong style="color: ${vehicleTheme};">${isAir ? '✈️ Pesawat Kargo' : '🚢 Kapal Peti Kemas'}</strong><br/>
                <span style="font-weight: 700;">${vehicleCarrierName}</span><br/>
                <span id="popupVehicleStatus" style="color: ${isWeatherHold ? '#b45309' : '#047857'}; font-weight: 800;">
                    ${isWeatherHold ? '⚠️ DITUNDA (Pending Cuaca)' : '🟢 MELAJU AKTIF (En Route)'}
                </span>
            </div>
        `);

        // Start Smooth Animation Loop
        animateMovingVehicle();
    }

    // Helper: Compute Interpolated LatLng along multi-segment polyline at progress [0.0 ... 1.0]
    function getInterpolatedPosition(coords, t) {
        if (coords.length < 2) return { lat: coords[0][0], lng: coords[0][1], bearing: 0 };

        // Calculate segment lengths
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

    function animateMovingVehicle() {
        if (routeCoords.length >= 2) {
            // If weather is safe (CLEAR_TO_PROCEED), advance progress smoothly
            if (!isWeatherHold) {
                vehicleAnimProgress += 0.0012; // Cruising speed
                if (vehicleAnimProgress > 1.0) {
                    vehicleAnimProgress = 0.0; // Loop route
                }
            }

            const currentPos = getInterpolatedPosition(routeCoords, vehicleAnimProgress);

            if (movingVehicleMarker) {
                movingVehicleMarker.setLatLng([currentPos.lat, currentPos.lng]);

                // Rotate vehicle icon along direction of travel
                const iconBody = document.getElementById('vehicleIconBody');
                if (iconBody) {
                    iconBody.style.transform = `rotate(${currentPos.bearing - 45}deg)`;
                }
            }

            // Also update 3D Globe vehicle beacon coordinates
            if (globeInstance) {
                globeVehicleData[0].lat = currentPos.lat;
                globeVehicleData[0].lng = currentPos.lng;
                globeInstance.htmlElementsData([...globeVehicleData]);
            }
        }

        vehicleAnimFrame = requestAnimationFrame(animateMovingVehicle);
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

            // Update Leaflet Vehicle Visual to Anchor/Hold
            const pulseWave = document.getElementById('vehiclePulseWave');
            const iconBody = document.getElementById('vehicleIconBody');
            if (pulseWave) pulseWave.style.background = '#f59e0b';
            if (iconBody) {
                iconBody.style.background = '#b45309';
                iconBody.style.borderColor = '#fbbf24';
                iconBody.innerText = isAir ? '🛑' : '⚓';
            }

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

            // Update Leaflet Vehicle Visual to Proceed
            const pulseWave = document.getElementById('vehiclePulseWave');
            const iconBody = document.getElementById('vehicleIconBody');
            if (pulseWave) pulseWave.style.background = isAir ? '#38bdf8' : '#22d3ee';
            if (iconBody) {
                iconBody.style.background = isAir ? '#0284c7' : '#0891b2';
                iconBody.style.borderColor = '#ffffff';
                iconBody.innerText = isAir ? '✈️' : '🚢';
            }

        } else if (type === 'live') {
            // Restore live server data
            location.reload();
        }
    }

    document.addEventListener("DOMContentLoaded", function () {
        // ----------------------------------------------------
        // 1. Initialize Realistic 3D Interactive Earth Globe (Globe.gl)
        // ----------------------------------------------------
        const globeElem = document.getElementById('globeViz');
        if (globeElem && typeof Globe !== 'undefined') {
            const isAir = (transportMode === 'AIR');

            const pointsData = waypoints.map(pt => ({
                lat: pt.lat,
                lng: pt.lng,
                size: pt.type === 'origin' || pt.type === 'destination' ? 0.75 : 0.5,
                color: pt.type === 'origin' ? '#10b981' : (pt.type === 'destination' ? '#c084fc' : (pt.type === 'exception' ? '#ef4444' : '#38bdf8')),
                name: pt.name,
                label: pt.label || pt.name
            }));

            // 3D Parabolic Trajectory Arcs
            // Air mode: elevated high cruising altitude (0.32)
            // Sea mode: hugging oceanic water surface (0.07)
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
                .globeImageUrl('//unpkg.com/three-globe/example/img/earth-night.jpg')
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
                    <div style="background: rgba(15, 23, 42, 0.92); color: #fff; padding: 6px 12px; border-radius: 8px; font-family: inherit; font-size: 11px; border: 1px solid rgba(56, 189, 248, 0.4); box-shadow: 0 4px 12px rgba(0,0,0,0.6);">
                        <strong style="color: #38bdf8;">${d.name}</strong><br/>
                        <span style="color: #94a3b8; font-size: 10px;">${d.label}</span>
                    </div>
                `)
                .arcsData(arcsData)
                .arcColor('color')
                .arcAltitude(arcAltitudeVal)
                .arcStroke(1.5)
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
                            <span style="position: absolute; width: 32px; height: 32px; border-radius: 50%; background: ${isAir ? '#38bdf8' : '#22d3ee'}; opacity: 0.4; animation: ping 1.5s cubic-bezier(0, 0, 0.2, 1) infinite;"></span>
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
