@extends('layouts.app', ['title' => 'Public Cargo Tracking'])

@section('content')
<div class="max-w-4xl mx-auto space-y-8 my-4">
    <!-- Hero & Search Box -->
    <div class="text-center space-y-4 max-w-2xl mx-auto">
        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-sky-100 text-sky-800">
            <span class="w-2 h-2 rounded-full bg-sky-500 animate-ping"></span>
            Real-Time Global Shipment Visibility
        </span>
        <h1 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight">
            Track Any International Consignment
        </h1>
        <p class="text-xs sm:text-sm text-slate-500">
            Instant end-to-end milestone timeline, active maritime coordinates, delay risk telemetry, and route maps.
        </p>

        <!-- Search Bar -->
        <form method="GET" action="{{ route('track.public') }}" class="relative max-w-xl mx-auto">
            <div class="flex items-center rounded-2xl border-2 border-sky-500 bg-white p-1.5 shadow-lg focus-within:ring-4 focus-within:ring-sky-100 transition">
                <div class="pl-3 text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" name="number" value="{{ $number }}" required placeholder="Enter tracking code (e.g. CT-202611-A8912)"
                    class="w-full px-3 py-2.5 text-sm font-semibold text-slate-900 placeholder-slate-400 focus:outline-none uppercase font-mono">
                <button type="submit" class="px-6 py-2.5 bg-sky-600 hover:bg-sky-500 text-white font-bold text-xs rounded-xl shadow-md transition">
                    Track Cargo
                </button>
            </div>
        </form>

        <!-- Quick Demo Tracking Numbers (Slide 18, 23) -->
        <div class="pt-2 text-xs text-slate-400 flex flex-wrap items-center justify-center gap-2">
            <span>Sample numbers to test:</span>
            <a href="{{ route('track.public', ['number' => 'CT-202611-A8912']) }}" class="font-mono font-semibold px-2 py-0.5 rounded bg-slate-200/70 text-slate-700 hover:bg-sky-100 hover:text-sky-700 transition">
                CT-202611-A8912 (Group A: SE Asia &rarr; Europe)
            </a>
            <a href="{{ route('track.public', ['number' => 'CT-202611-B4421']) }}" class="font-mono font-semibold px-2 py-0.5 rounded bg-slate-200/70 text-slate-700 hover:bg-sky-100 hover:text-sky-700 transition">
                CT-202611-B4421 (Group B: Asia &rarr; US)
            </a>
            <a href="{{ route('track.public', ['number' => 'CT-202611-C7733']) }}" class="font-mono font-semibold px-2 py-0.5 rounded bg-slate-200/70 text-slate-700 hover:bg-sky-100 hover:text-sky-700 transition">
                CT-202611-C7733 (Group C: Delivered)
            </a>
        </div>
    </div>

    <!-- Tracking Results Section -->
    @if($number && !$shipment)
    <div class="bg-white p-8 rounded-2xl border border-slate-200 shadow-sm text-center max-w-lg mx-auto space-y-3">
        <svg class="w-12 h-12 mx-auto text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <h2 class="text-base font-bold text-slate-900">Consignment Not Found</h2>
        <p class="text-xs text-slate-500">
            No shipment matches tracking number <code class="font-mono text-slate-800 font-bold">{{ $number }}</code>. Please verify the code or try one of the demo samples above.
        </p>
    </div>
    @elseif($shipment)
    <div class="space-y-6">
        <!-- Overview Card -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-3 border-b border-slate-100">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Shipment Code</span>
                    <h2 class="text-2xl font-black text-slate-900 font-mono">{{ $shipment->shipment_number }}</h2>
                    <p class="text-xs text-slate-500">Carrier: <strong>{{ $shipment->carrier->name ?? 'Carrier' }}</strong> ({{ $shipment->carrier->code ?? '' }})</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                        @if($shipment->current_status === 'DELIVERED') bg-emerald-100 text-emerald-800 border border-emerald-300
                        @elseif($shipment->current_status === 'IN_TRANSIT') bg-sky-100 text-sky-800 border border-sky-300
                        @elseif($shipment->current_status === 'PICKED_UP') bg-indigo-100 text-indigo-800 border border-indigo-300
                        @elseif($shipment->current_status === 'BOOKED') bg-blue-100 text-blue-800 border border-blue-300
                        @else bg-slate-100 text-slate-800 border border-slate-300 @endif">
                        {{ str_replace('_', ' ', $shipment->current_status) }}
                    </span>

                    @if($shipment->delay_status === 'DELAYED')
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-300">
                        DELAYED (+{{ round($shipment->delay_duration_minutes / 60, 1) }}h)
                    </span>
                    @else
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                        On Schedule
                    </span>
                    @endif
                </div>
            </div>

            <!-- Route Details -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                <div>
                    <div class="text-[10px] text-slate-400 uppercase font-semibold">Origin Hub</div>
                    <div class="font-bold text-slate-900">{{ $shipment->origin->name ?? '-' }}</div>
                    <div class="text-slate-500">{{ $shipment->origin->city }}, {{ $shipment->origin->country }}</div>
                    <div class="text-[11px] text-slate-400 mt-1">Dep: {{ $shipment->expected_departure->format('d M Y') }}</div>
                </div>

                <div>
                    <div class="text-[10px] text-slate-400 uppercase font-semibold">Current Telemetry Position</div>
                    <div class="font-bold text-sky-700">{{ $shipment->currentLocation->name ?? 'In Transit Checkpoint' }}</div>
                    @if($shipment->current_latitude && $shipment->current_longitude)
                    <div class="text-[11px] font-mono text-slate-500">
                        {{ round($shipment->current_latitude, 4) }}, {{ round($shipment->current_longitude, 4) }}
                    </div>
                    @endif
                </div>

                <div>
                    <div class="text-[10px] text-slate-400 uppercase font-semibold">Destination Hub</div>
                    <div class="font-bold text-slate-900">{{ $shipment->destination->name ?? '-' }}</div>
                    <div class="text-slate-500">{{ $shipment->destination->city }}, {{ $shipment->destination->country }}</div>
                    <div class="text-[11px] font-semibold {{ $shipment->delay_status === 'DELAYED' ? 'text-rose-600' : 'text-slate-700' }} mt-1">
                        ETA: {{ $shipment->estimated_arrival ? $shipment->estimated_arrival->format('d M Y H:i') : $shipment->expected_arrival->format('d M Y H:i') }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Leaflet Map Card (Slide 9) -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-700">Voyage Route Visualization</span>
                <span class="text-[10px] text-slate-500">Leaflet.js + OpenStreetMap</span>
            </div>
            <div id="publicMap" class="w-full h-80 z-10"></div>
        </div>

        <!-- External Weather Telemetry (Slide 9) -->
        @if($weatherData)
        <div class="p-4 rounded-2xl bg-sky-900 text-white flex items-center justify-between text-xs shadow-sm">
            <div>
                <span class="text-[10px] uppercase font-bold text-sky-400">Current Position Weather</span>
                <div class="text-sm font-bold">{{ $shipment->currentLocation->name ?? $shipment->origin->name }}</div>
                <div class="text-sky-200 text-[11px]">{{ $weatherData['condition'] }} • Wind: {{ $weatherData['windspeed_kmh'] }} km/h</div>
            </div>
            <div class="text-2xl font-black text-sky-300">
                {{ $weatherData['temperature_c'] }} &deg;C
            </div>
        </div>
        @endif

        <!-- Timeline -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
            <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-100">
                Checkpoint Chronology
            </h3>

            <ol class="relative border-l-2 border-slate-200 ml-3 space-y-4">
                @foreach($shipment->trackingEvents as $ev)
                <li class="ml-6">
                    <span class="absolute -left-[9px] mt-1.5 flex h-4 w-4 items-center justify-center rounded-full
                        {{ $ev->is_exception ? 'bg-red-500' : 'bg-sky-500' }}"></span>
                    <div class="text-xs space-y-0.5">
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-slate-900">{{ str_replace('_', ' ', $ev->status) }}</span>
                            <span class="text-[10px] text-slate-400">{{ $ev->event_time->format('d M Y H:i') }}</span>
                        </div>
                        <div class="text-slate-600 font-medium">{{ $ev->location_name }}</div>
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
    document.addEventListener("DOMContentLoaded", function () {
        const waypoints = @json($shipment->getMapWaypoints());
        if (!waypoints || waypoints.length === 0) return;

        const map = L.map('publicMap').setView([waypoints[0].lat, waypoints[0].lng], 4);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 18,
        }).addTo(map);

        const latLngs = [];
        waypoints.forEach(pt => {
            const latLng = [pt.lat, pt.lng];
            latLngs.push(latLng);

            let color = '#0284c7';
            if (pt.type === 'origin') color = '#10b981';
            if (pt.type === 'destination') color = '#9333ea';
            if (pt.type === 'exception') color = '#ef4444';

            const marker = L.circleMarker(latLng, {
                radius: 6,
                fillColor: color,
                color: '#ffffff',
                weight: 2,
                fillOpacity: 0.9
            }).addTo(map);

            marker.bindPopup(`<strong>${pt.name}</strong><br/>${pt.status || ''}`);
        });

        const polyline = L.polyline(latLngs, {
            color: '#0284c7',
            weight: 3,
            opacity: 0.8,
            dashArray: '5, 5'
        }).addTo(map);

        map.fitBounds(polyline.getBounds(), { padding: [40, 40] });
    });
</script>
@endif
@endpush
