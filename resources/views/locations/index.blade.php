@extends('layouts.app', ['title' => __('app.locations_title')])

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-3 border-b border-slate-800">
        <div>
            <h1 class="text-2xl font-black text-white tracking-tight">{{ __('app.locations_title') }}</h1>
            <p class="text-xs text-slate-400 mt-0.5">{{ __('app.locations_subtitle') }}</p>
        </div>
        @if(auth()->user()->isAdmin())
        <button type="button" onclick="document.getElementById('addLocModal').classList.toggle('hidden')"
            class="px-4 py-2.5 bg-gradient-to-r from-sky-600 to-cyan-600 hover:from-sky-500 hover:to-cyan-500 text-white rounded-xl text-xs font-bold shadow-lg shadow-sky-500/20 transition self-start sm:self-auto">
            + Tambah Hub / Pelabuhan
        </button>
        @endif
    </div>

    @if(auth()->user()->isAdmin())
    <div id="addLocModal" class="hidden glass-panel p-6 rounded-2xl border border-sky-500/30 shadow-2xl space-y-4">
        <h2 class="text-xs font-extrabold text-sky-400 uppercase tracking-wider">Daftarkan Hub Maritim atau Bandara Baru</h2>
        <form method="POST" action="{{ route('locations.store') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 text-xs">
            @csrf
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Nama Hub / Pelabuhan <span class="text-rose-400">*</span></label>
                <input type="text" name="name" required placeholder="Contoh: Port of Antwerp" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Kode Hub <span class="text-rose-400">*</span></label>
                <input type="text" name="code" required placeholder="Contoh: BEANR" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white uppercase font-mono">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Tipe Fasilitas <span class="text-rose-400">*</span></label>
                <select name="type" required class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
                    <option value="port">Pelabuhan Peti Kemas (Maritime Port)</option>
                    <option value="airport">Bandara Kargo Udara (Airport)</option>
                    <option value="warehouse">Gudang Logistik Darat (Warehouse)</option>
                    <option value="hub">Koridor / Selat Transit (Transit Hub)</option>
                    <option value="customs">Pos Pemeriksaan Kepabeanan (Customs)</option>
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Kota <span class="text-rose-400">*</span></label>
                <input type="text" name="city" required placeholder="Contoh: Antwerp" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Negara <span class="text-rose-400">*</span></label>
                <input type="text" name="country" required placeholder="Contoh: Belgium" class="w-full px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Koordinat (Latitude, Longitude) <span class="text-rose-400">*</span></label>
                <div class="grid grid-cols-2 gap-2">
                    <input type="number" step="0.0001" name="latitude" required placeholder="51.2194" class="px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white font-mono">
                    <input type="number" step="0.0001" name="longitude" required placeholder="4.4025" class="px-3 py-2 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white font-mono">
                </div>
            </div>

            <div class="sm:col-span-2 md:col-span-3 flex justify-end gap-2 pt-2 border-t border-slate-800">
                <button type="button" onclick="document.getElementById('addLocModal').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-slate-700 text-slate-300 hover:bg-slate-800 text-xs font-bold transition">
                    {{ __('app.btn_cancel') }}
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-sky-600 hover:bg-sky-500 text-white font-bold text-xs shadow-md transition">
                    Simpan Hub
                </button>
            </div>
        </form>
    </div>
    @endif

    <div class="glass-panel rounded-2xl border border-slate-800 shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-900 text-slate-400 uppercase font-semibold border-b border-slate-800">
                    <tr>
                        <th class="px-5 py-3.5">Nama Hub</th>
                        <th class="px-4 py-3.5">Kode</th>
                        <th class="px-4 py-3.5">Tipe</th>
                        <th class="px-4 py-3.5">Kota & Negara</th>
                        <th class="px-4 py-3.5">Koordinat</th>
                        <th class="px-5 py-3.5 text-right">Telemetri & Peta</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 text-slate-300">
                    @forelse($locations as $loc)
                    <tr class="hover:bg-slate-900/40 transition">
                        <td class="px-5 py-4 font-bold text-white text-sm">
                            <a href="{{ route('locations.show', $loc->id) }}" class="text-sky-400 hover:underline">
                                {{ $loc->name }}
                            </a>
                        </td>
                        <td class="px-4 py-4 font-mono font-bold text-sky-400">{{ $loc->code }}</td>
                        <td class="px-4 py-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase
                                {{ $loc->type === 'port' ? 'bg-sky-500/20 text-sky-300 border border-sky-500/40' : ($loc->type === 'airport' ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/40' : 'bg-slate-800 text-slate-400 border border-slate-700') }}">
                                {{ $loc->type }}
                            </span>
                        </td>
                        <td class="px-4 py-4 font-medium text-slate-200">{{ $loc->city }}, {{ $loc->country }}</td>
                        <td class="px-4 py-4 font-mono text-[11px] text-slate-400">
                            {{ round($loc->latitude, 4) }}&deg;, {{ round($loc->longitude, 4) }}&deg;
                        </td>
                        <td class="px-5 py-4 text-right">
                            <a href="{{ route('locations.show', $loc->id) }}" class="inline-flex items-center gap-1 text-sky-400 hover:text-sky-300 font-bold text-xs transition">
                                Telemetri Cuaca &rarr;
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-slate-400">Belum ada lokasi hub terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-3 border-t border-slate-800 bg-slate-900/60">
            {{ $locations->links() }}
        </div>
    </div>
</div>
@endsection
