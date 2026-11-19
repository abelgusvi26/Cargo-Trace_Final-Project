@extends('layouts.app', ['title' => __('app.audit_logs_title')])

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-3 border-b border-slate-800">
        <div>
            <h1 class="text-2xl font-black text-white tracking-tight">{{ __('app.audit_logs_title') }}</h1>
            <p class="text-xs text-slate-400 mt-0.5">{{ __('app.audit_logs_subtitle') }}</p>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="glass-panel p-5 rounded-2xl border border-slate-800 shadow-xl">
        <form method="GET" action="{{ route('audit-logs.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Cari Aksi / Entitas</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari berdasarkan aksi atau entitas..."
                    class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:ring-2 focus:ring-sky-500">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Filter Jenis Aksi</label>
                <select name="action" class="w-full px-3.5 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white focus:ring-2 focus:ring-sky-500">
                    <option value="">-- Semua Aksi Sistem --</option>
                    <option value="created_shipment" {{ request('action') === 'created_shipment' ? 'selected' : '' }}>created_shipment</option>
                    <option value="transitioned_shipment_status" {{ request('action') === 'transitioned_shipment_status' ? 'selected' : '' }}>transitioned_shipment_status</option>
                    <option value="added_tracking_event" {{ request('action') === 'added_tracking_event' ? 'selected' : '' }}>added_tracking_event</option>
                    <option value="logged_shipment_exception" {{ request('action') === 'logged_shipment_exception' ? 'selected' : '' }}>logged_shipment_exception</option>
                    <option value="updated_shipment_exception" {{ request('action') === 'updated_shipment_exception' ? 'selected' : '' }}>updated_shipment_exception</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="px-5 py-2 rounded-xl bg-sky-600 hover:bg-sky-500 text-white font-bold text-xs shadow-md transition">
                    {{ __('app.btn_apply_filter') }}
                </button>
                <a href="{{ route('audit-logs.index') }}" class="px-4 py-2 rounded-xl border border-slate-700 text-slate-300 hover:bg-slate-800 text-xs font-bold transition">
                    {{ __('app.btn_reset') }}
                </a>
            </div>
        </form>
    </div>

    <!-- Audit Logs Table -->
    <div class="glass-panel rounded-2xl border border-slate-800 shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-900 text-slate-400 uppercase font-semibold border-b border-slate-800">
                    <tr>
                        <th class="px-5 py-3.5">Waktu Kejadian</th>
                        <th class="px-4 py-3.5">Aktor / Pengguna</th>
                        <th class="px-4 py-3.5">Aksi Sistem</th>
                        <th class="px-4 py-3.5">Target Entitas</th>
                        <th class="px-4 py-3.5">Alamat IP & Client</th>
                        <th class="px-5 py-3.5">Muatan Payload Forensik</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 text-slate-300 font-mono text-[11px]">
                    @forelse($logs as $log)
                    <tr class="hover:bg-slate-900/40 transition">
                        <td class="px-5 py-3 text-slate-400 whitespace-nowrap">
                            {{ $log->created_at->format('Y-m-d H:i:s') }}
                        </td>

                        <td class="px-4 py-3 font-sans">
                            <span class="font-bold text-white text-xs">{{ $log->user->name ?? 'System Automated' }}</span>
                            <div class="text-[10px] text-slate-400 font-sans">{{ $log->user->email ?? 'internal-cron' }}</div>
                        </td>

                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded font-bold uppercase text-[10px] bg-sky-500/20 text-sky-300 border border-sky-500/30 font-sans">
                                {{ $log->action }}
                            </span>
                        </td>

                        <td class="px-4 py-3 text-slate-300">
                            {{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}
                        </td>

                        <td class="px-4 py-3 text-slate-400 max-w-xs truncate" title="{{ $log->user_agent }}">
                            {{ $log->ip_address ?? '127.0.0.1' }}
                        </td>

                        <td class="px-5 py-3 max-w-md font-mono text-[10px]">
                            @if($log->new_values)
                            <details class="cursor-pointer">
                                <summary class="text-sky-400 hover:text-sky-300 font-sans font-bold">Inspeksi Data Payload &rarr;</summary>
                                <pre class="mt-1.5 p-3 bg-slate-950 text-cyan-300 rounded-xl border border-slate-800 overflow-x-auto text-[10px] max-h-40">{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                            </details>
                            @else
                            <span class="text-slate-500">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-slate-400 font-sans">Belum ada jejak audit tercatat dalam sistem.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-3 border-t border-slate-800 bg-slate-900/60">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection
