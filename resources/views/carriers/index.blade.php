@extends('layouts.app', ['title' => 'Carriers Management'])

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Logistics Carriers Management</h1>
            <p class="text-xs text-slate-500 mt-0.5">Maritime shipping lines, intermodal freight providers, and airline cargo carriers.</p>
        </div>
        @if(auth()->user()->isAdmin())
        <button type="button" onclick="document.getElementById('addCarrierModal').classList.toggle('hidden')" class="px-4 py-2 bg-sky-600 hover:bg-sky-500 text-white rounded-lg text-xs font-semibold shadow-sm transition">
            + Register New Carrier
        </button>
        @endif
    </div>

    <!-- Add Carrier Form (Admin) -->
    @if(auth()->user()->isAdmin())
    <div id="addCarrierModal" class="hidden bg-white p-6 rounded-2xl border border-sky-200 shadow-sm space-y-4">
        <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Register Partner Carrier</h2>
        <form method="POST" action="{{ route('carriers.store') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 text-xs">
            @csrf
            <div>
                <label class="block text-[10px] font-bold text-slate-700 uppercase mb-1">Carrier Name *</label>
                <input type="text" name="name" required placeholder="e.g. Hapag-Lloyd" class="w-full p-2 border rounded-lg text-xs">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-700 uppercase mb-1">Carrier Code *</label>
                <input type="text" name="code" required placeholder="e.g. HLCU" class="w-full p-2 border rounded-lg text-xs uppercase">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-700 uppercase mb-1">Contact Email</label>
                <input type="email" name="contact_email" placeholder="contact@carrier.com" class="w-full p-2 border rounded-lg text-xs">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-700 uppercase mb-1">Website URL</label>
                <input type="url" name="website" placeholder="https://..." class="w-full p-2 border rounded-lg text-xs">
            </div>

            <div class="sm:col-span-2 md:col-span-4 flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('addCarrierModal').classList.add('hidden')" class="px-3 py-1.5 rounded-lg border text-slate-600 hover:bg-slate-50 text-xs font-semibold">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-1.5 rounded-lg bg-sky-600 hover:bg-sky-500 text-white font-semibold text-xs">
                    Save Carrier
                </button>
            </div>
        </form>
    </div>
    @endif

    <!-- Carriers Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase font-semibold border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5">Carrier Name</th>
                        <th class="px-4 py-3.5">Code</th>
                        <th class="px-4 py-3.5">Contact Email</th>
                        <th class="px-4 py-3.5">Website</th>
                        <th class="px-4 py-3.5">Active Shipments</th>
                        <th class="px-4 py-3.5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($carriers as $car)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-5 py-4 font-bold text-slate-900 text-sm">{{ $car->name }}</td>
                        <td class="px-4 py-4 font-mono font-bold text-sky-700">{{ $car->code }}</td>
                        <td class="px-4 py-4 text-slate-600">{{ $car->contact_email ?? '-' }}</td>
                        <td class="px-4 py-4">
                            @if($car->website)
                            <a href="{{ $car->website }}" target="_blank" class="text-sky-600 hover:underline">{{ $car->website }}</a>
                            @else
                            -
                            @endif
                        </td>
                        <td class="px-4 py-4 font-bold text-slate-900">{{ $car->shipments_count ?? 0 }}</td>
                        <td class="px-4 py-4">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $car->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                {{ $car->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-6 text-center text-slate-400">No carriers registered.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-3 border-t border-slate-200 bg-slate-50">
            {{ $carriers->links() }}
        </div>
    </div>
</div>
@endsection
