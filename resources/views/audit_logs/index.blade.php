@extends('layouts.app', ['title' => __('app.audit_logs_title')])

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-3 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">{{ __('app.audit_logs_title') }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">{{ __('app.audit_logs_subtitle') }}</p>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('audit-logs.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
            <div>
                <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">{{ __('app.search_action_entity') }}</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('app.search_action_placeholder') }}"
                    class="w-full px-3.5 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">{{ __('app.filter_action_type') }}</label>
                <select name="action" class="w-full px-3.5 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500">
                    <option value="">-- {{ __('app.all_system_actions') }} --</option>
                    <option value="created_shipment" {{ request('action') === 'created_shipment' ? 'selected' : '' }}>created_shipment</option>
                    <option value="transitioned_shipment_status" {{ request('action') === 'transitioned_shipment_status' ? 'selected' : '' }}>transitioned_shipment_status</option>
                    <option value="added_tracking_event" {{ request('action') === 'added_tracking_event' ? 'selected' : '' }}>added_tracking_event</option>
                    <option value="logged_shipment_exception" {{ request('action') === 'logged_shipment_exception' ? 'selected' : '' }}>logged_shipment_exception</option>
                    <option value="updated_shipment_exception" {{ request('action') === 'updated_shipment_exception' ? 'selected' : '' }}>updated_shipment_exception</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="px-5 py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white font-semibold text-xs shadow-sm transition">
                    {{ __('app.btn_apply_filter') }}
                </button>
                <a href="{{ route('audit-logs.index') }}" class="px-4 py-2 rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 text-xs font-semibold transition shadow-xs">
                    {{ __('app.btn_reset') }}
                </a>
            </div>
        </form>
    </div>

    <!-- Audit Logs Table -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase font-semibold border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5">{{ __('app.col_timestamp') }}</th>
                        <th class="px-4 py-3.5">{{ __('app.col_actor') }}</th>
                        <th class="px-4 py-3.5">{{ __('app.col_action') }}</th>
                        <th class="px-4 py-3.5">{{ __('app.col_target_entity') }}</th>
                        <th class="px-4 py-3.5">{{ __('app.col_ip_client') }}</th>
                        <th class="px-5 py-3.5">{{ __('app.col_payload') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-mono text-[11px]">
                    @forelse($logs as $log)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-5 py-3 text-slate-500 whitespace-nowrap">
                            {{ $log->created_at->format('Y-m-d H:i:s') }}
                        </td>

                        <td class="px-4 py-3 font-sans">
                            <span class="font-bold text-slate-900 text-xs">{{ $log->user->name ?? 'System Automated' }}</span>
                            <div class="text-[10px] text-slate-500 font-sans">{{ $log->user->email ?? 'internal-cron' }}</div>
                        </td>

                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded font-semibold uppercase text-[10px] bg-blue-50 text-blue-700 border border-blue-200 font-sans">
                                {{ $log->action }}
                            </span>
                        </td>

                        <td class="px-4 py-3 text-slate-700">
                            {{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}
                        </td>

                        <td class="px-4 py-3 text-slate-500 max-w-xs truncate" title="{{ $log->user_agent }}">
                            {{ $log->ip_address ?? '127.0.0.1' }}
                        </td>

                        <td class="px-5 py-3 max-w-md font-mono text-[10px]">
                            @if($log->new_values)
                            <details class="cursor-pointer">
                                <summary class="text-blue-600 hover:text-blue-700 font-sans font-semibold">{!! __('app.inspect_payload') !!}</summary>
                                <pre class="mt-1.5 p-3 bg-slate-50 text-slate-800 rounded-lg border border-slate-200 overflow-x-auto text-[10px] max-h-40">{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                            </details>
                            @else
                            <span class="text-slate-400">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-slate-500 font-sans">{{ __('app.no_audit_logs') }}</td>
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
