@extends('layouts.app', ['title' => 'Shipments Directory'])

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Shipments Directory</h1>
            <p class="text-xs text-slate-500 mt-0.5">Filter, search, inspect schedules, and track cargo across global transit hubs.</p>
        </div>
        @if(auth()->user()->canManageShipments())
        <a href="{{ route('shipments.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-sky-600 hover:bg-sky-500 text-white font-semibold text-xs shadow-md transition self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Create New Shipment
        </a>
        @endif
    </div>

    <!-- Search & Filter Panel (Slide 10) -->
    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('shipments.index') }}" class="space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
                <!-- Search Keyword -->
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-semibold text-slate-600 uppercase mb-1">Search Number / Cargo</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="CT-202611... or cargo type"
                        class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 uppercase mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                        <option value="">All Statuses</option>
                        @foreach(config('cargotrace.statuses', []) as $key => $lbl)
                        <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Carrier Filter -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 uppercase mb-1">Carrier</label>
                    <select name="carrier_id" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                        <option value="">All Carriers</option>
                        @foreach($carriers as $carrier)
                        <option value="{{ $carrier->id }}" {{ request('carrier_id') == $carrier->id ? 'selected' : '' }}>{{ $carrier->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Delay Status Filter -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 uppercase mb-1">Delay Risk</label>
                    <select name="delay_status" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                        <option value="">All Schedules</option>
                        <option value="ON_TIME" {{ request('delay_status') === 'ON_TIME' ? 'selected' : '' }}>On Time</option>
                        <option value="DELAYED" {{ request('delay_status') === 'DELAYED' ? 'selected' : '' }}>Delayed</option>
                        <option value="EARLY" {{ request('delay_status') === 'EARLY' ? 'selected' : '' }}>Ahead of Schedule</option>
                    </select>
                </div>

                <!-- Origin Hub -->
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 uppercase mb-1">Origin</label>
                    <select name="origin_id" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                        <option value="">All Origins</option>
                        @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ request('origin_id') == $loc->id ? 'selected' : '' }}>{{ $loc->city }} ({{ $loc->code }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-100 text-xs">
                <div class="flex items-center gap-2">
                    <span class="text-slate-500">Sort by:</span>
                    <select name="sort_by" class="px-2 py-1 rounded border border-slate-300 text-xs">
                        <option value="created_at" {{ request('sort_by') === 'created_at' ? 'selected' : '' }}>Created Date</option>
                        <option value="expected_departure" {{ request('sort_by') === 'expected_departure' ? 'selected' : '' }}>Departure Date</option>
                        <option value="expected_arrival" {{ request('sort_by') === 'expected_arrival' ? 'selected' : '' }}>Arrival Date</option>
                        <option value="shipment_number" {{ request('sort_by') === 'shipment_number' ? 'selected' : '' }}>Shipment Number</option>
                    </select>
                    <select name="sort_dir" class="px-2 py-1 rounded border border-slate-300 text-xs">
                        <option value="desc" {{ request('sort_dir', 'desc') === 'desc' ? 'selected' : '' }}>Descending</option>
                        <option value="asc" {{ request('sort_dir') === 'asc' ? 'selected' : '' }}>Ascending</option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('shipments.index') }}" class="px-3 py-1.5 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-50 font-medium transition">
                        Reset Filters
                    </a>
                    <button type="submit" class="px-4 py-1.5 rounded-lg bg-slate-900 text-white font-semibold hover:bg-slate-800 transition">
                        Apply Filters
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Table of Shipments -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase font-semibold border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5">Shipment Number</th>
                        <th class="px-4 py-3.5">Customer</th>
                        <th class="px-4 py-3.5">Carrier</th>
                        <th class="px-4 py-3.5">Route</th>
                        <th class="px-4 py-3.5">Schedule & ETA</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5">Delay Severity</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($shipments as $shipment)
                    <tr class="hover:bg-slate-50/80 transition">
                        <!-- Shipment Number -->
                        <td class="px-5 py-4 font-bold">
                            <a href="{{ route('shipments.show', $shipment->id) }}" class="text-sky-600 hover:text-sky-800 text-sm">
                                {{ $shipment->shipment_number }}
                            </a>
                            <div class="text-[11px] font-normal text-slate-500">
                                {{ $shipment->cargo_type }} • {{ number_format($shipment->weight) }} kg
                            </div>
                        </td>

                        <!-- Customer -->
                        <td class="px-4 py-4">
                            <div class="font-medium text-slate-800">{{ $shipment->customer->name ?? 'N/A' }}</div>
                            <div class="text-[11px] text-slate-400">{{ $shipment->customer->company ?? $shipment->customer->email ?? '' }}</div>
                        </td>

                        <!-- Carrier -->
                        <td class="px-4 py-4">
                            <div class="font-medium text-slate-800">{{ $shipment->carrier->name ?? '-' }}</div>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 font-mono">
                                {{ $shipment->carrier->code ?? '' }}
                            </span>
                        </td>

                        <!-- Route -->
                        <td class="px-4 py-4">
                            <div class="flex items-center gap-1.5 font-medium text-slate-800">
                                <span>{{ $shipment->origin->city ?? 'Origin' }}</span>
                                <span class="text-slate-400">&rarr;</span>
                                <span>{{ $shipment->destination->city ?? 'Destination' }}</span>
                            </div>
                            <div class="text-[10px] text-slate-400">
                                Current: {{ $shipment->currentLocation->name ?? 'En route' }}
                            </div>
                        </td>

                        <!-- Schedule & ETA (Slide 8) -->
                        <td class="px-4 py-4 space-y-0.5">
                            <div class="text-slate-500">
                                Dep: <span class="text-slate-800 font-medium">{{ $shipment->expected_departure->format('d M Y') }}</span>
                            </div>
                            <div class="text-slate-500">
                                Exp: <span class="text-slate-800 font-medium">{{ $shipment->expected_arrival->format('d M Y H:i') }}</span>
                            </div>
                            @if($shipment->estimated_arrival)
                            <div class="text-[11px] {{ $shipment->delay_status === 'DELAYED' ? 'text-rose-600 font-semibold' : 'text-slate-600' }}">
                                ETA: {{ $shipment->estimated_arrival->format('d M Y H:i') }}
                            </div>
                            @endif
                        </td>

                        <!-- Status Badge (Slide 6) -->
                        <td class="px-4 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider
                                @if($shipment->current_status === 'DELIVERED') bg-emerald-100 text-emerald-800 border border-emerald-200
                                @elseif($shipment->current_status === 'IN_TRANSIT') bg-sky-100 text-sky-800 border border-sky-200
                                @elseif($shipment->current_status === 'PICKED_UP') bg-indigo-100 text-indigo-800 border border-indigo-200
                                @elseif($shipment->current_status === 'BOOKED') bg-blue-100 text-blue-800 border border-blue-200
                                @elseif($shipment->current_status === 'CANCELLED') bg-rose-100 text-rose-800 border border-rose-200
                                @else bg-slate-100 text-slate-800 border border-slate-200 @endif">
                                {{ str_replace('_', ' ', $shipment->current_status) }}
                            </span>
                        </td>

                        <!-- Delay Risk & Severity (Slide 8) -->
                        <td class="px-4 py-4">
                            @if($shipment->delay_status === 'DELAYED')
                            <div class="space-y-0.5">
                                <span class="inline-flex items-center gap-1 text-[11px] font-bold text-rose-600">
                                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                    DELAYED (+{{ round($shipment->delay_duration_minutes / 60, 1) }}h)
                                </span>
                                <div class="text-[10px] px-1.5 py-0.5 rounded inline-block font-bold uppercase
                                    {{ $shipment->delay_severity === 'HIGH' ? 'bg-red-100 text-red-800' : ($shipment->delay_severity === 'MEDIUM' ? 'bg-amber-100 text-amber-800' : 'bg-yellow-100 text-yellow-800') }}">
                                    {{ $shipment->delay_severity ?? 'LOW' }} SEVERITY
                                </div>
                            </div>
                            @elseif($shipment->delay_status === 'EARLY')
                            <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-sky-600">
                                <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                                Ahead of Schedule
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-600">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                On Schedule
                            </span>
                            @endif
                        </td>

                        <!-- Actions -->
                        <td class="px-5 py-4 text-right space-x-2">
                            <a href="{{ route('shipments.show', $shipment->id) }}" class="inline-flex items-center px-2.5 py-1 rounded bg-sky-50 text-sky-700 hover:bg-sky-100 font-semibold transition">
                                Details
                            </a>
                            @if(auth()->user()->canManageShipments())
                            <a href="{{ route('shipments.edit', $shipment->id) }}" class="inline-flex items-center px-2 py-1 rounded text-slate-600 hover:bg-slate-100 transition">
                                Edit
                            </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-5 py-12 text-center text-slate-400">
                            <div class="max-w-xs mx-auto space-y-2">
                                <svg class="w-10 h-10 mx-auto text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <p class="text-sm font-medium text-slate-600">No shipments matched your criteria.</p>
                                <a href="{{ route('shipments.index') }}" class="text-xs text-sky-600 hover:underline">Clear all filters</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Server-side Pagination Links (Slide 10) -->
        <div class="px-5 py-3 border-t border-slate-200 bg-slate-50">
            {{ $shipments->links() }}
        </div>
    </div>
</div>
@endsection
