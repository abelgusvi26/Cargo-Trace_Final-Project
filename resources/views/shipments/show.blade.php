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
            <div>
                <h2 class="text-sm font-extrabold text-white uppercase tracking-wider flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 animate-pulse"></span>
                    <span id="mapTitleLabel">{{ __('app.globe_title') }}</span>
                </h2>
                <p class="text-xs text-slate-400" id="mapSubtitleLabel">{{ __('app.globe_subtitle') }}</p>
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
        <div id="globe3DContainer" class="globe-container">
            <div id="globeViz" class="w-full h-full cursor-grab active:cursor-grabbing flex items-center justify-center"></div>
            <!-- 3D Controls Overlay Hint -->
            <div class="absolute bottom-3 left-4 bg-slate-950/85 backdrop-blur-md px-3.5 py-2 rounded-xl border border-slate-800 text-[11px] text-slate-300 flex items-center gap-2 shadow-lg pointer-events-none">
                <svg class="w-4 h-4 text-sky-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"/></svg>
                <span>{{ __('app.globe_rotate_hint') }}</span>
            </div>
        </div>

        <!-- 2D Leaflet Tactical Map Container (Hidden by default, toggleable) -->
        <div id="leaflet2DContainer" class="hidden w-full h-[520px]">
            <div id="shipmentMap" class="w-full h-full z-10"></div>
        </div>

        <!-- Waypoints Legend Bar -->
        <div class="px-5 py-3 bg-slate-950/95 text-xs text-slate-400 flex flex-wrap items-center justify-between border-t border-slate-800">
            <div class="flex items-center gap-4 flex-wrap">
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-400 shadow-sm shadow-emerald-400/50"></span> {{ __('app.legend_origin') }}</span>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-sky-400 shadow-sm shadow-sky-400/50"></span> {{ __('app.legend_checkpoints') }}</span>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-rose-500 shadow-sm shadow-rose-500/50 animate-pulse"></span> {{ __('app.legend_exception') }}</span>
                <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-purple-400 shadow-sm shadow-purple-400/50"></span> {{ __('app.legend_destination') }}</span>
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
            <!-- Meteorological Weather Integration Card -->
            @if($weatherData)
            <div class="rounded-2xl p-6 glass-panel border border-sky-500/30 bg-gradient-to-br from-sky-950/70 via-slate-900/80 to-slate-950 shadow-2xl relative overflow-hidden">
                <div class="absolute -right-8 -bottom-8 w-40 h-40 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-sky-800/40 relative z-10">
                    <div>
                        <div class="text-[10px] font-bold uppercase tracking-widest text-sky-400 flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-cyan-400 animate-ping"></span>
                            {{ __('app.weather_telemetry') }}
                        </div>
                        <h3 class="text-xl font-extrabold text-white mt-1">{{ $shipment->currentLocation->name ?? $shipment->origin->name }}</h3>
                        <p class="text-xs text-slate-400">{{ $shipment->currentLocation->city ?? $shipment->origin->city }}, {{ $shipment->currentLocation->country ?? $shipment->origin->country }}</p>
                    </div>
                    <div class="text-right">
                        <div class="text-4xl font-black text-transparent bg-clip-text bg-gradient-to-r from-sky-300 to-cyan-200">
                            {{ $weatherData['temperature_c'] ?? '--' }} &deg;C
                        </div>
                        <div class="text-xs font-semibold text-sky-300/80 mt-0.5">{{ $weatherData['condition'] ?? 'Cuaca Cerah' }}</div>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3 pt-4 text-xs relative z-10">
                    <div class="bg-slate-900/60 p-3 rounded-xl border border-slate-800">
                        <div class="text-slate-400 text-[10px] uppercase font-bold">{{ __('app.wind_velocity') }}</div>
                        <div class="font-extrabold text-sky-200 text-sm mt-0.5">{{ $weatherData['windspeed_kmh'] ?? '12' }} km/jam</div>
                    </div>
                    <div class="bg-slate-900/60 p-3 rounded-xl border border-slate-800">
                        <div class="text-slate-400 text-[10px] uppercase font-bold">{{ __('app.service_engine') }}</div>
                        <div class="font-extrabold text-sky-200 text-sm mt-0.5">{{ $weatherData['provider'] ?? 'Open-Meteo' }}</div>
                    </div>
                    <div class="bg-slate-900/60 p-3 rounded-xl border border-slate-800">
                        <div class="text-slate-400 text-[10px] uppercase font-bold">{{ __('app.signal_state') }}</div>
                        <div class="font-extrabold text-emerald-400 text-sm mt-0.5">{{ $weatherData['status'] === 'success' ? __('app.live_satellite') : __('app.estimate_mode') }}</div>
                    </div>
                </div>
            </div>
            @endif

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
    let globeInstance = null;
    let leafletMapInstance = null;
    let isAutoRotating = true;

    // Switch between 3D Globe and 2D Leaflet map
    function switchMapView(mode) {
        const globeContainer = document.getElementById('globe3DContainer');
        const leafletContainer = document.getElementById('leaflet2DContainer');
        const btn3D = document.getElementById('btnView3D');
        const btn2D = document.getElementById('btnView2D');
        const titleLabel = document.getElementById('mapTitleLabel');
        const subtitleLabel = document.getElementById('mapSubtitleLabel');

        if (mode === '3d') {
            globeContainer.classList.remove('hidden');
            leafletContainer.classList.add('hidden');
            btn3D.className = 'px-3.5 py-1 rounded-lg bg-sky-600 text-white shadow-sm transition';
            btn2D.className = 'px-3.5 py-1 rounded-lg text-slate-400 hover:text-white transition';
            titleLabel.innerText = @json(__('app.globe_title'));
            subtitleLabel.innerText = @json(__('app.globe_subtitle'));
        } else {
            globeContainer.classList.add('hidden');
            leafletContainer.classList.remove('hidden');
            btn2D.className = 'px-3.5 py-1 rounded-lg bg-sky-600 text-white shadow-sm transition';
            btn3D.className = 'px-3.5 py-1 rounded-lg text-slate-400 hover:text-white transition';
            titleLabel.innerText = @json(__('app.map_toggle_2d'));
            subtitleLabel.innerText = 'Navigasi peta taktis OpenStreetMap & Leaflet.js';

            // Initialize or invalidate Leaflet map size once visible
            setTimeout(function() {
                initLeafletMap();
            }, 100);
        }
    }

    function initLeafletMap() {
        const mapElem = document.getElementById('shipmentMap');
        if (!mapElem || typeof L === 'undefined') return;

        if (leafletMapInstance) {
            leafletMapInstance.invalidateSize();
            if (waypoints.length > 1) {
                const bounds = L.latLngBounds(waypoints.map(p => [p.lat, p.lng]));
                leafletMapInstance.fitBounds(bounds, { padding: [50, 50] });
            }
            return;
        }

        leafletMapInstance = L.map('shipmentMap', {
            scrollWheelZoom: true,
            attributionControl: false
        }).setView([1.3521, 103.8198], 3);

        // OpenStreetMap tile layer (Reliable, fast, global coverage)
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(leafletMapInstance);

        const latlngs = [];
        waypoints.forEach((pt) => {
            latlngs.push([pt.lat, pt.lng]);

            let iconColor = '#0284c7'; // Checkpoint sky
            if (pt.type === 'origin') iconColor = '#10b981'; // Emerald
            if (pt.type === 'destination') iconColor = '#c084fc'; // Purple
            if (pt.type === 'exception') iconColor = '#ef4444'; // Rose

            const customMarker = L.divIcon({
                className: 'custom-map-pin',
                html: `<div style="background-color: ${iconColor}; width: 14px; height: 14px; border-radius: 50%; border: 2.5px solid #fff; box-shadow: 0 0 10px ${iconColor};"></div>`,
                iconSize: [14, 14],
                iconAnchor: [7, 7]
            });

            L.marker([pt.lat, pt.lng], { icon: customMarker })
                .addTo(leafletMapInstance)
                .bindPopup(`
                    <div style="font-size: 11px; font-family: inherit; min-width: 130px; color: #0f172a;">
                        <strong style="color: #0284c7;">${pt.name}</strong><br>
                        <span style="color: #64748b;">${pt.label || pt.type.toUpperCase()}</span><br>
                        <span style="font-family: monospace; font-size: 10px; color: #475569;">${pt.lat.toFixed(3)}&deg;, ${pt.lng.toFixed(3)}&deg;</span>
                    </div>
                `);
        });

        // Draw polyline connecting checkpoints
        if (latlngs.length > 1) {
            const polyline = L.polyline(latlngs, {
                color: '#0284c7',
                weight: 3.5,
                opacity: 0.85,
                dashArray: '6, 8',
                smoothFactor: 1
            }).addTo(leafletMapInstance);

            leafletMapInstance.fitBounds(polyline.getBounds(), { padding: [50, 50] });
        } else if (latlngs.length === 1) {
            leafletMapInstance.setView(latlngs[0], 5);
        }

        setTimeout(function() {
            if (leafletMapInstance) leafletMapInstance.invalidateSize();
        }, 200);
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

    document.addEventListener("DOMContentLoaded", function () {
        // ----------------------------------------------------
        // 1. Initialize Realistic 3D Interactive Earth Globe
        // ----------------------------------------------------
        const globeElem = document.getElementById('globeViz');
        if (globeElem && typeof Globe !== 'undefined') {
            const pointsData = waypoints.map(pt => ({
                lat: pt.lat,
                lng: pt.lng,
                size: pt.type === 'origin' || pt.type === 'destination' ? 0.7 : 0.45,
                color: pt.type === 'origin' ? '#10b981' : (pt.type === 'destination' ? '#c084fc' : (pt.type === 'exception' ? '#ef4444' : '#38bdf8')),
                name: pt.name,
                label: pt.label || pt.name,
                desc: pt.description || ''
            }));

            // Arc curves connecting sequential waypoints in 3D parabolic trajectory
            const arcsData = [];
            for (let i = 0; i < waypoints.length - 1; i++) {
                arcsData.push({
                    startLat: waypoints[i].lat,
                    startLng: waypoints[i].lng,
                    endLat: waypoints[i + 1].lat,
                    endLng: waypoints[i + 1].lng,
                    color: ['#0284c7', '#38bdf8']
                });
            }

            // Rings data at current checkpoint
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
                .atmosphereColor('#0ea5e9')
                .atmosphereAltitude(0.22)
                .pointsData(pointsData)
                .pointColor('color')
                .pointAltitude(0.04)
                .pointRadius('size')
                .pointLabel(d => `
                    <div style="background: rgba(15, 23, 42, 0.9); color: #fff; padding: 6px 10px; border-radius: 8px; font-family: inherit; font-size: 11px; border: 1px solid rgba(56, 189, 248, 0.4); box-shadow: 0 4px 12px rgba(0,0,0,0.5);">
                        <strong style="color: #38bdf8;">${d.name}</strong><br>
                        <span style="color: #94a3b8; font-size: 10px;">${d.label}</span>
                    </div>
                `)
                .arcsData(arcsData)
                .arcColor('color')
                .arcAltitude(0.25)
                .arcStroke(1.2)
                .arcDashLength(0.5)
                .arcDashGap(0.2)
                .arcDashAnimateTime(2500)
                .ringsData(ringsData)
                .ringColor(() => '#38bdf8')
                .ringMaxRadius('maxR')
                .ringPropagationSpeed('propagationSpeed')
                .ringRepeatPeriod('repeatPeriod');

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

            // Configure globe controls: Smooth 3D rotation, damped zoom
            const controls = globeInstance.controls();
            controls.autoRotate = isAutoRotating;
            controls.autoRotateSpeed = 0.6;
            controls.enableDamping = true;
            controls.dampingFactor = 0.05;

            // Center initial viewpoint on shipment route
            if (waypoints.length > 0) {
                const avgLat = waypoints.reduce((acc, p) => acc + p.lat, 0) / waypoints.length;
                const avgLng = waypoints.reduce((acc, p) => acc + p.lng, 0) / waypoints.length;
                globeInstance.pointOfView({ lat: avgLat, lng: avgLng, altitude: 2.2 }, 1000);
            }
        }
    });
</script>
@endpush
