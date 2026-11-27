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
            @if(auth()->user()->isCustomer())
            <a href="{{ route('shipments.create') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium text-xs transition shadow-sm">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>{{ __('app.btn_order_shipment_new') }}</span>
            </a>
            @endif
            <a href="{{ route('shipments.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white hover:bg-slate-50 text-slate-700 font-medium text-xs transition border border-slate-300 shadow-sm">
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                <span>{{ __('app.nav_shipments') }}</span>
            </a>
        </div>
    </div>

    @if(auth()->user()->isRegionalOperator())
    <!-- Regional Scope Banner -->
    <div class="bg-gradient-to-r from-red-950/50 via-[#180f14] to-slate-900 border border-red-900/40 rounded-xl p-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 text-xs text-rose-200 shadow-lg">
        <div class="flex items-center gap-2.5">
            <span class="w-8 h-8 rounded-lg bg-gradient-to-br from-red-600 to-rose-800 text-white flex items-center justify-center font-bold text-base flex-shrink-0 shadow-md ring-1 ring-red-500/40">🇲🇾</span>
            <div>
                <span class="font-bold text-white">Portal Wilayah: Agen Destinasi Malaysia (Port Klang &amp; KLIA)</span>
                <p class="text-[11px] text-rose-300/80">Menampilkan khusus kargo masuk &amp; keluar wilayah Malaysia untuk inspeksi kepabeanan, bongkar muat pelabuhan, dan konfirmasi serah terima barang.</p>
            </div>
        </div>
        <span class="px-2.5 py-1 rounded-full bg-red-950 text-rose-300 font-semibold text-[11px] whitespace-nowrap self-start sm:self-auto border border-red-800/50">Cakupan Wilayah Aktif: Malaysia</span>
    </div>
    @endif

    <!-- Date Range Filter Toolbar -->
    <div class="bg-white p-3 rounded-xl border border-slate-200 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-700 mr-1">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>{{ __('app.period_label') }}</span>
            </span>

            <a href="{{ route('dashboard', ['period' => 'all']) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-medium transition {{ ($period ?? 'all') === 'all' ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                {{ __('app.period_all_time') }}
            </a>
            <a href="{{ route('dashboard', ['period' => 'today']) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-medium transition {{ ($period ?? '') === 'today' ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                {{ __('app.period_today') }}
            </a>
            <a href="{{ route('dashboard', ['period' => 'week']) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-medium transition {{ ($period ?? '') === 'week' ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                {{ __('app.period_week') }}
            </a>
            <a href="{{ route('dashboard', ['period' => 'month']) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-medium transition {{ ($period ?? '') === 'month' ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                {{ __('app.period_month') }}
            </a>
        </div>

        <!-- Custom Date Range Form -->
        <form method="GET" action="{{ route('dashboard') }}" class="flex flex-wrap items-center gap-2">
            <input type="hidden" name="period" value="custom">
            <div class="flex items-center gap-1.5">
                <span class="text-xs text-slate-500">{{ __('app.filter_from') }}</span>
                <input type="date" name="start_date" value="{{ $startDate ?? '' }}"
                       class="px-2.5 py-1 text-xs border border-slate-300 rounded-lg focus:ring-1 focus:ring-blue-500 bg-white text-slate-800 focus:outline-none">
            </div>
            <div class="flex items-center gap-1.5">
                <span class="text-xs text-slate-500">{{ __('app.filter_to') }}</span>
                <input type="date" name="end_date" value="{{ $endDate ?? '' }}"
                       class="px-2.5 py-1 text-xs border border-slate-300 rounded-lg focus:ring-1 focus:ring-blue-500 bg-white text-slate-800 focus:outline-none">
            </div>
            <button type="submit" class="px-3 py-1 text-xs rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium transition shadow-sm">
                {{ __('app.btn_filter_apply') }}
            </button>
            @if(($period ?? 'all') !== 'all')
            <a href="{{ route('dashboard') }}" class="px-2.5 py-1 text-xs rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 font-medium transition border border-slate-200" title="{{ __('app.btn_filter_reset') }}">
                {{ __('app.btn_filter_reset') }}
            </a>
            @endif
        </form>
    </div>

    @if(($period ?? 'all') !== 'all')
    <div class="px-3 py-2 rounded-lg bg-blue-50 border border-blue-200 text-blue-800 text-xs flex items-center justify-between">
        <div class="flex items-center gap-2">
            <span class="font-medium">{{ __('app.period_active_desc') }}</span>
            <span class="font-semibold bg-blue-100 px-2 py-0.5 rounded text-blue-900 font-mono">
                @if($period === 'today')
                    {{ __('app.period_today') }}
                @elseif($period === 'week')
                    {{ __('app.period_week') }}
                @elseif($period === 'month')
                    {{ __('app.period_month') }}
                @elseif($period === 'custom')
                    {{ $metrics['range_start'] ?? ($startDate ?: '...') }} &rarr; {{ $metrics['range_end'] ?? ($endDate ?: '...') }}
                @endif
            </span>
        </div>
        <a href="{{ route('dashboard') }}" class="text-blue-600 hover:text-blue-800 underline font-medium">
            &times; {{ __('app.btn_filter_reset') }}
        </a>
    </div>
    @endif

    @if(auth()->user()->isCustomer() && ($metrics['unpaid_count'] ?? 0) > 0)
    <div class="p-3.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <div class="text-xs font-semibold text-slate-900">
                {{ __('app.alert_unpaid_count', ['count' => $metrics['unpaid_count']]) }}
            </div>
            <div class="text-xs text-amber-700 mt-0.5">
                {{ __('app.alert_unpaid_desc') }}
            </div>
        </div>
        <div class="flex flex-wrap gap-2">
            @foreach($metrics['unpaid_shipments'] as $unpaid)
            <a href="{{ route('shipments.show', $unpaid->id) }}" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-white border border-amber-300 hover:border-amber-500 text-amber-900 text-xs font-mono transition shadow-sm">
                <span>{{ $unpaid->shipment_number }}</span>
                <span class="text-slate-800 font-sans">({{ $unpaid->formatted_total_cost }})</span>
                <span class="text-blue-600 font-sans">&rarr; {{ __('app.btn_pay') }}</span>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    @if(auth()->user()->isOperator() && ($metrics['paid_pending_dispatch'] ?? 0) > 0)
    <div class="p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <div class="text-xs font-semibold text-slate-900">
                {{ __('app.alert_paid_dispatch_count', ['count' => $metrics['paid_pending_dispatch']]) }}
            </div>
            <div class="text-xs text-emerald-700 mt-0.5">
                {{ __('app.alert_paid_dispatch_desc') }}
            </div>
        </div>
        <a href="{{ route('shipments.index', ['status' => 'CREATED']) }}" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-medium transition whitespace-nowrap shadow-sm">
            {!! __('app.btn_process_dispatch') !!}
        </a>
    </div>
    @endif

    @if(auth()->user()->isAdmin())
    <div class="p-4 rounded-xl bg-white border border-slate-200 shadow-sm space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pb-2 border-b border-slate-200">
            <div>
                <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">{{ __('app.admin_summary_title') }}</h2>
                <p class="text-xs text-slate-500">{{ __('app.admin_summary_desc') }}</p>
            </div>
            <a href="{{ route('audit-logs.index') }}" class="px-2.5 py-1 rounded border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-medium transition shadow-sm">
                {!! __('app.btn_view_audit_trail') !!}
            </a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-xs">
            <div class="p-3 rounded-lg bg-slate-50 border border-slate-200">
                <div class="text-slate-500 text-xs">{{ __('app.total_users') }}</div>
                <div class="text-xl font-bold text-slate-900 font-mono mt-0.5">{{ $metrics['admin_metrics']['total_users'] ?? 0 }}</div>
                <div class="text-[11px] text-slate-400">{{ __('app.registered_accounts') }}</div>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 border border-slate-200">
                <div class="text-slate-500 text-xs">{{ __('app.carriers_airlines') }}</div>
                <div class="text-xl font-bold text-slate-900 font-mono mt-0.5">{{ $metrics['admin_metrics']['total_carriers'] ?? 0 }}</div>
                <div class="text-[11px] text-slate-400">{{ __('app.active_fleet') }}</div>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 border border-slate-200">
                <div class="text-slate-500 text-xs">{{ __('app.ports_airports') }}</div>
                <div class="text-xl font-bold text-slate-900 font-mono mt-0.5">{{ $metrics['admin_metrics']['total_locations'] ?? 0 }}</div>
                <div class="text-[11px] text-slate-400">{{ __('app.location_points') }}</div>
            </div>
            <div class="p-3 rounded-lg bg-slate-50 border border-slate-200">
                <div class="text-slate-500 text-xs">{{ __('app.audit_logging') }}</div>
                <div class="text-xl font-bold text-emerald-600 font-mono mt-0.5">{{ __('app.audit_active') }}</div>
                <div class="text-[11px] text-slate-400">{{ __('app.recorded_automatically') }}</div>
            </div>
        </div>
    </div>
    @endif

    @if((!auth()->user()->isCustomer()) && ($metrics['shipments_by_status']['CREATED'] ?? 0) > 0)
    <div class="p-3.5 rounded-lg bg-blue-50 border border-blue-200 text-blue-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <div class="text-xs font-semibold text-slate-900">
                {{ __('app.alert_created_orders', ['count' => $metrics['shipments_by_status']['CREATED']]) }}
            </div>
            <div class="text-xs text-blue-700 mt-0.5">
                {{ __('app.alert_created_orders_desc') }}
            </div>
        </div>
        <a href="{{ route('shipments.index', ['status' => 'CREATED']) }}" class="px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium transition whitespace-nowrap self-start sm:self-auto shadow-sm">
            {!! __('app.btn_review_orders') !!}
        </a>
    </div>
    @endif

    <!-- Metric KPI Cards -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
        <!-- Total Shipments -->
        <div class="bg-[#0e1017] p-3.5 rounded-xl border border-slate-800/80 border-t-2 border-t-red-600 shadow-sm space-y-1 kpi-card cursor-default">
            <div class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">{{ __('app.kpi_total') }}</div>
            <div class="text-2xl font-extrabold text-white">{{ $metrics['total_shipments'] }}</div>
            <div class="text-[11px] text-slate-500">{{ __('app.kpi_unit_cargo') }}</div>
        </div>

        <!-- In Transit -->
        <div class="bg-[#0e1017] p-3.5 rounded-xl border border-slate-800/80 border-t-2 border-t-rose-500 shadow-sm space-y-1 kpi-card cursor-default">
            <div class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">{{ __('app.kpi_in_transit') }}</div>
            <div class="text-2xl font-extrabold text-rose-400">{{ $metrics['in_transit_count'] }}</div>
            <div class="text-[11px] text-slate-500">{{ __('app.kpi_in_transit_sub') }}</div>
        </div>

        <!-- Delivered -->
        <div class="bg-[#0e1017] p-3.5 rounded-xl border border-slate-800/80 border-t-2 border-t-emerald-500 shadow-sm space-y-1 kpi-card cursor-default">
            <div class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">{{ __('app.kpi_delivered') }}</div>
            <div class="text-2xl font-extrabold text-emerald-400">{{ $metrics['delivered_count'] }}</div>
            <div class="text-[11px] text-slate-500">{{ __('app.kpi_delivered_sub') }}</div>
        </div>

        <!-- Delayed -->
        <div class="bg-[#0e1017] p-3.5 rounded-xl border border-slate-800/80 border-t-2 border-t-amber-500 shadow-sm space-y-1 kpi-card cursor-default">
            <div class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">{{ __('app.kpi_delayed') }}</div>
            <div class="text-2xl font-extrabold text-amber-400">{{ $metrics['delayed_count'] }}</div>
            <div class="text-[11px] text-slate-500">{{ __('app.kpi_ratio') }} {{ $metrics['delay_rate'] }}%</div>
        </div>

        <!-- Open Exceptions -->
        <div class="bg-[#0e1017] p-3.5 rounded-xl border border-slate-800/80 border-t-2 border-t-red-500 shadow-sm space-y-1 kpi-card cursor-default">
            <div class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">{{ __('app.kpi_exceptions') }}</div>
            <div class="text-2xl font-extrabold text-red-400">{{ $metrics['open_exceptions'] }}</div>
            <div class="text-[11px] text-slate-500">{{ __('app.kpi_action_needed') }}</div>
        </div>

        <!-- On-Time Rate KPI -->
        <div class="bg-[#0e1017] p-3.5 rounded-xl border border-slate-800/80 border-t-2 border-t-rose-400 shadow-sm space-y-1 kpi-card cursor-default">
            <div class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">{{ __('app.kpi_ontime_rate') }}</div>
            <div class="text-2xl font-extrabold text-white">{{ $metrics['on_time_rate'] }}%</div>
            <div class="text-[11px] text-slate-500">{{ __('app.target_sla') }}</div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <!-- Status Breakdown Chart -->
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-200">
                <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">{{ __('app.chart_status') }}</h2>
                <span class="text-xs text-slate-400">{{ __('app.chart_cargo_status') }}</span>
            </div>
            <div class="h-60 flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <!-- Carrier Breakdown Chart -->
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-200">
                <h2 class="text-xs font-bold text-slate-900 uppercase tracking-wider">{{ __('app.chart_carrier') }}</h2>
                <span class="text-xs text-slate-400">{{ __('app.chart_fleet_allocation') }}</span>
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
                                    +{{ round($s->delay_duration_minutes / 60, 1) }} {{ __('app.hours_abbr') }} ({{ $s->delay_severity }})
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
                            <td colspan="5" class="px-4 py-6 text-center text-slate-400">{{ __('app.no_shipments_registered') }}</td>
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
                        <span>{{ __('app.receipt_abbr') }} <a href="{{ route('shipments.show', $exc->shipment_id) }}" class="text-blue-600 font-mono">{{ $exc->shipment->shipment_number ?? '-' }}</a></span>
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
                    '#475569', // CREATED
                    '#f43f5e', // BOOKED
                    '#fb7185', // PICKED_UP
                    '#e11d48', // IN_TRANSIT
                    '#10b981', // DELIVERED
                    '#991b1b', // CANCELLED
                ],
                borderWidth: 2,
                borderColor: '#0e1017'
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
                backgroundColor: '#e11d48',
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
                    grid: { color: 'rgba(225, 29, 72, 0.12)' }
                }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });
</script>
@endpush
