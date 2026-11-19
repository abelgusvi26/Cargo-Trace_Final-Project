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

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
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
                    <select name="carrier_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:ring-2 focus:ring-sky-500">
                        <option value="">-- Pilih Operator Armada --</option>
                        @foreach($carriers as $car)
                        <option value="{{ $car->id }}" {{ old('carrier_id') == $car->id ? 'selected' : '' }}>
                            {{ $car->name }} ({{ $car->code }})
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
                    <select name="origin_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:ring-2 focus:ring-sky-500">
                        <option value="">-- Pilih Pelabuhan / Hub Asal --</option>
                        @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ old('origin_id') == $loc->id ? 'selected' : '' }}>
                            {{ $loc->name }} ({{ $loc->city }}, {{ $loc->country }})
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase mb-1.5">{{ __('app.lbl_destination') }} <span class="text-rose-400">*</span></label>
                    <select name="destination_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:ring-2 focus:ring-sky-500">
                        <option value="">-- Pilih Pelabuhan / Hub Tujuan --</option>
                        @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ old('destination_id') == $loc->id ? 'selected' : '' }}>
                            {{ $loc->name }} ({{ $loc->city }}, {{ $loc->country }})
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
                    <input type="number" step="0.01" name="weight" value="{{ old('weight') }}" required placeholder="12500.00"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-500 focus:ring-2 focus:ring-sky-500 font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase mb-1.5">Volume (m³)</label>
                    <input type="number" step="0.01" name="volume" value="{{ old('volume') }}" placeholder="45.50"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-500 focus:ring-2 focus:ring-sky-500 font-mono">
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
</script>
@endsection
