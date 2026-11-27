@extends('layouts.app', ['title' => __('app.shipments_directory')])

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-slate-200">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight flex items-center gap-2">
                <span>{{ __('app.shipments_directory') }}</span>
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">{{ __('app.shipments_subtitle') }}</p>
        </div>
        <div class="flex items-center gap-2 self-start sm:self-auto flex-wrap">
            <a href="{{ route('shipments.export.csv') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 font-semibold text-xs shadow-2xs transition">
                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>{{ __('app.btn_export_csv') }}</span>
            </a>
            @if(auth()->user()->isCustomer())
            <a href="{{ route('shipments.create') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs shadow-sm transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>{{ __('app.btn_order_shipment_new') }}</span>
            </a>
            @endif
        </div>
    </div>

    @if(auth()->user()->isRegionalOperator())
    <!-- Regional Scope Banner -->
    <div class="bg-gradient-to-r from-red-950/50 via-[#180f14] to-slate-900 border border-red-900/40 rounded-xl p-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 text-xs text-rose-200 shadow-lg">
        <div class="flex items-center gap-2.5">
            <span class="w-8 h-8 rounded-lg bg-gradient-to-br from-red-600 to-rose-800 text-white flex items-center justify-center font-bold text-base flex-shrink-0 shadow-md ring-1 ring-red-500/40">🇲🇾</span>
            <div>
                <span class="font-bold text-white">Portal Wilayah: Agen Destinasi Malaysia (Port Klang &amp; KLIA)</span>
                <p class="text-[11px] text-rose-300/80">Menampilkan khusus kargo tujuan / asal Malaysia. Hak akses kargo domestik &amp; rute internasional lainnya dibatasi sesuai yurisdiksi agen pelabuhan.</p>
            </div>
        </div>
        <span class="px-2.5 py-1 rounded-full bg-red-950 text-rose-300 font-semibold text-[11px] whitespace-nowrap self-start sm:self-auto border border-red-800/50">Yurisdiksi: Malaysia</span>
    </div>
    @endif

    <!-- Search & Filter Panel -->
    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm space-y-3">
        <form method="GET" action="{{ route('shipments.index') }}" class="space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-2.5">
                <!-- Search Keyword -->
                <div class="lg:col-span-2">
                    <label class="block text-xs font-medium text-slate-600 mb-1">{{ __('app.search_label_shipment') }}</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('app.search_cargo_placeholder') }}"
                        class="w-full px-3 py-1.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 placeholder-slate-400 focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                </div>

                <!-- Transport Mode Filter -->
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">{{ __('app.select_transport_mode') }}</label>
                    <select name="transport_mode" class="w-full px-3 py-1.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:border-blue-500">
                        <option value="">{{ __('app.all_transport_modes') }}</option>
                        <option value="SEA" {{ request('transport_mode') === 'SEA' ? 'selected' : '' }}>{{ __('app.transport_mode_sea') }}</option>
                        <option value="AIR" {{ request('transport_mode') === 'AIR' ? 'selected' : '' }}>{{ __('app.transport_mode_air') }}</option>
                    </select>
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">{{ __('app.col_status') }}</label>
                    <select name="status" class="w-full px-3 py-1.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:border-blue-500">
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
                    <label class="block text-xs font-medium text-slate-600 mb-1">{{ __('app.col_carrier') }}</label>
                    <select name="carrier_id" class="w-full px-3 py-1.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:border-blue-500">
                        <option value="">-- {{ __('app.filter_all_carriers') }} --</option>
                        @foreach($carriers as $carrier)
                        <option value="{{ $carrier->id }}" {{ request('carrier_id') == $carrier->id ? 'selected' : '' }}>{{ $carrier->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Delay Status Filter -->
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">{{ __('app.col_delay_risk') }}</label>
                    <select name="delay_status" class="w-full px-3 py-1.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:border-blue-500">
                        <option value="">{{ __('app.all_schedules') }}</option>
                        <option value="ON_TIME" {{ request('delay_status') === 'ON_TIME' ? 'selected' : '' }}>{{ __('app.on_schedule') }}</option>
                        <option value="DELAYED" {{ request('delay_status') === 'DELAYED' ? 'selected' : '' }}>{{ __('app.delayed') }}</option>
                        <option value="EARLY" {{ request('delay_status') === 'EARLY' ? 'selected' : '' }}>{{ __('app.ahead_schedule') }}</option>
                    </select>
                </div>

                <!-- Origin Hub -->
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">{{ __('app.origin_hub') }}</label>
                    <select name="origin_id" class="w-full px-3 py-1.5 rounded-lg bg-white border border-slate-300 text-xs text-slate-800 focus:border-blue-500">
                        <option value="">-- {{ __('app.filter_all_origins') }} --</option>
                        @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ request('origin_id') == $loc->id ? 'selected' : '' }}>{{ $loc->city }} ({{ $loc->code }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 pt-2.5 border-t border-slate-200 text-xs">
                <div class="flex items-center gap-2">
                    <span class="text-slate-500">{{ __('app.sort_by_label') }}:</span>
                    <select name="sort_by" class="px-2.5 py-1 rounded bg-white border border-slate-300 text-xs text-slate-800">
                        <option value="created_at" {{ request('sort_by') === 'created_at' ? 'selected' : '' }}>{{ __('app.sort_created_at') }}</option>
                        <option value="expected_departure" {{ request('sort_by') === 'expected_departure' ? 'selected' : '' }}>{{ __('app.sort_departure') }}</option>
                        <option value="expected_arrival" {{ request('sort_by') === 'expected_arrival' ? 'selected' : '' }}>{{ __('app.sort_arrival') }}</option>
                        <option value="shipment_number" {{ request('sort_by') === 'shipment_number' ? 'selected' : '' }}>{{ __('app.sort_shipment_no') }}</option>
                    </select>
                    <select name="sort_dir" class="px-2.5 py-1 rounded bg-white border border-slate-300 text-xs text-slate-800">
                        <option value="desc" {{ request('sort_dir', 'desc') === 'desc' ? 'selected' : '' }}>{{ __('app.sort_newest') }}</option>
                        <option value="asc" {{ request('sort_dir') === 'asc' ? 'selected' : '' }}>{{ __('app.sort_oldest') }}</option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('shipments.index') }}" class="px-3 py-1 rounded border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-medium transition">
                        {{ __('app.btn_reset') }}
                    </a>
                    <button type="submit" class="px-4 py-1 rounded bg-blue-600 hover:bg-blue-700 text-white font-medium text-xs transition shadow-sm">
                        {{ __('app.btn_apply_filter') }}
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Table of Shipments -->
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase font-semibold border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">{{ __('app.col_shipment_no') }}</th>
                        <th class="px-3 py-3">{{ __('app.col_customer') }}</th>
                        <th class="px-3 py-3">{{ __('app.col_carrier') }}</th>
                        <th class="px-3 py-3">{{ __('app.col_route') }}</th>
                        <th class="px-3 py-3">{{ __('app.col_schedule_eta') }}</th>
                        <th class="px-3 py-3">{{ __('app.col_status') }}</th>
                        <th class="px-3 py-3">{{ __('app.payment_status') }}</th>
                        <th class="px-3 py-3">{{ __('app.col_delay_risk') }}</th>
                        <th class="px-4 py-3 text-right">{{ __('app.col_actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($shipments as $shipment)
                    <tr class="hover:bg-slate-50 transition">
                        <!-- Shipment Number -->
                        <td class="px-4 py-3 font-bold">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('shipments.show', $shipment->id) }}" class="text-blue-600 hover:text-blue-700 text-sm font-mono font-bold">
                                    {{ $shipment->shipment_number }}
                                </a>
                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[10px] font-semibold {{ $shipment->isAir() ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-teal-50 text-teal-700 border border-teal-200' }}">
                                    <span>{{ $shipment->getTransportIcon() }}</span>
                                    <span>{{ $shipment->isAir() ? __('app.air_tag') : __('app.sea_tag') }}</span>
                                </span>
                                @if($shipment->isWeatherHold())
                                <span class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded text-[9px] font-bold bg-amber-50 text-amber-800 border border-amber-200" title="{{ $shipment->weather_note }}">
                                    <span>⚠️</span> {{ __('app.pending_tag') }}
                                </span>
                                @endif
                            </div>
                            <div class="text-[11px] text-slate-400 font-normal mt-0.5">
                                {{ $shipment->cargo_type }} • {{ number_format($shipment->weight) }} kg
                            </div>
                        </td>

                        <!-- Customer -->
                        <td class="px-3 py-3">
                            <div class="font-semibold text-slate-900">{{ $shipment->customer->name ?? 'N/A' }}</div>
                            <div class="text-[11px] text-slate-500">{{ $shipment->customer->company ?? $shipment->customer->email ?? '' }}</div>
                        </td>

                        <!-- Carrier -->
                        <td class="px-3 py-3">
                            <div class="font-semibold text-slate-900">{{ $shipment->carrier->name ?? '-' }}</div>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 font-mono border border-slate-200">
                                {{ $shipment->carrier->code ?? '' }}
                            </span>
                        </td>

                        <!-- Route -->
                        <td class="px-3 py-3">
                            <div class="flex items-center gap-1.5 font-semibold text-slate-900">
                                <span>{{ $shipment->origin->city ?? 'Origin' }}</span>
                                <span class="text-blue-600">&rarr;</span>
                                <span>{{ $shipment->destination->city ?? 'Destination' }}</span>
                            </div>
                            <div class="text-[11px] text-slate-400 mt-0.5">
                                Pos: {{ $shipment->currentLocation->name ?? 'En route' }}
                            </div>
                        </td>

                        <!-- Schedule & ETA -->
                        <td class="px-3 py-3 space-y-0.5 font-mono text-[11px]">
                            <div class="text-slate-500">
                                Dep: <span class="text-slate-800">{{ $shipment->expected_departure->format('d M Y') }}</span>
                            </div>
                            <div class="text-slate-500">
                                Exp: <span class="text-slate-800">{{ $shipment->expected_arrival->format('d M Y H:i') }}</span>
                            </div>
                            @if($shipment->estimated_arrival)
                            <div class="{{ $shipment->delay_status === 'DELAYED' ? 'text-rose-600 font-semibold' : 'text-blue-600' }}">
                                ETA: {{ $shipment->estimated_arrival->format('d M Y H:i') }}
                            </div>
                            @endif
                        </td>

                        <!-- Status Badge -->
                        <td class="px-3 py-3">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold uppercase tracking-wider
                                @if($shipment->current_status === 'DELIVERED') bg-emerald-50 text-emerald-700 border border-emerald-200
                                @elseif($shipment->current_status === 'IN_TRANSIT') bg-blue-50 text-blue-700 border border-blue-200
                                @elseif($shipment->current_status === 'PICKED_UP') bg-indigo-50 text-indigo-700 border border-indigo-200
                                @elseif($shipment->current_status === 'BOOKED') bg-sky-50 text-sky-700 border border-sky-200
                                @elseif($shipment->current_status === 'CANCELLED') bg-rose-50 text-rose-700 border border-rose-200
                                @else bg-slate-100 text-slate-700 border border-slate-200 @endif">
                                {{ __('app.status_' . strtolower($shipment->current_status)) ?? str_replace('_', ' ', $shipment->current_status) }}
                            </span>
                        </td>

                        <!-- Payment Status -->
                        <td class="px-3 py-3">
                            <div class="font-mono text-xs font-semibold text-slate-900">{{ $shipment->formatted_total_cost }}</div>
                            <div class="mt-1">
                                {!! $shipment->payment_status_badge !!}
                            </div>
                        </td>

                        <!-- Delay Risk & Severity -->
                        <td class="px-3 py-3">
                            @if($shipment->delay_status === 'DELAYED')
                            <div class="space-y-1">
                                <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-rose-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    {{ __('app.delayed') }} (+{{ round($shipment->delay_duration_minutes / 60, 1) }} {{ __('app.hours_abbr') }})
                                </span>
                                <div class="text-[9px] px-1.5 py-0.5 rounded font-bold uppercase inline-block
                                    {{ $shipment->delay_severity === 'HIGH' ? 'bg-rose-100 text-rose-800 border border-rose-200' : ($shipment->delay_severity === 'MEDIUM' ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-yellow-100 text-yellow-800 border border-yellow-200') }}">
                                    {{ __('app.severity_' . strtolower($shipment->delay_severity ?? 'low')) ?? ($shipment->delay_severity . ' SEVERITY') }}
                                </div>
                            </div>
                            @elseif($shipment->delay_status === 'EARLY')
                            <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-blue-600">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                {{ __('app.ahead_schedule') }}
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                {{ __('app.on_schedule') }}
                            </span>
                            @endif
                        </td>

                        <!-- Actions -->
                        <td class="px-4 py-3 text-right space-x-1.5">
                            <a href="{{ route('shipments.show', $shipment->id) }}" class="inline-flex items-center px-2.5 py-1 rounded bg-blue-50 text-blue-700 hover:bg-blue-100 font-semibold border border-blue-200 transition text-xs">
                                {{ __('app.btn_details') }}
                            </a>
                            @if(auth()->user()->canManageShipments())
                            <a href="{{ route('shipments.edit', $shipment->id) }}" class="inline-flex items-center px-2 py-1 rounded text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition text-xs">
                                {{ __('app.btn_edit') }}
                            </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-5 py-12 text-center text-slate-400">
                            <div class="max-w-xs mx-auto space-y-2">
                                <svg class="w-10 h-10 mx-auto text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <p class="text-xs font-semibold text-slate-500">{{ __('app.no_shipments_filtered') }}</p>
                                <a href="{{ route('shipments.index') }}" class="text-xs text-blue-600 hover:underline">{{ __('app.btn_reset') }}</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-3 border-t border-slate-200 bg-slate-50">
            {{ $shipments->links() }}
        </div>
    </div>
</div>
@endsection
