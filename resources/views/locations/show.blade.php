@extends('layouts.app', ['title' => 'Hub ' . $location->name])

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between pb-3 border-b border-slate-800">
        <div>
            <div class="text-xs text-slate-400 mb-1 font-mono">
                <a href="{{ route('locations.index') }}" class="text-sky-400 hover:underline">{{ __('app.nav_locations') }}</a> / <span class="text-slate-300 font-bold">{{ $location->code }}</span>
            </div>
            <h1 class="text-2xl font-black text-white tracking-tight">{{ $location->name }}</h1>
            <p class="text-xs text-slate-400 mt-0.5">{{ $location->city }}, {{ $location->country }} • Tipe: <span class="uppercase font-semibold text-sky-400">{{ $location->type }}</span></p>
        </div>
        <a href="{{ route('locations.index') }}" class="text-xs font-bold text-sky-400 hover:text-sky-300 transition flex items-center gap-1">
            &larr; {{ __('app.back_to_list') }}
        </a>
    </div>

    <!-- Weather Widget -->
    <div class="rounded-2xl p-6 glass-panel border border-sky-500/30 bg-gradient-to-br from-sky-950/70 via-slate-900/80 to-slate-950 shadow-2xl relative overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-sky-800/40">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-widest text-sky-400 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-cyan-400 animate-ping"></span>
                    {{ __('app.weather_telemetry') }}
                </span>
                <h2 class="text-xl font-extrabold text-white mt-1">{{ $location->name }}</h2>
                <p class="text-xs text-slate-300">Koordinat: <span class="font-mono text-sky-300">{{ $location->latitude }}&deg; N, {{ $location->longitude }}&deg; E</span></p>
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
                <div class="font-extrabold text-emerald-400 text-sm mt-0.5">{{ $weather['status'] === 'success' ? __('app.live_satellite') : __('app.estimate_mode') }}</div>
            </div>
        </div>
    </div>

    <!-- Map of Location -->
    <div class="glass-panel rounded-2xl border border-slate-800 shadow-xl overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-800 bg-slate-900/60">
            <h2 class="text-xs font-extrabold text-white uppercase tracking-wider">Peta Geografis Hub</h2>
        </div>
        <div id="locationMap" class="w-full h-80 z-10"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const lat = {{ $location->latitude }};
        const lng = {{ $location->longitude }};

        const map = L.map('locationMap', { attributionControl: false }).setView([lat, lng], 10);
        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
            maxZoom: 18,
            subdomains: 'abcd'
        }).addTo(map);

        const marker = L.circleMarker([lat, lng], {
            radius: 8,
            fillColor: '#0284c7',
            color: '#ffffff',
            weight: 2,
            fillOpacity: 0.95
        }).addTo(map);

        marker.bindPopup(`<strong>{{ $location->name }}</strong><br/>{{ $location->city }}, {{ $location->country }}`).openPopup();
    });
</script>
@endpush
