@extends('layouts.app', ['title' => __('app.create_shipment_title')])

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between pb-3 border-b border-slate-200">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">{{ __('app.create_shipment_title') }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">{{ __('app.create_shipment_desc') }}</p>
        </div>
        <a href="{{ route('shipments.index') }}" class="text-xs font-semibold text-rose-600 hover:text-rose-700 transition flex items-center gap-1">
            &larr; {{ __('app.back_to_list') }}
        </a>
    </div>

    <form method="POST" action="{{ route('shipments.store') }}" class="space-y-6">
        @csrf

        <!-- 1. Pemesanan & Pihak Terkait -->
        <div class="bg-white p-5 sm:p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
            <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-100 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-rose-600"></span>
                {{ __('app.sec_booking') }}
            </h2>

            <!-- Pilihan Mode Jalur Pengiriman (Laut vs Udara Saja) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-2">{{ __('app.select_transport_mode') }} <span class="text-rose-500">*</span></label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="transport_mode" id="radioModeSea" value="SEA" onchange="syncTransportMode('SEA')" class="peer sr-only" {{ old('transport_mode', 'SEA') === 'SEA' ? 'checked' : '' }}>
                        <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50 peer-checked:border-rose-600 peer-checked:bg-rose-50/70 peer-checked:ring-1 peer-checked:ring-rose-500 transition flex items-center gap-3">
                            <span class="text-3xl">🚢</span>
                            <div>
                                <div class="text-xs font-bold text-slate-900">{{ __('app.sea_freight_title') }}</div>
                                <div class="text-[11px] text-slate-500">{{ __('app.sea_freight_desc') }}</div>
                            </div>
                        </div>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="transport_mode" id="radioModeAir" value="AIR" onchange="syncTransportMode('AIR')" class="peer sr-only" {{ old('transport_mode') === 'AIR' ? 'checked' : '' }}>
                        <div class="p-3.5 rounded-xl border border-slate-200 bg-slate-50 peer-checked:border-rose-600 peer-checked:bg-rose-50/70 peer-checked:ring-1 peer-checked:ring-rose-500 transition flex items-center gap-3">
                            <span class="text-3xl">✈️</span>
                            <div>
                                <div class="text-xs font-bold text-slate-900">{{ __('app.air_freight_title') }}</div>
                                <div class="text-[11px] text-slate-500">{{ __('app.air_freight_desc') }}</div>
                            </div>
                        </div>
                    </label>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">{{ __('app.lbl_custom_number') }}</label>
                    <input type="text" name="shipment_number" value="{{ old('shipment_number') }}" placeholder="{{ __('app.auto_generated_placeholder') }}"
                        class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-rose-500 font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">{{ __('app.lbl_customer') }} <span class="text-rose-500">*</span></label>
                    @if(auth()->user()->isCustomer())
                    <div class="px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-900 flex items-center justify-between">
                        <span class="font-bold text-rose-700">{{ auth()->user()->name }}</span>
                        <span class="text-[11px] text-slate-500">({{ auth()->user()->company ?? auth()->user()->email }})</span>
                    </div>
                    <input type="hidden" name="customer_id" value="{{ auth()->user()->id }}">
                    @else
                    <select name="customer_id" required class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 focus:bg-white focus:ring-2 focus:ring-rose-500">
                        <option value="">{{ __('app.select_customer_option') }}</option>
                        @foreach($customers as $c)
                        <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->name }} ({{ $c->company ?? $c->email }})
                        </option>
                        @endforeach
                    </select>
                    @endif
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">{{ __('app.lbl_carrier') }} <span class="text-rose-500">*</span></label>
                    <select name="carrier_id" id="carrierSelect" onchange="onCarrierSelected(this)" required class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 focus:bg-white focus:ring-2 focus:ring-rose-500">
                        <option value="">{{ __('app.select_carrier_option') }}</option>
                        @foreach($carriers as $car)
                        <option value="{{ $car->id }}" data-mode="{{ $car->transport_mode ?? 'SEA' }}" {{ old('carrier_id') == $car->id ? 'selected' : '' }}>
                            {{ ($car->transport_mode ?? '') === 'AIR' ? '✈️ [' . __('app.air_tag') . ']' : '🚢 [' . __('app.sea_tag') . ']' }} {{ $car->name }} ({{ $car->code }})
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- 2. Rute Perjalanan & Spesifikasi Kargo -->
        <div class="bg-white p-5 sm:p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
            <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-100 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-rose-600"></span>
                {{ __('app.sec_routing') }}
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">{{ __('app.lbl_origin') }} <span class="text-rose-500">*</span></label>
                    <select name="origin_id" id="originSelect" onchange="onRoutePointChanged()" required class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 focus:bg-white focus:ring-2 focus:ring-rose-500">
                        <option value="">{{ __('app.select_origin_point') }}</option>
                        @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" data-type="{{ $loc->type }}" {{ old('origin_id') == $loc->id ? 'selected' : '' }}>
                            {{ $loc->type === 'airport' ? '✈️ [' . __('app.airports', ['count' => '']) . ']' : '🚢 [' . __('app.maritime_ports', ['count' => '']) . ']' }} {{ $loc->name }} ({{ $loc->city }}, {{ $loc->country }})
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">{{ __('app.lbl_destination') }} <span class="text-rose-500">*</span></label>
                    <select name="destination_id" id="destinationSelect" onchange="onRoutePointChanged()" required class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 focus:bg-white focus:ring-2 focus:ring-rose-500">
                        <option value="">{{ __('app.select_dest_point') }}</option>
                        @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" data-type="{{ $loc->type }}" {{ old('destination_id') == $loc->id ? 'selected' : '' }}>
                            {{ $loc->type === 'airport' ? '✈️ [' . __('app.airports', ['count' => '']) . ']' : '🚢 [' . __('app.maritime_ports', ['count' => '']) . ']' }} {{ $loc->name }} ({{ $loc->city }}, {{ $loc->country }})
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">{{ __('app.lbl_cargo_type') }} <span class="text-rose-500">*</span></label>
                    <input type="text" name="cargo_type" value="{{ old('cargo_type', 'General Cargo') }}" required
                        placeholder="Contoh: Industrial Electronics" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-rose-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">{{ __('app.lbl_weight') }} <span class="text-rose-500">*</span></label>
                    <input type="number" step="0.01" name="weight" id="weightInput" oninput="updateCostEstimate()" value="{{ old('weight') }}" required placeholder="12500.00"
                        class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-rose-500 font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">{{ __('app.lbl_volume') }}</label>
                    <input type="number" step="0.01" name="volume" value="{{ old('volume') }}" placeholder="45.50"
                        class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-rose-500 font-mono">
                </div>
            </div>

            <!-- Live Estimated Billing Preview Box -->
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                <div class="space-y-1">
                    <div class="text-slate-500 text-xs font-semibold uppercase tracking-wider">{{ __('app.est_shipping_cost') }}</div>
                    <div class="text-xs text-slate-700">
                        {{ __('app.rate_label') }} <span id="rateRuleText" class="font-bold text-rose-600">{{ __('app.rate_sea') }}</span>
                    </div>
                    <div class="text-[11px] text-slate-500 font-mono" id="costFormulaText">
                        0.00 kg &times; Rp 25.000 = Rp 0
                    </div>
                </div>
                <div class="text-left sm:text-right">
                    <div class="text-xs text-slate-400">{{ __('app.total_billing_label') }}</div>
                    <div class="text-2xl font-bold text-slate-900 font-mono" id="estCostText">Rp 0</div>
                    <div class="text-[11px] text-slate-500">{{ __('app.payable_after_order') }}</div>
                </div>
            </div>
            <input type="hidden" name="total_cost" id="totalCostInput" value="0">
        </div>

        <!-- 3. Jadwal Keberangkatan & Kedatangan (Otomatis Sesuai Jarak & Rute) -->
        <div class="bg-white p-5 sm:p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pb-2 border-b border-slate-100">
                <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-rose-600 animate-pulse"></span>
                    {{ auth()->user()->isCustomer() ? __('app.auto_schedule_title') : __('app.sec_schedule') }}
                </h2>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                    <span>⚡</span> {{ __('app.auto_schedule_badge') }}
                </span>
            </div>

            <!-- Customer Explanatory Note -->
            @if(auth()->user()->isCustomer())
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex items-start gap-3 text-xs">
                <span class="text-xl">ℹ️</span>
                <div class="space-y-0.5">
                    <div class="font-bold text-slate-900">{{ __('app.auto_schedule_title') }}</div>
                    <p class="text-slate-500 text-[11px] leading-relaxed">
                        {{ __('app.customer_schedule_note') }}
                    </p>
                </div>
            </div>
            @endif

            <!-- Live Distance & Dynamic Transit Time Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <!-- 1. Jadwal Keberangkatan Terdekat -->
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-1">
                    <span class="text-[10px] text-slate-500 uppercase font-bold tracking-wider block">{{ __('app.nearest_departure') }}</span>
                    <div class="font-bold text-slate-900 text-sm" id="displayDepTime">-</div>
                    <div class="text-[10px] text-rose-600 font-medium" id="displayDepNote">Shift Dispatch Reguler Terdekat (08:00 WIB)</div>
                </div>

                <!-- 2. Jarak Tempuh Rute -->
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-1">
                    <span class="text-[10px] text-slate-500 uppercase font-bold tracking-wider block">{{ __('app.route_distance') }}</span>
                    <div class="font-bold text-rose-600 font-mono text-sm" id="displayDistance">- km</div>
                    <div class="text-[10px] text-slate-500" id="displayRouteType">Konektivitas Hub Koridor</div>
                </div>

                <!-- 3. Estimasi Tiba (ETA) & Durasi -->
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-1">
                    <span class="text-[10px] text-slate-500 uppercase font-bold tracking-wider block">{{ __('app.est_arrival_time') }}</span>
                    <div class="font-bold text-slate-900 text-sm" id="displayArrTime">-</div>
                    <div class="text-[10px] text-emerald-600 font-bold" id="displayTransitDuration">-</div>
                </div>
            </div>

            @if(auth()->user()->isCustomer())
                <!-- Hidden inputs for customer so values are sent automatically -->
                <input type="hidden" name="expected_departure" id="inputExpectedDep" value="{{ old('expected_departure') }}">
                <input type="hidden" name="expected_arrival" id="inputExpectedArr" value="{{ old('expected_arrival') }}">
            @else
                <!-- Operator / Admin Manual Override Option -->
                <div class="pt-2 border-t border-slate-100">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[11px] font-bold text-slate-700 uppercase">Penyesuaian Manual Operator (Opsional)</span>
                        <button type="button" onclick="applyAutoScheduleToInputs()" class="text-[11px] font-semibold text-rose-600 hover:text-rose-700 transition">
                            &circlearrowright; Isi Otomatis Dari Kalkulasi Jarak
                        </button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">{{ __('app.lbl_exp_dep') }} <span class="text-rose-500">*</span></label>
                            <input type="datetime-local" name="expected_departure" id="inputExpectedDep" value="{{ old('expected_departure') }}" required
                                class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 focus:bg-white focus:ring-2 focus:ring-rose-500">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">{{ __('app.lbl_exp_arr') }} <span class="text-rose-500">*</span></label>
                            <input type="datetime-local" name="expected_arrival" id="inputExpectedArr" value="{{ old('expected_arrival') }}" required
                                class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 focus:bg-white focus:ring-2 focus:ring-rose-500">
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- 4. Manifest Rincian Barang -->
        <div class="bg-white p-5 sm:p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-rose-600"></span>
                    {{ __('app.sec_manifest') }}
                </h2>
                <button type="button" onclick="addItemRow()" class="px-3 py-1.5 bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100 rounded-lg text-xs font-semibold transition flex items-center gap-1 shadow-xs">
                    {{ __('app.btn_add_item') }}
                </button>
            </div>

            <div id="itemsContainer" class="space-y-3">
                <div class="item-row p-4 rounded-xl border border-slate-200 bg-slate-50 grid grid-cols-1 md:grid-cols-4 gap-3 text-xs">
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">{{ __('app.lbl_item_name') }} <span class="text-rose-500">*</span></label>
                        <input type="text" name="items[0][item_name]" required placeholder="Contoh: Semiconductor Memory Chips" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-300 text-xs text-slate-900">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">{{ __('app.lbl_hs_code') }}</label>
                        <input type="text" name="items[0][hs_code]" placeholder="Contoh: 8542.31" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-300 text-xs text-slate-900 font-mono">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">{{ __('app.lbl_quantity') }}</label>
                        <input type="number" name="items[0][quantity]" value="1" min="1" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-300 text-xs text-slate-900 font-mono">
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-3">
            <a href="{{ route('shipments.index') }}" class="px-4 py-2 rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 text-xs font-medium transition shadow-xs">
                {{ __('app.btn_cancel') }}
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-lg bg-gradient-to-r from-red-600 via-rose-600 to-red-700 hover:from-red-700 hover:to-rose-800 text-white font-bold text-xs shadow-md shadow-rose-900/20 transition">
                {{ __('app.btn_save') }}
            </button>
        </div>
    </form>
