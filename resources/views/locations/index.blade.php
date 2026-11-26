@extends('layouts.app', ['title' => __('app.locations_title')])

@section('content')
<div class="space-y-6">

    <!-- Header Banner -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-3 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight flex items-center gap-2.5">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-blue-500"></span>
                <span>{{ __('app.locations_title') }}</span>
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                {{ __('app.locations_subtitle') }}
            </p>
        </div>
        @if(auth()->user()->isAdmin())
        <button type="button" onclick="document.getElementById('addLocModal').classList.toggle('hidden')"
            class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-lg text-xs font-semibold shadow-sm transition self-start sm:self-auto flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>{{ __('app.btn_add_location') }}</span>
        </button>
        @endif
    </div>

    <!-- 1. HERO INTERACTIVE GLOBAL HUB MAP (3D Globe & 2D Tactical Satellite Map) -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-slate-200 w-full">
        <!-- Map Header Controls -->
        <div class="px-5 py-3 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3 bg-slate-50">
            <div class="flex items-center gap-2.5 flex-wrap">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                    <span>{{ __('app.global_hub_map_title', ['count' => count($allLocations)]) }}</span>
                </span>

                <!-- Type Filter Chips -->
                <div class="flex items-center bg-white p-1 rounded-lg border border-slate-200 text-xs font-medium shadow-2xs">
                    <button type="button" onclick="filterMapLocations('all')" id="btnFilterAll" class="px-2.5 py-1 rounded-md bg-blue-600 text-white transition shadow-xs">
                        {{ __('app.all_locations', ['count' => count($allLocations)]) }}
                    </button>
                    <button type="button" onclick="filterMapLocations('port')" id="btnFilterPort" class="px-2.5 py-1 rounded-md text-slate-600 hover:text-slate-900 transition">
                        {{ __('app.maritime_ports', ['count' => $allLocations->where('type', 'port')->count()]) }}
                    </button>
                    <button type="button" onclick="filterMapLocations('airport')" id="btnFilterAirport" class="px-2.5 py-1 rounded-md text-slate-600 hover:text-slate-900 transition">
                        {{ __('app.airports', ['count' => $allLocations->where('type', 'airport')->count()]) }}
                    </button>
                    <button type="button" onclick="filterMapLocations('hub')" id="btnFilterHub" class="px-2.5 py-1 rounded-md text-slate-600 hover:text-slate-900 transition">
                        {{ __('app.transit_corridors', ['count' => $allLocations->where('type', 'hub')->count()]) }}
                    </button>
                </div>
            </div>

            <!-- 3D vs 2D Toggle -->
            <div class="flex items-center gap-2">
                <button type="button" id="btnToggleLocRotate" onclick="toggleLocAutoRotate()"
                    class="px-3 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-medium text-slate-700 hover:bg-slate-50 transition flex items-center gap-1.5 shadow-xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    <span>{{ __('app.globe_autorotate') }}</span>
                </button>

                <div class="bg-white p-1 rounded-lg border border-slate-200 flex items-center text-xs font-medium shadow-2xs">
                    <button type="button" onclick="switchLocMapView('3d')" id="btnLocView3D"
                        class="px-3 py-1 rounded-md bg-blue-600 text-white shadow-xs transition">
                        {{ __('app.map_toggle_3d') }}
                    </button>
                    <button type="button" onclick="switchLocMapView('2d')" id="btnLocView2D"
                        class="px-3 py-1 rounded-md text-slate-600 hover:text-slate-900 transition">
                        {{ __('app.map_toggle_2d') }}
                    </button>
                </div>
            </div>
        </div>

        <!-- 3D Globe Container -->
        <div id="locGlobe3DContainer" class="globe-container relative" style="height: 480px;">
            <div id="locGlobeViz" class="w-full h-full cursor-grab active:cursor-grabbing flex items-center justify-center"></div>
            <div class="absolute bottom-3 left-4 bg-white/90 backdrop-blur-xs px-3.5 py-2 rounded-lg border border-slate-200 text-[11px] text-slate-600 flex items-center gap-2 shadow-xs pointer-events-none">
                <svg class="w-4 h-4 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"/></svg>
                <span>{{ __('app.globe_hub_hint') }}</span>
            </div>
        </div>

        <!-- 2D Leaflet Tactical Map Container (Hidden by default, toggleable) -->
        <div id="locLeaflet2DContainer" class="hidden w-full relative">
            <!-- 2D Layer Switcher Bar -->
            <div class="px-5 py-2 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2 text-xs">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="text-slate-500 font-semibold text-xs">{{ __('app.map_view_label') }}</span>
                    <button type="button" onclick="setLocLeafletLayer('satellite')" id="btnLocLayerSat" class="px-2.5 py-1 rounded-md bg-blue-600 text-white font-medium transition text-xs shadow-xs">
                        {{ __('app.layer_sat') }}
                    </button>
                    <button type="button" onclick="setLocLeafletLayer('osm')" id="btnLocLayerOsm" class="px-2.5 py-1 rounded-md bg-white text-slate-700 border border-slate-200 hover:bg-slate-100 font-medium transition text-xs shadow-xs">
                        {{ __('app.layer_osm') }}
                    </button>
                    <button type="button" onclick="setLocLeafletLayer('voyager')" id="btnLocLayerVoy" class="px-2.5 py-1 rounded-md bg-white text-slate-700 border border-slate-200 hover:bg-slate-100 font-medium transition text-xs shadow-xs">
                        {{ __('app.layer_voy') }}
                    </button>
                    <button type="button" onclick="setLocLeafletLayer('streets')" id="btnLocLayerStr" class="px-2.5 py-1 rounded-md bg-white text-slate-700 border border-slate-200 hover:bg-slate-100 font-medium transition text-xs shadow-xs">
                        {{ __('app.layer_str') }}
                    </button>
                    <button type="button" onclick="setLocLeafletLayer('topo')" id="btnLocLayerTop" class="px-2.5 py-1 rounded-md bg-white text-slate-700 border border-slate-200 hover:bg-slate-100 font-medium transition text-xs shadow-xs">
                        {{ __('app.layer_topo') }}
                    </button>
                </div>
                <div class="text-[11px] text-emerald-700 font-medium flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    {{ __('app.hub_labels_active') }}
                </div>
            </div>
            <div id="allLocationsMap" class="w-full h-[480px] z-10"></div>
        </div>

        <!-- Hub Legend Bar -->
        <div class="px-5 py-3 bg-white text-xs text-slate-600 flex flex-wrap items-center justify-between border-t border-slate-200">
            <div class="flex items-center gap-5 flex-wrap">
                <span class="flex items-center gap-1.5 font-medium text-slate-800">
                    <span class="w-3.5 h-3.5 rounded-full bg-cyan-100 text-cyan-700 flex items-center justify-center text-[9px]">🚢</span>
                    {{ __('app.legend_port') }}
                </span>
                <span class="flex items-center gap-1.5 font-medium text-slate-800">
                    <span class="w-3.5 h-3.5 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center text-[9px]">✈️</span>
                    {{ __('app.legend_airport') }}
                </span>
                <span class="flex items-center gap-1.5 font-medium text-slate-800">
                    <span class="w-3.5 h-3.5 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center text-[9px]">⚓</span>
                    {{ __('app.legend_canal') }}
                </span>
            </div>
            <div class="text-slate-500 font-mono text-xs">
                {{ __('app.total_registered_hubs', ['count' => count($allLocations)]) }}
            </div>
        </div>
    </div>

    <!-- Quick Metrics Row -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm kpi-card cursor-default">
            <div class="flex items-center justify-between text-slate-500 text-xs font-semibold">
                <span>{{ __('app.maritime_ports', ['count' => '']) }}</span>
                <span class="text-base">🚢</span>
            </div>
            <div class="text-2xl font-bold text-slate-900 font-mono mt-1">{{ $allLocations->where('type', 'port')->count() }}</div>
            <div class="text-[10px] text-slate-400">{{ __('app.container_terminals') }}</div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm kpi-card cursor-default">
            <div class="flex items-center justify-between text-slate-500 text-xs font-semibold">
                <span>{{ __('app.airports', ['count' => '']) }}</span>
                <span class="text-base">✈️</span>
            </div>
            <div class="text-2xl font-bold text-slate-900 font-mono mt-1">{{ $allLocations->where('type', 'airport')->count() }}</div>
            <div class="text-[10px] text-slate-400">{{ __('app.air_cargo_terminals') }}</div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm kpi-card cursor-default">
            <div class="flex items-center justify-between text-slate-500 text-xs font-semibold">
                <span>{{ __('app.transit_corridors', ['count' => '']) }}</span>
                <span class="text-base">⚓</span>
            </div>
            <div class="text-2xl font-bold text-slate-900 font-mono mt-1">{{ $allLocations->where('type', 'hub')->count() }}</div>
            <div class="text-[10px] text-slate-400">{{ __('app.straits_canals') }}</div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm kpi-card cursor-default">
            <div class="flex items-center justify-between text-slate-500 text-xs font-semibold">
                <span>{{ __('app.strategic_hub_countries') }}</span>
                <span class="text-base">🌐</span>
            </div>
            <div class="text-2xl font-bold text-slate-900 font-mono mt-1">{{ $allLocations->pluck('country')->unique()->count() }}</div>
            <div class="text-[10px] text-slate-400">{{ __('app.strategic_hub_countries') }}</div>
        </div>
    </div>

    <!-- Admin Add Location Modal -->
    @if(auth()->user()->isAdmin())
    <div id="addLocModal" class="hidden bg-white p-6 rounded-xl border border-slate-200 shadow-lg space-y-4">
        <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wider">{{ __('app.add_location_modal_title') }}</h2>
        <form method="POST" action="{{ route('locations.store') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 text-xs">
            @csrf
            <div>
                <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">{{ __('app.col_hub_name') }} <span class="text-rose-500">*</span></label>
                <input type="text" name="name" required placeholder="Contoh: Port of Antwerp" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">{{ __('app.col_code') }} <span class="text-rose-500">*</span></label>
                <input type="text" name="code" required placeholder="Contoh: BEANR" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 uppercase font-mono focus:bg-white focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">{{ __('app.col_facility_type') }} <span class="text-rose-500">*</span></label>
                <select name="type" required class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500">
                    <option value="port">{{ __('app.legend_port') }}</option>
                    <option value="airport">{{ __('app.legend_airport') }}</option>
                    <option value="hub">{{ __('app.legend_canal') }}</option>
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Kota <span class="text-rose-500">*</span></label>
                <input type="text" name="city" required placeholder="Contoh: Antwerp" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">Negara <span class="text-rose-500">*</span></label>
                <input type="text" name="country" required placeholder="Contoh: Belgium" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">{{ __('app.col_coordinates') }} <span class="text-rose-500">*</span></label>
                <div class="grid grid-cols-2 gap-2">
                    <input type="number" step="0.0001" name="latitude" required placeholder="51.2194" class="px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 font-mono focus:bg-white focus:ring-2 focus:ring-blue-500">
                    <input type="number" step="0.0001" name="longitude" required placeholder="4.4025" class="px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 font-mono focus:bg-white focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="sm:col-span-2 md:col-span-3 flex justify-end gap-2 pt-2 border-t border-slate-200">
                <button type="button" onclick="document.getElementById('addLocModal').classList.add('hidden')" class="px-4 py-2 rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 text-xs font-semibold transition shadow-xs">
                    {{ __('app.btn_cancel') }}
                </button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white font-semibold text-xs shadow-sm transition">
                    {{ __('app.btn_save_hub') }}
                </button>
            </div>
        </form>
    </div>
    @endif

    <!-- 2. DATA TABLE OF LOCATIONS -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
            <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                <span>{{ __('app.hub_directory_list') }}</span>
            </h2>
            <span class="text-[11px] text-slate-500">{{ __('app.focus_hint') }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase font-semibold border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5">{{ __('app.col_hub_name') }}</th>
                        <th class="px-4 py-3.5">{{ __('app.col_code') }}</th>
                        <th class="px-4 py-3.5">{{ __('app.col_facility_type') }}</th>
                        <th class="px-4 py-3.5">{{ __('app.col_city_country') }}</th>
                        <th class="px-4 py-3.5">{{ __('app.col_coordinates') }}</th>
                        <th class="px-5 py-3.5 text-right">{{ __('app.col_nav_weather') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($locations as $loc)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-5 py-4 font-bold text-slate-900 text-sm">
                            <a href="{{ route('locations.show', $loc->id) }}" class="text-blue-600 hover:underline flex items-center gap-2">
                                <span class="text-base">{{ $loc->type === 'port' ? '🚢' : ($loc->type === 'airport' ? '✈️' : '⚓') }}</span>
                                <span>{{ $loc->name }}</span>
                            </a>
                        </td>
                        <td class="px-4 py-4 font-mono font-bold text-blue-600">{{ $loc->code }}</td>
                        <td class="px-4 py-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold uppercase
                                {{ $loc->type === 'port' ? 'bg-cyan-50 text-cyan-700 border border-cyan-200' : ($loc->type === 'airport' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-amber-50 text-amber-700 border border-amber-200') }}">
                                {{ $loc->type === 'port' ? __('app.transport_mode_sea') : ($loc->type === 'airport' ? __('app.transport_mode_air') : __('app.legend_canal')) }}
                            </span>
                        </td>
                        <td class="px-4 py-4 font-medium text-slate-700">{{ $loc->city }}, {{ $loc->country }}</td>
                        <td class="px-4 py-4 font-mono text-[11px] text-slate-500">
                            {{ round($loc->latitude, 4) }}&deg;, {{ round($loc->longitude, 4) }}&deg;
                        </td>
                        <td class="px-5 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button type="button" onclick="focusLocationOnMap({{ $loc->latitude }}, {{ $loc->longitude }}, '{{ addslashes($loc->name) }}')"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-[11px] font-medium transition shadow-2xs">
                                    <span>📍</span> <span>{{ __('app.btn_focus_map') }}</span>
                                </button>
                                <a href="{{ route('locations.show', $loc->id) }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-blue-50 hover:bg-blue-100 text-blue-700 text-[11px] font-medium transition">
                                    <span>{!! __('app.btn_weather') !!}</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-slate-500">{{ __('app.no_locations_registered') }}</td>
                    </tr>
                    @endforelse
                </tbody>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase font-semibold border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5">Nama Hub</th>
                        <th class="px-4 py-3.5">Kode</th>
                        <th class="px-4 py-3.5">Tipe Fasilitas</th>
                        <th class="px-4 py-3.5">Kota &amp; Negara</th>
                        <th class="px-4 py-3.5">Koordinat</th>
                        <th class="px-5 py-3.5 text-right">Navigasi Peta &amp; Cuaca</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($locations as $loc)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-5 py-4 font-bold text-slate-900 text-sm">
                            <a href="{{ route('locations.show', $loc->id) }}" class="text-blue-600 hover:underline flex items-center gap-2">
                                <span class="text-base">{{ $loc->type === 'port' ? '🚢' : ($loc->type === 'airport' ? '✈️' : '⚓') }}</span>
                                <span>{{ $loc->name }}</span>
                            </a>
                        </td>
                        <td class="px-4 py-4 font-mono font-bold text-blue-600">{{ $loc->code }}</td>
                        <td class="px-4 py-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold uppercase
                                {{ $loc->type === 'port' ? 'bg-cyan-50 text-cyan-700 border border-cyan-200' : ($loc->type === 'airport' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-amber-50 text-amber-700 border border-amber-200') }}">
                                {{ $loc->type === 'port' ? __('app.facility_port') : ($loc->type === 'airport' ? __('app.facility_airport') : __('app.facility_corridor')) }}
                            </span>
                        </td>
                        <td class="px-4 py-4 font-medium text-slate-700">{{ $loc->city }}, {{ $loc->country }}</td>
                        <td class="px-4 py-4 font-mono text-[11px] text-slate-500">
                            {{ round($loc->latitude, 4) }}&deg;, {{ round($loc->longitude, 4) }}&deg;
                        </td>
                        <td class="px-5 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button type="button" onclick="focusLocationOnMap({{ $loc->latitude }}, {{ $loc->longitude }}, '{{ addslashes($loc->name) }}')"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-[11px] font-medium transition shadow-2xs">
                                    <span>📍</span> <span>{{ __('app.btn_focus_map') }}</span>
                                </button>
                                <a href="{{ route('locations.show', $loc->id) }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-blue-50 hover:bg-blue-100 text-blue-700 text-[11px] font-medium transition">
                                    <span>{!! __('app.btn_weather') !!}</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-slate-500">{{ __('app.no_locations_registered') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-3 border-t border-slate-200 bg-slate-50">
            {{ $locations->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const allLocationsData = @json($allLocations);

    let locGlobeInstance = null;
    let locLeafletMap = null;
    let locLeafletLayers = {};
    let locActiveLayer = 'satellite';
    let locAutoRotating = true;
    let locMarkersGroup = null;

    // Switch between 3D Globe and 2D Tactical Map
    function switchLocMapView(mode) {
        const globeC = document.getElementById('locGlobe3DContainer');
        const leafletC = document.getElementById('locLeaflet2DContainer');
        const btn3D = document.getElementById('btnLocView3D');
        const btn2D = document.getElementById('btnLocView2D');

        if (mode === '3d') {
            globeC.classList.remove('hidden');
            leafletC.classList.add('hidden');
            btn3D.className = 'px-3 py-1 rounded-md bg-blue-600 text-white shadow-xs transition';
            btn2D.className = 'px-3 py-1 rounded-md text-slate-600 hover:text-slate-900 transition';
        } else {
            globeC.classList.add('hidden');
            leafletC.classList.remove('hidden');
            btn2D.className = 'px-3 py-1 rounded-md bg-blue-600 text-white shadow-xs transition';
            btn3D.className = 'px-3 py-1 rounded-md text-slate-600 hover:text-slate-900 transition';

            setTimeout(function() {
                initLocLeafletMap();
            }, 100);
        }
    }

    // Toggle 3D Auto Rotate
    function toggleLocAutoRotate() {
        if (!locGlobeInstance) return;
        locAutoRotating = !locAutoRotating;
        locGlobeInstance.controls().autoRotate = locAutoRotating;
        const btn = document.getElementById('btnToggleLocRotate');
        if (locAutoRotating) {
            btn.classList.add('text-blue-600');
            btn.classList.remove('text-slate-400');
        } else {
            btn.classList.remove('text-blue-600');
            btn.classList.add('text-slate-400');
        }
    }

    // Switch 2D Layer
    function setLocLeafletLayer(layerKey) {
        if (!locLeafletMap || !locLeafletLayers[layerKey]) return;

        if (locLeafletLayers[locActiveLayer]) {
            locLeafletMap.removeLayer(locLeafletLayers[locActiveLayer]);
        }
        locLeafletLayers[layerKey].addTo(locLeafletMap);
        locActiveLayer = layerKey;

        const btnMap = {
            satellite: 'btnLocLayerSat',
            osm: 'btnLocLayerOsm',
            voyager: 'btnLocLayerVoy',
            streets: 'btnLocLayerStr',
            topo: 'btnLocLayerTop'
        };

        Object.keys(btnMap).forEach(k => {
            const btn = document.getElementById(btnMap[k]);
            if (btn) {
                if (k === layerKey) {
                    btn.className = 'px-2.5 py-1 rounded-md bg-blue-600 text-white font-medium transition text-xs shadow-xs';
                } else {
                    btn.className = 'px-2.5 py-1 rounded-md bg-white text-slate-700 border border-slate-200 hover:bg-slate-100 font-medium transition text-xs shadow-xs';
                }
            }
        });
    }

    // Initialize 2D Tactical Map
    function initLocLeafletMap() {
        const mapContainer = document.getElementById('allLocationsMap');
        if (!mapContainer || typeof L === 'undefined') return;

        if (locLeafletMap) {
            locLeafletMap.invalidateSize();
            return;
        }

        locLeafletMap = L.map('allLocationsMap', {
            scrollWheelZoom: true,
            attributionControl: false
        }).setView([15, 60], 2.5);

        // 5 GIS Layer Providers
        locLeafletLayers = {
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
            }),
            streets: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 19,
                attribution: '&copy; Esri Streets'
            }),
            topo: L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
                maxZoom: 17,
                attribution: '&copy; OpenTopoMap'
            })
        };

        // Add Default Satellite Hybrid
        locLeafletLayers[locActiveLayer].addTo(locLeafletMap);

        // Create Marker Cluster Group
        locMarkersGroup = L.layerGroup().addTo(locLeafletMap);
        renderLeafletMarkers('all');

        setTimeout(function() {
            if (locLeafletMap) locLeafletMap.invalidateSize();
        }, 200);
    }

    // Render Markers with Custom Nautical / Aviation Styling
    function renderLeafletMarkers(typeFilter) {
        if (!locMarkersGroup || !locLeafletMap) return;
        locMarkersGroup.clearLayers();

        const filtered = (typeFilter === 'all')
            ? allLocationsData
            : allLocationsData.filter(l => l.type === typeFilter);

        filtered.forEach(loc => {
            const isPort = (loc.type === 'port');
            const isAirport = (loc.type === 'airport');
            const symbol = isPort ? '🚢' : (isAirport ? '✈️' : '⚓');
            const themeColor = isPort ? '#06b6d4' : (isAirport ? '#38bdf8' : '#f59e0b');

            const customIcon = L.divIcon({
                className: 'hub-pin-marker',
                html: `
                    <div style="position: relative; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; cursor: pointer;">
                        <div style="position: absolute; width: 38px; height: 38px; border-radius: 50%; background: ${themeColor}; opacity: 0.35; animation: ping 1.5s cubic-bezier(0, 0, 0.2, 1) infinite;"></div>
                        <div style="position: relative; width: 28px; height: 28px; border-radius: 50%; background: #ffffff; border: 2.5px solid ${themeColor}; box-shadow: 0 0 10px rgba(0,0,0,0.15); display: flex; align-items: center; justify-content: center; font-size: 13px;">
                            ${symbol}
                        </div>
                    </div>
                `,
                iconSize: [38, 38],
                iconAnchor: [19, 19]
            });

            const marker = L.marker([loc.latitude, loc.longitude], { icon: customIcon });
            marker.bindPopup(`
                <div style="font-size: 11px; font-family: inherit; color: #0f172a; min-width: 170px;">
                    <strong style="color: ${themeColor}; font-size: 12px;">${symbol} ${loc.name}</strong><br/>
                    <span style="font-weight: 800; font-family: monospace; color: #0284c7;">{{ __('app.col_code') }}: ${loc.code}</span><br/>
                    <span style="color: #475569;">${loc.city}, ${loc.country}</span><br/>
                    <span style="font-family: monospace; font-size: 10px; color: #64748b;">${Number(loc.latitude).toFixed(4)}&deg;, ${Number(loc.longitude).toFixed(4)}&deg;</span>
                    <div style="margin-top: 8px; padding-top: 4px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end;">
                        <a href="/locations/${loc.id}" style="font-weight: 700; color: #0284c7; text-decoration: none; font-size: 11px;">
                            {!! __('app.view_weather_telemetry_arrow') !!}
                        </a>
                    </div>
                </div>
            `);

            locMarkersGroup.addLayer(marker);
        });
    }

    // Filter Hubs by Facility Type
    function filterMapLocations(type) {
        ['All', 'Port', 'Airport', 'Hub'].forEach(k => {
            const btn = document.getElementById('btnFilter' + k);
            if (btn) {
                if (k.toLowerCase() === type || (k === 'All' && type === 'all')) {
                    btn.className = 'px-2.5 py-1 rounded-md bg-blue-600 text-white transition shadow-xs';
                } else {
                    btn.className = 'px-2.5 py-1 rounded-md text-slate-600 hover:text-slate-900 transition';
                }
            }
        });

        // 2D Map Filter
        renderLeafletMarkers(type);

        // 3D Globe Filter
        if (locGlobeInstance) {
            const filtered = (type === 'all')
                ? allLocationsData
                : allLocationsData.filter(l => l.type === type);

            const points = filtered.map(l => ({
                lat: Number(l.latitude),
                lng: Number(l.longitude),
                size: l.type === 'port' ? 0.9 : 0.8,
                color: l.type === 'port' ? '#06b6d4' : (l.type === 'airport' ? '#38bdf8' : '#fbbf24'),
                name: l.name,
                code: l.code,
                city: l.city,
                country: l.country,
                type: l.type
            }));

            locGlobeInstance.pointsData(points);
        }
    }

    // Fly to Location on Map from Table Action
    function focusLocationOnMap(lat, lng, name) {
        // If 3D is active, point Globe of View
        const globeContainer = document.getElementById('locGlobe3DContainer');
        if (!globeContainer.classList.contains('hidden') && locGlobeInstance) {
            locGlobeInstance.pointOfView({ lat: lat, lng: lng, altitude: 1.2 }, 1200);
            window.scrollTo({ top: 100, behavior: 'smooth' });
        } else {
            // Switch to 2D Leaflet
            switchLocMapView('2d');
            setTimeout(function() {
                if (locLeafletMap) {
                    locLeafletMap.flyTo([lat, lng], 10, { duration: 1.5 });
                    window.scrollTo({ top: 100, behavior: 'smooth' });
                }
            }, 200);
        }
    }

    // Initialize 3D Globe
    document.addEventListener("DOMContentLoaded", function () {
        const globeElem = document.getElementById('locGlobeViz');
        if (globeElem && typeof Globe !== 'undefined' && allLocationsData.length > 0) {
            const pointsData = allLocationsData.map(l => ({
                lat: Number(l.latitude),
                lng: Number(l.longitude),
                size: l.type === 'port' ? 0.9 : 0.8,
                color: l.type === 'port' ? '#06b6d4' : (l.type === 'airport' ? '#38bdf8' : '#fbbf24'),
                name: l.name,
                code: l.code,
                city: l.city,
                country: l.country,
                type: l.type
            }));

            const labelsData = allLocationsData.map(l => ({
                lat: Number(l.latitude),
                lng: Number(l.longitude),
                text: `${l.type === 'port' ? '🚢' : (l.type === 'airport' ? '✈️' : '⚓')} ${l.code}\n${l.city}`,
                color: l.type === 'port' ? '#22d3ee' : (l.type === 'airport' ? '#7dd3fc' : '#fcd34d'),
                size: 1.1
            }));

            const ringsData = allLocationsData.map(l => ({
                lat: Number(l.latitude),
                lng: Number(l.longitude),
                maxR: 3.5,
                propagationSpeed: 1.2,
                repeatPeriod: 1400
            }));

            locGlobeInstance = Globe()(globeElem)
                .globeImageUrl('//unpkg.com/three-globe/example/img/earth-blue-marble.jpg')
                .bumpImageUrl('//unpkg.com/three-globe/example/img/earth-topology.png')
                .backgroundImageUrl('//unpkg.com/three-globe/example/img/night-sky.png')
                .showAtmosphere(true)
                .atmosphereColor('#38bdf8')
                .atmosphereAltitude(0.24)
                .pointsData(pointsData)
                .pointColor('color')
                .pointAltitude(0.03)
                .pointRadius('size')
                .pointLabel(d => `
                    <div style="background: rgba(15, 23, 42, 0.94); color: #fff; padding: 7px 12px; border-radius: 8px; font-family: inherit; font-size: 11px; border: 1px solid rgba(56, 189, 248, 0.4); box-shadow: 0 4px 12px rgba(0,0,0,0.6);">
                        <strong style="color: ${d.color}; font-size: 12px;">${d.type === 'port' ? '🚢' : (d.type === 'airport' ? '✈️' : '⚓')} ${d.name} (${d.code})</strong><br/>
                        <span style="color: #94a3b8; font-size: 10px;">${d.city}, ${d.country}</span><br/>
                        <span style="font-family: monospace; font-size: 9px; color: #64748b;">${d.lat.toFixed(3)}&deg;, ${d.lng.toFixed(3)}&deg;</span>
                    </div>
                `)
                .labelsData(labelsData)
                .labelText('text')
                .labelSize('size')
                .labelDotRadius(0.3)
                .labelColor('color')
                .labelResolution(2)
                .labelAltitude(0.015)
                .ringsData(ringsData)
                .ringColor(() => '#38bdf8')
                .ringMaxRadius('maxR')
                .ringPropagationSpeed('propagationSpeed')
                .ringRepeatPeriod('repeatPeriod');

            function resizeLocGlobe() {
                const c = document.getElementById('locGlobe3DContainer');
                if (c && locGlobeInstance) {
                    locGlobeInstance.width(c.clientWidth);
                    locGlobeInstance.height(c.clientHeight);
                }
            }
            resizeLocGlobe();
            window.addEventListener('resize', resizeLocGlobe);

            locGlobeInstance.controls().autoRotate = locAutoRotating;
            locGlobeInstance.controls().autoRotateSpeed = 0.55;
            locGlobeInstance.controls().enableDamping = true;
            locGlobeInstance.pointOfView({ lat: 10, lng: 90, altitude: 2.3 }, 1000);
        }
    });
</script>
@endpush
