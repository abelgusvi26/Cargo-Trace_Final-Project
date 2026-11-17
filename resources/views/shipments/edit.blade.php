@extends('layouts.app', ['title' => 'Edit Shipment ' . $shipment->shipment_number])

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between pb-2 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Edit Shipment Parameters</h1>
            <p class="text-xs text-slate-500 mt-0.5">Update schedules, carriers, routing, and estimated arrival.</p>
        </div>
        <a href="{{ route('shipments.show', $shipment->id) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
            &larr; Back to Details
        </a>
    </div>

    <form method="POST" action="{{ route('shipments.update', $shipment->id) }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-100">
                Logistics & Carrier Booking
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Carrier</label>
                    <select name="carrier_id" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500">
                        @foreach($carriers as $car)
                        <option value="{{ $car->id }}" {{ $shipment->carrier_id == $car->id ? 'selected' : '' }}>
                            {{ $car->name }} ({{ $car->code }})
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Cargo Type</label>
                    <input type="text" name="cargo_type" value="{{ old('cargo_type', $shipment->cargo_type) }}" required
                        class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Weight (kg)</label>
                    <input type="number" step="0.01" name="weight" value="{{ old('weight', $shipment->weight) }}" required
                        class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Volume (m³)</label>
                    <input type="number" step="0.01" name="volume" value="{{ old('volume', $shipment->volume) }}"
                        class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500">
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-100">
                Voyage Timetable & ETA
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Expected Departure</label>
                    <input type="datetime-local" name="expected_departure"
                        value="{{ old('expected_departure', $shipment->expected_departure ? $shipment->expected_departure->format('Y-m-d\TH:i') : '') }}"
                        class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Expected Arrival</label>
                    <input type="datetime-local" name="expected_arrival"
                        value="{{ old('expected_arrival', $shipment->expected_arrival ? $shipment->expected_arrival->format('Y-m-d\TH:i') : '') }}"
                        class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Estimated Arrival (ETA)</label>
                    <input type="datetime-local" name="estimated_arrival"
                        value="{{ old('estimated_arrival', $shipment->estimated_arrival ? $shipment->estimated_arrival->format('Y-m-d\TH:i') : '') }}"
                        class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Notes</label>
                <textarea name="notes" rows="3" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500">{{ old('notes', $shipment->notes) }}</textarea>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('shipments.show', $shipment->id) }}" class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold transition">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-lg bg-sky-600 hover:bg-sky-500 text-white font-semibold text-xs shadow-md transition">
                Save Changes
            </button>
        </div>
    </form>
</div>
@endsection
