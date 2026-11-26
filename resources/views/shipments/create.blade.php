@extends('layouts.app', ['title' => __('app.create_shipment_title')])

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between pb-3 border-b border-slate-800">
        <div>
            <h1 class="text-2xl font-black text-white tracking-tight">{{ __('app.create_shipment_title') }}</h1>
            <p class="text-xs text-slate-400 mt-0.5">{{ __('app.create_shipment_desc') }}</p>
        </div>
        <a href="{{ route('shipments.index') }}" class="text-xs font-bold text-sky-400 hover:text-sky-300 transition flex items-center gap-1">
            &larr; {{ __('app.back_to_list') }}
        </a>
    </div>

    <form method="POST" action="{{ route('shipments.store') }}" class="space-y-6">
        @csrf

        <!-- 1. Pemesanan & Pihak Terkait -->
        <div class="glass-panel p-6 rounded-2xl border border-slate-800 shadow-xl space-y-4">
            <h2 class="text-xs font-extrabold text-sky-400 uppercase tracking-wider pb-2 border-b border-slate-800 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-sky-400"></span>
                {{ __('app.sec_booking') }}
            </h2>

            <!-- Pilihan Mode Jalur Pengiriman (Laut vs Udara Saja) -->
            <div>
                <label class="block text-xs font-bold text-slate-300 uppercase mb-2">Pilih Jalur Pengiriman <span class="text-rose-400">*</span></label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="transport_mode" id="radioModeSea" value="SEA" onchange="syncTransportMode('SEA')" class="peer sr-only" {{ old('transport_mode', 'SEA') === 'SEA' ? 'checked' : '' }}>
                        <div class="p-3.5 rounded-xl border border-slate-700 bg-slate-900/90 peer-checked:border-cyan-400 peer-checked:bg-cyan-950/40 peer-checked:ring-2 peer-checked:ring-cyan-400/40 transition flex items-center gap-3">
                            <span class="text-3xl">🚢</span>
                            <div>
                                <div class="text-xs font-black text-white">JALUR LAUT (Sea Freight)</div>
                                <div class="text-[11px] text-slate-400">Kapal kargo peti kemas & pelabuhan laut internasional</div>
                            </div>
                        </div>
                    </label>

                    <label class="cursor-pointer">
                        <input type="radio" name="transport_mode" id="radioModeAir" value="AIR" onchange="syncTransportMode('AIR')" class="peer sr-only" {{ old('transport_mode') === 'AIR' ? 'checked' : '' }}>
                        <div class="p-3.5 rounded-xl border border-slate-700 bg-slate-900/90 peer-checked:border-sky-400 peer-checked:bg-sky-950/40 peer-checked:ring-2 peer-checked:ring-sky-400/40 transition flex items-center gap-3">
                            <span class="text-3xl">✈️</span>
                            <div>
                                <div class="text-xs font-black text-white">JALUR UDARA (Air Freight)</div>
                                <div class="text-[11px] text-slate-400">Pesawat kargo ekspres & bandara internasional</div>
                            </div>
                        </div>
                    </label>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase mb-1.5">{{ __('app.lbl_custom_number') }}</label>
                    <input type="text" name="shipment_number" value="{{ old('shipment_number') }}" placeholder="Otomatis dibuat jika kosong"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-500 focus:ring-2 focus:ring-sky-500 font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase mb-1.5">{{ __('app.lbl_customer') }} <span class="text-rose-400">*</span></label>
                    @if(auth()->user()->isCustomer())
                    <div class="px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white flex items-center justify-between">
                        <span class="font-bold text-sky-400">{{ auth()->user()->name }}</span>
                        <span class="text-[11px] text-slate-400">({{ auth()->user()->company ?? auth()->user()->email }})</span>
                    </div>
                    <input type="hidden" name="customer_id" value="{{ auth()->user()->id }}">
                    @else
                    <select name="customer_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:ring-2 focus:ring-sky-500">
                        <option value="">-- Pilih Akun Customer --</option>
                        @foreach($customers as $c)
                        <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->name }} ({{ $c->company ?? $c->email }})
                        </option>
                        @endforeach
                    </select>
                    @endif
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase mb-1.5">{{ __('app.lbl_carrier') }} <span class="text-rose-400">*</span></label>
                    <select name="carrier_id" id="carrierSelect" onchange="onCarrierSelected(this)" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:ring-2 focus:ring-sky-500">
                        <option value="">-- Pilih Operator Maskapai / Pelayaran --</option>
                        @foreach($carriers as $car)
                        <option value="{{ $car->id }}" data-mode="{{ $car->transport_mode ?? 'SEA' }}" {{ old('carrier_id') == $car->id ? 'selected' : '' }}>
                            {{ ($car->transport_mode ?? '') === 'AIR' ? '✈️ [Udara]' : '🚢 [Laut]' }} {{ $car->name }} ({{ $car->code }})
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- 2. Rute Perjalanan & Spesifikasi Kargo -->
        <div class="glass-panel p-6 rounded-2xl border border-slate-800 shadow-xl space-y-4">
            <h2 class="text-xs font-extrabold text-sky-400 uppercase tracking-wider pb-2 border-b border-slate-800 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-cyan-400"></span>
                {{ __('app.sec_routing') }}
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase mb-1.5">{{ __('app.lbl_origin') }} <span class="text-rose-400">*</span></label>
                    <select name="origin_id" id="originSelect" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:ring-2 focus:ring-sky-500">
                        <option value="">-- Pilih Titik Keberangkatan (Pelabuhan / Bandara) --</option>
                        @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" data-type="{{ $loc->type }}" {{ old('origin_id') == $loc->id ? 'selected' : '' }}>
                            {{ $loc->type === 'airport' ? '✈️ [Bandara]' : '🚢 [Pelabuhan]' }} {{ $loc->name }} ({{ $loc->city }}, {{ $loc->country }})
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase mb-1.5">{{ __('app.lbl_destination') }} <span class="text-rose-400">*</span></label>
                    <select name="destination_id" id="destinationSelect" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:ring-2 focus:ring-sky-500">
                        <option value="">-- Pilih Titik Kedatangan (Pelabuhan / Bandara) --</option>
                        @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" data-type="{{ $loc->type }}" {{ old('destination_id') == $loc->id ? 'selected' : '' }}>
                            {{ $loc->type === 'airport' ? '✈️ [Bandara]' : '🚢 [Pelabuhan]' }} {{ $loc->name }} ({{ $loc->city }}, {{ $loc->country }})
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase mb-1.5">{{ __('app.lbl_cargo_type') }} <span class="text-rose-400">*</span></label>
                    <input type="text" name="cargo_type" value="{{ old('cargo_type', 'General Cargo') }}" required
                        placeholder="Contoh: Industrial Electronics" class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-500 focus:ring-2 focus:ring-sky-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase mb-1.5">{{ __('app.lbl_weight') }} <span class="text-rose-400">*</span></label>
                    <input type="number" step="0.01" name="weight" id="weightInput" oninput="updateCostEstimate()" value="{{ old('weight') }}" required placeholder="12500.00"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-500 focus:ring-2 focus:ring-sky-500 font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase mb-1.5">Volume (m³)</label>
                    <input type="number" step="0.01" name="volume" value="{{ old('volume') }}" placeholder="45.50"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-500 focus:ring-2 focus:ring-sky-500 font-mono">
                </div>
            </div>

            <!-- Live Estimated Billing Preview Box -->
            <div class="p-4 rounded-xl bg-slate-900/90 border border-amber-500/30 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                <div class="flex items-center gap-2.5">
                    <span class="text-xl flex-shrink-0">💳</span>
                    <div>
                        <div class="text-slate-400 text-[10px] uppercase font-bold">Perkiraan Biaya Pengiriman (Ongkir)</div>
                        <div class="text-[11px] text-slate-300">
                            Tarif Standar: <span id="rateRuleText" class="font-bold text-sky-300">Rp 25.000 / kg (Jalur Laut)</span>
                        </div>
                    </div>
                </div>
                <div class="text-left sm:text-right">
                    <div class="text-xl font-black text-amber-300 font-mono" id="estCostText">Rp 0</div>
                    <div class="text-[10px] text-slate-400">Pembayaran online dapat dilakukan langsung setelah pemesanan</div>
                </div>
            </div>
        </div>

        <!-- 3. Jadwal Keberangkatan & Kedatangan -->
        <div class="glass-panel p-6 rounded-2xl border border-slate-800 shadow-xl space-y-4">
            <h2 class="text-xs font-extrabold text-sky-400 uppercase tracking-wider pb-2 border-b border-slate-800 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                {{ __('app.sec_schedule') }}
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase mb-1.5">{{ __('app.lbl_exp_dep') }} <span class="text-rose-400">*</span></label>
                    <input type="datetime-local" name="expected_departure" value="{{ old('expected_departure') }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:ring-2 focus:ring-sky-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase mb-1.5">{{ __('app.lbl_exp_arr') }} <span class="text-rose-400">*</span></label>
                    <input type="datetime-local" name="expected_arrival" value="{{ old('expected_arrival') }}" required
                        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:ring-2 focus:ring-sky-500">
                </div>
            </div>
        </div>

        <!-- 4. Manifest Rincian Barang -->
        <div class="glass-panel p-6 rounded-2xl border border-slate-800 shadow-xl space-y-4">
            <div class="flex items-center justify-between pb-2 border-b border-slate-800">
                <h2 class="text-xs font-extrabold text-sky-400 uppercase tracking-wider flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-purple-400"></span>
                    {{ __('app.sec_manifest') }}
                </h2>
                <button type="button" onclick="addItemRow()" class="px-3 py-1.5 bg-sky-500/20 text-sky-300 border border-sky-500/40 hover:bg-sky-500/30 rounded-xl text-xs font-bold transition flex items-center gap-1 shadow-sm">
                    {{ __('app.btn_add_item') }}
                </button>
            </div>

            <div id="itemsContainer" class="space-y-3">
                <div class="item-row p-4 rounded-xl border border-slate-800 bg-slate-900/60 grid grid-cols-1 md:grid-cols-4 gap-3 text-xs">
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">{{ __('app.lbl_item_name') }} <span class="text-rose-400">*</span></label>
                        <input type="text" name="items[0][item_name]" required placeholder="Contoh: Semiconductor Memory Chips" class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">{{ __('app.lbl_hs_code') }}</label>
                        <input type="text" name="items[0][hs_code]" placeholder="Contoh: 8542.31" class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white font-mono">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">{{ __('app.lbl_quantity') }}</label>
                        <input type="number" name="items[0][quantity]" value="1" min="1" class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white font-mono">
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-3">
            <a href="{{ route('shipments.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-700 text-slate-300 hover:bg-slate-800 text-xs font-bold transition">
                {{ __('app.btn_cancel') }}
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-sky-600 to-cyan-600 hover:from-sky-500 hover:to-cyan-500 text-white font-extrabold text-xs shadow-lg shadow-sky-500/25 transition">
                {{ __('app.btn_save') }}
            </button>
        </div>
    </form>
