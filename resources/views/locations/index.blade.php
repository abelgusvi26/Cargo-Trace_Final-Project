@extends('layouts.app', ['title' => 'Logistics Hubs & Locations'])

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Logistics Hubs, Ports & Locations</h1>
            <p class="text-xs text-slate-500 mt-0.5">Maritime seaports, air cargo centers, customs gates, and transit waypoints.</p>
        </div>
        @if(auth()->user()->isAdmin())
        <button type="button" onclick="document.getElementById('addLocModal').classList.toggle('hidden')" class="px-4 py-2 bg-sky-600 hover:bg-sky-500 text-white rounded-lg text-xs font-semibold shadow-sm transition">
            + Add New Location Hub
        </button>
        @endif
    </div>

    @if(auth()->user()->isAdmin())
    <div id="addLocModal" class="hidden bg-white p-6 rounded-2xl border border-sky-200 shadow-sm space-y-4">
        <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Register Maritime or Aviation Hub</h2>
        <form method="POST" action="{{ route('locations.store') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 text-xs">
            @csrf
            <div>
                <label class="block text-[10px] font-bold text-slate-700 uppercase mb-1">Hub Name *</label>
                <input type="text" name="name" required placeholder="e.g. Port of Antwerp" class="w-full p-2 border rounded-lg text-xs">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-700 uppercase mb-1">Port/Hub Code *</label>
                <input type="text" name="code" required placeholder="e.g. BEANR" class="w-full p-2 border rounded-lg text-xs uppercase">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-700 uppercase mb-1">Hub Type *</label>
                <select name="type" required class="w-full p-2 border rounded-lg text-xs">
                    <option value="port">Seaport (Maritime)</option>
                    <option value="airport">Air Cargo Center</option>
                    <option value="warehouse">Inland Warehouse</option>
                    <option value="hub">Transit Corridor / Canal</option>
                    <option value="customs">Customs Clearance Point</option>
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-700 uppercase mb-1">City *</label>
                <input type="text" name="city" required placeholder="e.g. Antwerp" class="w-full p-2 border rounded-lg text-xs">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-700 uppercase mb-1">Country *</label>
                <input type="text" name="country" required placeholder="e.g. Belgium" class="w-full p-2 border rounded-lg text-xs">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-700 uppercase mb-1">Coordinates (Lat, Lng) *</label>
                <div class="grid grid-cols-2 gap-2">
                    <input type="number" step="0.0001" name="latitude" required placeholder="51.2194" class="p-2 border rounded-lg text-xs">
                    <input type="number" step="0.0001" name="longitude" required placeholder="4.4025" class="p-2 border rounded-lg text-xs">
                </div>
            </div>

            <div class="sm:col-span-2 md:col-span-3 flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('addLocModal').classList.add('hidden')" class="px-3 py-1.5 rounded-lg border text-slate-600 hover:bg-slate-50 text-xs font-semibold">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-1.5 rounded-lg bg-sky-600 hover:bg-sky-500 text-white font-semibold text-xs">
                    Save Hub
                </button>
            </div>
        </form>
    </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase font-semibold border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5">Hub Name</th>
                        <th class="px-4 py-3.5">Code</th>
                        <th class="px-4 py-3.5">Type</th>
                        <th class="px-4 py-3.5">City & Country</th>
                        <th class="px-4 py-3.5">Coordinates</th>
                        <th class="px-5 py-3.5 text-right">Weather & Map</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($locations as $loc)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-5 py-4 font-bold text-slate-900 text-sm">
                            <a href="{{ route('locations.show', $loc->id) }}" class="text-sky-600 hover:underline">
                                {{ $loc->name }}
                            </a>
                        </td>
                        <td class="px-4 py-4 font-mono font-bold text-sky-700">{{ $loc->code }}</td>
                        <td class="px-4 py-4">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                {{ $loc->type === 'port' ? 'bg-blue-100 text-blue-800' : ($loc->type === 'airport' ? 'bg-sky-100 text-sky-800' : 'bg-slate-100 text-slate-800') }}">
                                {{ $loc->type }}
                            </span>
                        </td>
                        <td class="px-4 py-4 font-medium">{{ $loc->city }}, {{ $loc->country }}</td>
                        <td class="px-4 py-4 font-mono text-[11px] text-slate-500">
                            {{ round($loc->latitude, 4) }}, {{ round($loc->longitude, 4) }}
                        </td>
                        <td class="px-5 py-4 text-right">
                            <a href="{{ route('locations.show', $loc->id) }}" class="text-sky-600 hover:text-sky-800 font-semibold text-xs">
                                Live Telemetry &rarr;
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-6 text-center text-slate-400">No locations configured.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-3 border-t border-slate-200 bg-slate-50">
            {{ $locations->links() }}
        </div>
    </div>
</div>
@endsection
