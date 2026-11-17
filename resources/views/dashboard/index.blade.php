@extends('layouts.app', ['title' => 'Operational Dashboard'])

@section('content')
<div class="space-y-6">
    <!-- Header banner -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Global Shipment Visibility Dashboard</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Real-time maritime & air cargo operational metrics, ETA variance, and exception monitoring.
            </p>
        </div>
        <div class="flex items-center gap-2">
            @if(auth()->user()->canManageShipments())
            <a href="{{ route('shipments.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-sky-600 hover:bg-sky-500 text-white font-semibold text-xs shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                New Shipment
            </a>
            @endif
            <a href="{{ route('shipments.index') }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold text-xs shadow-sm transition">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                View Shipments
            </a>
        </div>
    </div>

    <!-- Metric KPI Cards (Slide 10) -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <!-- Total Shipments -->
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between text-slate-500 mb-1">
                <span class="text-xs font-semibold uppercase tracking-wider">Total</span>
                <span class="p-1 rounded bg-slate-100 text-slate-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </span>
            </div>
            <div class="text-2xl font-black text-slate-900">{{ $metrics['total_shipments'] }}</div>
            <div class="text-[11px] text-slate-400 mt-1">Monitored consignments</div>
        </div>

        <!-- In Transit -->
        <div class="bg-white p-4 rounded-xl border border-sky-200 shadow-sm bg-gradient-to-br from-white to-sky-50/50">
            <div class="flex items-center justify-between text-sky-600 mb-1">
                <span class="text-xs font-semibold uppercase tracking-wider">In Transit</span>
                <span class="p-1 rounded bg-sky-100 text-sky-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </span>
            </div>
            <div class="text-2xl font-black text-sky-700">{{ $metrics['in_transit_count'] }}</div>
            <div class="text-[11px] text-sky-600/80 mt-1">Currently en route</div>
        </div>

        <!-- Delivered -->
        <div class="bg-white p-4 rounded-xl border border-emerald-200 shadow-sm bg-gradient-to-br from-white to-emerald-50/50">
            <div class="flex items-center justify-between text-emerald-600 mb-1">
                <span class="text-xs font-semibold uppercase tracking-wider">Delivered</span>
                <span class="p-1 rounded bg-emerald-100 text-emerald-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </span>
            </div>
            <div class="text-2xl font-black text-emerald-700">{{ $metrics['delivered_count'] }}</div>
            <div class="text-[11px] text-emerald-600/80 mt-1">Completed lifecycles</div>
        </div>

        <!-- Delayed -->
        <div class="bg-white p-4 rounded-xl border border-amber-200 shadow-sm bg-gradient-to-br from-white to-amber-50/50">
            <div class="flex items-center justify-between text-amber-600 mb-1">
                <span class="text-xs font-semibold uppercase tracking-wider">Delayed</span>
                <span class="p-1 rounded bg-amber-100 text-amber-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <div class="text-2xl font-black text-amber-700">{{ $metrics['delayed_count'] }}</div>
            <div class="text-[11px] text-amber-600/80 mt-1">Rate: {{ $metrics['delay_rate'] }}%</div>
        </div>

        <!-- Open Exceptions -->
        <div class="bg-white p-4 rounded-xl border border-rose-200 shadow-sm bg-gradient-to-br from-white to-rose-50/50">
            <div class="flex items-center justify-between text-rose-600 mb-1">
                <span class="text-xs font-semibold uppercase tracking-wider">Exceptions</span>
                <span class="p-1 rounded bg-rose-100 text-rose-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </span>
            </div>
            <div class="text-2xl font-black text-rose-700">{{ $metrics['open_exceptions'] }}</div>
            <div class="text-[11px] text-rose-600/80 mt-1">Active investigations</div>
        </div>

        <!-- On-Time Rate KPI -->
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between text-slate-500 mb-1">
                <span class="text-xs font-semibold uppercase tracking-wider">On-Time KPI</span>
                <span class="p-1 rounded bg-indigo-100 text-indigo-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </span>
            </div>
            <div class="text-2xl font-black text-indigo-700">{{ $metrics['on_time_rate'] }}%</div>
            <div class="text-[11px] text-slate-400 mt-1">Target >= 85.0%</div>
        </div>
    </div>

    <!-- Charts Section (Slide 10 & 14) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Status Breakdown Chart -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Shipments By Status</h2>
                <span class="text-xs text-slate-400">Lifecycle distribution</span>
            </div>
            <div class="h-64 flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <!-- Carrier Breakdown Chart -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Shipments By Logistics Carrier</h2>
                <span class="text-xs text-slate-400">Carrier volume</span>
            </div>
            <div class="h-64 flex items-center justify-center">
                <canvas id="carrierChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Shipments & Exceptions Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Shipments List (2 Columns) -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Recent Active Shipments</h2>
                <a href="{{ route('shipments.index') }}" class="text-xs font-semibold text-sky-600 hover:text-sky-500">View all &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 uppercase font-semibold border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Shipment No</th>
                            <th class="px-4 py-3">Carrier / Route</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Delay Risk</th>
                            <th class="px-4 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($metrics['recent_shipments'] as $s)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-4 py-3.5 font-semibold">
                                <a href="{{ route('shipments.show', $s->id) }}" class="text-sky-600 hover:underline">
                                    {{ $s->shipment_number }}
                                </a>
                                <div class="text-[10px] text-slate-400">{{ $s->cargo_type }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="font-medium text-slate-800">{{ $s->carrier->name ?? '-' }}</span>
                                <div class="text-[11px] text-slate-500 flex items-center gap-1">
                                    <span>{{ $s->origin->city ?? 'Origin' }}</span>
                                    <span>&rarr;</span>
                                    <span>{{ $s->destination->city ?? 'Dest' }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                    @if($s->current_status === 'DELIVERED') bg-emerald-100 text-emerald-800
                                    @elseif($s->current_status === 'IN_TRANSIT') bg-sky-100 text-sky-800
                                    @elseif($s->current_status === 'PICKED_UP') bg-indigo-100 text-indigo-800
                                    @elseif($s->current_status === 'BOOKED') bg-blue-100 text-blue-800
                                    @elseif($s->current_status === 'CANCELLED') bg-rose-100 text-rose-800
                                    @else bg-slate-100 text-slate-800 @endif">
                                    {{ str_replace('_', ' ', $s->current_status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5">
                                @if($s->delay_status === 'DELAYED')
                                <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-rose-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    +{{ round($s->delay_duration_minutes / 60, 1) }}h ({{ $s->delay_severity }})
                                </span>
                                @elseif($s->delay_status === 'EARLY')
                                <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-sky-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                                    Ahead
                                </span>
                                @else
                                <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    On Schedule
                                </span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-right">
                                <a href="{{ route('shipments.show', $s->id) }}" class="text-sky-600 hover:text-sky-800 font-semibold text-xs">
                                    Track &rarr;
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-slate-400">No shipments found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Active Critical Exceptions (1 Column) -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between bg-rose-50/40">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                    <h2 class="text-sm font-bold text-rose-900 uppercase tracking-wider">Active Exceptions</h2>
                </div>
                <a href="{{ route('exceptions.index') }}" class="text-xs font-semibold text-rose-700 hover:underline">All &rarr;</a>
            </div>
            <div class="p-4 space-y-3 flex-1 overflow-y-auto">
                @forelse($metrics['active_exceptions'] as $exc)
                <div class="p-3 rounded-xl border border-rose-100 bg-rose-50/30 text-xs space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-rose-800">{{ str_replace('_', ' ', $exc->exception_type) }}</span>
                        <span class="px-1.5 py-0.5 rounded text-[10px] font-black uppercase
                            {{ $exc->severity === 'HIGH' ? 'bg-red-200 text-red-900' : ($exc->severity === 'CRITICAL' ? 'bg-purple-200 text-purple-900' : 'bg-amber-100 text-amber-800') }}">
                            {{ $exc->severity }}
                        </span>
                    </div>
                    <div class="text-slate-600 text-[11px] line-clamp-2">
                        {{ $exc->description }}
                    </div>
                    <div class="pt-1 flex items-center justify-between text-[10px] text-slate-400 border-t border-rose-100/50">
                        <span>Shipment: <a href="{{ route('shipments.show', $exc->shipment_id) }}" class="text-sky-600 font-semibold">{{ $exc->shipment->shipment_number ?? '-' }}</a></span>
                        <span>{{ $exc->detected_at->diffForHumans() }}</span>
                    </div>
                </div>
                @empty
                <div class="text-center py-8 text-slate-400 text-xs">
                    <svg class="w-8 h-8 mx-auto text-emerald-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    No active unresolved exceptions.
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Status Distribution Donut Chart
    const statusData = @json($metrics['shipments_by_status']);
    const statusLabels = Object.keys(statusData).map(k => k.replace('_', ' '));
    const statusValues = Object.values(statusData);

    const ctxStatus = document.getElementById('statusChart').getContext('2d');
    new Chart(ctxStatus, {
        type: 'doughnut',
        data: {
            labels: statusLabels,
            datasets: [{
                data: statusValues,
                backgroundColor: [
                    '#94a3b8', // CREATED (slate)
                    '#38bdf8', // BOOKED (sky)
                    '#6366f1', // PICKED_UP (indigo)
                    '#0284c7', // IN_TRANSIT (blue)
                    '#10b981', // DELIVERED (emerald)
                    '#f43f5e', // CANCELLED (rose)
                ],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { boxWidth: 12, font: { size: 11 } }
                }
            }
        }
    });

    // Carrier Distribution Bar Chart
    const carrierData = @json($metrics['shipments_by_carrier']);
    const carrierLabels = Object.keys(carrierData);
    const carrierValues = Object.values(carrierData);

    const ctxCarrier = document.getElementById('carrierChart').getContext('2d');
    new Chart(ctxCarrier, {
        type: 'bar',
        data: {
            labels: carrierLabels.length ? carrierLabels : ['No Carrier Data'],
            datasets: [{
                label: 'Shipments',
                data: carrierValues.length ? carrierValues : [0],
                backgroundColor: '#0284c7',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>
@endpush