</div>

<script>
    let itemIndex = 1;
    function addItemRow() {
        const container = document.getElementById('itemsContainer');
        const row = document.createElement('div');
        row.className = 'item-row p-4 rounded-xl border border-slate-800 bg-slate-900/60 grid grid-cols-1 md:grid-cols-4 gap-3 text-xs relative';
        row.innerHTML = `
            <div class="md:col-span-2">
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">{{ __('app.lbl_item_name') }} <span class="text-rose-400">*</span></label>
                <input type="text" name="items[${itemIndex}][item_name]" required placeholder="Contoh: Peripheral Hardware" class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">{{ __('app.lbl_hs_code') }}</label>
                <input type="text" name="items[${itemIndex}][hs_code]" placeholder="Contoh: 8471.60" class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white font-mono">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">{{ __('app.lbl_quantity') }}</label>
                <input type="number" name="items[${itemIndex}][quantity]" value="1" min="1" class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white font-mono">
            </div>
        `;
        container.appendChild(row);
        itemIndex++;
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
    }

    function updateCostEstimate() {
        const weightInput = document.getElementById('weightInput');
        const costText = document.getElementById('estCostText');
        const rateText = document.getElementById('rateRuleText');
        if (!weightInput || !costText) return;

        const weight = parseFloat(weightInput.value) || 0;
        const isAir = document.getElementById('radioModeAir')?.checked;

        if (isAir) {
            if (rateText) rateText.innerText = 'Rp 85.000 / kg (Jalur Udara - Min Rp 150.000)';
            const cost = weight > 0 ? Math.max(150000, Math.round(weight * 85000)) : 0;
            costText.innerText = 'Rp ' + cost.toLocaleString('id-ID');
        } else {
            if (rateText) rateText.innerText = 'Rp 25.000 / kg (Jalur Laut - Min Rp 50.000)';
            const cost = weight > 0 ? Math.max(50000, Math.round(weight * 25000)) : 0;
            costText.innerText = 'Rp ' + cost.toLocaleString('id-ID');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        updateCostEstimate();
    });
</script>
@endsection
