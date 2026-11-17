@extends('layouts.app', ['title' => 'Create Shipment'])

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between pb-2 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Create New Consignment</h1>
            <p class="text-xs text-slate-500 mt-0.5">Register shipment schedule, carrier booking, origin/destination hubs, and item manifest.</p>
        </div>
        <a href="{{ route('shipments.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
            &larr; Back to Directory
        </a>
    </div>

    <form method="POST" action="{{ route('shipments.store') }}" class="space-y-6">
        @csrf

        <!-- 1. Booking & Parties Information -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-100">
                1. Booking & Parties
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Custom Shipment # (Optional)</label>
                    <input type="text" name="shipment_number" value="{{ old('shipment_number') }}" placeholder="Auto-generated if empty"
                        class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Customer / Consignee <span class="text-red-500">*</span></label>
                    <select name="customer_id" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500">
                        <option value="">Select Customer Account</option>
                        @foreach($customers as $c)
                        <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->name }} ({{ $c->company ?? $c->email }})
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Logistics Carrier <span class="text-red-500">*</span></label>
                    <select name="carrier_id" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500">
                        <option value="">Select Carrier</option>
                        @foreach($carriers as $car)
                        <option value="{{ $car->id }}" {{ old('carrier_id') == $car->id ? 'selected' : '' }}>
                            {{ $car->name }} ({{ $car->code }})
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- 2. Origin, Destination & Cargo Parameters -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-100">
                2. Routing & Cargo Specifications
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Origin Port / Hub <span class="text-red-500">*</span></label>
                    <select name="origin_id" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500">
                        <option value="">Select Origin Hub</option>
                        @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ old('origin_id') == $loc->id ? 'selected' : '' }}>
                            {{ $loc->name }} ({{ $loc->city }}, {{ $loc->country }})
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Destination Port / Hub <span class="text-red-500">*</span></label>
                    <select name="destination_id" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500">
                        <option value="">Select Destination Hub</option>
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
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Cargo Type <span class="text-red-500">*</span></label>
                    <input type="text" name="cargo_type" value="{{ old('cargo_type', 'General Cargo') }}" required
                        placeholder="e.g. Industrial Electronics" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Total Weight (kg) <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" name="weight" value="{{ old('weight') }}" required placeholder="12500.00"
                        class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Volume (m³)</label>
                    <input type="number" step="0.01" name="volume" value="{{ old('volume', 0) }}" placeholder="35.50"
                        class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500">
                </div>
            </div>
        </div>

        <!-- 3. Voyage Schedules & ETA -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-100">
                3. Voyage Schedule & ETA Variance
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Expected Departure <span class="text-red-500">*</span></label>
                    <input type="datetime-local" name="expected_departure" value="{{ old('expected_departure') }}" required
                        class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Expected Arrival <span class="text-red-500">*</span></label>
                    <input type="datetime-local" name="expected_arrival" value="{{ old('expected_arrival') }}" required
                        class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Initial Estimated Arrival (ETA)</label>
                    <input type="datetime-local" name="estimated_arrival" value="{{ old('estimated_arrival') }}"
                        class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500">
                    <span class="text-[10px] text-slate-400">If later than expected arrival, delay rule will trigger.</span>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase mb-1">Special Handling Instructions / Notes</label>
                <textarea name="notes" rows="2" placeholder="e.g. Maintain dry container atmosphere, prioritize customs declaration"
                    class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-sky-500">{{ old('notes') }}</textarea>
            </div>
        </div>

        <!-- 4. Discrete Item Manifest (Slide 11: shipment_items) -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                <div>
                    <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">4. Consignment Item Manifest</h2>
                    <p class="text-xs text-slate-400">Add detailed items contained inside this shipment</p>
                </div>
                <button type="button" onclick="addItemRow()" class="px-2.5 py-1 bg-sky-50 text-sky-700 border border-sky-200 hover:bg-sky-100 rounded text-xs font-semibold transition">
                    + Add Another Item
                </button>
            </div>

            <div id="itemsContainer" class="space-y-3">
                <div class="item-row p-3 rounded-xl border border-slate-200 bg-slate-50/50 grid grid-cols-1 md:grid-cols-4 gap-2 text-xs">
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-semibold text-slate-500 uppercase">Item Description</label>
                        <input type="text" name="items[0][item_name]" required placeholder="e.g. Semiconductor Chips" class="w-full p-1.5 rounded border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-[10px] font-semibold text-slate-500 uppercase">HS Code</label>
                        <input type="text" name="items[0][hs_code]" placeholder="e.g. 8542.31" class="w-full p-1.5 rounded border border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-[10px] font-semibold text-slate-500 uppercase">Quantity</label>
                        <input type="number" name="items[0][quantity]" value="1" min="1" class="w-full p-1.5 rounded border border-slate-300 text-xs">
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4">
            <a href="{{ route('shipments.index') }}" class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold transition">
                Cancel
            </a>
            <button type="submit" class="px-6 py-2.5 rounded-lg bg-sky-600 hover:bg-sky-500 text-white font-semibold text-xs shadow-md transition">
                Create & Initialize Shipment Lifecycle
            </button>
        </div>
    </form>
</div>

<script>
    let itemIndex = 1;
    function addItemRow() {
        const container = document.getElementById('itemsContainer');
        const row = document.createElement('div');
        row.className = 'item-row p-3 rounded-xl border border-slate-200 bg-slate-50/50 grid grid-cols-1 md:grid-cols-4 gap-2 text-xs relative';
        row.innerHTML = `
            <div class="md:col-span-2">
                <label class="block text-[10px] font-semibold text-slate-500 uppercase">Item Description</label>
                <input type="text" name="items[${itemIndex}][item_name]" required placeholder="e.g. Peripheral Hardware" class="w-full p-1.5 rounded border border-slate-300 text-xs">
            </div>
            <div>
                <label class="block text-[10px] font-semibold text-slate-500 uppercase">HS Code</label>
                <input type="text" name="items[${itemIndex}][hs_code]" placeholder="e.g. 8471.60" class="w-full p-1.5 rounded border border-slate-300 text-xs">
            </div>
            <div>
                <label class="block text-[10px] font-semibold text-slate-500 uppercase">Quantity</label>
                <input type="number" name="items[${itemIndex}][quantity]" value="1" min="1" class="w-full p-1.5 rounded border border-slate-300 text-xs">
            </div>
        `;
        container.appendChild(row);
        itemIndex++;
    }
</script>
@endsection