</div>

@php
    $locationsJson = $locations->keyBy('id')->map(function($l) {
        return [
            'id' => $l->id,
            'name' => $l->name,
            'type' => $l->type,
            'lat' => (float) $l->latitude,
            'lng' => (float) $l->longitude,
            'city' => $l->city,
            'country' => $l->country,
        ];
    });
@endphp

<script>
    const locationsData = @json($locationsJson);

    let itemIndex = 1;
    function addItemRow() {
        const container = document.getElementById('itemsContainer');
        const row = document.createElement('div');
        row.className = 'item-row p-4 rounded-xl border border-slate-200 bg-slate-50 grid grid-cols-1 md:grid-cols-4 gap-3 text-xs relative';
        row.innerHTML = `
            <div class="md:col-span-2">
                <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">{{ __('app.lbl_item_name') }} <span class="text-rose-500">*</span></label>
                <input type="text" name="items[${itemIndex}][item_name]" required placeholder="Contoh: Peripheral Hardware" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-300 text-xs text-slate-900">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">{{ __('app.lbl_hs_code') }}</label>
                <input type="text" name="items[${itemIndex}][hs_code]" placeholder="Contoh: 8471.60" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-300 text-xs text-slate-900 font-mono">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">{{ __('app.lbl_quantity') }}</label>
                <input type="number" name="items[${itemIndex}][quantity]" value="1" min="1" class="w-full px-3 py-2 rounded-lg bg-white border border-slate-300 text-xs text-slate-900 font-mono">
            </div>
        `;
        container.appendChild(row);
        itemIndex++;
    }

    function calcDistanceKm(lat1, lon1, lat2, lon2) {
        const R = 6371; // km
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                  Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                  Math.sin(dLon / 2) * Math.sin(dLon / 2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        return Math.max(10, Math.round(R * c * 10) / 10);
    }

    function formatDateTimeLocal(d) {
        const year = d.getFullYear();
        const month = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        const hours = String(d.getHours()).padStart(2, '0');
        const minutes = String(d.getMinutes()).padStart(2, '0');
        return `${year}-${month}-${day}T${hours}:${minutes}`;
    }

    function formatReadableDate(d) {
        return d.toLocaleDateString('id-ID', {
            weekday: 'short',
            day: 'numeric',
            month: 'short',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        }) + ' WIB';
    }

    let calculatedDepDate = null;
    let calculatedArrDate = null;

    function updateScheduleEstimate() {
        const originSelect = document.getElementById('originSelect');
        const destSelect = document.getElementById('destinationSelect');
        const isAir = document.getElementById('radioModeAir')?.checked;

        const depText = document.getElementById('displayDepTime');
        const distText = document.getElementById('displayDistance');
        const arrText = document.getElementById('displayArrTime');
        const transitText = document.getElementById('displayTransitDuration');
        const inputDep = document.getElementById('inputExpectedDep');
        const inputArr = document.getElementById('inputExpectedArr');

        const originId = originSelect?.value;
        const destId = destSelect?.value;

        // Base departure: Tomorrow at 08:00 AM
        const dep = new Date();
        dep.setDate(dep.getDate() + 1);
        dep.setHours(8, 0, 0, 0);
        calculatedDepDate = dep;

        let distance = 500; // default benchmark
        if (originId && destId && locationsData[originId] && locationsData[destId]) {
            const loc1 = locationsData[originId];
            const loc2 = locationsData[destId];
            distance = calcDistanceKm(loc1.lat, loc1.lng, loc2.lat, loc2.lng);
        }

        let transitHours = 0;
        let durationDesc = '';
        if (isAir) {
            transitHours = Math.max(6, Math.round(3 + (distance / 550) + 3));
            durationDesc = transitHours <= 24 ? `~${transitHours} Jam (Express Next-Day)` : `~${(transitHours / 24).toFixed(1)} Hari (${transitHours} Jam)`;
        } else {
            const seaDist = distance * 1.35;
            transitHours = Math.max(36, Math.round(16 + (seaDist / 28) + 16));
            durationDesc = `~${(transitHours / 24).toFixed(1)} Hari (${transitHours} Jam Pelayaran)`;
        }

        const arr = new Date(dep.getTime() + (transitHours * 3600 * 1000));
        calculatedArrDate = arr;

        if (depText) depText.innerText = formatReadableDate(dep);
        if (distText) distText.innerText = distance.toLocaleString('id-ID') + ' km';
        if (arrText) arrText.innerText = formatReadableDate(arr);
        if (transitText) transitText.innerText = durationDesc;

        // Automatically set inputs for customer or when input is empty
        if (inputDep && (!inputDep.value || !inputDep.dataset.manuallyEdited)) {
            inputDep.value = formatDateTimeLocal(dep);
        }
        if (inputArr && (!inputArr.value || !inputArr.dataset.manuallyEdited)) {
            inputArr.value = formatDateTimeLocal(arr);
        }
    }

    function applyAutoScheduleToInputs() {
        const inputDep = document.getElementById('inputExpectedDep');
        const inputArr = document.getElementById('inputExpectedArr');
        if (calculatedDepDate && inputDep) {
            inputDep.value = formatDateTimeLocal(calculatedDepDate);
            delete inputDep.dataset.manuallyEdited;
        }
        if (calculatedArrDate && inputArr) {
            inputArr.value = formatDateTimeLocal(calculatedArrDate);
            delete inputArr.dataset.manuallyEdited;
        }
    }

    function onRoutePointChanged() {
        updateScheduleEstimate();
    }

    function syncTransportMode(mode) {
        const carrierSelect = document.getElementById('carrierSelect');
        const originSelect = document.getElementById('originSelect');
        const destinationSelect = document.getElementById('destinationSelect');

        if (mode === 'AIR') {
            document.getElementById('radioModeAir').checked = true;
            if (carrierSelect) {
                const currentOpt = carrierSelect.options[carrierSelect.selectedIndex];
                if (!currentOpt || currentOpt.dataset.mode !== 'AIR') {
                    for (let opt of carrierSelect.options) {
                        if (opt.dataset.mode === 'AIR') {
                            carrierSelect.value = opt.value;
                            break;
                        }
                    }
                }
            }
            if (originSelect) {
                const currentOrigin = originSelect.options[originSelect.selectedIndex];
                if (!currentOrigin || currentOrigin.dataset.type !== 'airport') {
                    for (let opt of originSelect.options) {
                        if (opt.dataset.type === 'airport') {
                            originSelect.value = opt.value;
                            break;
                        }
                    }
                }
            }
            if (destinationSelect) {
                const currentDest = destinationSelect.options[destinationSelect.selectedIndex];
                if (!currentDest || currentDest.dataset.type !== 'airport') {
                    for (let opt of destinationSelect.options) {
                        if (opt.dataset.type === 'airport' && opt.value !== originSelect?.value) {
                            destinationSelect.value = opt.value;
                            break;
                        }
                    }
                }
            }
        } else {
            document.getElementById('radioModeSea').checked = true;
            if (carrierSelect) {
                const currentOpt = carrierSelect.options[carrierSelect.selectedIndex];
                if (!currentOpt || currentOpt.dataset.mode !== 'SEA') {
                    for (let opt of carrierSelect.options) {
                        if (opt.dataset.mode === 'SEA') {
                            carrierSelect.value = opt.value;
                            break;
                        }
                    }
                }
            }
            if (originSelect) {
                const currentOrigin = originSelect.options[originSelect.selectedIndex];
                if (!currentOrigin || currentOrigin.dataset.type !== 'port') {
                    for (let opt of originSelect.options) {
                        if (opt.dataset.type === 'port') {
                            originSelect.value = opt.value;
                            break;
                        }
                    }
                }
            }
            if (destinationSelect) {
                const currentDest = destinationSelect.options[destinationSelect.selectedIndex];
                if (!currentDest || currentDest.dataset.type !== 'port') {
                    for (let opt of destinationSelect.options) {
                        if (opt.dataset.type === 'port' && opt.value !== originSelect?.value) {
                            destinationSelect.value = opt.value;
                            break;
                        }
                    }
                }
            }
        }
        updateCostEstimate();
        updateScheduleEstimate();
    }

    function onCarrierSelected(sel) {
        if (!sel || !sel.options[sel.selectedIndex]) return;
        const mode = sel.options[sel.selectedIndex].dataset.mode;
        if (mode === 'AIR') {
            document.getElementById('radioModeAir').checked = true;
        } else if (mode === 'SEA') {
            document.getElementById('radioModeSea').checked = true;
        }
        updateCostEstimate();
        updateScheduleEstimate();
    }

    function updateCostEstimate() {
        const weightInput = document.getElementById('weightInput');
        const costText = document.getElementById('estCostText');
        const rateText = document.getElementById('rateRuleText');
        const formulaText = document.getElementById('costFormulaText');
        const hiddenTotal = document.getElementById('totalCostInput');
        if (!weightInput || !costText) return;

        const weight = parseFloat(weightInput.value) || 0;
        const isAir = document.getElementById('radioModeAir')?.checked;
        const rate = isAir ? 85000 : 25000;
        const cost = Math.round(weight * rate);

        if (rateText) {
            rateText.innerText = isAir ? '{{ __("app.rate_air") }}' : '{{ __("app.rate_sea") }}';
        }
        if (formulaText) {
            formulaText.innerHTML = `${weight.toLocaleString('id-ID', {minimumFractionDigits: 2, maximumFractionDigits: 2})} kg &times; Rp ${rate.toLocaleString('id-ID')} = Rp ${cost.toLocaleString('id-ID')}`;
        }
        costText.innerText = 'Rp ' + cost.toLocaleString('id-ID');
        if (hiddenTotal) {
            hiddenTotal.value = cost;
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const inputDep = document.getElementById('inputExpectedDep');
        const inputArr = document.getElementById('inputExpectedArr');
        if (inputDep) {
            inputDep.addEventListener('input', () => { inputDep.dataset.manuallyEdited = 'true'; });
        }
        if (inputArr) {
            inputArr.addEventListener('input', () => { inputArr.dataset.manuallyEdited = 'true'; });
        }

        updateCostEstimate();
        updateScheduleEstimate();
    });
</script>
@endsection
