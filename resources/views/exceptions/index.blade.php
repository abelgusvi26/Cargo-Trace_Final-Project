@extends('layouts.app', ['title' => 'Operational Exceptions'])

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Operational Exceptions & Risk Incidents</h1>
            <p class="text-xs text-slate-500 mt-0.5">Centralized tracking of customs holds, weather delays, port congestions, and cargo discrepancies.</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('exceptions.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Status</label>
                <select name="status" class="w-full p-2 rounded-lg border border-slate-300 text-xs">
                    <option value="">All Statuses</option>
                    @foreach($statuses as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Exception Type</label>
                <select name="type" class="w-full p-2 rounded-lg border border-slate-300 text-xs">
                    <option value="">All Types</option>
                    @foreach($exceptionTypes as $k => $v)
                    <option value="{{ $k }}" {{ request('type') === $k ? 'selected' : '' }}>{{ $v }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Severity</label>
                <select name="severity" class="w-full p-2 rounded-lg border border-slate-300 text-xs">
                    <option value="">All Severities</option>
                    @foreach($severities as $sev)
                    <option value="{{ $sev }}" {{ request('severity') === $sev ? 'selected' : '' }}>{{ $sev }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 text-white font-semibold hover:bg-slate-800 transition">
                    Filter
                </button>
                <a href="{{ route('exceptions.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-50 transition">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Exceptions List -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase font-semibold border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5">Shipment</th>
                        <th class="px-4 py-3.5">Type & Severity</th>
                        <th class="px-4 py-3.5">Description</th>
                        <th class="px-4 py-3.5">Detected At</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5">Resolution</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($exceptions as $exc)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-5 py-4 font-bold">
                            <a href="{{ route('shipments.show', $exc->shipment_id) }}" class="text-sky-600 hover:underline">
                                {{ $exc->shipment->shipment_number ?? 'Shipment #' . $exc->shipment_id }}
                            </a>
                            <div class="text-[10px] text-slate-400 font-normal">{{ $exc->shipment->customer->name ?? '' }}</div>
                        </td>

                        <td class="px-4 py-4 space-y-1">
                            <div class="font-bold text-slate-900">{{ str_replace('_', ' ', $exc->exception_type) }}</div>
                            <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-black uppercase
                                {{ $exc->severity === 'HIGH' ? 'bg-red-100 text-red-800' : ($exc->severity === 'CRITICAL' ? 'bg-purple-100 text-purple-800' : 'bg-amber-100 text-amber-800') }}">
                                {{ $exc->severity }}
                            </span>
                        </td>

                        <td class="px-4 py-4 max-w-xs">
                            <p class="text-slate-600 text-xs leading-relaxed line-clamp-2">{{ $exc->description }}</p>
                            <span class="text-[10px] text-slate-400">By: {{ $exc->creator->name ?? 'Operator' }}</span>
                        </td>

                        <td class="px-4 py-4 text-slate-600">
                            <div>{{ $exc->detected_at->format('d M Y') }}</div>
                            <div class="text-[10px] text-slate-400">{{ $exc->detected_at->format('H:i') }} UTC</div>
                        </td>

                        <td class="px-4 py-4">
                            <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                {{ $exc->status === 'RESOLVED' ? 'bg-emerald-100 text-emerald-800' : ($exc->status === 'INVESTIGATING' ? 'bg-blue-100 text-blue-800' : 'bg-rose-100 text-rose-800') }}">
                                {{ $exc->status }}
                            </span>
                        </td>

                        <td class="px-4 py-4 max-w-xs">
                            @if($exc->resolved_at)
                            <div class="text-[11px] text-emerald-700 font-medium leading-snug">
                                {{ $exc->resolution_notes }}
                            </div>
                            <div class="text-[10px] text-slate-400 mt-0.5">
                                Resolved by {{ $exc->resolver->name ?? 'Staff' }} on {{ $exc->resolved_at->format('d M H:i') }}
                            </div>
                            @else
                            <span class="text-slate-400 italic text-[11px]">Under investigation</span>
                            @endif
                        </td>

                        <td class="px-5 py-4 text-right">
                            <a href="{{ route('shipments.show', $exc->shipment_id) }}" class="text-sky-600 hover:text-sky-800 font-semibold text-xs">
                                View &rarr;
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-slate-400">No exceptions reported matching your criteria.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-3 border-t border-slate-200 bg-slate-50">
            {{ $exceptions->links() }}
        </div>
    </div>
</div>
@endsection
