@extends('layouts.app', ['title' => __('app.dashboard_title')])

@section('content')
<div class="space-y-6">
    <!-- Header banner -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-white/[0.08]">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-white tracking-tight flex items-center gap-2">
                <span>{{ __('app.dashboard_title') }}</span>
            </h1>
            <p class="text-xs text-slate-400 mt-0.5">
                {{ __('app.dashboard_subtitle') }}
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('shipments.create') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-white text-slate-900 font-semibold text-xs shadow-sm transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>{{ auth()->user()->isCustomer() ? 'Pesan Pengiriman Baru' : __('app.btn_create_shipment') }}</span>
            </a>
            <a href="{{ route('shipments.index') }}" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl glass-panel text-slate-300 hover:text-white font-medium text-xs shadow-sm transition">
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                <span>{{ __('app.nav_shipments') }}</span>
            </a>
        </div>
    </div>

    @if(auth()->user()->isCustomer() && ($metrics['unpaid_count'] ?? 0) > 0)
    <div class="p-4 rounded-xl glass-panel border border-amber-500/30 bg-slate-900/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-sm">
        <div class="flex items-center gap-3">
            <span class="w-9 h-9 rounded-lg bg-amber-500/10 border border-amber-500/20 text-amber-300 flex items-center justify-center text-lg flex-shrink-0">
                💳
            </span>
            <div>
                <div class="text-xs font-bold text-white flex items-center gap-2">
                    <span>Terdapat {{ $metrics['unpaid_count'] }} Pesanan Menunggu Pembayaran</span>
                    <span class="px-2 py-0.5 rounded text-[9px] font-semibold bg-amber-500/20 text-amber-300 border border-amber-500/30">Perlu Pembayaran</span>
                </div>
                <div class="text-[11px] text-slate-400 mt-0.5">
                    Selesaikan pembayaran agar pesanan diteruskan ke Operator Logistik untuk keberangkatan.
                </div>
            </div>
        </div>
        <div class="flex flex-wrap gap-2">
            @foreach($metrics['unpaid_shipments'] as $unpaid)
            <a href="{{ route('shipments.show', $unpaid->id) }}" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-950 border border-amber-500/30 hover:border-amber-400 text-amber-300 text-xs font-mono font-medium transition">
                <span>{{ $unpaid->shipment_number }}</span>
                <span class="text-white font-sans font-semibold">({{ $unpaid->formatted_total_cost }})</span>
                <span class="text-sky-400">&rarr; Bayar</span>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    @if(auth()->user()->isOperator() && ($metrics['paid_pending_dispatch'] ?? 0) > 0)
    <div class="p-4 rounded-xl glass-panel border border-emerald-500/30 bg-slate-900/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-sm">
        <div class="flex items-center gap-3">
            <span class="w-9 h-9 rounded-lg bg-emerald-500/10 border border-emerald-500/20 text-emerald-300 flex items-center justify-center text-base flex-shrink-0">
                ⚡
            </span>
            <div>
                <div class="text-xs font-bold text-white flex items-center gap-2">
                    <span>{{ $metrics['paid_pending_dispatch'] }} Pesanan Lunas Siap Diberangkatkan Operator</span>
                    <span class="px-2 py-0.5 rounded text-[9px] font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">Siap Dispatch</span>
                </div>
                <div class="text-[11px] text-slate-400 mt-0.5">
                    Pelanggan telah melunasi pembayaran. Segera jadwalkan keberangkatan armada.
                </div>
            </div>
        </div>
        <a href="{{ route('shipments.index', ['status' => 'CREATED']) }}" class="px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold transition shadow-sm whitespace-nowrap flex items-center gap-1.5">
            <span>Proses Dispatch &rarr;</span>
        </a>
    </div>
    @endif

    @if(auth()->user()->isAdmin())
    <div class="p-4 rounded-xl glass-panel border border-white/[0.08] bg-slate-900/60 shadow-sm space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pb-2.5 border-b border-white/[0.06]">
            <div class="flex items-center gap-2">
                <span class="w-7 h-7 rounded-lg bg-purple-500/10 border border-purple-500/20 text-purple-300 flex items-center justify-center text-sm">🛡️</span>
                <div>
                    <h2 class="text-xs font-bold text-white uppercase tracking-wider">Tata Kelola Sistem Administrator</h2>
                    <p class="text-[10px] text-slate-400">Ringkasan master platform, akses peran, dan catatan jejak audit</p>
                </div>
            </div>
            <a href="{{ route('audit-logs.index') }}" class="px-3 py-1 rounded-lg border border-white/[0.08] bg-slate-950/50 hover:bg-slate-800 text-slate-300 text-xs font-medium transition">
                Audit Trail &rarr;
            </a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-xs">
            <div class="p-3 rounded-lg bg-slate-950/60 border border-white/[0.06]">
                <div class="text-slate-400 text-[10px] uppercase font-semibold">Total Pengguna</div>
                <div class="text-xl font-bold text-white font-mono mt-0.5">{{ $metrics['admin_metrics']['total_users'] ?? 0 }}</div>
                <div class="text-[10px] text-slate-500">Akun terdaftar</div>
            </div>
            <div class="p-3 rounded-lg bg-slate-950/60 border border-white/[0.06]">
                <div class="text-slate-400 text-[10px] uppercase font-semibold">Maskapai & Pelayaran</div>
                <div class="text-xl font-bold text-white font-mono mt-0.5">{{ $metrics['admin_metrics']['total_carriers'] ?? 0 }}</div>
                <div class="text-[10px] text-slate-500">Armada Laut & Udara</div>
            </div>
            <div class="p-3 rounded-lg bg-slate-950/60 border border-white/[0.06]">
                <div class="text-slate-400 text-[10px] uppercase font-semibold">Pelabuhan & Bandara</div>
                <div class="text-xl font-bold text-white font-mono mt-0.5">{{ $metrics['admin_metrics']['total_locations'] ?? 0 }}</div>
                <div class="text-[10px] text-slate-500">Hub Koordinat GIS</div>
            </div>
            <div class="p-3 rounded-lg bg-slate-950/60 border border-white/[0.06]">
                <div class="text-slate-400 text-[10px] uppercase font-semibold">Integritas Audit</div>
                <div class="text-xl font-bold text-emerald-400 font-mono mt-0.5">100% AKTIF</div>
                <div class="text-[10px] text-slate-500">Otomatis & Terenkripsi</div>
            </div>
        </div>
    </div>
    @endif

    @if((!auth()->user()->isCustomer()) && ($metrics['shipments_by_status']['CREATED'] ?? 0) > 0)
    <div class="p-3.5 rounded-xl glass-panel border border-white/[0.08] bg-slate-900/60 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-sm">
        <div class="flex items-center gap-2.5">
            <span class="w-8 h-8 rounded-lg bg-sky-500/10 border border-sky-500/20 text-sky-300 flex items-center justify-center text-sm flex-shrink-0">
                📥
            </span>
            <div>
                <div class="text-xs font-semibold text-white">
                    Terdapat {{ $metrics['shipments_by_status']['CREATED'] }} Pesanan Baru dari Pelanggan Menunggu Konfirmasi!
                </div>
                <div class="text-[11px] text-slate-400">
                    Pelanggan telah mendaftarkan kargo baru. Tinjau dan ubah status ke BOOKED.
                </div>
            </div>
        </div>
        <a href="{{ route('shipments.index', ['status' => 'CREATED']) }}" class="px-3 py-1.5 rounded-lg border border-white/[0.08] bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-medium transition whitespace-nowrap self-start sm:self-auto">
            Tinjau Pesanan &rarr;
        </a>
    </div>
    @endif

    <!-- Metric KPI Cards (Clean, Luxurious, Refined) -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
        <!-- Total Shipments -->
        <div class="glass-panel p-3.5 rounded-xl border border-white/[0.07] hover:border-white/[0.14] transition space-y-1">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-[11px] font-medium uppercase tracking-wider">{{ __('app.kpi_total') }}</span>
                <span class="text-slate-500 text-xs">📦</span>
            </div>
            <div class="text-2xl font-bold text-white font-mono">{{ $metrics['total_shipments'] }}</div>
            <div class="text-[10px] text-slate-500">Unit kargo terpantau</div>
        </div>

        <!-- In Transit -->
        <div class="glass-panel p-3.5 rounded-xl border border-white/[0.07] hover:border-white/[0.14] transition space-y-1">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-[11px] font-medium uppercase tracking-wider">{{ __('app.kpi_in_transit') }}</span>
                <span class="text-sky-400 text-xs">🚀</span>
            </div>
            <div class="text-2xl font-bold text-sky-400 font-mono">{{ $metrics['in_transit_count'] }}</div>
            <div class="text-[10px] text-slate-500">Dalam rute perjalanan</div>
        </div>

        <!-- Delivered -->
        <div class="glass-panel p-3.5 rounded-xl border border-white/[0.07] hover:border-white/[0.14] transition space-y-1">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-[11px] font-medium uppercase tracking-wider">{{ __('app.kpi_delivered') }}</span>
                <span class="text-emerald-400 text-xs">✓</span>
            </div>
            <div class="text-2xl font-bold text-emerald-400 font-mono">{{ $metrics['delivered_count'] }}</div>
            <div class="text-[10px] text-slate-500">Tiba di tujuan</div>
        </div>

        <!-- Delayed -->
        <div class="glass-panel p-3.5 rounded-xl border border-white/[0.07] hover:border-white/[0.14] transition space-y-1">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-[11px] font-medium uppercase tracking-wider">{{ __('app.kpi_delayed') }}</span>
                <span class="text-amber-400 text-xs">⏳</span>
            </div>
            <div class="text-2xl font-bold text-amber-400 font-mono">{{ $metrics['delayed_count'] }}</div>
            <div class="text-[10px] text-slate-500">Rasio: {{ $metrics['delay_rate'] }}%</div>
        </div>

        <!-- Open Exceptions -->
        <div class="glass-panel p-3.5 rounded-xl border border-white/[0.07] hover:border-white/[0.14] transition space-y-1">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-[11px] font-medium uppercase tracking-wider">{{ __('app.kpi_exceptions') }}</span>
                <span class="text-rose-400 text-xs">⚠️</span>
            </div>
            <div class="text-2xl font-bold text-rose-400 font-mono">{{ $metrics['open_exceptions'] }}</div>
            <div class="text-[10px] text-slate-500">Perlu tindakan</div>
        </div>

        <!-- On-Time Rate KPI -->
        <div class="glass-panel p-3.5 rounded-xl border border-white/[0.07] hover:border-white/[0.14] transition space-y-1">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-[11px] font-medium uppercase tracking-wider">{{ __('app.kpi_ontime_rate') }}</span>
                <span class="text-indigo-400 text-xs">📈</span>
            </div>
            <div class="text-2xl font-bold text-indigo-300 font-mono">{{ $metrics['on_time_rate'] }}%</div>
            <div class="text-[10px] text-slate-500">{{ __('app.target_sla') }}</div>
        </div>
    </div>

    <!-- Charts Section (Slide 10 & 14) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Status Breakdown Chart -->
        <div class="glass-panel p-6 rounded-2xl shadow-xl border border-slate-800">
            <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-800">
                <h2 class="text-xs font-black text-white uppercase tracking-wider">{{ __('app.chart_status') }}</h2>
                <span class="text-[10px] text-slate-400 font-mono">Telemetri status kargo real-time</span>
            </div>
            <div class="h-64 flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <!-- Carrier Breakdown Chart -->
        <div class="glass-panel p-6 rounded-2xl shadow-xl border border-slate-800">
            <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-800">
                <h2 class="text-xs font-black text-white uppercase tracking-wider">{{ __('app.chart_carrier') }}</h2>
                <span class="text-[10px] text-slate-400 font-mono">Alokasi volume armada</span>
            </div>
            <div class="h-64 flex items-center justify-center">
                <canvas id="carrierChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Shipments & Exceptions Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Shipments List (2 Columns) -->
        <div class="lg:col-span-2 glass-panel rounded-2xl border border-slate-800 shadow-xl overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-800 flex items-center justify-between bg-slate-900/60">
                <h2 class="text-xs font-black text-white uppercase tracking-wider">{{ __('app.recent_shipments') }}</h2>
                <a href="{{ route('shipments.index') }}" class="text-xs font-bold text-sky-400 hover:text-sky-300">{{ __('app.view_all') }} &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-900 text-slate-400 uppercase font-semibold border-b border-slate-800">
                        <tr>
                            <th class="px-5 py-3">{{ __('app.col_shipment_no') }}</th>
                            <th class="px-4 py-3">{{ __('app.col_route') }}</th>
                            <th class="px-4 py-3">{{ __('app.col_status') }}</th>
                            <th class="px-4 py-3">{{ __('app.col_delay_risk') }}</th>
                            <th class="px-5 py-3 text-right">{{ __('app.col_actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800 text-slate-300">
                        @forelse($metrics['recent_shipments'] as $s)
                        <tr class="hover:bg-slate-900/40 transition">
                            <td class="px-5 py-3.5 font-bold">
                                <a href="{{ route('shipments.show', $s->id) }}" class="text-sky-400 hover:underline font-mono">
                                    {{ $s->shipment_number }}
                                </a>
                                <div class="text-[10px] text-slate-400 font-normal">{{ $s->cargo_type }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="font-bold text-white">{{ $s->carrier->name ?? '-' }}</span>
                                <div class="text-[11px] text-slate-400 flex items-center gap-1 mt-0.5">
                                    <span>{{ $s->origin->city ?? 'Origin' }}</span>
                                    <span>&rarr;</span>
                                    <span>{{ $s->destination->city ?? 'Dest' }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase
                                    @if($s->current_status === 'DELIVERED') bg-emerald-500/20 text-emerald-300 border border-emerald-500/40
                                    @elseif($s->current_status === 'IN_TRANSIT') bg-sky-500/20 text-sky-300 border border-sky-500/40
                                    @elseif($s->current_status === 'PICKED_UP') bg-indigo-500/20 text-indigo-300 border border-indigo-500/40
                                    @elseif($s->current_status === 'BOOKED') bg-blue-500/20 text-blue-300 border border-blue-500/40
                                    @elseif($s->current_status === 'CANCELLED') bg-rose-500/20 text-rose-300 border border-rose-500/40
                                    @else bg-slate-800 text-slate-300 @endif">
                                    {{ __('app.status_' . strtolower($s->current_status)) ?? str_replace('_', ' ', $s->current_status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 font-mono">
                                @if($s->delay_status === 'DELAYED')
                                <span class="inline-flex items-center gap-1.5 text-[11px] font-bold text-rose-400">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span>
                                    +{{ round($s->delay_duration_minutes / 60, 1) }} jam ({{ $s->delay_severity }})
                                </span>
                                @elseif($s->delay_status === 'EARLY')
                                <span class="text-sky-400 text-[11px] font-bold">{{ __('app.ahead_schedule') }}</span>
                                @else
                                <span class="text-emerald-400 text-[11px] font-bold">{{ __('app.on_schedule') }}</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('shipments.show', $s->id) }}" class="inline-flex items-center gap-1 text-sky-400 hover:text-sky-300 font-bold text-xs transition">
                                    {{ __('app.btn_track') }} &rarr;
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-5 py-6 text-center text-slate-400">Belum ada pengiriman kargo terdaftar.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Active Critical Exceptions (1 Column) -->
        <div class="glass-panel rounded-2xl border border-slate-800 shadow-xl overflow-hidden flex flex-col">
            <div class="px-5 py-4 border-b border-slate-800 flex items-center justify-between bg-rose-950/20">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
                    <h2 class="text-xs font-black text-rose-300 uppercase tracking-wider">{{ __('app.active_exceptions') }}</h2>
                </div>
                <a href="{{ route('exceptions.index') }}" class="text-xs font-bold text-rose-400 hover:underline">{{ __('app.view_all') }} &rarr;</a>
            </div>
            <div class="p-4 space-y-3 flex-1 overflow-y-auto">
                @forelse($metrics['active_exceptions'] as $exc)
                <div class="p-3.5 rounded-xl border border-rose-500/30 bg-rose-950/20 text-xs space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="font-extrabold text-white">{{ str_replace('_', ' ', $exc->exception_type) }}</span>
                        <span class="px-1.5 py-0.5 rounded text-[9px] font-black uppercase
                            {{ $exc->severity === 'HIGH' ? 'bg-rose-500/30 text-rose-300 border border-rose-500/40' : ($exc->severity === 'CRITICAL' ? 'bg-purple-500/30 text-purple-300 border border-purple-500/40' : 'bg-amber-500/30 text-amber-300 border border-amber-500/40') }}">
                            {{ $exc->severity }}
                        </span>
                    </div>
                    <div class="text-slate-400 text-[11px] line-clamp-2 leading-relaxed">
                        {{ $exc->description }}
                    </div>
                    <div class="pt-1.5 flex items-center justify-between text-[10px] text-slate-500 border-t border-slate-800">
                        <span>Resi: <a href="{{ route('shipments.show', $exc->shipment_id) }}" class="text-sky-400 font-mono font-bold">{{ $exc->shipment->shipment_number ?? '-' }}</a></span>
                        <span>{{ $exc->detected_at->diffForHumans() }}</span>
                    </div>
                </div>
                @empty
                <div class="text-center py-8 text-slate-500 text-xs">
                    <svg class="w-8 h-8 mx-auto text-emerald-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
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
