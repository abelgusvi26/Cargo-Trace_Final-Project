@extends('layouts.app', ['title' => __('app.carriers_title')])

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-3 border-b border-slate-800">
        <div>
            <h1 class="text-2xl font-black text-white tracking-tight">{{ __('app.carriers_title') }}</h1>
            <p class="text-xs text-slate-400 mt-0.5">{{ __('app.carriers_subtitle') }}</p>
        </div>
        @if(auth()->user()->isAdmin())
        <button type="button" onclick="document.getElementById('addCarrierModal').classList.toggle('hidden')"
            class="px-4 py-2.5 bg-gradient-to-r from-sky-600 to-cyan-600 hover:from-sky-500 hover:to-cyan-500 text-white rounded-xl text-xs font-bold shadow-lg shadow-sky-500/20 transition self-start sm:self-auto">
            + Tambah Operator Baru
        </button>
        @endif
    </div>

    <!-- Add Carrier Form (Admin) -->
    @if(auth()->user()->isAdmin())
    <div id="addCarrierModal" class="hidden glass-panel p-6 rounded-2xl border border-sky-500/30 shadow-2xl space-y-4">
        <h2 class="text-xs font-extrabold text-sky-400 uppercase tracking-wider">Daftarkan Operator Armada Baru</h2>
        <form method="POST" action="{{ route('carriers.store') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 text-xs">
            @csrf
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Nama Operator <span class="text-rose-400">*</span></label>
                <input type="text" name="name" required placeholder="Contoh: Hapag-Lloyd" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Kode Operator <span class="text-rose-400">*</span></label>
                <input type="text" name="code" required placeholder="Contoh: HLCU" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white uppercase font-mono">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Email Kontak</label>
                <input type="email" name="contact_email" placeholder="kontak@carrier.com" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">URL Website</label>
                <input type="url" name="website" placeholder="https://..." class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
            </div>

            <div class="sm:col-span-2 md:col-span-4 flex justify-end gap-2 pt-2 border-t border-slate-800">
                <button type="button" onclick="document.getElementById('addCarrierModal').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-slate-700 text-slate-300 hover:bg-slate-800 text-xs font-bold transition">
                    {{ __('app.btn_cancel') }}
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-sky-600 hover:bg-sky-500 text-white font-bold text-xs shadow-md transition">
                    Simpan Operator
                </button>
            </div>
        </form>
    </div>
    @endif

    <!-- Carriers Table -->
    <div class="glass-panel rounded-2xl border border-slate-800 shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-900 text-slate-400 uppercase font-semibold border-b border-slate-800">
                    <tr>
                        <th class="px-5 py-3.5">Nama Operator</th>
                        <th class="px-4 py-3.5">Kode</th>
                        <th class="px-4 py-3.5">Email Kontak</th>
                        <th class="px-4 py-3.5">Website Resmi</th>
                        <th class="px-4 py-3.5">Pengiriman Aktif</th>
                        <th class="px-4 py-3.5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 text-slate-300">
                    @forelse($carriers as $car)
                    <tr class="hover:bg-slate-900/40 transition">
                        <td class="px-5 py-4 font-bold text-white text-sm">{{ $car->name }}</td>
                        <td class="px-4 py-4 font-mono font-bold text-sky-400">{{ $car->code }}</td>
                        <td class="px-4 py-4 text-slate-300">{{ $car->contact_email ?? '-' }}</td>
                        <td class="px-4 py-4">
                            @if($car->website)
                            <a href="{{ $car->website }}" target="_blank" class="text-sky-400 hover:underline">{{ $car->website }}</a>
                            @else
                            -
                            @endif
                        </td>
                        <td class="px-4 py-4 font-bold text-white font-mono">{{ $car->shipments_count ?? 0 }}</td>
                        <td class="px-4 py-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $car->is_active ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40' : 'bg-slate-800 text-slate-400 border border-slate-700' }}">
                                {{ $car->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-slate-400">Belum ada operator terdaftar dalam sistem.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-3 border-t border-slate-800 bg-slate-900/60">
            {{ $carriers->links() }}
        </div>
    </div>
</div>
@endsection
