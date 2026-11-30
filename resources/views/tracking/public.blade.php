@extends('layouts.app', ['title' => __('app.public_hero_title')])

@section('content')
<div class="max-w-5xl mx-auto space-y-8 my-4">
    <!-- Hero & Search Box -->
    <div class="text-center space-y-3 max-w-2xl mx-auto">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200 shadow-xs">
            <span class="w-2 h-2 rounded-full bg-red-600 animate-pulse"></span>
            {{ __('app.public_hero_badge') }}
        </span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            {{ __('app.public_hero_title') }}
        </h1>
        <p class="text-xs sm:text-sm text-slate-500">
            {{ __('app.public_hero_subtitle') }}
        </p>

        <!-- Search Bar -->
        <form method="GET" action="{{ route('track.public') }}" class="relative max-w-xl mx-auto pt-1">
            <div class="flex items-center rounded-2xl border border-slate-300 bg-white p-2 shadow-lg focus-within:border-red-600 focus-within:ring-4 focus-within:ring-rose-500/10 transition">
                <div class="pl-3 text-rose-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" name="number" value="{{ $number }}" required placeholder="{{ __('app.tracking_input_placeholder') }}"
                    class="w-full px-3 py-2 text-xs sm:text-sm font-bold text-slate-900 placeholder-slate-400 bg-transparent focus:outline-none uppercase font-mono">
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-red-600 via-rose-600 to-red-700 hover:from-red-700 hover:to-rose-800 text-white font-bold text-xs rounded-xl transition shadow-md shadow-rose-900/20 border border-red-500/30">
                    {{ __('app.public_search_btn') }}
                </button>
            </div>
        </form>

        <!-- Quick Demo Tracking Numbers -->
        <div class="pt-2 text-xs text-slate-500 flex flex-wrap items-center justify-center gap-2">
            <span class="font-medium">{{ __('app.demo_samples') }}</span>
            <a href="{{ route('track.public', ['number' => 'CT-202611-TBYKLG']) }}" class="font-mono font-bold px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-rose-700 hover:bg-rose-50 hover:border-rose-300 transition shadow-xs text-xs">
                CT-202611-TBYKLG (Teluk Bayur &rarr; Port Klang)
            </a>
            <a href="{{ route('track.public', ['number' => 'CT-202611-BIMKUL']) }}" class="font-mono font-bold px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-rose-700 hover:bg-rose-50 hover:border-rose-300 transition shadow-xs text-xs">
                CT-202611-BIMKUL (BIM &rarr; KLIA)
            </a>
            <a href="{{ route('track.public', ['number' => 'CT-202611-A8912']) }}" class="font-mono font-bold px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-rose-700 hover:bg-rose-50 hover:border-rose-300 transition shadow-xs text-xs">
                CT-202611-A8912 (Laut - Weather Hold)
            </a>
            <a href="{{ route('track.public', ['number' => 'CT-202611-B4421']) }}" class="font-mono font-bold px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-rose-700 hover:bg-rose-50 hover:border-rose-300 transition shadow-xs text-xs">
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
                    <div class="font-bold text-rose-600 text-sm mt-0.5">{{ $shipment->currentLocation->name ?? 'Titik Checkpoint Transit' }}</div>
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
                    <span class="w-2 h-2 rounded-full bg-rose-600"></span>
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-800" id="pubMapTitle">{{ __('app.globe_title') }}</span>
                    <span class="text-[10px] px-2 py-0.5 rounded font-semibold {{ $shipment->isAir() ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                        {{ $shipment->isAir() ? __('app.transport_mode_air') : __('app.transport_mode_sea') }}
                    </span>
                </div>
                <div class="flex items-center gap-1.5">
                    <button type="button" onclick="pubSwitchMap('3d')" id="pubBtn3D" class="px-2.5 py-1 rounded bg-rose-600 hover:bg-rose-700 text-white text-xs font-medium shadow-xs transition">
                        {{ __('app.map_toggle_3d') }}
                    </button>
                    <button type="button" onclick="pubSwitchMap('2d')" id="pubBtn2D" class="px-2.5 py-1 rounded bg-white hover:bg-rose-50 text-slate-700 border border-slate-200 hover:border-rose-200 hover:text-rose-700 text-xs font-medium shadow-xs transition">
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
                        <button type="button" onclick="setPubLeafletLayer('satellite')" id="btnPubSat" class="px-2.5 py-1 rounded bg-rose-600 text-white font-medium text-xs shadow-xs transition">
                            {{ __('app.layer_sat') }}
                        </button>
                        <button type="button" onclick="setPubLeafletLayer('voyager')" id="btnPubVoy" class="px-2.5 py-1 rounded bg-white text-slate-700 border border-slate-200 hover:bg-rose-50 hover:text-rose-700 font-medium text-xs shadow-xs transition">
                            {{ __('app.layer_voy') }}
                        </button>
                        <button type="button" onclick="setPubLeafletLayer('osm')" id="btnPubOsm" class="px-2.5 py-1 rounded bg-white text-slate-700 border border-slate-200 hover:bg-rose-50 hover:text-rose-700 font-medium text-xs shadow-xs transition">
                            {{ __('app.layer_osm') }}
                        </button>
                        <button type="button" onclick="setPubLeafletLayer('streets')" id="btnPubStr" class="px-2.5 py-1 rounded bg-white text-slate-700 border border-slate-200 hover:bg-rose-50 hover:text-rose-700 font-medium text-xs shadow-xs transition">
                            {{ __('app.layer_str') }}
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
                        {{ $ev->is_exception ? 'bg-rose-500' : 'bg-rose-600' }}"></span>
                    <div class="text-xs space-y-0.5">
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-slate-900">{{ str_replace('_', ' ', $ev->status) }}</span>
                            <span class="text-[10px] text-slate-400 font-mono">{{ $ev->event_time->format('d M Y H:i') }}</span>
                        </div>
                        <div class="text-rose-600 font-medium">{{ $ev->location_name }}</div>
                        <p class="text-slate-500 text-[11px]">{{ $ev->description }}</p>
                    </div>
                </li>
                @endforeach
            </ol>
        </div>
    </div>
    @else
    <!-- Showcase Infrastruktur Pelabuhan Samudera & Bandara Internasional -->
    <div class="space-y-10 pt-2 pb-12">
        <!-- Section Header -->
        <div class="text-center max-w-2xl mx-auto space-y-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                <span class="w-2 h-2 rounded-full bg-rose-600 animate-pulse"></span>
                Infrastruktur Logistik Maritim & Kargo Udara Internasional
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Konektivitas Samudera & Terminal Langit Modern
            </h2>
            <p class="text-sm text-slate-500 leading-relaxed">
                Menghubungkan koridor strategis Sumatra Barat ke pusat transshipment global Selat Malaka dengan keandalan jadwal, telemetri satelit real-time, dan standar penanganan kargo kelas dunia.
            </p>
        </div>

        <!-- Dual Hub Showcase Cards: Pelabuhan & Bandara -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Card 1: Pelabuhan Samudera Teluk Bayur ⇄ Port Klang -->
            <div class="group bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col">
                <div class="relative h-64 sm:h-72 w-full overflow-hidden bg-slate-900">
                    <img src="https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=1200&q=80"
                         alt="Pelabuhan Peti Kemas Samudera Teluk Bayur dan Port Klang"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out opacity-90 group-hover:opacity-100">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/20 to-transparent"></div>
                    
                    <!-- Floating Top Badges -->
                    <div class="absolute top-4 left-4 flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-rose-600 text-white shadow-md backdrop-blur-md">
                            <span>🚢</span> Ocean Freight Hub
                        </span>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white/95 text-slate-800 shadow-sm backdrop-blur-md">
                            FCL & LCL Container
                        </span>
                    </div>

                    <!-- Bottom Route Tag -->
                    <div class="absolute bottom-4 left-4 right-4 flex items-end justify-between text-white">
                        <div>
                            <div class="text-[11px] font-mono uppercase tracking-wider text-rose-300 font-semibold">Koridor Maritim Selat Malaka</div>
                            <h3 class="text-xl font-bold tracking-tight text-white drop-shadow-sm">Pelabuhan Teluk Bayur ⇄ Port Klang</h3>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg bg-black/50 backdrop-blur-md border border-white/20 text-xs font-mono font-medium text-emerald-400">
                            36-48 Jam Transit
                        </span>
                    </div>
                </div>

                <div class="p-6 flex-1 flex flex-col justify-between space-y-6">
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Layanan angkutan laut peti kemas internasional yang menghubungkan Pelabuhan Samudera Teluk Bayur (Padang, ID) dengan pusat transshipment laut tersibuk Malaysia di Port Klang (MY). Dilengkapi fasilitas reefer container, derek gantry modern, serta pengawasan manifes pabean otomatis.
                    </p>

                    <!-- Route Specs Grid -->
                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-[10px] text-slate-400 font-semibold uppercase block">Kapasitas Muat</span>
                            <span class="font-bold text-slate-800 mt-0.5 block">Hingga 2.500 TEUs</span>
                            <span class="text-[11px] text-slate-500">Dry & Cold Chain Reefer</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-[10px] text-slate-400 font-semibold uppercase block">Jadwal Berlayar</span>
                            <span class="font-bold text-slate-800 mt-0.5 block">3x Pelayaran / Minggu</span>
                            <span class="text-[11px] text-emerald-600 font-medium">On-Time Reliability 98.4%</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-[10px] text-slate-400 font-semibold uppercase block">Armada Mitra</span>
                            <span class="font-bold text-slate-800 mt-0.5 block">Samudera Indonesia & PIL</span>
                            <span class="text-[11px] text-slate-500">Kapal Kargo Kontainer Berbendera</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-[10px] text-slate-400 font-semibold uppercase block">Sistem Keselamatan</span>
                            <span class="font-bold text-slate-800 mt-0.5 block">ISPS Code Certified</span>
                            <span class="text-[11px] text-rose-600 font-medium">Auto Weather Alert Monitor</span>
                        </div>
                    </div>

                    <!-- CTA -->
                    <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                        <a href="{{ route('track.public', ['number' => 'CT-202611-TBYKLG']) }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-700 font-semibold text-xs transition">
                            <span>Lihat Telemetri Kapal Teluk Bayur</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                        <span class="text-[11px] font-mono text-slate-400">ID TBY ⇄ MY PKG</span>
                    </div>
                </div>
            </div>

            <!-- Card 2: Bandara Internasional Minangkabau ⇄ KLIA Cargo Terminal -->
            <div class="group bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col">
                <div class="relative h-64 sm:h-72 w-full overflow-hidden bg-slate-900">
                    <img src="https://images.unsplash.com/photo-1542296332-2e4473faf563?auto=format&fit=crop&w=1200&q=80"
                         alt="Pesawat Kargo Udara di Bandara Internasional Minangkabau dan KLIA"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out opacity-90 group-hover:opacity-100">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/20 to-transparent"></div>
                    
                    <!-- Floating Top Badges -->
                    <div class="absolute top-4 left-4 flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-rose-600 text-white shadow-md backdrop-blur-md">
                            <span>✈️</span> Air Express Freight
                        </span>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-white/95 text-slate-800 shadow-sm backdrop-blur-md">
                            Prioritas Kargo Kilat
                        </span>
                    </div>

                    <!-- Bottom Route Tag -->
                    <div class="absolute bottom-4 left-4 right-4 flex items-end justify-between text-white">
                        <div>
                            <div class="text-[11px] font-mono uppercase tracking-wider text-rose-300 font-semibold">Koridor Kargo Udara Cepat</div>
                            <h3 class="text-xl font-bold tracking-tight text-white drop-shadow-sm">Bandara Minangkabau ⇄ KLIA Sepang</h3>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg bg-black/50 backdrop-blur-md border border-white/20 text-xs font-mono font-medium text-emerald-400">
                            2-4 Jam Penerbangan
                        </span>
                    </div>
                </div>

                <div class="p-6 flex-1 flex flex-col justify-between space-y-6">
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Solusi kargo ekspres udara berkecepatan tinggi dari Terminal Kargo Bandara Internasional Minangkabau (Padang, ID) menuju KLIA Free Commercial Zone (Kuala Lumpur, MY). Khusus untuk komoditas bernilai tinggi, perishable goods, dokumen krusial, dan suku cadang industri mendesak.
                    </p>

                    <!-- Route Specs Grid -->
                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-[10px] text-slate-400 font-semibold uppercase block">Kecepatan Layanan</span>
                            <span class="font-bold text-slate-800 mt-0.5 block">Same-Day / Next-Day Delivery</span>
                            <span class="text-[11px] text-emerald-600 font-medium">Prioritas Ramp Handling</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-[10px] text-slate-400 font-semibold uppercase block">Frekuensi Terbang</span>
                            <span class="font-bold text-slate-800 mt-0.5 block">Setiap Hari (Harian)</span>
                            <span class="text-[11px] text-slate-500">Dedicated Cargo & Belly Cargo</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-[10px] text-slate-400 font-semibold uppercase block">Armada Utama</span>
                            <span class="font-bold text-slate-800 mt-0.5 block">Boeing 737-800F / A330</span>
                            <span class="text-[11px] text-slate-500">Garuda Cargo, Raya Airways, MASkargo</span>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <span class="text-[10px] text-slate-400 font-semibold uppercase block">Standar Penanganan</span>
                            <span class="font-bold text-slate-800 mt-0.5 block">IATA DGR & Regulated Agent</span>
                            <span class="text-[11px] text-rose-600 font-medium">X-Ray Dual-View & Cold Storage</span>
                        </div>
                    </div>

                    <!-- CTA -->
                    <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                        <a href="{{ route('track.public', ['number' => 'CT-202611-BIMKUL']) }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-700 font-semibold text-xs transition">
                            <span>Lihat Radar Pesawat Kargo Udara</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                        <span class="text-[11px] font-mono text-slate-400">ID PDG ⇄ MY KUL</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4-Pillar Core Excellence Section -->
        <div class="bg-gradient-to-br from-rose-50/50 via-white to-slate-50 rounded-2xl border border-rose-100/80 p-8 shadow-sm">
            <div class="text-center max-w-xl mx-auto mb-8">
                <span class="text-[11px] font-bold text-rose-600 uppercase tracking-wider">Keunggulan Teknologi</span>
                <h3 class="text-xl font-bold text-slate-900 mt-1">Standar Operasional Logistik Berbasis Digital</h3>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="p-4 rounded-xl bg-white border border-slate-200/80 shadow-xs space-y-2">
                    <div class="w-10 h-10 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center text-lg">
                        🌐
                    </div>
                    <h4 class="font-bold text-slate-900 text-sm">Visualisasi 3D Globe Telemetri</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Pantau posisi koordinat kapal laut dan pesawat secara presisi di atas bola dunia digital interaktif Three.js maupun peta taktis 2D multi-layer.
                    </p>
                </div>

                <div class="p-4 rounded-xl bg-white border border-slate-200/80 shadow-xs space-y-2">
                    <div class="w-10 h-10 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center text-lg">
                        ⛈️
                    </div>
                    <h4 class="font-bold text-slate-900 text-sm">Deteksi Cuaca Maritim Open-Meteo</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Analisis otomatis kecepatan angin dan gelombang dengan sistem perlindungan darurat Weather Hold untuk memitigasi risiko insiden kargo.
                    </p>
                </div>

                <div class="p-4 rounded-xl bg-white border border-slate-200/80 shadow-xs space-y-2">
                    <div class="w-10 h-10 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center text-lg">
                        ⏱️
                    </div>
                    <h4 class="font-bold text-slate-900 text-sm">Prediksi ETA & SLA Adaptif</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Algoritma estimasi waktu kedatangan yang terus menyesuaikan waktu tempuh dan memicu status DELAYED otomatis saat terjadi kendala rute.
                    </p>
                </div>

                <div class="p-4 rounded-xl bg-white border border-slate-200/80 shadow-xs space-y-2">
                    <div class="w-10 h-10 rounded-lg bg-rose-100 text-rose-600 flex items-center justify-center text-lg">
                        🛡️
                    </div>
                    <h4 class="font-bold text-slate-900 text-sm">Multi-Regional Dispatcher</h4>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Pemisahan wewenang operasional terenkripsi antara Hub Indonesia (Teluk Bayur/BIM) dan Agen Malaysia (Port Klang/KLIA).
                    </p>
                </div>
            </div>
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
            btn3D.className = 'px-2.5 py-1 rounded bg-rose-600 text-white text-xs font-medium shadow-xs transition';
            btn2D.className = 'px-2.5 py-1 rounded bg-white hover:bg-rose-50 text-slate-700 border border-slate-200 text-xs font-medium shadow-xs transition';
            title.innerText = @json(__('app.globe_title'));
        } else {
            globeC.classList.add('hidden');
            leafletC.classList.remove('hidden');
            btn2D.className = 'px-2.5 py-1 rounded bg-rose-600 text-white text-xs font-medium shadow-xs transition';
            btn3D.className = 'px-2.5 py-1 rounded bg-white hover:bg-rose-50 text-slate-700 border border-slate-200 text-xs font-medium shadow-xs transition';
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

        const btnMap = {
            satellite: 'btnPubSat',
            voyager: 'btnPubVoy',
            osm: 'btnPubOsm',
            streets: 'btnPubStr'
        };

        Object.keys(btnMap).forEach(k => {
            const btn = document.getElementById(btnMap[k]);
            if (btn) {
                if (k === layerKey) {
                    btn.className = 'px-2.5 py-1 rounded bg-rose-600 text-white font-medium text-xs shadow-xs transition';
                } else {
                    btn.className = 'px-2.5 py-1 rounded bg-white text-slate-700 border border-slate-200 hover:bg-rose-50 hover:text-rose-700 font-medium text-xs shadow-xs transition';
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
            // 1. Satelit Hybrid Asli Esri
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
            // 2. Atlas Kartografi Dunia Berwarna (CartoDB Voyager)
            voyager: L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                subdomains: 'abcd',
                maxZoom: 19,
                attribution: '&copy; CartoDB &copy; OpenStreetMap'
            }),
            // 3. Peta Detail Wilayah, Kecamatan & Desa (OpenStreetMap)
            osm: L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }),
            // 4. Peta Jalan & Pelabuhan Global (Esri Streets)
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
