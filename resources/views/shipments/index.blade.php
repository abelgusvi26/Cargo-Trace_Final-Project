@extends('layouts.app', ['title' => __('app.shipments_directory')])

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-slate-800">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight flex items-center gap-2.5">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-cyan-400 animate-pulse"></span>
                <span>{{ __('app.shipments_directory') }}</span>
            </h1>
            <p class="text-xs text-slate-400 mt-1">{{ __('app.shipments_subtitle') }}</p>
        </div>
        <a href="{{ route('shipments.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-sky-600 to-cyan-600 hover:from-sky-500 hover:to-cyan-500 text-white font-extrabold text-xs shadow-lg shadow-sky-500/20 transition self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            <span>{{ auth()->user()->isCustomer() ? 'Pesan Pengiriman Baru' : __('app.btn_create_shipment') }}</span>
        </a>
    </div>

    <!-- Search & Filter Panel (Slide 10) -->
    <div class="glass-panel p-5 rounded-2xl border border-slate-800 shadow-xl space-y-4">
        <form method="GET" action="{{ route('shipments.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
                <!-- Search Keyword -->
                <div class="lg:col-span-2">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Cari Resi / Jenis Kargo</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('app.search_cargo_placeholder') }}"
                        class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-500 focus:ring-2 focus:ring-sky-500 focus:border-sky-500">
                </div>

                <!-- Transport Mode Filter -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Jalur Pengiriman</label>
                    <select name="transport_mode" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-slate-200 focus:ring-2 focus:ring-sky-500">
                        <option value="">-- Semua Jalur (Laut & Udara) --</option>
                        <option value="SEA" {{ request('transport_mode') === 'SEA' ? 'selected' : '' }}>🚢 Jalur Laut (Sea Freight)</option>
                        <option value="AIR" {{ request('transport_mode') === 'AIR' ? 'selected' : '' }}>✈️ Jalur Udara (Air Freight)</option>
                    </select>
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">{{ __('app.col_status') }}</label>
                    <select name="status" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-slate-200 focus:ring-2 focus:ring-sky-500">
                        <option value="">-- {{ __('app.filter_all_status') }} --</option>
                        @foreach(config('cargotrace.statuses', []) as $key => $lbl)
                        <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>
                            {{ __('app.status_' . strtolower($key)) ?? $lbl }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Carrier Filter -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">{{ __('app.col_carrier') }}</label>
                    <select name="carrier_id" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-slate-200 focus:ring-2 focus:ring-sky-500">
                        <option value="">-- {{ __('app.filter_all_carriers') }} --</option>
                        @foreach($carriers as $carrier)
                        <option value="{{ $carrier->id }}" {{ request('carrier_id') == $carrier->id ? 'selected' : '' }}>{{ $carrier->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Delay Status Filter -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">{{ __('app.col_delay_risk') }}</label>
                    <select name="delay_status" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-slate-200 focus:ring-2 focus:ring-sky-500">
                        <option value="">-- Semua Jadwal --</option>
                        <option value="ON_TIME" {{ request('delay_status') === 'ON_TIME' ? 'selected' : '' }}>{{ __('app.on_schedule') }}</option>
                        <option value="DELAYED" {{ request('delay_status') === 'DELAYED' ? 'selected' : '' }}>{{ __('app.delayed') }}</option>
                        <option value="EARLY" {{ request('delay_status') === 'EARLY' ? 'selected' : '' }}>{{ __('app.ahead_schedule') }}</option>
                    </select>
                </div>

                <!-- Origin Hub -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">{{ __('app.origin_hub') }}</label>
                    <select name="origin_id" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-slate-200 focus:ring-2 focus:ring-sky-500">
                        <option value="">-- {{ __('app.filter_all_origins') }} --</option>
                        @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ request('origin_id') == $loc->id ? 'selected' : '' }}>{{ $loc->city }} ({{ $loc->code }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-slate-800 text-xs">
                <div class="flex items-center gap-2">
                    <span class="text-slate-400">Urutkan:</span>
                    <select name="sort_by" class="px-2.5 py-1 rounded-lg bg-slate-900 border border-slate-700 text-xs text-slate-200">
                        <option value="created_at" {{ request('sort_by') === 'created_at' ? 'selected' : '' }}>Tanggal Dibuat</option>
                        <option value="expected_departure" {{ request('sort_by') === 'expected_departure' ? 'selected' : '' }}>Jadwal Berangkat</option>
                        <option value="expected_arrival" {{ request('sort_by') === 'expected_arrival' ? 'selected' : '' }}>Jadwal Tiba</option>
                        <option value="shipment_number" {{ request('sort_by') === 'shipment_number' ? 'selected' : '' }}>Nomor Resi</option>
                    </select>
                    <select name="sort_dir" class="px-2.5 py-1 rounded-lg bg-slate-900 border border-slate-700 text-xs text-slate-200">
                        <option value="desc" {{ request('sort_dir', 'desc') === 'desc' ? 'selected' : '' }}>Terbaru / Menurun</option>
                        <option value="asc" {{ request('sort_dir') === 'asc' ? 'selected' : '' }}>Terlama / Menaik</option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('shipments.index') }}" class="px-3.5 py-1.5 rounded-xl border border-slate-700 text-slate-300 hover:bg-slate-800 text-xs font-bold transition">
                        {{ __('app.btn_reset') }}
                    </a>
                    <button type="submit" class="px-5 py-1.5 rounded-xl bg-sky-600 hover:bg-sky-500 text-white font-extrabold text-xs shadow-md transition">
                        {{ __('app.btn_apply_filter') }}
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Table of Shipments -->
    <div class="glass-panel rounded-2xl border border-slate-800 shadow-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-900 text-slate-400 uppercase font-semibold border-b border-slate-800">
                    <tr>
                        <th class="px-5 py-3.5">{{ __('app.col_shipment_no') }}</th>
                        <th class="px-4 py-3.5">{{ __('app.col_customer') }}</th>
                        <th class="px-4 py-3.5">{{ __('app.col_carrier') }}</th>
                        <th class="px-4 py-3.5">{{ __('app.col_route') }}</th>
                        <th class="px-4 py-3.5">{{ __('app.col_schedule_eta') }}</th>
                        <th class="px-4 py-3.5">{{ __('app.col_status') }}</th>
                        <th class="px-4 py-3.5">Pembayaran</th>
                        <th class="px-4 py-3.5">{{ __('app.col_delay_risk') }}</th>
                        <th class="px-5 py-3.5 text-right">{{ __('app.col_actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 text-slate-300">
                    @forelse($shipments as $shipment)
                    <tr class="hover:bg-slate-900/50 transition">
                        <!-- Shipment Number -->
                        <td class="px-5 py-4 font-bold">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('shipments.show', $shipment->id) }}" class="text-sky-400 hover:text-sky-300 text-sm font-mono font-bold">
                                    {{ $shipment->shipment_number }}
                                </a>
                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-black {{ $shipment->isAir() ? 'bg-sky-500/20 text-sky-300 border border-sky-500/40' : 'bg-cyan-500/20 text-cyan-300 border border-cyan-500/40' }}">
                                    <span>{{ $shipment->getTransportIcon() }}</span>
                                    <span>{{ $shipment->isAir() ? 'UDARA' : 'LAUT' }}</span>
                                </span>
                                @if($shipment->isWeatherHold())
                                <span class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded text-[9px] font-extrabold bg-amber-500/20 text-amber-300 border border-amber-500/40" title="{{ $shipment->weather_note }}">
                                    <span>⚠️</span> Pending
                                </span>
                                @endif
                            </div>
                            <div class="text-[10px] text-slate-400 font-normal mt-0.5">
                                {{ $shipment->cargo_type }} • {{ number_format($shipment->weight) }} kg
                            </div>
                        </td>

                        <!-- Customer -->
                        <td class="px-4 py-4">
                            <div class="font-bold text-white">{{ $shipment->customer->name ?? 'N/A' }}</div>
                            <div class="text-[11px] text-slate-400">{{ $shipment->customer->company ?? $shipment->customer->email ?? '' }}</div>
                        </td>

                        <!-- Carrier -->
                        <td class="px-4 py-4">
                            <div class="font-bold text-white">{{ $shipment->carrier->name ?? '-' }}</div>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-800 text-slate-300 font-mono border border-slate-700">
                                {{ $shipment->carrier->code ?? '' }}
                            </span>
                        </td>

                        <!-- Route -->
                        <td class="px-4 py-4">
                            <div class="flex items-center gap-1.5 font-bold text-white">
                                <span>{{ $shipment->origin->city ?? 'Origin' }}</span>
                                <span class="text-sky-400">&rarr;</span>
                                <span>{{ $shipment->destination->city ?? 'Destination' }}</span>
                            </div>
                            <div class="text-[10px] text-slate-400 mt-0.5">
                                Pos: {{ $shipment->currentLocation->name ?? 'En route' }}
                            </div>
                        </td>

                        <!-- Schedule & ETA -->
                        <td class="px-4 py-4 space-y-0.5 font-mono text-[11px]">
                            <div class="text-slate-400">
                                Dep: <span class="text-white">{{ $shipment->expected_departure->format('d M Y') }}</span>
                            </div>
                            <div class="text-slate-400">
                                Exp: <span class="text-white">{{ $shipment->expected_arrival->format('d M Y H:i') }}</span>
                            </div>
                            @if($shipment->estimated_arrival)
                            <div class="{{ $shipment->delay_status === 'DELAYED' ? 'text-rose-400 font-bold' : 'text-sky-400' }}">
                                ETA: {{ $shipment->estimated_arrival->format('d M Y H:i') }}
                            </div>
                            @endif
                        </td>

                        <!-- Status Badge -->
                        <td class="px-4 py-4">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider
                                @if($shipment->current_status === 'DELIVERED') bg-emerald-500/20 text-emerald-300 border border-emerald-500/40
                                @elseif($shipment->current_status === 'IN_TRANSIT') bg-sky-500/20 text-sky-300 border border-sky-500/40
                                @elseif($shipment->current_status === 'PICKED_UP') bg-indigo-500/20 text-indigo-300 border border-indigo-500/40
                                @elseif($shipment->current_status === 'BOOKED') bg-blue-500/20 text-blue-300 border border-blue-500/40
                                @elseif($shipment->current_status === 'CANCELLED') bg-rose-500/20 text-rose-300 border border-rose-500/40
                                @else bg-slate-800 text-slate-300 border border-slate-700 @endif">
                                {{ __('app.status_' . strtolower($shipment->current_status)) ?? str_replace('_', ' ', $shipment->current_status) }}
                            </span>
                        </td>

                        <!-- Payment Status -->
                        <td class="px-4 py-4">
                            <div class="font-mono text-xs font-bold text-white">{{ $shipment->formatted_total_cost }}</div>
                            <div class="mt-1">
                                {!! $shipment->payment_status_badge !!}
                            </div>
                        </td>

                        <!-- Delay Risk & Severity -->
                        <td class="px-4 py-4">
                            @if($shipment->delay_status === 'DELAYED')
                            <div class="space-y-1">
                                <span class="inline-flex items-center gap-1 text-[11px] font-bold text-rose-400">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-ping"></span>
                                    TERLAMBAT (+{{ round($shipment->delay_duration_minutes / 60, 1) }} jam)
                                </span>
                                <div class="text-[9px] px-1.5 py-0.5 rounded font-black uppercase inline-block
                                    {{ $shipment->delay_severity === 'HIGH' ? 'bg-rose-500/30 text-rose-300 border border-rose-500/40' : ($shipment->delay_severity === 'MEDIUM' ? 'bg-amber-500/30 text-amber-300 border border-amber-500/40' : 'bg-yellow-500/30 text-yellow-300 border border-yellow-500/40') }}">
                                    {{ __('app.severity_' . strtolower($shipment->delay_severity ?? 'low')) ?? ($shipment->delay_severity . ' SEVERITY') }}
                                </div>
                            </div>
                            @elseif($shipment->delay_status === 'EARLY')
                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-sky-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                                {{ __('app.ahead_schedule') }}
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                {{ __('app.on_schedule') }}
                            </span>
                            @endif
                        </td>

                        <!-- Actions -->
                        <td class="px-5 py-4 text-right space-x-2">
                            <a href="{{ route('shipments.show', $shipment->id) }}" class="inline-flex items-center px-3 py-1.5 rounded-xl bg-sky-500/20 text-sky-300 hover:bg-sky-500/30 font-bold border border-sky-500/30 transition">
                                {{ __('app.btn_details') }}
                            </a>
                            @if(auth()->user()->canManageShipments())
                            <a href="{{ route('shipments.edit', $shipment->id) }}" class="inline-flex items-center px-2.5 py-1.5 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 transition">
                                {{ __('app.btn_edit') }}
                            </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-5 py-12 text-center text-slate-500">
                            <div class="max-w-xs mx-auto space-y-2">
                                <svg class="w-10 h-10 mx-auto text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <p class="text-xs font-semibold text-slate-400">Tidak ada pengiriman yang sesuai kriteria.</p>
                                <a href="{{ route('shipments.index') }}" class="text-xs text-sky-400 hover:underline">{{ __('app.btn_reset') }}</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-3 border-t border-slate-800 bg-slate-900/60">
            {{ $shipments->links() }}
        </div>
    </div>
</div>
@endsection
