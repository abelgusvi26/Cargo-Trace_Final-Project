@extends('layouts.app', ['title' => 'System Audit Trail'])

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Security & Governance Audit Trail</h1>
            <p class="text-xs text-slate-500 mt-0.5">Immutable change log recording user actions, entity updates, and IP addresses (Slide 10).</p>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('audit-logs.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Search Action / Entity</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search action or entity..."
                    class="w-full p-2 rounded-lg border border-slate-300 text-xs">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Filter Action</label>
                <select name="action" class="w-full p-2 rounded-lg border border-slate-300 text-xs">
                    <option value="">All Actions</option>
                    <option value="created_shipment" {{ request('action') === 'created_shipment' ? 'selected' : '' }}>created_shipment</option>
                    <option value="transitioned_shipment_status" {{ request('action') === 'transitioned_shipment_status' ? 'selected' : '' }}>transitioned_shipment_status</option>
                    <option value="added_tracking_event" {{ request('action') === 'added_tracking_event' ? 'selected' : '' }}>added_tracking_event</option>
                    <option value="logged_shipment_exception" {{ request('action') === 'logged_shipment_exception' ? 'selected' : '' }}>logged_shipment_exception</option>
                    <option value="updated_shipment_exception" {{ request('action') === 'updated_shipment_exception' ? 'selected' : '' }}>updated_shipment_exception</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 text-white font-semibold hover:bg-slate-800 transition">
                    Filter Logs
                </button>
                <a href="{{ route('audit-logs.index') }}" class="px-3 py-2 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-50 transition">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase font-semibold border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5">Timestamp</th>
                        <th class="px-4 py-3.5">Actor</th>
                        <th class="px-4 py-3.5">Action</th>
                        <th class="px-4 py-3.5">Entity</th>
                        <th class="px-4 py-3.5">IP & User Agent</th>
                        <th class="px-5 py-3.5">Changes (Old &rarr; New)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-mono text-[11px]">
                    @forelse($logs as $log)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-5 py-3 text-slate-500 whitespace-nowrap">
                            {{ $log->created_at->format('Y-m-d H:i:s') }}
                        </td>

                        <td class="px-4 py-3 font-sans">
                            <span class="font-bold text-slate-900 text-xs">{{ $log->user->name ?? 'System' }}</span>
                            <div class="text-[10px] text-slate-400 font-sans">{{ $log->user->email ?? 'automated' }}</div>
                        </td>

                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded font-bold uppercase text-[10px] bg-slate-100 text-slate-800 font-sans">
                                {{ $log->action }}
                            </span>
                        </td>

                        <td class="px-4 py-3 text-slate-600">
                            {{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}
                        </td>

                        <td class="px-4 py-3 text-slate-500 max-w-xs truncate" title="{{ $log->user_agent }}">
                            {{ $log->ip_address ?? '127.0.0.1' }}
                        </td>

                        <td class="px-5 py-3 max-w-md font-mono text-[10px]">
                            @if($log->new_values)
                            <details class="cursor-pointer">
                                <summary class="text-sky-600 hover:underline font-sans font-semibold">Inspect Payload</summary>
                                <pre class="mt-1 p-2 bg-slate-900 text-sky-300 rounded overflow-x-auto text-[10px] max-h-40">{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                            </details>
                            @else
                            <span class="text-slate-400">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-6 text-center text-slate-400 font-sans">No audit records found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-3 border-t border-slate-200 bg-slate-50">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection
