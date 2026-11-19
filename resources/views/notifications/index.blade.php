@extends('layouts.app', ['title' => __('app.notifications_title')])

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-3 border-b border-slate-800">
        <div>
            <h1 class="text-2xl font-black text-white tracking-tight">{{ __('app.notifications_title') }}</h1>
            <p class="text-xs text-slate-400 mt-0.5">Pemberitahuan operasional, peringatan keterlambatan, dan pembaruan rute pengiriman.</p>
        </div>
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button type="submit" class="px-4 py-2 rounded-xl border border-slate-700 bg-slate-900 text-slate-200 hover:bg-slate-800 text-xs font-bold transition shadow-sm">
                {{ __('app.btn_mark_all_read') }}
            </button>
        </form>
    </div>

    <div class="glass-panel rounded-2xl border border-slate-800 shadow-xl divide-y divide-slate-800 overflow-hidden">
        @forelse($notifications as $notif)
        <div class="p-5 flex items-start justify-between gap-4 {{ is_null($notif->read_at) ? 'bg-sky-950/20' : '' }} hover:bg-slate-900/40 transition">
            <div class="space-y-1.5">
                <div class="flex items-center gap-2">
                    @if(is_null($notif->read_at))
                    <span class="w-2 h-2 rounded-full bg-sky-400 animate-ping"></span>
                    @endif
                    <h2 class="text-xs font-bold text-white">{{ $notif->title }}</h2>
                    <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase
                        {{ $notif->type === 'exception_alert' ? 'bg-rose-500/20 text-rose-300 border border-rose-500/40' : ($notif->type === 'delay_alert' ? 'bg-amber-500/20 text-amber-300 border border-amber-500/40' : 'bg-slate-800 text-slate-300 border border-slate-700') }}">
                        {{ str_replace('_', ' ', $notif->type) }}
                    </span>
                </div>
                <p class="text-xs text-slate-300 leading-relaxed">{{ $notif->message }}</p>
                <div class="text-[10px] text-slate-400 font-mono">{{ $notif->created_at->diffForHumans() }}</div>
            </div>

            <div class="flex items-center gap-2 flex-shrink-0">
                @if(is_null($notif->read_at))
                <form method="POST" action="{{ route('notifications.read', $notif->id) }}">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-sky-500/20 hover:bg-sky-500/30 text-sky-300 font-bold text-xs border border-sky-500/30 transition">
                        Buka & Tandai Dibaca &rarr;
                    </button>
                </form>
                @elseif($notif->link)
                <a href="{{ $notif->link }}" class="text-xs text-slate-400 hover:text-sky-400 font-bold transition">Lihat &rarr;</a>
                @endif
            </div>
        </div>
        @empty
        <div class="p-8 text-center text-xs text-slate-400">
            Tidak ada notifikasi dalam kotak masuk Anda.
        </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $notifications->links() }}
    </div>
</div>
@endsection
