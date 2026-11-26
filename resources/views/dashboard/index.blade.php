@extends('layouts.app', ['title' => __('app.dashboard_title')])

@section('content')
<div class="space-y-5">
    <!-- Header banner -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-3 border-b border-slate-200">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">
                {{ __('app.dashboard_title') }}
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                {{ __('app.dashboard_subtitle') }}
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('shipments.create') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium text-xs transition shadow-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>{{ auth()->user()->isCustomer() ? 'Pesan Pengiriman Baru' : __('app.btn_create_shipment') }}</span>
            </a>
            <a href="{{ route('shipments.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white hover:bg-slate-50 text-slate-700 font-medium text-xs transition border border-slate-300 shadow-sm">
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                <span>{{ __('app.nav_shipments') }}</span>
            </a>
        </div>
    </div>

    @if(auth()->user()->isCustomer() && ($metrics['unpaid_count'] ?? 0) > 0)
    <div class="p-3.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <div class="text-xs font-semibold text-slate-900">
                Terdapat {{ $metrics['unpaid_count'] }} pesanan menunggu pembayaran Anda
            </div>
            <div class="text-xs text-amber-700 mt-0.5">
                Selesaikan pembayaran agar pesanan dapat segera diproses oleh operator logistik.
            </div>
        </div>
        <div class="flex flex-wrap gap-2">
            @foreach($metrics['unpaid_shipments'] as $unpaid)
            <a href="{{ route('shipments.show', $unpaid->id) }}" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-white border border-amber-300 hover:border-amber-500 text-amber-900 text-xs font-mono transition shadow-sm">
                <span>{{ $unpaid->shipment_number }}</span>
                <span class="text-slate-800 font-sans">({{ $unpaid->formatted_total_cost }})</span>
                <span class="text-blue-600 font-sans">&rarr; Bayar</span>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    @if(auth()->user()->isOperator() && ($metrics['paid_pending_dispatch'] ?? 0) > 0)
    <div class="p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <div class="text-xs font-semibold text-slate-900">
                {{ $metrics['paid_pending_dispatch'] }} Pesanan Lunas Siap Diberangkatkan Operator
            </div>
            <div class="text-xs text-emerald-700 mt-0.5">
                Pelanggan telah melunasi pembayaran. Segera jadwalkan keberangkatan armada.
            </div>
        </div>
        <a href="{{ route('shipments.index', ['status' => 'CREATED']) }}" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-medium transition whitespace-nowrap shadow-sm">
            Proses Dispatch &rarr;
        </a>
    </div>
    @endif

    @if(auth()->user()->isAdmin())
    <div class="p-4 rounded-xl bg-white border border-slate-200 shadow-sm space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pb-2 border-b border-slate-200">
            <div>
                <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Ringkasan Sistem Administrator</h2>
                <p class="text-xs text-slate-500">Master platform, akses peran pengguna, dan catatan jejak audit</p>
            </div>
            <a href="{{ route('audit-logs.index') }}" class="px-2.5 py-1 rounded border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-medium transition shadow-sm">
                Lihat Audit Trail &rarr;
            </a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-xs">
            <div class="p-3 rounded-lg bg-slate-50 border border-slate-200">
                <div class="text-slate-500 text-xs">Total Pengguna</div>
                <div class="text-xl font-bold text-slate-900 font-mono mt-0.5">{{ $metrics['admin_metrics']['total_users'] ?? 0 }}</div>
                <div class="text-[11px] text-slate-400">Akun terdaftar</div>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 border border-slate-200">
                <div class="text-slate-500 text-xs">Maskapai &amp; Pelayaran</div>
                <div class="text-xl font-bold text-slate-900 font-mono mt-0.5">{{ $metrics['admin_metrics']['total_carriers'] ?? 0 }}</div>
                <div class="text-[11px] text-slate-400">Armada aktif</div>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 border border-slate-200">
                <div class="text-slate-500 text-xs">Pelabuhan &amp; Bandara</div>
                <div class="text-xl font-bold text-slate-900 font-mono mt-0.5">{{ $metrics['admin_metrics']['total_locations'] ?? 0 }}</div>
                <div class="text-[11px] text-slate-400">Titik lokasi</div>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 border border-slate-200">
                <div class="text-slate-500 text-xs">Pencatatan Audit</div>
                <div class="text-xl font-bold text-emerald-600 font-mono mt-0.5">Aktif</div>
                <div class="text-[11px] text-slate-400">Terekam otomatis</div>
            </div>
        </div>
    </div>
    @endif

    @if((!auth()->user()->isCustomer()) && ($metrics['shipments_by_status']['CREATED'] ?? 0) > 0)
    <div class="p-3.5 rounded-lg bg-blue-50 border border-blue-200 text-blue-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <div class="text-xs font-semibold text-slate-900">
                Terdapat {{ $metrics['shipments_by_status']['CREATED'] }} Pesanan Baru dari Pelanggan Menunggu Konfirmasi!
            </div>
            <div class="text-xs text-blue-700 mt-0.5">
                Pelanggan telah mendaftarkan kargo baru. Tinjau dan konfirmasi status ke BOOKED.
            </div>
        </div>
        <a href="{{ route('shipments.index', ['status' => 'CREATED']) }}" class="px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium transition whitespace-nowrap self-start sm:self-auto shadow-sm">
            Tinjau Pesanan &rarr;
        </a>
    </div>
    @endif

    <!-- Metric KPI Cards -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
        <!-- Total Shipments -->
        <div class="bg-white p-3.5 rounded-xl border border-slate-200 shadow-sm space-y-1 kpi-card cursor-default">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">{{ __('app.kpi_total') }}</div>
            <div class="text-2xl font-bold text-slate-900">{{ $metrics['total_shipments'] }}</div>
            <div class="text-[11px] text-slate-400">Unit kargo</div>
        </div>

        <!-- In Transit -->
        <div class="bg-white p-3.5 rounded-xl border border-slate-200 shadow-sm space-y-1 kpi-card cursor-default">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">{{ __('app.kpi_in_transit') }}</div>
            <div class="text-2xl font-bold text-blue-600">{{ $metrics['in_transit_count'] }}</div>
            <div class="text-[11px] text-slate-400">Dalam perjalanan</div>
        </div>

        <!-- Delivered -->
        <div class="bg-white p-3.5 rounded-xl border border-slate-200 shadow-sm space-y-1 kpi-card cursor-default">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">{{ __('app.kpi_delivered') }}</div>
            <div class="text-2xl font-bold text-emerald-600">{{ $metrics['delivered_count'] }}</div>
            <div class="text-[11px] text-slate-400">Tiba di tujuan</div>
        </div>

        <!-- Delayed -->
        <div class="bg-white p-3.5 rounded-xl border border-slate-200 shadow-sm space-y-1 kpi-card cursor-default">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">{{ __('app.kpi_delayed') }}</div>
            <div class="text-2xl font-bold text-amber-600">{{ $metrics['delayed_count'] }}</div>
            <div class="text-[11px] text-slate-400">Rasio: {{ $metrics['delay_rate'] }}%</div>
        </div>

        <!-- Open Exceptions -->
        <div class="bg-white p-3.5 rounded-xl border border-slate-200 shadow-sm space-y-1 kpi-card cursor-default">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">{{ __('app.kpi_exceptions') }}</div>
            <div class="text-2xl font-bold text-rose-600">{{ $metrics['open_exceptions'] }}</div>
            <div class="text-[11px] text-slate-400">Perlu tindakan</div>
        </div>

        <!-- On-Time Rate KPI -->
        <div class="bg-white p-3.5 rounded-xl border border-slate-200 shadow-sm space-y-1 kpi-card cursor-default">
            <div class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">{{ __('app.kpi_ontime_rate') }}</div>
            <div class="text-2xl font-bold text-indigo-600">{{ $metrics['on_time_rate'] }}%</div>
            <div class="text-[11px] text-slate-400">{{ __('app.target_sla') }}</div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <!-- Status Breakdown Chart -->
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-200">
                <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">{{ __('app.chart_status') }}</h2>
                <span class="text-xs text-slate-400">Status kargo</span>
            </div>
            <div class="h-60 flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <!-- Carrier Breakdown Chart -->
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-200">
                <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">{{ __('app.chart_carrier') }}</h2>
                <span class="text-xs text-slate-400">Alokasi armada</span>
            </div>
            <div class="h-60 flex items-center justify-center">
                <canvas id="carrierChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Shipments & Exceptions Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <!-- Recent Shipments List (2 Columns) -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
            <div class="px-4 py-3 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
                <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">{{ __('app.recent_shipments') }}</h2>
                <a href="{{ route('shipments.index') }}" class="text-xs text-blue-600 hover:underline">{{ __('app.view_all') }} &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 uppercase font-semibold border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-2.5">{{ __('app.col_shipment_no') }}</th>
                            <th class="px-3 py-2.5">{{ __('app.col_route') }}</th>
                            <th class="px-3 py-2.5">{{ __('app.col_status') }}</th>
                            <th class="px-3 py-2.5">{{ __('app.col_delay_risk') }}</th>
                            <th class="px-4 py-2.5 text-right">{{ __('app.col_actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($metrics['recent_shipments'] as $s)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-4 py-3 font-semibold">
                                <a href="{{ route('shipments.show', $s->id) }}" class="text-blue-600 hover:underline font-mono">
                                    {{ $s->shipment_number }}
                                </a>
                                <div class="text-[11px] text-slate-400 font-normal">{{ $s->cargo_type }}</div>
                            </td>
                            <td class="px-3 py-3">
                                <span class="font-medium text-slate-900">{{ $s->carrier->name ?? '-' }}</span>
                                <div class="text-[11px] text-slate-400 flex items-center gap-1 mt-0.5">
                                    <span>{{ $s->origin->city ?? 'Origin' }}</span>
                                    <span>&rarr;</span>
                                    <span>{{ $s->destination->city ?? 'Dest' }}</span>
                                </div>
                            </td>
                            <td class="px-3 py-3">
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold uppercase
                                    @if($s->current_status === 'DELIVERED') bg-emerald-50 text-emerald-700 border border-emerald-200
                                    @elseif($s->current_status === 'IN_TRANSIT') bg-blue-50 text-blue-700 border border-blue-200
                                    @elseif($s->current_status === 'PICKED_UP') bg-indigo-50 text-indigo-700 border border-indigo-200
                                    @elseif($s->current_status === 'BOOKED') bg-sky-50 text-sky-700 border border-sky-200
                                    @elseif($s->current_status === 'CANCELLED') bg-rose-50 text-rose-700 border border-rose-200
                                    @else bg-slate-100 text-slate-700 @endif">
                                    {{ __('app.status_' . strtolower($s->current_status)) ?? str_replace('_', ' ', $s->current_status) }}
                                </span>
                            </td>
                            <td class="px-3 py-3 font-mono">
                                @if($s->delay_status === 'DELAYED')
                                <span class="text-[11px] font-semibold text-rose-600">
                                    +{{ round($s->delay_duration_minutes / 60, 1) }} jam ({{ $s->delay_severity }})
                                </span>
                                @elseif($s->delay_status === 'EARLY')
                                <span class="text-blue-600 text-[11px] font-semibold">{{ __('app.ahead_schedule') }}</span>
                                @else
                                <span class="text-emerald-700 text-[11px] font-semibold">{{ __('app.on_schedule') }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('shipments.show', $s->id) }}" class="text-blue-600 hover:text-blue-700 font-semibold text-xs transition">
                                    {{ __('app.btn_track') }} &rarr;
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-slate-400">Belum ada pengiriman kargo terdaftar.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Active Critical Exceptions (1 Column) -->
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden flex flex-col shadow-sm">
            <div class="px-4 py-3 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
                <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">{{ __('app.active_exceptions') }}</h2>
                <a href="{{ route('exceptions.index') }}" class="text-xs text-rose-600 hover:underline">{{ __('app.view_all') }} &rarr;</a>
            </div>
            <div class="p-3.5 space-y-2.5 flex-1 overflow-y-auto">
                @forelse($metrics['active_exceptions'] as $exc)
                <div class="p-3 rounded-lg border border-slate-200 bg-slate-50 text-xs space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="font-semibold text-slate-900">{{ str_replace('_', ' ', $exc->exception_type) }}</span>
                        <span class="px-1.5 py-0.5 rounded text-[10px] font-semibold uppercase
                            {{ $exc->severity === 'HIGH' ? 'bg-rose-100 text-rose-800 border border-rose-200' : ($exc->severity === 'CRITICAL' ? 'bg-purple-100 text-purple-800 border border-purple-200' : 'bg-amber-100 text-amber-800 border border-amber-200') }}">
                            {{ $exc->severity }}
                        </span>
                    </div>
                    <div class="text-slate-600 text-xs line-clamp-2">
                        {{ $exc->description }}
                    </div>
                    <div class="pt-1 flex items-center justify-between text-xs text-slate-400 border-t border-slate-200">
                        <span>Resi: <a href="{{ route('shipments.show', $exc->shipment_id) }}" class="text-blue-600 font-mono">{{ $exc->shipment->shipment_number ?? '-' }}</a></span>
                        <span>{{ $exc->detected_at->diffForHumans() }}</span>
                    </div>
                </div>
                @empty
                <div class="text-center py-6 text-slate-400 text-xs">
                    {{ __('app.no_active_exceptions') }}
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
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
                    '#64748b', // CREATED
                    '#38bdf8', // BOOKED
                    '#818cf8', // PICKED_UP
                    '#0284c7', // IN_TRANSIT
                    '#10b981', // DELIVERED
                    '#f43f5e', // CANCELLED
                ],
                borderWidth: 2,
                borderColor: '#020617'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { boxWidth: 12, color: '#94a3b8', font: { size: 11 } }
                }
            }
        }
    });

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
                backgroundColor: '#0ea5e9',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: { ticks: { color: '#94a3b8' }, grid: { display: false } },
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0, color: '#94a3b8' },
                    grid: { color: 'rgba(51, 65, 85, 0.3)' }
                }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>
@endpush
