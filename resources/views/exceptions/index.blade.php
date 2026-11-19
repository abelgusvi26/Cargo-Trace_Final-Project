@extends('layouts.app', ['title' => __('app.exceptions_title')])

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-3 border-b border-slate-800">
        <div>
            <h1 class="text-2xl font-black text-white tracking-tight">{{ __('app.exceptions_title') }}</h1>
            <p class="text-xs text-slate-400 mt-0.5">{{ __('app.exceptions_subtitle') }}</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="glass-panel p-5 rounded-2xl border border-slate-800 shadow-xl">
        <form method="GET" action="{{ route('exceptions.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">{{ __('app.col_status') }}</label>
                <select name="status" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:ring-2 focus:ring-sky-500">
                    <option value="">-- {{ __('app.filter_all_status') }} --</option>
                    @foreach($statuses as $st)
                    <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>
                        {{ __('app.status_' . strtolower($st)) ?? $st }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">{{ __('app.exc_type') }}</label>
                <select name="type" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:ring-2 focus:ring-sky-500">
                    <option value="">-- Semua Jenis Gangguan --</option>
                    @foreach($exceptionTypes as $k => $v)
                    <option value="{{ $k }}" {{ request('type') === $k ? 'selected' : '' }}>{{ $v }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">{{ __('app.exc_severity') }}</label>
                <select name="severity" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:ring-2 focus:ring-sky-500">
                    <option value="">-- Semua Tingkat Keparahan --</option>
                    @foreach($severities as $sev)
                    <option value="{{ $sev }}" {{ request('severity') === $sev ? 'selected' : '' }}>
                        {{ __('app.severity_' . strtolower($sev)) ?? $sev }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="px-5 py-2 rounded-xl bg-sky-600 hover:bg-sky-500 text-white font-bold text-xs shadow-md transition">
                    {{ __('app.btn_apply_filter') }}
                </button>
                <a href="{{ route('exceptions.index') }}" class="px-4 py-2 rounded-xl border border-slate-700 text-slate-300 hover:bg-slate-800 text-xs font-bold transition">
                    {{ __('app.btn_reset') }}
                </a>
            </div>
        </form>
    </div>

    <!-- Exceptions List Table -->
    <div class="glass-panel rounded-2xl border border-slate-800 shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-900 text-slate-400 uppercase font-semibold border-b border-slate-800">
                    <tr>
                        <th class="px-5 py-3.5">{{ __('app.col_shipment_no') }}</th>
                        <th class="px-4 py-3.5">{{ __('app.exc_type') }} & {{ __('app.exc_severity') }}</th>
                        <th class="px-4 py-3.5">{{ __('app.exc_description') }}</th>
                        <th class="px-4 py-3.5">Terdeteksi</th>
                        <th class="px-4 py-3.5">{{ __('app.col_status') }}</th>
                        <th class="px-4 py-3.5">{{ __('app.exc_resolution') }}</th>
                        <th class="px-5 py-3.5 text-right">{{ __('app.col_actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 text-slate-300">
                    @forelse($exceptions as $exc)
                    <tr class="hover:bg-slate-900/40 transition">
                        <td class="px-5 py-4 font-bold">
                            <a href="{{ route('shipments.show', $exc->shipment_id) }}" class="text-sky-400 hover:underline font-mono">
                                {{ $exc->shipment->shipment_number ?? 'Shipment #' . $exc->shipment_id }}
                            </a>
                            <div class="text-[10px] text-slate-400 font-normal">{{ $exc->shipment->customer->name ?? '' }}</div>
                        </td>

                        <td class="px-4 py-4 space-y-1">
                            <div class="font-bold text-white">{{ str_replace('_', ' ', $exc->exception_type) }}</div>
                            <span class="inline-block px-2 py-0.5 rounded text-[9px] font-black uppercase
                                {{ $exc->severity === 'HIGH' ? 'bg-rose-500/20 text-rose-300 border border-rose-500/40' : ($exc->severity === 'CRITICAL' ? 'bg-purple-500/20 text-purple-300 border border-purple-500/40' : 'bg-amber-500/20 text-amber-300 border border-amber-500/40') }}">
                                {{ $exc->severity }}
                            </span>
                        </td>

                        <td class="px-4 py-4 max-w-xs">
                            <p class="text-slate-300 text-xs leading-relaxed line-clamp-2">{{ $exc->description }}</p>
                            <span class="text-[10px] text-slate-400 font-mono">Oleh: {{ $exc->creator->name ?? 'Operator' }}</span>
                        </td>

                        <td class="px-4 py-4 text-slate-300 font-mono">
                            <div>{{ $exc->detected_at->format('d M Y') }}</div>
                            <div class="text-[10px] text-slate-400">{{ $exc->detected_at->format('H:i') }} WIB</div>
                        </td>

                        <td class="px-4 py-4">
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase
                                {{ $exc->status === 'RESOLVED' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40' : ($exc->status === 'INVESTIGATING' ? 'bg-sky-500/20 text-sky-300 border border-sky-500/40' : 'bg-rose-500/20 text-rose-300 border border-rose-500/40') }}">
                                {{ __('app.status_' . strtolower($exc->status)) ?? $exc->status }}
                            </span>
                        </td>

                        <td class="px-4 py-4 max-w-xs">
                            @if($exc->resolved_at)
                            <div class="text-[11px] text-emerald-400 font-medium leading-snug">
                                {{ $exc->resolution_notes }}
                            </div>
                            <div class="text-[10px] text-slate-400 mt-0.5 font-mono">
                                Diselesaikan oleh {{ $exc->resolver->name ?? 'Staf' }} pada {{ $exc->resolved_at->format('d M H:i') }}
                            </div>
                            @else
                            <span class="text-slate-400 italic text-[11px]">Sedang dalam investigasi tim</span>
                            @endif
                        </td>

                        <td class="px-5 py-4 text-right">
                            <a href="{{ route('shipments.show', $exc->shipment_id) }}" class="inline-flex items-center gap-1 text-sky-400 hover:text-sky-300 font-bold text-xs transition">
                                {{ __('app.btn_details') }} &rarr;
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-slate-400">Tidak ada gangguan operasional yang sesuai dengan kriteria filter.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-3 border-t border-slate-800 bg-slate-900/60">
            {{ $exceptions->links() }}
        </div>
    </div>
</div>
@endsection
