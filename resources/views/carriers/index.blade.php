@extends('layouts.app', ['title' => __('app.carriers_title')])

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-3 border-b border-slate-200">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">{{ __('app.carriers_title') }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">{{ __('app.carriers_subtitle') }}</p>
        </div>
        @if(auth()->user()->isAdmin())
        <button type="button" onclick="document.getElementById('addCarrierModal').classList.toggle('hidden')"
            class="px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white rounded-lg text-xs font-semibold shadow-sm transition self-start sm:self-auto">
            {{ __('app.btn_add_carrier') }}
        </button>
        @endif
    </div>

    <!-- Add Carrier Form (Admin) -->
    @if(auth()->user()->isAdmin())
    <div id="addCarrierModal" class="hidden bg-white p-6 rounded-xl border border-slate-200 shadow-lg space-y-4">
        <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wider">{{ __('app.add_carrier_modal_title') }}</h2>
        <form method="POST" action="{{ route('carriers.store') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 text-xs">
            @csrf
            <div>
                <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">{{ __('app.carrier_name') }} <span class="text-rose-500">*</span></label>
                <input type="text" name="name" required placeholder="Contoh: Hapag-Lloyd" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">{{ __('app.carrier_code') }} <span class="text-rose-500">*</span></label>
                <input type="text" name="code" required placeholder="Contoh: HLCU" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 uppercase font-mono focus:bg-white focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">{{ __('app.contact_email') }}</label>
                <input type="email" name="contact_email" placeholder="kontak@carrier.com" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-600 uppercase mb-1">{{ __('app.official_website') }}</label>
                <input type="url" name="website" placeholder="https://..." class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="sm:col-span-2 md:col-span-4 flex justify-end gap-2 pt-2 border-t border-slate-200">
                <button type="button" onclick="document.getElementById('addCarrierModal').classList.add('hidden')" class="px-4 py-2 rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 text-xs font-semibold transition shadow-xs">
                    {{ __('app.btn_cancel') }}
                </button>
                <button type="submit" class="px-5 py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white font-semibold text-xs shadow-sm transition">
                    {{ __('app.btn_save_carrier') }}
                </button>
            </div>
        </form>
    </div>
    @endif

    <!-- Carriers Table -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase font-semibold border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5">{{ __('app.carrier_name') }}</th>
                        <th class="px-4 py-3.5">{{ __('app.col_code') }}</th>
                        <th class="px-4 py-3.5">{{ __('app.contact_email') }}</th>
                        <th class="px-4 py-3.5">{{ __('app.official_website') }}</th>
                        <th class="px-4 py-3.5">{{ __('app.active_shipments') }}</th>
                        <th class="px-4 py-3.5">{{ __('app.col_status') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($carriers as $car)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-5 py-4 font-bold text-slate-900 text-sm">{{ $car->name }}</td>
                        <td class="px-4 py-4 font-mono font-bold text-blue-600">{{ $car->code }}</td>
                        <td class="px-4 py-4 text-slate-600">{{ $car->contact_email ?? '-' }}</td>
                        <td class="px-4 py-4">
                            @if($car->website)
                            <a href="{{ $car->website }}" target="_blank" class="text-blue-600 hover:underline">{{ $car->website }}</a>
                            @else
                            -
                            @endif
                        </td>
                        <td class="px-4 py-4 font-bold text-slate-900 font-mono">{{ $car->shipments_count ?? 0 }}</td>
                        <td class="px-4 py-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold uppercase {{ $car->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                                {{ $car->is_active ? __('app.status_active') : __('app.status_inactive') }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-slate-500">{{ __('app.no_carriers_registered') }}</td>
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
