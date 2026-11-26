@extends('layouts.app', ['title' => __('app.exceptions_title')])

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-3 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">{{ __('app.exceptions_title') }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">{{ __('app.exceptions_subtitle') }}</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('exceptions.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
            <div>
                <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">{{ __('app.col_status') }}</label>
                <select name="status" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500">
                    <option value="">-- {{ __('app.filter_all_status') }} --</option>
                    @foreach($statuses as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>
                        {{ __('app.status_' . strtolower($st)) ?? $st }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">{{ __('app.exc_type') }}</label>
                <select name="type" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500">
                    <option value="">-- {{ __('app.filter_all_types') }} --</option>
                    @foreach($exceptionTypes as $k => $v)
                    <option value="{{ $k }}" {{ request('type') === $k ? 'selected' : '' }}>{{ $v }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">{{ __('app.exc_severity') }}</label>
                <select name="severity" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500">
                    <option value="">-- {{ __('app.filter_all_severities') }} --</option>
                    @foreach($severities as $sev)
                    <option value="{{ $sev }}" {{ request('severity') === $sev ? 'selected' : '' }}>
                        {{ __('app.severity_' . strtolower($sev)) ?? $sev }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="px-5 py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white font-semibold text-xs shadow-sm transition">
                    {{ __('app.btn_apply_filter') }}
                </button>
                <a href="{{ route('exceptions.index') }}" class="px-4 py-2 rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 text-xs font-semibold transition shadow-xs">
                    {{ __('app.btn_reset') }}
                </a>
            </div>
        </form>
    </div>

    <!-- Exceptions List Table -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase font-semibold border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5">{{ __('app.col_shipment_no') }}</th>
                        <th class="px-4 py-3.5">{{ __('app.exc_type') }} &amp; {{ __('app.exc_severity') }}</th>
                        <th class="px-4 py-3.5">{{ __('app.exc_description') }}</th>
                        <th class="px-4 py-3.5">{{ __('app.detected_at') }}</th>
                        <th class="px-4 py-3.5">{{ __('app.col_status') }}</th>
                        <th class="px-4 py-3.5">{{ __('app.exc_resolution') }}</th>
                        <th class="px-5 py-3.5 text-right">{{ __('app.col_actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($exceptions as $exc)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-5 py-4 font-bold">
                            <a href="{{ route('shipments.show', $exc->shipment_id) }}" class="text-blue-600 hover:underline font-mono">
                                {{ $exc->shipment->shipment_number ?? 'Shipment #' . $exc->shipment_id }}
                            </a>
                            <div class="text-[10px] text-slate-400 font-normal">{{ $exc->shipment->customer->name ?? '' }}</div>
                        </td>

                        <td class="px-4 py-4 space-y-1">
                            <div class="font-bold text-slate-900">{{ str_replace('_', ' ', $exc->exception_type) }}</div>
                            <span class="inline-block px-2 py-0.5 rounded text-[9px] font-semibold uppercase
                                {{ $exc->severity === 'HIGH' ? 'bg-rose-50 text-rose-700 border border-rose-200' : ($exc->severity === 'CRITICAL' ? 'bg-purple-50 text-purple-700 border border-purple-200' : 'bg-amber-50 text-amber-700 border border-amber-200') }}">
                                {{ $exc->severity }}
                            </span>
                        </td>

                        <td class="px-4 py-4 max-w-xs">
                            <p class="text-slate-700 text-xs leading-relaxed line-clamp-2">{{ $exc->description }}</p>
                            <span class="text-[10px] text-slate-400 font-mono">{{ __('app.recorded_by') }}: {{ $exc->creator->name ?? 'Operator' }}</span>
                        </td>

                        <td class="px-4 py-4 text-slate-600 font-mono">
                            <div>{{ $exc->detected_at->format('d M Y') }}</div>
                            <div class="text-[10px] text-slate-400">{{ $exc->detected_at->format('H:i') }} WIB</div>
                        </td>

                        <td class="px-4 py-4">
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-semibold uppercase
                                {{ $exc->status === 'RESOLVED' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($exc->status === 'INVESTIGATING' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-rose-50 text-rose-700 border border-rose-200') }}">
                                {{ __('app.status_' . strtolower($exc->status)) ?? $exc->status }}
                            </span>
                        </td>

                        <td class="px-4 py-4 max-w-xs">
                            @if($exc->resolved_at)
                            <div class="text-[11px] text-emerald-700 font-medium leading-snug">
                                {{ $exc->resolution_notes }}
                            </div>
                            <div class="text-[10px] text-slate-400 mt-0.5 font-mono">
                                {{ __('app.resolved_by_info', ['name' => $exc->resolver->name ?? 'Staff', 'time' => $exc->resolved_at->format('d M H:i')]) }}
                            </div>
                            @else
                            <span class="text-slate-400 italic text-[11px]">{{ __('app.under_investigation') }}</span>
                            @endif
                        </td>

                        <td class="px-5 py-4 text-right">
                            <a href="{{ route('shipments.show', $exc->shipment_id) }}" class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-700 font-semibold text-xs transition">
                                {{ __('app.btn_details') }} &rarr;
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-slate-500">{{ __('app.no_exceptions_found') }}</td>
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
