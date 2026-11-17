@extends('layouts.app', ['title' => 'Notifications'])

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between pb-2 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">System & Visibility Notifications</h1>
            <p class="text-xs text-slate-500 mt-0.5">In-app operational alerts, delay warnings, and milestone progression updates.</p>
        </div>
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button type="submit" class="px-3 py-1.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold transition">
                Mark All as Read
            </button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm divide-y divide-slate-100 overflow-hidden">
        @forelse($notifications as $notif)
        <div class="p-4 flex items-start justify-between gap-4 {{ is_null($notif->read_at) ? 'bg-sky-50/30' : '' }} hover:bg-slate-50 transition">
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    @if(is_null($notif->read_at))
                    <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                    @endif
                    <h2 class="text-xs font-bold text-slate-900">{{ $notif->title }}</h2>
                    <span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase
                        {{ $notif->type === 'exception_alert' ? 'bg-red-100 text-red-800' : ($notif->type === 'delay_alert' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-700') }}">
                        {{ str_replace('_', ' ', $notif->type) }}
                    </span>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">{{ $notif->message }}</p>
                <div class="text-[10px] text-slate-400">{{ $notif->created_at->diffForHumans() }}</div>
            </div>

            <div class="flex items-center gap-2 flex-shrink-0">
                @if(is_null($notif->read_at))
                <form method="POST" action="{{ route('notifications.read', $notif->id) }}">
                    @csrf
                    <button type="submit" class="px-2.5 py-1 rounded bg-sky-50 hover:bg-sky-100 text-sky-700 font-semibold text-xs transition">
                        View & Mark Read &rarr;
                    </button>
                </form>
                @elseif($notif->link)
                <a href="{{ $notif->link }}" class="text-xs text-slate-500 hover:text-sky-600 font-medium">View &rarr;</a>
                @endif
            </div>
        </div>
        @empty
        <div class="p-8 text-center text-xs text-slate-400">
            No notifications in your inbox.
        </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $notifications->links() }}
    </div>
</div>
@endsection
