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
            <a href="{{ route('shipments.create') }}" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium text-xs transition shadow-sm">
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

    <!-- Real-Time Interactive Fleet & Consignment Tracking Map -->
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
        <!-- Map Header Toolbar -->
        <div class="px-5 py-4 border-b border-slate-100 bg-gradient-to-r from-slate-50 via-white to-rose-50/30 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div class="flex items-start sm:items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-rose-500 to-red-600 text-white flex items-center justify-center font-bold text-lg shadow-md shadow-rose-500/20 flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-sm font-bold text-slate-900 tracking-tight">
                            @if(auth()->user()->isCustomer())
                                {{ __('app.dashboard_map_title_customer') }}
                            @else
                                {{ __('app.dashboard_map_title_admin') }}
                            @endif
                        </h2>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1 animate-pulse"></span>
                            LIVE RADAR
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">
                        @if(auth()->user()->isCustomer())
                            {{ __('app.dashboard_map_desc_customer') }}
                        @else
                            {{ __('app.dashboard_map_desc_admin') }}
                        @endif
                    </p>
                </div>
            </div>

            <!-- Fleet Stats, Mode Filters & Layer Controls -->
            <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                @php
                    $vesselCount = collect($metrics['map_shipments'] ?? [])->filter(fn($s) => strtoupper($s['transport_mode'] ?? '') === 'SEA')->count();
                    $planeCount = collect($metrics['map_shipments'] ?? [])->filter(fn($s) => strtoupper($s['transport_mode'] ?? '') === 'AIR')->count();
                @endphp

                <!-- Fleet Counters Badge -->
                <div class="flex items-center gap-2 bg-slate-100/90 px-3 py-1.5 rounded-lg border border-slate-200/80 text-xs font-semibold text-slate-700">
                    <span class="flex items-center gap-1 cursor-pointer hover:text-rose-600 transition" onclick="filterDashboardMap('SEA')" title="Klik untuk fokus ke armada kapal laut">
                        <span>🚢</span>
                        <span class="text-slate-900 font-bold">{{ $vesselCount }}</span>
                        <span class="text-[11px] text-slate-500 hidden sm:inline">{{ __('app.map_active_vessels') }}</span>
                    </span>
                    <span class="text-slate-300">|</span>
                    <span class="flex items-center gap-1 cursor-pointer hover:text-sky-600 transition" onclick="filterDashboardMap('AIR')" title="Klik untuk fokus ke pesawat kargo udara">
                        <span>✈️</span>
                        <span class="text-slate-900 font-bold">{{ $planeCount }}</span>
                        <span class="text-[11px] text-slate-500 hidden sm:inline">{{ __('app.map_active_planes') }}</span>
                    </span>
                </div>

                <!-- Mode Filter Buttons (Semua Rute / Jalur Laut / Jalur Udara) -->
                <div class="inline-flex rounded-lg shadow-xs border border-slate-200 p-0.5 bg-slate-100 text-xs font-medium">
                    <button type="button" id="btnFilterAll" onclick="filterDashboardMap('ALL')"
                        class="px-2.5 py-1 rounded-md transition font-semibold bg-rose-600 text-white shadow-xs">
                        {{ __('app.map_filter_all') }}
                    </button>
                    <button type="button" id="btnFilterSea" onclick="filterDashboardMap('SEA')"
                        class="px-2.5 py-1 rounded-md transition text-slate-600 hover:text-slate-900">
                        🚢 {{ __('app.map_filter_sea') }}
                    </button>
                    <button type="button" id="btnFilterAir" onclick="filterDashboardMap('AIR')"
                        class="px-2.5 py-1 rounded-md transition text-slate-600 hover:text-slate-900">
                        ✈️ {{ __('app.map_filter_air') }}
                    </button>
                </div>

                <!-- Layer Switcher (Satellite vs Voyager vs Streets) -->
                <div class="inline-flex rounded-lg shadow-xs border border-slate-200 p-0.5 bg-slate-100 text-xs">
                    <button type="button" id="btnMapSatellite" onclick="switchDashboardTileLayer('satellite')" class="px-2.5 py-1 rounded-md font-semibold transition bg-slate-800 text-white shadow-xs">
                        🛰️ {{ __('app.map_switch_satellite') }}
                    </button>
                    <button type="button" id="btnMapVoyager" onclick="switchDashboardTileLayer('voyager')" class="px-2.5 py-1 rounded-md font-medium transition text-slate-600 hover:text-slate-900">
                        🌍 {{ __('app.map_switch_voyager') }}
                    </button>
                    <button type="button" id="btnMapStreets" onclick="switchDashboardTileLayer('streets')" class="px-2.5 py-1 rounded-md font-medium transition text-slate-600 hover:text-slate-900">
                        🗺️ {{ __('app.map_switch_streets') }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Legend Sub-bar -->
        <div class="px-5 py-2.5 bg-slate-50 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3 text-[11px] text-slate-600">
            <div class="flex flex-wrap items-center gap-3.5">
                <span class="font-semibold text-slate-700 uppercase tracking-wider text-[10px]">Status:</span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 ring-2 ring-emerald-200"></span>
                    <span>{{ __('app.map_legend_normal') }}</span>
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500 ring-2 ring-rose-200"></span>
                    <span>{{ __('app.map_legend_delayed') }}</span>
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 ring-2 ring-amber-200"></span>
                    <span>{{ __('app.map_legend_weather_hold') }}</span>
                </span>

                <span class="text-slate-300 hidden md:inline">|</span>

                <span class="font-semibold text-slate-700 uppercase tracking-wider text-[10px] hidden sm:inline">Rute:</span>
                <span class="inline-flex items-center gap-1.5 cursor-pointer hover:opacity-80 transition" onclick="filterDashboardMap('AIR')">
                    <span class="w-3.5 h-1.5 rounded-full bg-sky-500 ring-1 ring-sky-300"></span>
                    <span class="font-semibold text-sky-800">✈️ {{ __('app.map_legend_air_corridor') }}</span>
                </span>
                <span class="inline-flex items-center gap-1.5 cursor-pointer hover:opacity-80 transition" onclick="filterDashboardMap('SEA')">
                    <span class="w-3.5 h-1.5 rounded-full bg-rose-500 ring-1 ring-rose-300"></span>
                    <span class="font-semibold text-rose-800">🚢 {{ __('app.map_legend_sea_corridor') }}</span>
                </span>
            </div>
            <div class="text-[11px] text-slate-500 italic hidden lg:block">
                Klik ikon armada kargo untuk detail &amp; tautan rute pengiriman langsung
            </div>
        </div>

        <!-- Leaflet Map Container -->
        <div class="relative w-full h-[450px] bg-slate-900">
            <div id="dashboardFleetMap" class="w-full h-full z-0"></div>

            @if(empty($metrics['map_shipments']) || count($metrics['map_shipments']) === 0)
            <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 z-10 pointer-events-none">
                <div class="bg-white/95 rounded-xl px-5 py-4 text-center max-w-sm shadow-xl border border-slate-200">
                    <div class="text-3xl mb-1">🧭</div>
                    <div class="font-bold text-slate-800 text-sm">Belum Ada Kargo Dalam Perjalanan</div>
                    <p class="text-xs text-slate-500 mt-1">Saat ini belum ada armada yang memiliki telemetri GPS aktif pada rentang waktu ini.</p>
                </div>
            </div>
            @endif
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

    // Real-Time Global Fleet Tracking Radar (Leaflet Map with Sea & Air Filtering & Cartographic Atlas)
    let filterDashboardMap = function() {}; // global handler for mode buttons
    let switchDashboardTileLayer = function() {}; // global handler for layer buttons

    (function() {
        const fleetShipments = @json($metrics['map_shipments'] ?? []);
        const mapContainer = document.getElementById('dashboardFleetMap');

        if (!mapContainer || typeof L === 'undefined') return;

        // 1. Satelit Esri (Citra Satelit Bumi Fotorealistik)
        const satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Tiles &copy; Esri &mdash; Source: Esri, i-cubed, USDA, USGS, AEX, GeoEye, Getmapping, Aerogrid, IGN, IGP, UPR-EGP, and the GIS User Community',
            maxZoom: 18
        });

        // 2. Atlas Kartografi Dunia Berwarna (CartoDB Voyager)
        const voyagerLayer = L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
            subdomains: 'abcd',
            maxZoom: 19,
            attribution: '&copy; CartoDB &copy; OpenStreetMap'
        });

        // 3. Peta Jalan & Pelabuhan Global (OpenStreetMap)
        const streetsLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 19
        });

        const map = L.map('dashboardFleetMap', {
            center: [3.1390, 101.6869],
            zoom: 5,
            layers: [satelliteLayer],
            zoomControl: true,
            scrollWheelZoom: true
        });

        let activeTileKey = 'satellite';
        const tileLayers = {
            satellite: satelliteLayer,
            voyager: voyagerLayer,
            streets: streetsLayer
        };

        // Switch Tile Layers (Satelit / Atlas Kartografi / Peta Jalan)
        switchDashboardTileLayer = function(layerKey) {
            if (!tileLayers[layerKey] || activeTileKey === layerKey) return;
            map.removeLayer(tileLayers[activeTileKey]);
            map.addLayer(tileLayers[layerKey]);
            activeTileKey = layerKey;

            const btnSat = document.getElementById('btnMapSatellite');
            const btnVoy = document.getElementById('btnMapVoyager');
            const btnStr = document.getElementById('btnMapStreets');

            const activeBtnClass = 'px-2.5 py-1 rounded-md font-semibold transition bg-slate-800 text-white shadow-xs';
            const inactiveBtnClass = 'px-2.5 py-1 rounded-md font-medium transition text-slate-600 hover:text-slate-900';

            if (btnSat) btnSat.className = (layerKey === 'satellite') ? activeBtnClass : inactiveBtnClass;
            if (btnVoy) btnVoy.className = (layerKey === 'voyager') ? activeBtnClass : inactiveBtnClass;
            if (btnStr) btnStr.className = (layerKey === 'streets') ? activeBtnClass : inactiveBtnClass;
        };

        // Layer groups for filtering
        const seaGroup = L.featureGroup().addTo(map);
        const airGroup = L.featureGroup().addTo(map);

        const allBounds = [];
        const seaBounds = [];
        const airBounds = [];

        fleetShipments.forEach(function(item) {
            if (!item.lat || !item.lng) return;

            const isDelayed = item.delay_status === 'DELAYED';
            const isWeatherHold = item.weather_safety_status === 'DELAY_WEATHER';
            const isAir = (item.transport_mode || '').toUpperCase() === 'AIR';

            let statusColor = '#10b981'; // Emerald
            let badgeStyle = 'background-color:#ecfdf5; color:#047857; border-color:#a7f3d0;';
            let statusLabel = 'Lancar / Sesuai Jadwal';

            if (isDelayed) {
                statusColor = '#f43f5e'; // Rose
                badgeStyle = 'background-color:#fff1f2; color:#be123c; border-color:#fecdd3;';
                statusLabel = 'Terlambat (' + (item.delay_duration_minutes || 0) + ' mnt)';
            } else if (isWeatherHold) {
                statusColor = '#f59e0b'; // Amber
                badgeStyle = 'background-color:#fffbeb; color:#b45309; border-color:#fde68a;';
                statusLabel = 'Ditunda Cuaca';
            }

            const emoji = isAir ? '✈️' : '🚢';
            const targetGroup = isAir ? airGroup : seaGroup;
            const targetBounds = isAir ? airBounds : seaBounds;

            const borderRingColor = isAir ? (isDelayed ? '#f43f5e' : (isWeatherHold ? '#f59e0b' : '#38bdf8')) : statusColor;
            const pingHaloColor = isAir ? '#38bdf8' : statusColor;

            const customIcon = L.divIcon({
                className: 'fleet-marker-icon',
                html: `
                    <div style="position:relative; width:38px; height:38px; display:flex; align-items:center; justify-content:center; cursor:pointer;" title="${isAir ? 'Pesawat Kargo Udara' : 'Kapal Kargo Laut'}: ${item.shipment_number}">
                        <span style="position:absolute; width:100%; height:100%; border-radius:50%; background-color:${pingHaloColor}; opacity:0.45; animation: ping 1.8s cubic-bezier(0, 0, 0.2, 1) infinite;"></span>
                        <span style="position:relative; width:34px; height:34px; border-radius:50%; background:${isAir ? 'rgba(8, 47, 73, 0.92)' : 'rgba(15, 23, 42, 0.92)'}; border:2.5px solid ${borderRingColor}; box-shadow:0 4px 12px rgba(0,0,0,0.5); display:flex; align-items:center; justify-content:center; font-size:17px;">
                            ${emoji}
                        </span>
                    </div>
                `,
                iconSize: [38, 38],
                iconAnchor: [19, 19],
                popupAnchor: [0, -19]
            });

            const marker = L.marker([item.lat, item.lng], { icon: customIcon }).addTo(targetGroup);
            allBounds.push([item.lat, item.lng]);
            targetBounds.push([item.lat, item.lng]);

            // Draw flight or sea corridor lines
            if (item.origin_lat && item.origin_lng && item.dest_lat && item.dest_lng) {
                const routePoints = [
                    [item.origin_lat, item.origin_lng],
                    [item.lat, item.lng],
                    [item.dest_lat, item.dest_lng]
                ];

                if (isAir) {
                    // Air Corridor Glowing Underlay
                    L.polyline(routePoints, {
                        color: '#0284c7',
                        weight: 5,
                        opacity: 0.35
                    }).addTo(targetGroup);

                    // Air Flight Path Dash Line
                    L.polyline(routePoints, {
                        color: '#38bdf8',
                        weight: 2.5,
                        opacity: 0.95,
                        dashArray: '8, 8'
                    }).addTo(targetGroup);

                    // Origin Airport Pin
                    L.circleMarker([item.origin_lat, item.origin_lng], {
                        radius: 5,
                        color: '#38bdf8',
                        fillColor: '#0284c7',
                        fillOpacity: 0.9,
                        weight: 2
                    }).bindTooltip('🛫 ' + item.origin_name, { permanent: false, direction: 'top' }).addTo(targetGroup);

                    // Destination Airport Pin
                    L.circleMarker([item.dest_lat, item.dest_lng], {
                        radius: 5,
                        color: '#c084fc',
                        fillColor: '#9333ea',
                        fillOpacity: 0.9,
                        weight: 2
                    }).bindTooltip('🛬 ' + item.destination_name, { permanent: false, direction: 'top' }).addTo(targetGroup);
                } else {
                    // Sea Lane Route Line
                    L.polyline(routePoints, {
                        color: '#fb7185',
                        weight: 2,
                        opacity: 0.75,
                        dashArray: '5, 8'
                    }).addTo(targetGroup);

                    // Origin Port Pin
                    L.circleMarker([item.origin_lat, item.origin_lng], {
                        radius: 5,
                        color: '#10b981',
                        fillColor: '#059669',
                        fillOpacity: 0.9,
                        weight: 2
                    }).bindTooltip('⚓ ' + item.origin_name, { permanent: false, direction: 'top' }).addTo(targetGroup);

                    // Destination Port Pin
                    L.circleMarker([item.dest_lat, item.dest_lng], {
                        radius: 5,
                        color: '#f43f5e',
                        fillColor: '#be123c',
                        fillOpacity: 0.9,
                        weight: 2
                    }).bindTooltip('🏁 ' + item.destination_name, { permanent: false, direction: 'top' }).addTo(targetGroup);
                }

                allBounds.push([item.origin_lat, item.origin_lng], [item.dest_lat, item.dest_lng]);
                targetBounds.push([item.origin_lat, item.origin_lng], [item.dest_lat, item.dest_lng]);
            }

            // Rich interactive Popup
            const modeTag = isAir ? '<span style="color:#0284c7; font-weight:700;">✈️ JALUR UDARA (Air Express)</span>' : '<span style="color:#e11d48; font-weight:700;">🚢 JALUR LAUT (Ocean Freight)</span>';
            const popupHtml = `
                <div style="font-family: inherit; font-size: 12px; min-width: 240px; padding: 4px;">
                    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom: 6px; border-bottom: 1px solid #e2e8f0; padding-bottom: 6px;">
                        <span style="font-weight: 700; color: #0f172a; font-size: 13px;">${item.shipment_number}</span>
                        <span style="font-size: 10px; font-weight: 600; padding: 2px 7px; border-radius: 9999px; border: 1px solid; ${badgeStyle}">
                            ${statusLabel}
                        </span>
                    </div>
                    <div style="margin-bottom: 4px;">
                        ${modeTag}
                    </div>
                    <div style="margin-bottom: 4px; color: #475569;">
                        <strong>Armada:</strong> ${item.carrier_name}
                    </div>
                    <div style="margin-bottom: 4px; color: #475569;">
                        <strong>Rute:</strong> ${item.origin_name} &rarr; ${item.destination_name}
                    </div>
                    <div style="margin-bottom: 8px; color: #475569;">
                        <strong>Posisi Telemetri:</strong> <span style="color:${isAir ? '#0284c7' : '#e11d48'}; font-weight:600;">${item.current_location_name}</span>
                    </div>
                    <a href="${item.url}" style="display:block; text-align:center; padding: 6px 12px; border-radius: 6px; background-color: #e11d48; color: #ffffff; text-decoration: none; font-weight: 600; font-size: 11px; box-shadow: 0 1px 2px rgba(0,0,0,0.1);">
                        Lacak Rute & Telemetri Lengkap &rarr;
                    </a>
                </div>
            `;
            marker.bindPopup(popupHtml);
        });

        // Filter Function for Mode (ALL / SEA / AIR)
        filterDashboardMap = function(mode) {
            const btnAll = document.getElementById('btnFilterAll');
            const btnSea = document.getElementById('btnFilterSea');
            const btnAir = document.getElementById('btnFilterAir');

            const activeClass = 'px-2.5 py-1 rounded-md transition font-semibold bg-rose-600 text-white shadow-xs';
            const airActiveClass = 'px-2.5 py-1 rounded-md transition font-semibold bg-sky-600 text-white shadow-xs';
            const inactiveClass = 'px-2.5 py-1 rounded-md transition text-slate-600 hover:text-slate-900';

            if (mode === 'ALL') {
                if (!map.hasLayer(seaGroup)) map.addLayer(seaGroup);
                if (!map.hasLayer(airGroup)) map.addLayer(airGroup);
                if (btnAll) btnAll.className = activeClass;
                if (btnSea) btnSea.className = inactiveClass;
                if (btnAir) btnAir.className = inactiveClass;
                if (allBounds.length > 0) map.fitBounds(allBounds, { padding: [40, 40], maxZoom: 7 });
            } else if (mode === 'SEA') {
                if (!map.hasLayer(seaGroup)) map.addLayer(seaGroup);
                if (map.hasLayer(airGroup)) map.removeLayer(airGroup);
                if (btnAll) btnAll.className = inactiveClass;
                if (btnSea) btnSea.className = activeClass;
                if (btnAir) btnAir.className = inactiveClass;
                if (seaBounds.length > 0) map.fitBounds(seaBounds, { padding: [40, 40], maxZoom: 7 });
            } else if (mode === 'AIR') {
                if (map.hasLayer(seaGroup)) map.removeLayer(seaGroup);
                if (!map.hasLayer(airGroup)) map.addLayer(airGroup);
                if (btnAll) btnAll.className = inactiveClass;
                if (btnSea) btnSea.className = inactiveClass;
                if (btnAir) btnAir.className = airActiveClass;
                if (airBounds.length > 0) map.fitBounds(airBounds, { padding: [40, 40], maxZoom: 7 });
            }
        };

        if (allBounds.length > 0) {
            map.fitBounds(allBounds, { padding: [40, 40], maxZoom: 7 });
        } else {
            map.setView([3.1390, 101.6869], 4);
        }

        setTimeout(function() {
            map.invalidateSize();
        }, 300);
    })();
</script>
@endpush
