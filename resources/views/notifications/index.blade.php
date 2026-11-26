@extends('layouts.app', ['title' => __('app.notifications_title')])

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-3 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">{{ __('app.notifications_title') }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">Pemberitahuan operasional, peringatan keterlambatan, dan pembaruan rute pengiriman.</p>
        </div>
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button type="submit" class="px-4 py-2 rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 text-xs font-semibold transition shadow-xs">
                {{ __('app.btn_mark_all_read') }}
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm divide-y divide-slate-100 overflow-hidden">
        @forelse($notifications as $notif)
        <div class="p-5 flex items-start justify-between gap-4 {{ is_null($notif->read_at) ? 'bg-blue-50/40' : '' }} hover:bg-slate-50/80 transition">
            <div class="space-y-1.5">
                <div class="flex items-center gap-2">
                    @if(is_null($notif->read_at))
                    <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                    @endif
                    <h2 class="text-xs font-bold text-slate-900">{{ $notif->title }}</h2>
                    <span class="px-2 py-0.5 rounded text-[9px] font-semibold uppercase
                        {{ $notif->type === 'exception_alert' ? 'bg-rose-50 text-rose-700 border border-rose-200' : ($notif->type === 'delay_alert' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-slate-100 text-slate-700 border border-slate-200') }}">
                        {{ str_replace('_', ' ', $notif->type) }}
                    </span>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">{{ $notif->message }}</p>
                <div class="text-[10px] text-slate-400 font-mono">{{ $notif->created_at->diffForHumans() }}</div>
            </div>

            <div class="flex items-center gap-2 flex-shrink-0">
                @if(is_null($notif->read_at))
                <form method="POST" action="{{ route('notifications.read', $notif->id) }}">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 font-semibold text-xs border border-blue-200 transition">
                        Buka &amp; Tandai Dibaca &rarr;
                    </button>
                </form>
                @elseif($notif->link)
                <a href="{{ $notif->link }}" class="text-xs text-blue-600 hover:text-blue-700 font-semibold transition">Lihat &rarr;</a>
                @endif
            </div>
        </div>
        @empty
        <div class="p-8 text-center text-xs text-slate-500">
            Tidak ada notifikasi dalam kotak masuk Anda.
        </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $notifications->links() }}
    </div>
</div>
@endsection
