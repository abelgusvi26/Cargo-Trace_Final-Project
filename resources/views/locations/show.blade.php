@extends('layouts.app', ['title' => $location->name])

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between pb-2 border-b border-slate-200">
        <div>
            <div class="text-xs text-slate-500 mb-1">
                <a href="{{ route('locations.index') }}" class="hover:underline">Locations</a> / <span class="font-bold">{{ $location->code }}</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">{{ $location->name }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">{{ $location->city }}, {{ $location->country }} • Type: <span class="uppercase font-semibold">{{ $location->type }}</span></p>
        </div>
        <a href="{{ route('locations.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
            &larr; Back to Directory
        </a>
    </div>

    <!-- Weather Widget (Slide 9) -->
    <div class="bg-gradient-to-br from-slate-900 via-sky-950 to-slate-900 text-white p-6 rounded-2xl shadow-md border border-slate-800">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-sky-800/50">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-widest text-sky-400">Live Maritime Telemetry (External API)</span>
                <h2 class="text-lg font-bold mt-1">{{ $location->name }}</h2>
                <p class="text-xs text-slate-300">Coordinates: {{ $location->latitude }}&deg; N, {{ $location->longitude }}&deg; E</p>
            </div>
            <div class="text-right">
                <div class="text-4xl font-black text-sky-300">{{ $weather['temperature_c'] ?? '--' }} &deg;C</div>
                <div class="text-xs text-slate-300">{{ $weather['condition'] ?? 'Clear Conditions' }}</div>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4 pt-4 text-xs">
            <div>
                <div class="text-[10px] text-slate-400 uppercase">Wind Speed</div>
                <div class="font-bold text-sky-200 text-sm">{{ $weather['windspeed_kmh'] ?? '-' }} km/h</div>
            </div>
            <div>
                <div class="text-[10px] text-slate-400 uppercase">Provider</div>
                <div class="font-bold text-sky-200 text-sm">{{ $weather['provider'] ?? 'Open-Meteo' }}</div>
            </div>
            <div>
                <div class="text-[10px] text-slate-400 uppercase">API Status</div>
                <div class="font-bold text-emerald-400 text-sm">{{ $weather['status'] }}</div>
            </div>
        </div>
    </div>

    <!-- Map of Location -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200">
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Geographic Map Location</h2>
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

        const map = L.map('locationMap').setView([lat, lng], 10);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 18,
        }).addTo(map);

        const marker = L.circleMarker([lat, lng], {
            radius: 8,
            fillColor: '#0284c7',
            color: '#ffffff',
            weight: 2,
            fillOpacity: 0.9
        }).addTo(map);

        marker.bindPopup(`<strong>{{ $location->name }}</strong><br/>{{ $location->city }}, {{ $location->country }}`).openPopup();
    });
</script>
@endpush
