@extends('layouts.app', ['title' => __('app.locations_title')])

@section('content')
<div class="space-y-6">

    <!-- Header Banner -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-3 border-b border-slate-800">
        <div>
            <h1 class="text-2xl font-black text-white tracking-tight flex items-center gap-2.5">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-cyan-400 animate-pulse"></span>
                <span>{{ __('app.locations_title') }}</span>
            </h1>
            <p class="text-xs text-slate-400 mt-0.5">
                Jaringan pelabuhan peti kemas internasional (Jalur Laut 🚢) dan bandara kargo udara (Jalur Udara ✈️)
            </p>
        </div>
        @if(auth()->user()->isAdmin())
        <button type="button" onclick="document.getElementById('addLocModal').classList.toggle('hidden')"
            class="px-4 py-2.5 bg-gradient-to-r from-sky-600 to-cyan-600 hover:from-sky-500 hover:to-cyan-500 text-white rounded-xl text-xs font-bold shadow-lg shadow-sky-500/20 transition self-start sm:self-auto flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>+ Tambah Hub / Pelabuhan</span>
        </button>
        @endif
    </div>

    <!-- 1. HERO INTERACTIVE GLOBAL HUB MAP (3D Globe & 2D Tactical Satellite Map) -->
    <div class="glass-panel rounded-2xl shadow-2xl overflow-hidden border border-slate-800 w-full">
        <!-- Map Header Controls -->
        <div class="px-5 py-3.5 border-b border-slate-800/80 flex flex-wrap items-center justify-between gap-3 bg-slate-900/80">
            <div class="flex items-center gap-2.5 flex-wrap">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-black uppercase tracking-wider bg-sky-500/20 text-sky-300 border border-sky-500/40">
                    <span class="w-2 h-2 rounded-full bg-sky-400 animate-ping"></span>
                    <span>Peta Jaringan Hub Global ({{ count($allLocations) }} Titik)</span>
                </span>

                <!-- Type Filter Chips -->
                <div class="flex items-center bg-slate-950 p-1 rounded-xl border border-slate-800 text-[11px] font-bold">
                    <button type="button" onclick="filterMapLocations('all')" id="btnFilterAll" class="px-2.5 py-0.5 rounded-lg bg-sky-600 text-white transition shadow-sm">
                        Semua ({{ count($allLocations) }})
                    </button>
                    <button type="button" onclick="filterMapLocations('port')" id="btnFilterPort" class="px-2.5 py-0.5 rounded-lg text-slate-400 hover:text-white transition">
                        🚢 Pelabuhan Laut ({{ $allLocations->where('type', 'port')->count() }})
                    </button>
                    <button type="button" onclick="filterMapLocations('airport')" id="btnFilterAirport" class="px-2.5 py-0.5 rounded-lg text-slate-400 hover:text-white transition">
                        ✈️ Bandara Udara ({{ $allLocations->where('type', 'airport')->count() }})
                    </button>
                    <button type="button" onclick="filterMapLocations('hub')" id="btnFilterHub" class="px-2.5 py-0.5 rounded-lg text-slate-400 hover:text-white transition">
                        ⚓ Koridor Transit ({{ $allLocations->where('type', 'hub')->count() }})
                    </button>
                </div>
            </div>

            <!-- 3D vs 2D Toggle -->
            <div class="flex items-center gap-2">
                <button type="button" id="btnToggleLocRotate" onclick="toggleLocAutoRotate()"
                    class="px-3 py-1.5 rounded-xl border border-slate-700 bg-slate-800 text-xs font-bold text-cyan-400 hover:text-white transition flex items-center gap-1.5 shadow-sm">
                    <svg class="w-3.5 h-3.5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    <span>Putar Otomatis</span>
                </button>

                <div class="bg-slate-950 p-1 rounded-xl border border-slate-800 flex items-center text-xs font-bold shadow-inner">
                    <button type="button" onclick="switchLocMapView('3d')" id="btnLocView3D"
                        class="px-3 py-1 rounded-lg bg-sky-600 text-white shadow-sm transition">
                        🌍 Globe 3D
                    </button>
                    <button type="button" onclick="switchLocMapView('2d')" id="btnLocView2D"
                        class="px-3 py-1 rounded-lg text-slate-400 hover:text-white transition">
                        🗺️ Peta Taktis 2D
                    </button>
                </div>
            </div>
        </div>

        <!-- 3D Globe Container -->
        <div id="locGlobe3DContainer" class="globe-container relative" style="height: 480px;">
            <div id="locGlobeViz" class="w-full h-full cursor-grab active:cursor-grabbing flex items-center justify-center"></div>
            <div class="absolute bottom-3 left-4 bg-slate-950/85 backdrop-blur-md px-3.5 py-2 rounded-xl border border-slate-800 text-[11px] text-slate-300 flex items-center gap-2 shadow-lg pointer-events-none">
                <svg class="w-4 h-4 text-sky-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"/></svg>
                <span>Putar globe 360&deg; • Klik titik pelabuhan / bandara untuk melihat informasi & telemetri</span>
            </div>
        </div>

        <!-- 2D Leaflet Tactical Map Container (Hidden by default, toggleable) -->
        <div id="locLeaflet2DContainer" class="hidden w-full relative">
            <!-- 2D Layer Switcher Bar -->
            <div class="px-5 py-2.5 bg-slate-950/90 border-b border-slate-800 flex flex-wrap items-center justify-between gap-2 text-xs">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="text-slate-400 font-bold text-[11px]">Tampilan Peta:</span>
                    <button type="button" onclick="setLocLeafletLayer('satellite')" id="btnLocLayerSat" class="px-2.5 py-1 rounded-lg bg-sky-600 text-white font-bold transition text-[11px] shadow-sm">
                        🛰️ Satelit Asli + Label Negara & Kota
                    </button>
                    <button type="button" onclick="setLocLeafletLayer('osm')" id="btnLocLayerOsm" class="px-2.5 py-1 rounded-lg bg-slate-800 text-slate-300 hover:text-white font-bold transition text-[11px]">
                        🗺️ Detail Wilayah, Kota & Desa (OSM)
                    </button>
                    <button type="button" onclick="setLocLeafletLayer('voyager')" id="btnLocLayerVoy" class="px-2.5 py-1 rounded-lg bg-slate-800 text-slate-300 hover:text-white font-bold transition text-[11px]">
                        🌍 Atlas Kartografi Dunia (CartoDB)
                    </button>
                    <button type="button" onclick="setLocLeafletLayer('streets')" id="btnLocLayerStr" class="px-2.5 py-1 rounded-lg bg-slate-800 text-slate-300 hover:text-white font-bold transition text-[11px]">
                        🏙️ Peta Jalan & Navigasi
                    </button>
                    <button type="button" onclick="setLocLeafletLayer('topo')" id="btnLocLayerTop" class="px-2.5 py-1 rounded-lg bg-slate-800 text-slate-300 hover:text-white font-bold transition text-[11px]">
                        🏔️ Relief Topografi 3D
                    </button>
                </div>
                <div class="text-[11px] text-emerald-400 font-mono font-bold flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                    Label nama pelabuhan & bandara aktif
                </div>
            </div>
            <div id="allLocationsMap" class="w-full h-[480px] z-10"></div>
        </div>

        <!-- Hub Legend Bar -->
        <div class="px-5 py-3 bg-slate-950/95 text-xs text-slate-400 flex flex-wrap items-center justify-between border-t border-slate-800">
            <div class="flex items-center gap-5 flex-wrap">
                <span class="flex items-center gap-1.5 font-bold text-white">
                    <span class="w-3.5 h-3.5 rounded-full bg-cyan-500/20 border border-cyan-400 text-cyan-300 flex items-center justify-center text-[9px]">🚢</span>
                    Pelabuhan Laut (Maritime Port)
                </span>
                <span class="flex items-center gap-1.5 font-bold text-white">
                    <span class="w-3.5 h-3.5 rounded-full bg-sky-500/20 border border-sky-400 text-sky-300 flex items-center justify-center text-[9px]">✈️</span>
                    Bandara Kargo Udara (Airport Hub)
                </span>
                <span class="flex items-center gap-1.5 font-bold text-white">
                    <span class="w-3.5 h-3.5 rounded-full bg-amber-500/20 border border-amber-400 text-amber-300 flex items-center justify-center text-[9px]">⚓</span>
                    Koridor Selat / Transit (Canal Corridor)
                </span>
            </div>
            <div class="text-slate-400 font-mono text-[11px]">
                Total: <strong class="text-sky-400">{{ count($allLocations) }} Hub Global Terdaftar</strong>
            </div>
        </div>
    </div>

    <!-- Quick Metrics Row -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="glass-panel p-4 rounded-2xl border border-slate-800 shadow-lg">
            <div class="flex items-center justify-between text-slate-400 text-xs font-bold">
                <span>Pelabuhan Laut</span>
                <span class="text-cyan-400 text-base">🚢</span>
            </div>
            <div class="text-2xl font-black text-cyan-300 font-mono mt-1">{{ $allLocations->where('type', 'port')->count() }}</div>
            <div class="text-[10px] text-slate-500">Terminal Peti Kemas</div>
        </div>
        <div class="glass-panel p-4 rounded-2xl border border-slate-800 shadow-lg">
            <div class="flex items-center justify-between text-slate-400 text-xs font-bold">
                <span>Bandara Udara</span>
                <span class="text-sky-400 text-base">✈️</span>
            </div>
            <div class="text-2xl font-black text-sky-300 font-mono mt-1">{{ $allLocations->where('type', 'airport')->count() }}</div>
            <div class="text-[10px] text-slate-500">Terminal Kargo Udara</div>
        </div>
        <div class="glass-panel p-4 rounded-2xl border border-slate-800 shadow-lg">
            <div class="flex items-center justify-between text-slate-400 text-xs font-bold">
                <span>Koridor Transit</span>
                <span class="text-amber-400 text-base">⚓</span>
            </div>
            <div class="text-2xl font-black text-amber-300 font-mono mt-1">{{ $allLocations->where('type', 'hub')->count() }}</div>
            <div class="text-[10px] text-slate-500">Selat & Kanal Pelayaran</div>
        </div>
        <div class="glass-panel p-4 rounded-2xl border border-slate-800 shadow-lg">
            <div class="flex items-center justify-between text-slate-400 text-xs font-bold">
                <span>Negara Terkoneksi</span>
                <span class="text-emerald-400 text-base">🌐</span>
            </div>
            <div class="text-2xl font-black text-emerald-300 font-mono mt-1">{{ $allLocations->pluck('country')->unique()->count() }}</div>
            <div class="text-[10px] text-slate-500">Negara Hub Strategis</div>
        </div>
    </div>

    <!-- Admin Add Location Modal -->
    @if(auth()->user()->isAdmin())
    <div id="addLocModal" class="hidden glass-panel p-6 rounded-2xl border border-sky-500/30 shadow-2xl space-y-4">
        <h2 class="text-xs font-extrabold text-sky-400 uppercase tracking-wider">Daftarkan Hub Maritim atau Bandara Baru</h2>
        <form method="POST" action="{{ route('locations.store') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 text-xs">
            @csrf
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Nama Hub / Pelabuhan <span class="text-rose-400">*</span></label>
                <input type="text" name="name" required placeholder="Contoh: Port of Antwerp" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Kode Hub <span class="text-rose-400">*</span></label>
                <input type="text" name="code" required placeholder="Contoh: BEANR" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white uppercase font-mono">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Tipe Fasilitas <span class="text-rose-400">*</span></label>
                <select name="type" required class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                    <option value="port">Pelabuhan Peti Kemas (Maritime Port)</option>
                    <option value="airport">Bandara Kargo Udara (Airport)</option>
                    <option value="hub">Koridor / Selat Transit (Transit Hub)</option>
                    <option value="warehouse">Gudang Logistik Darat (Warehouse)</option>
                    <option value="customs">Pos Pemeriksaan Kepabeanan (Customs)</option>
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Kota <span class="text-rose-400">*</span></label>
                <input type="text" name="city" required placeholder="Contoh: Antwerp" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Negara <span class="text-rose-400">*</span></label>
                <input type="text" name="country" required placeholder="Contoh: Belgium" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Koordinat (Latitude, Longitude) <span class="text-rose-400">*</span></label>
                <div class="grid grid-cols-2 gap-2">
                    <input type="number" step="0.0001" name="latitude" required placeholder="51.2194" class="px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white font-mono">
                    <input type="number" step="0.0001" name="longitude" required placeholder="4.4025" class="px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white font-mono">
                </div>
            </div>

            <div class="sm:col-span-2 md:col-span-3 flex justify-end gap-2 pt-2 border-t border-slate-800">
                <button type="button" onclick="document.getElementById('addLocModal').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-slate-700 text-slate-300 hover:bg-slate-800 text-xs font-bold transition">
                    {{ __('app.btn_cancel') }}
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-sky-600 hover:bg-sky-500 text-white font-bold text-xs shadow-md transition">
                    Simpan Hub
                </button>
            </div>
        </form>
    </div>
    @endif

    <!-- 2. DATA TABLE OF LOCATIONS -->
    <div class="glass-panel rounded-2xl border border-slate-800 shadow-xl overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-800 bg-slate-900/60 flex items-center justify-between">
            <h2 class="text-xs font-extrabold text-white uppercase tracking-wider flex items-center gap-2">
                <span>Daftar Direktori Hub & Pelabuhan</span>
            </h2>
            <span class="text-[11px] text-slate-400">Klik "Fokuskan di Peta" untuk melihat lokasi seketika</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-900/90 text-slate-400 uppercase font-semibold border-b border-slate-800">
                    <tr>
                        <th class="px-5 py-3.5">Nama Hub</th>
                        <th class="px-4 py-3.5">Kode</th>
                        <th class="px-4 py-3.5">Tipe Fasilitas</th>
                        <th class="px-4 py-3.5">Kota & Negara</th>
                        <th class="px-4 py-3.5">Koordinat</th>
                        <th class="px-5 py-3.5 text-right">Navigasi Peta & Cuaca</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 text-slate-300">
                    @forelse($locations as $loc)
                    <tr class="hover:bg-slate-900/40 transition">
                        <td class="px-5 py-4 font-bold text-white text-sm">
                            <a href="{{ route('locations.show', $loc->id) }}" class="text-sky-400 hover:underline flex items-center gap-2">
                                <span class="text-base">{{ $loc->type === 'port' ? '🚢' : ($loc->type === 'airport' ? '✈️' : '⚓') }}</span>
                                <span>{{ $loc->name }}</span>
                            </a>
                        </td>
                        <td class="px-4 py-4 font-mono font-bold text-sky-400">{{ $loc->code }}</td>
                        <td class="px-4 py-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase
                                {{ $loc->type === 'port' ? 'bg-cyan-500/20 text-cyan-300 border border-cyan-500/40' : ($loc->type === 'airport' ? 'bg-sky-500/20 text-sky-300 border border-sky-500/40' : 'bg-amber-500/20 text-amber-300 border border-amber-500/40') }}">
                                {{ $loc->type === 'port' ? 'Pelabuhan Laut' : ($loc->type === 'airport' ? 'Bandara Kargo' : 'Koridor Transit') }}
                            </span>
                        </td>
                        <td class="px-4 py-4 font-medium text-slate-200">{{ $loc->city }}, {{ $loc->country }}</td>
                        <td class="px-4 py-4 font-mono text-[11px] text-slate-400">
                            {{ round($loc->latitude, 4) }}&deg;, {{ round($loc->longitude, 4) }}&deg;
                        </td>
                        <td class="px-5 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button type="button" onclick="focusLocationOnMap({{ $loc->latitude }}, {{ $loc->longitude }}, '{{ addslashes($loc->name) }}')"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-sky-600 text-slate-300 hover:text-white text-[11px] font-bold transition">
                                    <span>📍</span> <span>Fokuskan di Peta</span>
                                </button>
                                <a href="{{ route('locations.show', $loc->id) }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-sky-500/10 hover:bg-sky-500/20 text-sky-400 hover:text-sky-300 text-[11px] font-bold transition">
                                    <span>Cuaca &rarr;</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-slate-400">Belum ada lokasi hub terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-3 border-t border-slate-800 bg-slate-900/60">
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
            btn3D.className = 'px-3 py-1 rounded-lg bg-sky-600 text-white shadow-sm transition';
            btn2D.className = 'px-3 py-1 rounded-lg text-slate-400 hover:text-white transition';
        } else {
            globeC.classList.add('hidden');
            leafletC.classList.remove('hidden');
            btn2D.className = 'px-3 py-1 rounded-lg bg-sky-600 text-white shadow-sm transition';
            btn3D.className = 'px-3 py-1 rounded-lg text-slate-400 hover:text-white transition';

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
            btn.classList.add('text-cyan-400');
            btn.classList.remove('text-slate-400');
        } else {
            btn.classList.remove('text-cyan-400');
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
                    btn.className = 'px-2.5 py-1 rounded-lg bg-sky-600 text-white font-bold transition text-[11px] shadow-sm';
                } else {
                    btn.className = 'px-2.5 py-1 rounded-lg bg-slate-800 text-slate-300 hover:text-white font-bold transition text-[11px]';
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
                        <div style="position: relative; width: 28px; height: 28px; border-radius: 50%; background: #0f172a; border: 2.5px solid ${themeColor}; box-shadow: 0 0 12px ${themeColor}; display: flex; align-items: center; justify-content: center; font-size: 13px;">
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
                    <span style="font-weight: 800; font-family: monospace; color: #0284c7;">KODE: ${loc.code}</span><br/>
                    <span style="color: #475569;">${loc.city}, ${loc.country}</span><br/>
                    <span style="font-family: monospace; font-size: 10px; color: #64748b;">${Number(loc.latitude).toFixed(4)}&deg;, ${Number(loc.longitude).toFixed(4)}&deg;</span>
                    <div style="margin-top: 8px; pt: 4px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end;">
                        <a href="/locations/${loc.id}" style="font-weight: 800; color: #0284c7; text-decoration: none; font-size: 11px;">
                            Lihat Telemetri Cuaca &rarr;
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
                    btn.className = 'px-2.5 py-0.5 rounded-lg bg-sky-600 text-white transition shadow-sm';
                } else {
                    btn.className = 'px-2.5 py-0.5 rounded-lg text-slate-400 hover:text-white transition';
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