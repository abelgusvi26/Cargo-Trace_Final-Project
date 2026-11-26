@extends('layouts.app', ['title' => __('app.edit_shipment_title') . ' ' . $shipment->shipment_number])

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between pb-3 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">{{ __('app.edit_shipment_title') }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">{{ __('app.edit_shipment_desc') }} <span class="font-mono text-blue-600 font-bold">{{ $shipment->shipment_number }}</span></p>
        </div>
        <a href="{{ route('shipments.show', $shipment->id) }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 transition flex items-center gap-1">
            &larr; {{ __('app.back_to_details') }}
        </a>
    </div>

    <form method="POST" action="{{ route('shipments.update', $shipment->id) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- 1. Pemesanan & Operator -->
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
            <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-100 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                {{ __('app.sec_booking') }}
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">{{ __('app.lbl_carrier') }}</label>
                    <select name="carrier_id" class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500">
                        @foreach($carriers as $car)
                        <option value="{{ $car->id }}" {{ $shipment->carrier_id == $car->id ? 'selected' : '' }}>
                            {{ $car->name }} ({{ $car->code }})
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">{{ __('app.lbl_cargo_type') }}</label>
                    <input type="text" name="cargo_type" value="{{ old('cargo_type', $shipment->cargo_type) }}" required
                        class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">{{ __('app.lbl_weight') }}</label>
                    <input type="number" step="0.01" name="weight" value="{{ old('weight', $shipment->weight) }}" required
                        class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 font-mono">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">{{ __('app.lbl_volume') }}</label>
                    <input type="number" step="0.01" name="volume" value="{{ old('volume', $shipment->volume) }}"
                        class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500 font-mono">
                </div>
            </div>
        </div>

        <!-- 2. Jadwal & Estimasi Kedatangan -->
        <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm space-y-4">
            <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-100 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                {{ __('app.sec_schedule') }}
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">{{ __('app.lbl_exp_dep') }}</label>
                    <input type="datetime-local" name="expected_departure"
                        value="{{ old('expected_departure', $shipment->expected_departure->format('Y-m-d\TH:i')) }}" required
                        class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">{{ __('app.lbl_exp_arr') }}</label>
                    <input type="datetime-local" name="expected_arrival"
                        value="{{ old('expected_arrival', $shipment->expected_arrival->format('Y-m-d\TH:i')) }}" required
                        class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">{{ __('app.estimated_arrival') }} (ETA)</label>
                    <input type="datetime-local" name="estimated_arrival"
                        value="{{ old('estimated_arrival', $shipment->estimated_arrival ? $shipment->estimated_arrival->format('Y-m-d\TH:i') : '') }}"
                        class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase mb-1.5">{{ __('app.delay_reason_label') }}</label>
                    <input type="text" name="delay_reason" value="{{ old('delay_reason', $shipment->delay_reason) }}"
                        placeholder="{{ __('app.delay_reason_placeholder') }}"
                        class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-3">
            <a href="{{ route('shipments.show', $shipment->id) }}" class="px-4 py-2 rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 text-xs font-medium transition shadow-xs">
                {{ __('app.btn_cancel') }}
            </a>
            <button type="submit" class="px-5 py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white font-semibold text-xs shadow-sm transition">
                {{ __('app.btn_save_changes') }}
            </button>
        </div>
            <a href="{{ route('shipments.show', $shipment->id) }}" class="px-5 py-2.5 rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 text-xs font-semibold transition shadow-xs">
                {{ __('app.btn_cancel') }}
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-white font-semibold text-xs shadow-sm transition">
                {{ __('app.btn_save_changes') }}
            </button>
        </div>
    </form>
</div>
@endsection
