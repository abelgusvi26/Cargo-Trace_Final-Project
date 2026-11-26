@extends('layouts.app', ['title' => __('app.dashboard_title')])

@section('content')
<div class="space-y-6">
    <!-- Header banner -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-slate-800">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight flex items-center gap-2.5">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-cyan-400 animate-pulse"></span>
                <span>{{ __('app.dashboard_title') }}</span>
            </h1>
            <p class="text-xs text-slate-400 mt-1">
                {{ __('app.dashboard_subtitle') }}
            </p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('shipments.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-sky-600 to-cyan-600 hover:from-sky-500 hover:to-cyan-500 text-white font-extrabold text-xs shadow-lg shadow-sky-500/20 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>{{ auth()->user()->isCustomer() ? 'Pesan Pengiriman Baru' : __('app.btn_create_shipment') }}</span>
            </a>
            <a href="{{ route('shipments.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl glass-panel text-slate-300 hover:text-white font-bold text-xs shadow-sm transition">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                <span>{{ __('app.nav_shipments') }}</span>
            </a>
        </div>
    </div>

    @if(auth()->user()->isCustomer() && ($metrics['unpaid_count'] ?? 0) > 0)
    <div class="p-5 rounded-2xl glass-panel border border-amber-500/50 bg-gradient-to-r from-amber-950/50 via-slate-900 to-amber-950/30 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-2xl">
        <div class="flex items-start sm:items-center gap-3.5">
            <span class="w-12 h-12 rounded-2xl bg-amber-500/20 border border-amber-500/40 text-amber-300 flex items-center justify-center text-2xl flex-shrink-0 shadow-lg shadow-amber-500/20">
                💳
            </span>
            <div>
                <div class="text-sm font-black text-white flex items-center gap-2">
                    <span>Anda Memiliki {{ $metrics['unpaid_count'] }} Pesanan Menunggu Pembayaran</span>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-500 text-slate-950 animate-pulse">Perlu Pembayaran</span>
                </div>
                <div class="text-xs text-slate-300 mt-1">
                    Silakan lakukan pembayaran agar pesanan pengiriman Anda dapat langsung diteruskan ke Operator Logistik untuk persiapan keberangkatan armada.
                </div>
                <div class="flex flex-wrap gap-2 mt-2">
                    @foreach($metrics['unpaid_shipments'] as $unpaid)
                    <a href="{{ route('shipments.show', $unpaid->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-slate-900/80 border border-amber-500/30 hover:border-amber-400 text-amber-300 text-xs font-mono font-bold transition">
                        <span>{{ $unpaid->shipment_number }}</span>
                        <span class="text-white font-sans">({{ $unpaid->formatted_total_cost }})</span>
                        <span class="text-sky-400">&rarr; Bayar Sekarang</span>
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif

    @if(auth()->user()->isOperator() && ($metrics['paid_pending_dispatch'] ?? 0) > 0)
    <div class="p-4 rounded-2xl glass-panel border border-emerald-500/50 bg-gradient-to-r from-emerald-950/60 via-slate-900 to-cyan-950/40 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-xl">
        <div class="flex items-center gap-3">
            <span class="w-10 h-10 rounded-xl bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 flex items-center justify-center text-lg flex-shrink-0 shadow-lg">
                ⚡
            </span>
            <div>
                <div class="text-xs font-black text-white flex items-center gap-2">
                    <span>Terdapat {{ $metrics['paid_pending_dispatch'] }} Pesanan Lunas Siap Diberangkatkan oleh Operator!</span>
                    <span class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-emerald-500 text-slate-950 animate-pulse">Lunas & Terhubung</span>
                </div>
                <div class="text-[11px] text-slate-300 mt-0.5">
                    Pelanggan telah melunasi pembayaran biaya pengiriman. Segera lakukan penjadwalan dan pembaruan checkpoint keberangkatan armada.
                </div>
            </div>
        </div>
        <a href="{{ route('shipments.index', ['status' => 'CREATED']) }}" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition shadow-md whitespace-nowrap flex items-center gap-1.5">
            <span>Proses Dispatch</span>
            <span>&rarr;</span>
        </a>
    </div>
    @endif

    @if(auth()->user()->isAdmin())
    <div class="p-5 rounded-2xl glass-panel border border-purple-500/40 bg-gradient-to-r from-purple-950/50 via-slate-900 to-indigo-950/40 shadow-xl space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pb-3 border-b border-purple-500/20">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-purple-500/20 border border-purple-500/40 text-purple-300 flex items-center justify-center text-base">🛡️</span>
                <div>
                    <h2 class="text-sm font-black text-white uppercase tracking-wider">Ringkasan Tata Kelola Sistem Administrator</h2>
                    <p class="text-[11px] text-purple-300/70">Otoritas konfigurasi master platform, manajemen akses peran, dan catatan jejak audit</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('audit-logs.index') }}" class="px-3 py-1.5 rounded-xl border border-purple-500/40 bg-purple-950/40 hover:bg-purple-900/50 text-purple-200 text-xs font-bold transition">
                    Lihat Audit Trail &rarr;
                </a>
            </div>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
            <div class="p-3 rounded-xl bg-slate-900/80 border border-purple-500/20">
                <div class="text-slate-400 text-[10px] uppercase font-bold">Total Pengguna Terdaftar</div>
                <div class="text-xl font-black text-purple-300 font-mono mt-1">{{ $metrics['admin_metrics']['total_users'] ?? 0 }}</div>
                <div class="text-[10px] text-slate-500">Admin, Operator, Pelanggan</div>
            </div>
            <div class="p-3 rounded-xl bg-slate-900/80 border border-purple-500/20">
                <div class="text-slate-400 text-[10px] uppercase font-bold">Master Maskapai & Pelayaran</div>
                <div class="text-xl font-black text-purple-300 font-mono mt-1">{{ $metrics['admin_metrics']['total_carriers'] ?? 0 }}</div>
                <div class="text-[10px] text-slate-500">Armada Laut & Udara</div>
            </div>
            <div class="p-3 rounded-xl bg-slate-900/80 border border-purple-500/20">
                <div class="text-slate-400 text-[10px] uppercase font-bold">Hub Pelabuhan & Bandara</div>
                <div class="text-xl font-black text-purple-300 font-mono mt-1">{{ $metrics['admin_metrics']['total_locations'] ?? 0 }}</div>
                <div class="text-[10px] text-slate-500">Titik Koordinat Global GIS</div>
            </div>
            <div class="p-3 rounded-xl bg-slate-900/80 border border-purple-500/20">
                <div class="text-slate-400 text-[10px] uppercase font-bold">Integritas Audit Trail</div>
                <div class="text-xl font-black text-emerald-400 font-mono mt-1">100% AKTIF</div>
                <div class="text-[10px] text-emerald-400/70">Pencatatan Otomatis Aman</div>
            </div>
        </div>
    </div>
    @endif

    @if((!auth()->user()->isCustomer()) && ($metrics['shipments_by_status']['CREATED'] ?? 0) > 0)
    <div class="p-4 rounded-2xl glass-panel border border-sky-500/40 bg-gradient-to-r from-sky-950/60 via-slate-900 to-cyan-950/40 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-xl">
        <div class="flex items-center gap-3">
            <span class="w-10 h-10 rounded-xl bg-sky-500/20 border border-sky-500/40 text-sky-300 flex items-center justify-center text-lg flex-shrink-0">
                📥
            </span>
            <div>
                <div class="text-xs font-black text-white flex items-center gap-2">
                    <span>Terdapat {{ $metrics['shipments_by_status']['CREATED'] }} Pesanan Baru dari Pelanggan Menunggu Konfirmasi!</span>
                    <span class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-sky-500 text-white animate-pulse">Perlu Tindakan</span>
                </div>
                <div class="text-[11px] text-slate-300 mt-0.5">
                    Pelanggan telah mendaftarkan pengiriman kargo baru. Silakan tinjau dan lakukan konfirmasi booking (ubah status ke BOOKED).
                </div>
            </div>
        </div>
        <a href="{{ route('shipments.index', ['status' => 'CREATED']) }}" class="px-4 py-2 rounded-xl bg-sky-600 hover:bg-sky-500 text-white text-xs font-bold transition shadow-md whitespace-nowrap self-start sm:self-auto flex items-center gap-1.5">
            <span>Tinjau Pesanan Baru</span>
            <span>&rarr;</span>
        </a>
    </div>
    @endif

    <!-- Metric KPI Cards (Slide 10) -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <!-- Total Shipments -->
        <div class="glass-panel p-4 rounded-2xl shadow-xl space-y-1">
            <div class="flex items-center justify-between text-slate-400">
                <span class="text-[10px] font-bold uppercase tracking-wider">{{ __('app.kpi_total') }}</span>
                <span class="p-1 rounded-lg bg-slate-800 text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </span>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-white font-mono">{{ $metrics['total_shipments'] }}</div>
            <div class="text-[10px] text-slate-500">Unit kargo terpantau</div>
        </div>

        <!-- In Transit -->
        <div class="glass-panel p-4 rounded-2xl shadow-xl space-y-1 border border-sky-500/30 bg-gradient-to-br from-slate-900/90 to-sky-950/40">
            <div class="flex items-center justify-between text-sky-400">
                <span class="text-[10px] font-bold uppercase tracking-wider">{{ __('app.kpi_in_transit') }}</span>
                <span class="p-1 rounded-lg bg-sky-500/20 text-sky-300">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </span>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-sky-300 font-mono">{{ $metrics['in_transit_count'] }}</div>
            <div class="text-[10px] text-sky-400/70">Dalam koridor rute global</div>
        </div>

        <!-- Delivered -->
        <div class="glass-panel p-4 rounded-2xl shadow-xl space-y-1 border border-emerald-500/30 bg-gradient-to-br from-slate-900/90 to-emerald-950/40">
            <div class="flex items-center justify-between text-emerald-400">
                <span class="text-[10px] font-bold uppercase tracking-wider">{{ __('app.kpi_delivered') }}</span>
                <span class="p-1 rounded-lg bg-emerald-500/20 text-emerald-300">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </span>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-emerald-300 font-mono">{{ $metrics['delivered_count'] }}</div>
            <div class="text-[10px] text-emerald-400/70">Pengiriman berhasil tiba</div>
        </div>

        <!-- Delayed -->
        <div class="glass-panel p-4 rounded-2xl shadow-xl space-y-1 border border-amber-500/30 bg-gradient-to-br from-slate-900/90 to-amber-950/40">
            <div class="flex items-center justify-between text-amber-400">
                <span class="text-[10px] font-bold uppercase tracking-wider">{{ __('app.kpi_delayed') }}</span>
                <span class="p-1 rounded-lg bg-amber-500/20 text-amber-300">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-amber-300 font-mono">{{ $metrics['delayed_count'] }}</div>
            <div class="text-[10px] text-amber-400/70">Rasio Terlambat: {{ $metrics['delay_rate'] }}%</div>
        </div>

        <!-- Open Exceptions -->
        <div class="glass-panel p-4 rounded-2xl shadow-xl space-y-1 border border-rose-500/30 bg-gradient-to-br from-slate-900/90 to-rose-950/40">
            <div class="flex items-center justify-between text-rose-400">
                <span class="text-[10px] font-bold uppercase tracking-wider">{{ __('app.kpi_exceptions') }}</span>
                <span class="p-1 rounded-lg bg-rose-500/20 text-rose-300">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </span>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-rose-300 font-mono">{{ $metrics['open_exceptions'] }}</div>
            <div class="text-[10px] text-rose-400/70">Membutuhkan tindakan operator</div>
        </div>

        <!-- On-Time Rate KPI -->
        <div class="glass-panel p-4 rounded-2xl shadow-xl space-y-1 border border-indigo-500/30 bg-gradient-to-br from-slate-900/90 to-indigo-950/40">
            <div class="flex items-center justify-between text-indigo-400">
                <span class="text-[10px] font-bold uppercase tracking-wider">{{ __('app.kpi_ontime_rate') }}</span>
                <span class="p-1 rounded-lg bg-indigo-500/20 text-indigo-300">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </span>
            </div>
            <div class="text-2xl sm:text-3xl font-black text-indigo-300 font-mono">{{ $metrics['on_time_rate'] }}%</div>
            <div class="text-[10px] text-indigo-400/70">{{ __('app.target_sla') }}</div>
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
