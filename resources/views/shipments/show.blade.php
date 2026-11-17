@extends('layouts.app', ['title' => 'Shipment ' . $shipment->shipment_number])

@section('content')
<div class="space-y-6">
    <!-- Header with Breadcrumb & Quick Actions -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-500 mb-1">
                <a href="{{ route('shipments.index') }}" class="hover:underline">Shipments</a>
                <span>/</span>
                <span class="font-mono text-slate-700 font-semibold">{{ $shipment->shipment_number }}</span>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-black text-slate-900 tracking-tight">{{ $shipment->shipment_number }}</h1>

                <!-- Status Pill -->
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                    @if($shipment->current_status === 'DELIVERED') bg-emerald-100 text-emerald-800 border border-emerald-300
                    @elseif($shipment->current_status === 'IN_TRANSIT') bg-sky-100 text-sky-800 border border-sky-300
                    @elseif($shipment->current_status === 'PICKED_UP') bg-indigo-100 text-indigo-800 border border-indigo-300
                    @elseif($shipment->current_status === 'BOOKED') bg-blue-100 text-blue-800 border border-blue-300
                    @elseif($shipment->current_status === 'CANCELLED') bg-rose-100 text-rose-800 border border-rose-300
                    @else bg-slate-100 text-slate-800 border border-slate-300 @endif">
                    {{ str_replace('_', ' ', $shipment->current_status) }}
                </span>

                <!-- Delay Tag (Slide 8) -->
                @if($shipment->delay_status === 'DELAYED')
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-300 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                    DELAYED (+{{ round($shipment->delay_duration_minutes / 60, 1) }}h • {{ $shipment->delay_severity }} SEVERITY)
                </span>
                @elseif($shipment->delay_status === 'EARLY')
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-sky-100 text-sky-800 border border-sky-300">
                    Ahead of Schedule
                </span>
                @else
                <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                    On Schedule
                </span>
                @endif
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center gap-2">
            @if(auth()->user()->canManageShipments())
            <a href="{{ route('shipments.edit', $shipment->id) }}" class="px-3 py-2 rounded-lg border border-slate-300 text-slate-700 bg-white hover:bg-slate-50 text-xs font-semibold shadow-sm transition">
                Edit Details
            </a>
            @endif
            @if(auth()->user()->isAdmin())
            <form method="POST" action="{{ route('shipments.destroy', $shipment->id) }}" onsubmit="return confirm('Are you sure you want to delete this shipment?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3 py-2 rounded-lg border border-red-200 text-red-600 bg-red-50 hover:bg-red-100 text-xs font-semibold shadow-sm transition">
                    Delete
                </button>
            </form>
            @endif
        </div>
    </div>

    <!-- Progress Flow Pipeline (Slide 6) -->
    @php
        $flowStages = ['CREATED', 'BOOKED', 'PICKED_UP', 'IN_TRANSIT', 'DELIVERED'];
        $currentIdx = array_search($shipment->current_status, $flowStages);
        if ($currentIdx === false) { $currentIdx = 0; }
    @endphp
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-3">Shipment Lifecycle Progression</div>
        <div class="grid grid-cols-5 gap-2 relative">
            @foreach($flowStages as $idx => $stage)
            <div class="text-center">
                <div class="flex items-center justify-center w-8 h-8 mx-auto rounded-full text-xs font-bold transition
                    {{ $idx < $currentIdx ? 'bg-emerald-500 text-white shadow' : ($idx === $currentIdx ? 'bg-sky-600 text-white ring-4 ring-sky-100 shadow' : 'bg-slate-200 text-slate-500') }}">
                    @if($idx < $currentIdx)
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    @else
                    {{ $idx + 1 }}
                    @endif
                </div>
                <div class="mt-2 text-xs font-semibold {{ $idx <= $currentIdx ? 'text-slate-900' : 'text-slate-400' }}">
                    {{ str_replace('_', ' ', $stage) }}
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Main Grid: Left Map & Weather (2 cols), Right Info & Actions (1 col) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left: Leaflet Map & Weather (2 Columns) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Leaflet.js Interactive Map Card (Slide 9) -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Live Cargo Route Map</h2>
                        <p class="text-xs text-slate-500">Origin, checkpoints, active vessel/hub location & destination</p>
                    </div>
                    <span class="text-[11px] px-2 py-0.5 rounded bg-slate-100 text-slate-600 font-mono">
                        Leaflet.js + OpenStreetMap
                    </span>
                </div>

                <!-- Map Container -->
                <div id="shipmentMap" class="w-full h-96 z-10"></div>

                <div class="px-5 py-2.5 bg-slate-50 text-[11px] text-slate-500 flex flex-wrap items-center justify-between border-t border-slate-200">
                    <div class="flex items-center gap-4">
                        <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span> Origin</span>
                        <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-sky-500 inline-block"></span> Checkpoint</span>
                        <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-red-500 inline-block"></span> Exception</span>
                        <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-purple-600 inline-block"></span> Destination</span>
                    </div>
                    <div>Map data &copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" class="text-sky-600 underline">OpenStreetMap</a> contributors</div>
                </div>
            </div>

            <!-- External Weather Integration Card (Slide 9) -->
            @if($weatherData)
            <div class="bg-gradient-to-br from-sky-900 to-slate-900 text-white rounded-2xl p-5 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-3 border-b border-sky-800/60">
                    <div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-sky-400">External Maritime Weather API</div>
                        <h3 class="text-base font-bold">{{ $shipment->currentLocation->name ?? $shipment->origin->name }}</h3>
                        <p class="text-xs text-slate-300">{{ $shipment->currentLocation->city ?? $shipment->origin->city }}, {{ $shipment->currentLocation->country ?? $shipment->origin->country }}</p>
                    </div>
                    <div class="text-right">
                        <div class="text-3xl font-black text-sky-300">
                            {{ $weatherData['temperature_c'] ?? '--' }} &deg;C
                        </div>
                        <div class="text-xs text-slate-300">{{ $weatherData['condition'] ?? 'Fair' }}</div>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3 pt-3 text-xs">
                    <div>
                        <div class="text-slate-400 text-[10px] uppercase">Wind Speed</div>
                        <div class="font-bold text-sky-200">{{ $weatherData['windspeed_kmh'] ?? '12' }} km/h</div>
                    </div>
                    <div>
                        <div class="text-slate-400 text-[10px] uppercase">Service Provider</div>
                        <div class="font-bold text-sky-200">{{ $weatherData['provider'] ?? 'Open-Meteo' }}</div>
                    </div>
                    <div>
                        <div class="text-slate-400 text-[10px] uppercase">Condition Status</div>
                        <div class="font-bold text-sky-200">{{ $weatherData['status'] === 'success' ? 'Live Telemetry' : 'Fallback Estimate' }}</div>
                    </div>
                </div>

                <div class="mt-3 pt-2 text-[10px] text-slate-400 border-t border-sky-800/40 italic">
                    Note: Weather telemetry provides contextual situational awareness; ETA variances are evaluated deterministically via ETA business rules (Slide 9).
                </div>
            </div>
            @endif

            <!-- Chronological Tracking Timeline (Slide 7) -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Tracking History & Milestone Timeline</h2>
                        <p class="text-xs text-slate-500">Historical sequential event trail (Slide 7: immutable events)</p>
                    </div>
                    <span class="text-xs text-slate-400 font-semibold">{{ $shipment->trackingEvents->count() }} Checkpoints</span>
                </div>

                <div class="p-6">
                    <ol class="relative border-l-2 border-slate-200 ml-3 space-y-6">
                        @forelse($shipment->trackingEvents as $event)
                        <li class="ml-6">
                            <!-- Dot -->
                            <span class="absolute -left-[9px] mt-1.5 flex h-4 w-4 items-center justify-center rounded-full
                                {{ $event->is_exception ? 'bg-red-500 ring-4 ring-red-100' : ($event->status === 'DELIVERED' ? 'bg-emerald-500 ring-4 ring-emerald-100' : 'bg-sky-500 ring-4 ring-sky-100') }}">
                            </span>

                            <div class="p-4 rounded-xl border {{ $event->is_exception ? 'border-red-200 bg-red-50/40' : 'border-slate-200 bg-white' }} shadow-xs">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 mb-1">
                                    <span class="font-bold text-xs uppercase tracking-wider {{ $event->is_exception ? 'text-red-800' : 'text-slate-800' }}">
                                        {{ str_replace('_', ' ', $event->status) }}
                                        @if($event->is_exception)
                                        <span class="ml-1 text-[10px] font-black px-1.5 py-0.5 rounded bg-red-200 text-red-900 uppercase">EXCEPTION</span>
                                        @endif
                                    </span>
                                    <time class="text-[11px] font-semibold text-slate-500">{{ $event->event_time->format('d M Y, H:i') }} UTC</time>
                                </div>

                                <div class="text-xs font-medium text-slate-700 flex items-center gap-1.5 mb-1.5">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span>{{ $event->location_name }}</span>
                                    @if($event->latitude && $event->longitude)
                                    <span class="text-[10px] text-slate-400 font-mono">({{ round($event->latitude, 3) }}, {{ round($event->longitude, 3) }})</span>
                                    @endif
                                </div>

                                <p class="text-xs text-slate-600 leading-relaxed">{{ $event->description }}</p>

                                <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[10px] text-slate-400">
                                    <span>Recorded by: <strong>{{ $event->creator->name ?? 'System' }}</strong></span>
                                    <span>{{ $event->event_time->diffForHumans() }}</span>
                                </div>
                            </div>
                        </li>
                        @empty
                        <li class="ml-6 text-xs text-slate-400">No tracking checkpoints logged yet.</li>
                        @endforelse
                    </ol>
                </div>
            </div>

            <!-- Consignment Items Table (Slide 11: shipment_items) -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200">
                    <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Consignment Manifest / Items</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 uppercase font-semibold border-b border-slate-200">
                            <tr>
                                <th class="px-5 py-3">Item Description</th>
                                <th class="px-4 py-3">HS Code</th>
                                <th class="px-4 py-3 text-right">Quantity</th>
                                <th class="px-4 py-3 text-right">Weight (kg)</th>
                                <th class="px-4 py-3 text-right">Volume (m³)</th>
                                <th class="px-4 py-3">Dimensions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @forelse($shipment->items as $item)
                            <tr>
                                <td class="px-5 py-3 font-semibold text-slate-800">{{ $item->item_name }}</td>
                                <td class="px-4 py-3 font-mono text-[11px] text-slate-500">{{ $item->hs_code ?? '-' }}</td>
                                <td class="px-4 py-3 text-right font-semibold">{{ $item->quantity }}</td>
                                <td class="px-4 py-3 text-right">{{ $item->weight ? number_format($item->weight, 2) : '-' }}</td>
                                <td class="px-4 py-3 text-right">{{ $item->volume ? number_format($item->volume, 2) : '-' }}</td>
                                <td class="px-4 py-3 text-slate-500">{{ $item->dimensions ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-5 py-4 text-center text-slate-400">No discrete items listed for this shipment.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right: Shipment Metadata, ETA Variance & Operator Controls (1 Column) -->
        <div class="space-y-6">
            <!-- Consignment Summary Card -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-200">
                    Consignment Details
                </h2>

                <div class="space-y-3 text-xs">
                    <div>
                        <div class="text-slate-400 text-[10px] uppercase font-semibold">Carrier</div>
                        <div class="font-bold text-slate-900 text-sm">{{ $shipment->carrier->name ?? 'N/A' }}</div>
                        <div class="text-slate-500 text-[11px]">Code: {{ $shipment->carrier->code ?? '-' }} • {{ $shipment->carrier->contact_email ?? '' }}</div>
                    </div>

                    <div>
                        <div class="text-slate-400 text-[10px] uppercase font-semibold">Customer / Consignee</div>
                        <div class="font-bold text-slate-900">{{ $shipment->customer->name ?? 'N/A' }}</div>
                        <div class="text-slate-500 text-[11px]">{{ $shipment->customer->company ?? '' }} ({{ $shipment->customer->email ?? '' }})</div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100">
                        <div>
                            <div class="text-slate-400 text-[10px] uppercase font-semibold">Origin Hub</div>
                            <div class="font-semibold text-slate-800">{{ $shipment->origin->name ?? '-' }}</div>
                            <div class="text-slate-500 text-[11px]">{{ $shipment->origin->city ?? '' }}, {{ $shipment->origin->country ?? '' }}</div>
                        </div>
                        <div>
                            <div class="text-slate-400 text-[10px] uppercase font-semibold">Destination Hub</div>
                            <div class="font-semibold text-slate-800">{{ $shipment->destination->name ?? '-' }}</div>
                            <div class="text-slate-500 text-[11px]">{{ $shipment->destination->city ?? '' }}, {{ $shipment->destination->country ?? '' }}</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100">
                        <div>
                            <div class="text-slate-400 text-[10px] uppercase font-semibold">Total Weight</div>
                            <div class="font-bold text-slate-900">{{ number_format($shipment->weight, 2) }} kg</div>
                        </div>
                        <div>
                            <div class="text-slate-400 text-[10px] uppercase font-semibold">Volume</div>
                            <div class="font-bold text-slate-900">{{ number_format($shipment->volume, 2) }} m³</div>
                        </div>
                    </div>

                    <div class="pt-2 border-t border-slate-100 space-y-1">
                        <div class="flex justify-between">
                            <span class="text-slate-400">Expected Dep:</span>
                            <span class="font-semibold text-slate-800">{{ $shipment->expected_departure->format('d M Y H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400">Expected Arr:</span>
                            <span class="font-semibold text-slate-800">{{ $shipment->expected_arrival->format('d M Y H:i') }}</span>
                        </div>
                        @if($shipment->actual_departure)
                        <div class="flex justify-between text-slate-600">
                            <span class="text-slate-400">Actual Dep:</span>
                            <span class="font-semibold">{{ $shipment->actual_departure->format('d M Y H:i') }}</span>
                        </div>
                        @endif
                        @if($shipment->actual_arrival)
                        <div class="flex justify-between text-emerald-700">
                            <span class="text-slate-400">Actual Arr:</span>
                            <span class="font-semibold">{{ $shipment->actual_arrival->format('d M Y H:i') }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- ETA & Delay Analysis Card (Slide 8) -->
            <div class="bg-white p-5 rounded-2xl border {{ $shipment->delay_status === 'DELAYED' ? 'border-rose-200 bg-rose-50/20' : 'border-slate-200' }} shadow-sm space-y-3">
                <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                    <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">ETA & Delay Analysis</h2>
                    <span class="text-[10px] px-1.5 py-0.5 rounded font-mono font-bold uppercase
                        {{ $shipment->delay_status === 'DELAYED' ? 'bg-rose-100 text-rose-800' : 'bg-emerald-100 text-emerald-800' }}">
                        {{ $shipment->delay_status }}
                    </span>
                </div>

                <div class="space-y-2 text-xs">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Estimated Arrival (ETA):</span>
                        <span class="font-bold text-slate-900">{{ $shipment->estimated_arrival ? $shipment->estimated_arrival->format('d M Y H:i') : 'Pending' }}</span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-slate-500">Delay Variance:</span>
                        <span class="font-bold {{ $shipment->delay_duration_minutes > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                            {{ $shipment->delay_duration_minutes > 0 ? '+' . round($shipment->delay_duration_minutes / 60, 1) . ' hours' : '0 hours' }}
                        </span>
                    </div>

                    @if($shipment->delay_severity)
                    <div class="flex justify-between">
                        <span class="text-slate-500">Delay Severity:</span>
                        <span class="font-black px-2 py-0.5 rounded text-[10px] uppercase
                            {{ $shipment->delay_severity === 'HIGH' ? 'bg-red-200 text-red-900' : ($shipment->delay_severity === 'MEDIUM' ? 'bg-amber-100 text-amber-800' : 'bg-yellow-100 text-yellow-800') }}">
                            {{ $shipment->delay_severity }}
                        </span>
                    </div>
                    @endif

                    <div class="p-2.5 rounded-lg bg-slate-100/70 text-[11px] text-slate-600 leading-snug">
                        <strong>Reason:</strong> {{ $shipment->delay_reason ?? 'Operating on standard voyage schedule.' }}
                    </div>

                    <div class="text-[10px] text-slate-400">
                        Configured delay threshold: <strong>{{ config('cargotrace.delay_threshold_hours') }} hours</strong>
                    </div>
                </div>
            </div>

            <!-- Operational Exceptions Card (Slide 8) -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                    <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Operational Exceptions</h2>
                    <span class="text-xs text-rose-600 font-bold">{{ $shipment->exceptions->where('status', '!=', 'RESOLVED')->count() }} Open</span>
                </div>

                <div class="space-y-3">
                    @forelse($shipment->exceptions as $exc)
                    <div class="p-3 rounded-xl border {{ $exc->status === 'RESOLVED' ? 'border-slate-200 bg-slate-50/50' : 'border-rose-200 bg-rose-50/30' }} text-xs space-y-1.5">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-slate-800">{{ str_replace('_', ' ', $exc->exception_type) }}</span>
                            <span class="px-1.5 py-0.5 rounded text-[10px] font-black uppercase
                                {{ $exc->status === 'RESOLVED' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                {{ $exc->status }}
                            </span>
                        </div>
                        <p class="text-slate-600 text-[11px]">{{ $exc->description }}</p>

                        @if($exc->resolution_notes)
                        <div class="p-2 rounded bg-emerald-50 text-emerald-800 text-[10px] border border-emerald-200">
                            <strong>Resolution:</strong> {{ $exc->resolution_notes }}
                        </div>
                        @endif

                        <div class="pt-1 flex items-center justify-between text-[10px] text-slate-400 border-t border-slate-100">
                            <span>Detected: {{ $exc->detected_at->format('d M H:i') }}</span>
                            @if(auth()->user()->canManageExceptions() && $exc->status !== 'RESOLVED')
                            <button type="button" onclick="document.getElementById('resolveModal-{{ $exc->id }}').classList.toggle('hidden')" class="text-sky-600 font-semibold hover:underline">
                                Resolve &rarr;
                            </button>
                            @endif
                        </div>

                        <!-- Resolve Modal inline form -->
                        @if(auth()->user()->canManageExceptions() && $exc->status !== 'RESOLVED')
                        <div id="resolveModal-{{ $exc->id }}" class="hidden pt-2 border-t border-slate-200">
                            <form method="POST" action="{{ route('exceptions.update', $exc->id) }}" class="space-y-2">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="RESOLVED">
                                <textarea name="resolution_notes" required rows="2" placeholder="Describe resolution action..." class="w-full p-2 border rounded text-xs"></textarea>
                                <button type="submit" class="w-full py-1 bg-emerald-600 hover:bg-emerald-500 text-white rounded font-bold text-xs">
                                    Mark as Resolved
                                </button>
                            </form>
                        </div>
                        @endif
                    </div>
                    @empty
                    <div class="text-center py-4 text-xs text-slate-400">No exceptions flagged.</div>
                    @endforelse
                </div>

                <!-- Button to trigger Exception Logging Form -->
                @if(auth()->user()->canManageExceptions())
                <button type="button" onclick="document.getElementById('logExceptionForm').classList.toggle('hidden')"
                    class="w-full py-2 px-3 rounded-lg border border-rose-300 text-rose-700 hover:bg-rose-50 text-xs font-semibold transition">
                    + Report Operational Exception
                </button>

                <!-- Hidden Exception form -->
                <div id="logExceptionForm" class="hidden p-3 rounded-xl border border-rose-200 bg-rose-50/50 space-y-2 text-xs">
                    <form method="POST" action="{{ route('shipments.exceptions.store', $shipment->id) }}" class="space-y-2">
                        @csrf
                        <div>
                            <label class="block text-[10px] font-bold text-slate-700 uppercase">Exception Type</label>
                            <select name="exception_type" required class="w-full p-1.5 rounded border border-slate-300 text-xs">
                                @foreach(config('cargotrace.exception_types') as $k => $v)
                                <option value="{{ $k }}">{{ $v }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-700 uppercase">Severity</label>
                            <select name="severity" required class="w-full p-1.5 rounded border border-slate-300 text-xs">
                                <option value="LOW">LOW</option>
                                <option value="MEDIUM" selected>MEDIUM</option>
                                <option value="HIGH">HIGH</option>
                                <option value="CRITICAL">CRITICAL</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-700 uppercase">Description</label>
                            <textarea name="description" required rows="2" placeholder="Details of the exception..." class="w-full p-1.5 rounded border border-slate-300 text-xs"></textarea>
                        </div>

                        <button type="submit" class="w-full py-1.5 bg-rose-600 hover:bg-rose-500 text-white rounded font-bold text-xs">
                            Submit Exception Report
                        </button>
                    </form>
                </div>
                @endif
            </div>

            <!-- Operator Action Controls: Lifecycle Status Transition & Tracking (Slide 5 & 6) -->
            @if(auth()->user()->canManageShipments())
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-200">
                    Operator Workflow Controls
                </h2>

                <!-- 1. Transition Status Form -->
                @if(!$shipment->isTerminal())
                <div>
                    <h3 class="text-xs font-bold text-slate-700 uppercase mb-2">Advance Shipment Status</h3>
                    <form method="POST" action="{{ route('shipments.status', $shipment->id) }}" class="space-y-2.5">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label class="block text-[10px] font-semibold text-slate-500 uppercase mb-0.5">Next Valid Status</label>
                            <select name="status" required class="w-full p-2 rounded-lg border border-slate-300 text-xs font-semibold focus:ring-2 focus:ring-sky-500">
                                @forelse($allowedTransitions as $nextStatus)
                                <option value="{{ $nextStatus }}">&rarr; {{ str_replace('_', ' ', $nextStatus) }}</option>
                                @empty
                                <option disabled>No valid forward transition</option>
                                @endforelse
                            </select>
                        </div>

                        <div>
                            <label class="block text-[10px] font-semibold text-slate-500 uppercase mb-0.5">Location / Port</label>
                            <select name="location_id" class="w-full p-2 rounded-lg border border-slate-300 text-xs">
                                <option value="">Auto (Use Current Hub)</option>
                                @foreach($locations as $loc)
                                <option value="{{ $loc->id }}">{{ $loc->name }} ({{ $loc->city }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-[10px] font-semibold text-slate-500 uppercase mb-0.5">Revised ETA (Optional)</label>
                            <input type="datetime-local" name="estimated_arrival" class="w-full p-2 rounded-lg border border-slate-300 text-xs">
                        </div>

                        <div>
                            <label class="block text-[10px] font-semibold text-slate-500 uppercase mb-0.5">Operational Note</label>
                            <input type="text" name="description" placeholder="e.g. Vessel berthed at terminal" class="w-full p-2 rounded-lg border border-slate-300 text-xs">
                        </div>

                        <button type="submit" class="w-full py-2 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-lg text-xs shadow-sm transition">
                            Apply Status Transition
                        </button>
                    </form>
                </div>
                @else
                <div class="p-3 rounded-xl bg-slate-100 text-slate-500 text-xs text-center font-medium">
                    Shipment is in terminal status (<strong>{{ $shipment->current_status }}</strong>). Lifecycle locked (Slide 6).
                </div>
                @endif

                <!-- 2. Add Tracking Checkpoint Form -->
                <div class="pt-3 border-t border-slate-200">
                    <button type="button" onclick="document.getElementById('addCheckpointForm').classList.toggle('hidden')" class="w-full py-2 px-3 rounded-lg border border-sky-300 text-sky-700 hover:bg-sky-50 text-xs font-semibold transition">
                        + Add Intermediate Tracking Checkpoint
                    </button>

                    <div id="addCheckpointForm" class="hidden mt-3 p-3 rounded-xl border border-sky-200 bg-sky-50/40 text-xs space-y-2">
                        <form method="POST" action="{{ route('shipments.tracking.store', $shipment->id) }}" class="space-y-2">
                            @csrf
                            <div>
                                <label class="block text-[10px] font-bold text-slate-700 uppercase">Location Hub</label>
                                <select name="location_id" class="w-full p-1.5 rounded border border-slate-300 text-xs" onchange="autoFillCoords(this)">
                                    <option value="">Select Hub or Enter Manual</option>
                                    @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}" data-lat="{{ $loc->latitude }}" data-lng="{{ $loc->longitude }}" data-name="{{ $loc->name }}">
                                        {{ $loc->name }} ({{ $loc->city }})
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold text-slate-700 uppercase">Location Name</label>
                                <input type="text" id="chkLocationName" name="location_name" required placeholder="e.g. Strait of Malacca Waypoint" class="w-full p-1.5 rounded border border-slate-300 text-xs">
                            </div>

                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-700 uppercase">Latitude</label>
                                    <input type="number" step="0.0001" id="chkLat" name="latitude" placeholder="31.23" class="w-full p-1.5 rounded border border-slate-300 text-xs">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-slate-700 uppercase">Longitude</label>
                                    <input type="number" step="0.0001" id="chkLng" name="longitude" placeholder="121.47" class="w-full p-1.5 rounded border border-slate-300 text-xs">
                                </div>
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold text-slate-700 uppercase">Checkpoint Notes</label>
                                <textarea name="description" required rows="2" placeholder="Checkpoint description..." class="w-full p-1.5 rounded border border-slate-300 text-xs"></textarea>
                            </div>

                            <button type="submit" class="w-full py-1.5 bg-sky-600 hover:bg-sky-500 text-white rounded font-bold text-xs">
                                Record Checkpoint
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Autofill coordinates from selected location hub
    function autoFillCoords(selectEl) {
        const option = selectEl.options[selectEl.selectedIndex];
        if (option && option.dataset.lat) {
            document.getElementById('chkLat').value = option.dataset.lat;
            document.getElementById('chkLng').value = option.dataset.lng;
            document.getElementById('chkLocationName').value = option.dataset.name;
        }
    }

    // Leaflet.js Interactive Map Initialization (Slide 9)
    document.addEventListener("DOMContentLoaded", function () {
        const waypoints = @json($mapWaypoints);

        // Fallback center if no waypoints
        const defaultCenter = waypoints.length > 0
            ? [waypoints[0].lat, waypoints[0].lng]
            : [0, 0];

        const map = L.map('shipmentMap').setView(defaultCenter, 4);

        // OpenStreetMap tile layer with attribution (Slide 9)
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 18,
        }).addTo(map);

        if (waypoints.length > 0) {
            const latLngs = [];

            waypoints.forEach((pt, index) => {
                const latLng = [pt.lat, pt.lng];
                latLngs.push(latLng);

                // Custom color coding for markers
                let markerColor = '#0284c7'; // default sky
                if (pt.type === 'origin') markerColor = '#10b981'; // emerald
                if (pt.type === 'destination') markerColor = '#9333ea'; // purple
                if (pt.type === 'exception') markerColor = '#ef4444'; // red

                // Circle marker styling
                const marker = L.circleMarker(latLng, {
                    radius: pt.type === 'origin' || pt.type === 'destination' ? 8 : 6,
                    fillColor: markerColor,
                    color: '#ffffff',
                    weight: 2,
                    opacity: 1,
                    fillOpacity: 0.9
                }).addTo(map);

                // Popup info
                const popupContent = `
                    <div style="font-family: inherit; font-size: 12px; line-height: 1.4;">
                        <strong style="color: #0f172a;">${pt.label || pt.name}</strong><br/>
                        <span style="color: #64748b;">${pt.city ? pt.city + ', ' + pt.country : ''}</span><br/>
                        ${pt.time ? '<span style="color: #0284c7; font-size: 11px;">' + pt.time + '</span><br/>' : ''}
                        ${pt.description ? '<span style="color: #334155; font-size: 11px;">' + pt.description + '</span>' : ''}
                    </div>
                `;
                marker.bindPopup(popupContent);

                if (index === waypoints.length - 1) {
                    marker.openPopup();
                }
            });

            // Draw polyline connecting route
            const polyline = L.polyline(latLngs, {
                color: '#0284c7',
                weight: 3,
                opacity: 0.8,
                dashArray: '6, 6'
            }).addTo(map);

            // Fit map bounds to show full route
            map.fitBounds(polyline.getBounds(), { padding: [50, 50] });
        }
    });
</script>
@endpush
