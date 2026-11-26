@extends('layouts.app', ['title' => 'Portal Masuk Terpisah'])

@section('content')
<div class="max-w-xl mx-auto my-6 space-y-6">

    <!-- Top Role Selection Tabs (3 Separate Access Portals) -->
    <div class="glass-panel p-2 rounded-2xl border border-slate-800 shadow-xl">
        <div class="text-[11px] font-mono font-bold uppercase tracking-wider text-slate-400 text-center pb-2">
            Pilih Portal Akses Berdasarkan Hak Akses Anda
        </div>
        <div class="grid grid-cols-3 gap-2">
            <!-- 1. Administrator Portal Tab -->
            <a href="{{ route('login.portal', 'admin') }}" id="tab-admin"
               class="portal-tab flex flex-col items-center justify-center p-3 rounded-xl border text-center transition {{ ($activePortal ?? 'customer') === 'admin' ? 'bg-purple-950/60 border-purple-500/60 text-purple-200 shadow-lg shadow-purple-500/20 ring-1 ring-purple-400/30' : 'bg-slate-900/50 border-slate-800 text-slate-400 hover:text-purple-300 hover:bg-slate-900' }}">
                <span class="text-xl mb-1">🛡️</span>
                <span class="text-xs font-black tracking-tight">Admin</span>
                <span class="text-[9px] text-slate-400 font-mono mt-0.5">Tata Kelola</span>
            </a>

            <!-- 2. Logistics Operator Portal Tab -->
            <a href="{{ route('login.portal', 'operator') }}" id="tab-operator"
               class="portal-tab flex flex-col items-center justify-center p-3 rounded-xl border text-center transition {{ ($activePortal ?? 'customer') === 'operator' ? 'bg-cyan-950/60 border-cyan-500/60 text-cyan-200 shadow-lg shadow-cyan-500/20 ring-1 ring-cyan-400/30' : 'bg-slate-900/50 border-slate-800 text-slate-400 hover:text-cyan-300 hover:bg-slate-900' }}">
                <span class="text-xl mb-1">⚡</span>
                <span class="text-xs font-black tracking-tight">Operator</span>
                <span class="text-[9px] text-slate-400 font-mono mt-0.5">Pusat Dispatch</span>
            </a>

            <!-- 3. Customer Portal Tab -->
            <a href="{{ route('login.portal', 'customer') }}" id="tab-customer"
               class="portal-tab flex flex-col items-center justify-center p-3 rounded-xl border text-center transition {{ ($activePortal ?? 'customer') === 'customer' ? 'bg-sky-950/60 border-sky-500/60 text-sky-200 shadow-lg shadow-sky-500/20 ring-1 ring-sky-400/30' : 'bg-slate-900/50 border-slate-800 text-slate-400 hover:text-sky-300 hover:bg-slate-900' }}">
                <span class="text-xl mb-1">👤</span>
                <span class="text-xs font-black tracking-tight">Pelanggan</span>
                <span class="text-[9px] text-slate-400 font-mono mt-0.5">Pesan & Lacak</span>
            </a>
        </div>
    </div>

    <!-- Active Portal Login Card -->
    <div id="loginCard" class="glass-panel p-8 rounded-2xl shadow-2xl transition-all duration-300
        @if(($activePortal ?? 'customer') === 'admin')
            border border-purple-500/40 shadow-purple-500/10 bg-gradient-to-b from-slate-900 via-purple-950/20 to-slate-950
        @elseif(($activePortal ?? 'customer') === 'operator')
            border border-cyan-500/40 shadow-cyan-500/10 bg-gradient-to-b from-slate-900 via-cyan-950/20 to-slate-950
        @else
            border border-sky-500/40 shadow-sky-500/10 bg-gradient-to-b from-slate-900 via-sky-950/20 to-slate-950
        @endif">

        <!-- Portal Header -->
        <div class="text-center mb-6">
            @if(($activePortal ?? 'customer') === 'admin')
                <span class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-tr from-purple-600 to-indigo-500 text-white shadow-lg shadow-purple-500/30 mb-3 ring-1 ring-purple-300/30">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </span>
                <div class="inline-block px-3 py-1 rounded-full text-[10px] font-mono font-bold bg-purple-500/20 text-purple-300 border border-purple-500/30 mb-2 uppercase tracking-widest">
                    Portal Otorisasi Administrator Sistem
                </div>
                <h1 class="text-2xl font-black text-white tracking-tight">Otoritas Tata Kelola</h1>
                <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">
                    Akses kontrol master sistem, audit trail, registrasi carrier & bandara/pelabuhan, serta manajemen keamanan platform.
                </p>
            @elseif(($activePortal ?? 'customer') === 'operator')
                <span class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-tr from-cyan-600 to-emerald-500 text-white shadow-lg shadow-cyan-500/30 mb-3 ring-1 ring-cyan-300/30">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </span>
                <div class="inline-block px-3 py-1 rounded-full text-[10px] font-mono font-bold bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 mb-2 uppercase tracking-widest">
                    Portal Operasional &amp; Dispatch Kargo
                </div>
                <h1 class="text-2xl font-black text-white tracking-tight">Pusat Kendali Dispatch</h1>
                <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">
                    Monitoring telemetri kapal &amp; pesawat kargo, verifikasi pembayaran pesanan masuk, pencatatan checkpoint, dan simulasi keselamatan cuaca.
                </p>
            @else
                <span class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-tr from-sky-600 via-sky-500 to-cyan-400 text-white shadow-lg shadow-sky-500/30 mb-3 ring-1 ring-sky-300/30">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </span>
                <div class="inline-block px-3 py-1 rounded-full text-[10px] font-mono font-bold bg-sky-500/20 text-sky-300 border border-sky-500/30 mb-2 uppercase tracking-widest">
                    Portal Pelanggan &amp; Pemesanan Mandiri
                </div>
                <h1 class="text-2xl font-black text-white tracking-tight">Layanan Pelanggan</h1>
                <p class="text-xs text-slate-400 mt-1 max-w-md mx-auto">
                    Pesan pengiriman kargo laut & udara, bayar tagihan online yang langsung terhubung ke operator, dan lacak resi secara real-time.
                </p>
            @endif
        </div>

        <!-- Form Login -->
        <form method="POST" action="{{ route('login.portal.post', $activePortal ?? 'customer') }}" class="space-y-4" id="loginForm">
            @csrf
            <input type="hidden" name="portal" value="{{ $activePortal ?? 'customer' }}">

            <div>
                <label for="email" class="block text-xs font-bold text-slate-300 uppercase mb-1.5">
                    Alamat Email @if(($activePortal ?? 'customer') === 'admin')(Administrator)@elseif(($activePortal ?? 'customer') === 'operator')(Operator)@else(Pelanggan)@endif
                </label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-500 transition
                    @if(($activePortal ?? 'customer') === 'admin') focus:ring-2 focus:ring-purple-500 focus:border-purple-500
                    @elseif(($activePortal ?? 'customer') === 'operator') focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500
                    @else focus:ring-2 focus:ring-sky-500 focus:border-sky-500 @endif"
                    placeholder="nama@cargotrace.test">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block text-xs font-bold text-slate-300 uppercase">Kata Sandi</label>
                </div>
                <input type="password" id="password" name="password" required
                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-500 transition
                    @if(($activePortal ?? 'customer') === 'admin') focus:ring-2 focus:ring-purple-500 focus:border-purple-500
                    @elseif(($activePortal ?? 'customer') === 'operator') focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500
                    @else focus:ring-2 focus:ring-sky-500 focus:border-sky-500 @endif"
                    placeholder="••••••••">
            </div>

            <div class="flex items-center justify-between text-xs text-slate-400">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded bg-slate-900 border-slate-700 text-sky-500 focus:ring-sky-500">
                    <span>Ingat sesi masuk</span>
                </label>
                <a href="{{ route('track.public') }}" class="text-sky-400 hover:text-sky-300 font-bold transition">
                    Lacak Resi Publik &rarr;
                </a>
            </div>

            <button type="submit"
                class="w-full py-3 px-4 font-black rounded-xl text-xs text-white shadow-xl transition transform active:scale-95
                @if(($activePortal ?? 'customer') === 'admin')
                    bg-gradient-to-r from-purple-600 via-indigo-600 to-purple-700 hover:from-purple-500 hover:to-indigo-500 shadow-purple-500/25
                @elseif(($activePortal ?? 'customer') === 'operator')
                    bg-gradient-to-r from-cyan-600 via-emerald-600 to-cyan-700 hover:from-cyan-500 hover:to-emerald-500 shadow-cyan-500/25
                @else
                    bg-gradient-to-r from-sky-600 via-blue-600 to-cyan-600 hover:from-sky-500 hover:to-cyan-500 shadow-sky-500/25
                @endif">
                @if(($activePortal ?? 'customer') === 'admin')
                    🛡️ Otorisasi & Masuk Administrator
                @elseif(($activePortal ?? 'customer') === 'operator')
                    ⚡ Masuk ke Konsol Dispatch Operator
                @else
                    👤 Masuk ke Portal Pelanggan
                @endif
            </button>
        </form>

        <!-- One-Click Quick Login Button for this Portal -->
        <div class="mt-6 pt-5 border-t border-slate-800 space-y-3">
            <div class="flex items-center justify-between text-[11px]">
                <span class="font-bold uppercase tracking-wider text-slate-400">Akun Pengujian Demo (Sekali Klik)</span>
                <span class="text-slate-500 font-mono">Pass: password</span>
            </div>

            @if(($activePortal ?? 'customer') === 'admin')
                <button type="button" onclick="fillPortalCredentials('admin@cargotrace.test', 'password')"
                    class="w-full py-2.5 px-3 rounded-xl border border-purple-500/40 bg-purple-950/40 hover:bg-purple-900/50 text-purple-200 text-xs font-bold transition flex items-center justify-between shadow-sm">
                    <span class="flex items-center gap-2">
                        <span>🛡️</span>
                        <span>Isi Akun Admin (admin@cargotrace.test)</span>
                    </span>
                    <span class="text-[10px] font-mono bg-purple-900/60 px-2 py-0.5 rounded text-purple-300">Autofill</span>
                </button>
            @elseif(($activePortal ?? 'customer') === 'operator')
                <button type="button" onclick="fillPortalCredentials('operator@cargotrace.test', 'password')"
                    class="w-full py-2.5 px-3 rounded-xl border border-cyan-500/40 bg-cyan-950/40 hover:bg-cyan-900/50 text-cyan-200 text-xs font-bold transition flex items-center justify-between shadow-sm">
                    <span class="flex items-center gap-2">
                        <span>⚡</span>
                        <span>Isi Akun Operator (operator@cargotrace.test)</span>
                    </span>
                    <span class="text-[10px] font-mono bg-cyan-900/60 px-2 py-0.5 rounded text-cyan-300">Autofill</span>
                </button>
            @else
                <div class="space-y-2">
                    <button type="button" onclick="fillPortalCredentials('customer@cargotrace.test', 'password')"
                        class="w-full py-2.5 px-3 rounded-xl border border-sky-500/40 bg-sky-950/40 hover:bg-sky-900/50 text-sky-200 text-xs font-bold transition flex items-center justify-between shadow-sm">
                        <span class="flex items-center gap-2">
                            <span>👤</span>
                            <span>Isi Akun Pelanggan 1 (customer@cargotrace.test)</span>
                        </span>
                        <span class="text-[10px] font-mono bg-sky-900/60 px-2 py-0.5 rounded text-sky-300">Autofill</span>
                    </button>
                    <button type="button" onclick="fillPortalCredentials('customer2@cargotrace.test', 'password')"
                        class="w-full py-2.5 px-3 rounded-xl border border-slate-700 bg-slate-900 hover:bg-slate-800 text-slate-300 text-xs font-bold transition flex items-center justify-between shadow-sm">
                        <span class="flex items-center gap-2">
                            <span>👤</span>
                            <span>Isi Akun Pelanggan 2 (customer2@cargotrace.test)</span>
                        </span>
                        <span class="text-[10px] font-mono bg-slate-800 px-2 py-0.5 rounded text-slate-400">Autofill</span>
                    </button>
                </div>
            @endif
        </div>

        @if(($activePortal ?? 'customer') === 'customer')
        <div class="text-center pt-4 border-t border-slate-800/80 mt-4">
            <span class="text-xs text-slate-400">Belum memiliki akun pelanggan?</span>
            <a href="{{ route('register') }}" class="text-xs font-bold text-sky-400 hover:text-sky-300 hover:underline ml-1">
                Daftar Akun Pelanggan Baru &rarr;
            </a>
        </div>
        @endif
    </div>
</div>

<script>
    function fillPortalCredentials(email, pass) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = pass;
    }
</script>
@endsection
