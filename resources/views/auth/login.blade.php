@extends('layouts.app', ['title' => 'Portal Masuk Terpisah'])

@section('content')
<div class="max-w-md mx-auto my-8 space-y-5">

    <!-- Top Role Selection Tabs (3 Separate Clean Portals) -->
    <div class="glass-panel p-1 rounded-xl border border-white/[0.08] shadow-sm">
        <div class="grid grid-cols-3 gap-1 text-center">
            <!-- 1. Administrator Portal Tab -->
            <a href="{{ route('login.portal', 'admin') }}" id="tab-admin"
               class="portal-tab py-2 px-2 rounded-lg text-xs font-semibold transition {{ ($activePortal ?? 'customer') === 'admin' ? 'bg-white/[0.08] text-white border border-white/[0.08] shadow-sm' : 'text-slate-400 hover:text-slate-200 hover:bg-white/[0.03]' }}">
                <span class="inline-flex items-center gap-1.5">
                    <span>🛡️</span>
                    <span>Admin</span>
                </span>
            </a>

            <!-- 2. Logistics Operator Portal Tab -->
            <a href="{{ route('login.portal', 'operator') }}" id="tab-operator"
               class="portal-tab py-2 px-2 rounded-lg text-xs font-semibold transition {{ ($activePortal ?? 'customer') === 'operator' ? 'bg-white/[0.08] text-white border border-white/[0.08] shadow-sm' : 'text-slate-400 hover:text-slate-200 hover:bg-white/[0.03]' }}">
                <span class="inline-flex items-center gap-1.5">
                    <span>⚡</span>
                    <span>Operator</span>
                </span>
            </a>

            <!-- 3. Customer Portal Tab -->
            <a href="{{ route('login.portal', 'customer') }}" id="tab-customer"
               class="portal-tab py-2 px-2 rounded-lg text-xs font-semibold transition {{ ($activePortal ?? 'customer') === 'customer' ? 'bg-white/[0.08] text-white border border-white/[0.08] shadow-sm' : 'text-slate-400 hover:text-slate-200 hover:bg-white/[0.03]' }}">
                <span class="inline-flex items-center gap-1.5">
                    <span>👤</span>
                    <span>Pelanggan</span>
                </span>
            </a>
        </div>
    </div>

    <!-- Active Portal Login Card -->
    <div id="loginCard" class="glass-panel p-7 sm:p-8 rounded-2xl shadow-xl border border-white/[0.08] space-y-6">

        <!-- Portal Header -->
        <div class="text-center">
            @if(($activePortal ?? 'customer') === 'admin')
                <div class="inline-block px-2.5 py-0.5 rounded-md text-[10px] font-mono font-semibold bg-purple-500/10 text-purple-300 border border-purple-500/20 mb-2 uppercase tracking-wider">
                    Portal Otorisasi Administrator Sistem
                </div>
                <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-white">Tata Kelola Sistem</h1>
                <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto leading-relaxed">
                    Akses konfigurasi master, audit trail keamanan, carrier, dan pelabuhan/bandara.
                </p>
            @elseif(($activePortal ?? 'customer') === 'operator')
                <div class="inline-block px-2.5 py-0.5 rounded-md text-[10px] font-mono font-semibold bg-cyan-500/10 text-cyan-300 border border-cyan-500/20 mb-2 uppercase tracking-wider">
                    Portal Operasional &amp; Dispatch Kargo
                </div>
                <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-white">Konsol Dispatch Operator</h1>
                <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto leading-relaxed">
                    Monitoring telemetri kapal &amp; pesawat kargo, verifikasi pembayaran, dan checkpoint rute.
                </p>
            @else
                <div class="inline-block px-2.5 py-0.5 rounded-md text-[10px] font-mono font-semibold bg-sky-500/10 text-sky-300 border border-sky-500/20 mb-2 uppercase tracking-wider">
                    Portal Pelanggan &amp; Pemesanan Mandiri
                </div>
                <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-white">Layanan Pelanggan</h1>
                <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto leading-relaxed">
                    Pesan pengiriman kargo laut & udara, bayar tagihan online, dan lacak resi secara langsung.
                </p>
            @endif
        </div>

        <!-- Form Login -->
        <form method="POST" action="{{ route('login.portal.post', $activePortal ?? 'customer') }}" class="space-y-4" id="loginForm">
            @csrf
            <input type="hidden" name="portal" value="{{ $activePortal ?? 'customer' }}">

            <div>
                <label for="email" class="block text-[11px] font-semibold text-slate-300 uppercase tracking-wider mb-1.5">
                    Alamat Email @if(($activePortal ?? 'customer') === 'admin')(Admin)@elseif(($activePortal ?? 'customer') === 'operator')(Operator)@else(Pelanggan)@endif
                </label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-xs text-white placeholder-slate-500 focus:border-slate-500 focus:ring-1 focus:ring-slate-500 transition"
                    placeholder="nama@cargotrace.test">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block text-[11px] font-semibold text-slate-300 uppercase tracking-wider">Kata Sandi</label>
                </div>
                <input type="password" id="password" name="password" required
                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-950/80 border border-slate-800 text-xs text-white placeholder-slate-500 focus:border-slate-500 focus:ring-1 focus:ring-slate-500 transition"
                    placeholder="••••••••">
            </div>

            <div class="flex items-center justify-between text-xs text-slate-400 pt-0.5">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded bg-slate-900 border-slate-700 text-sky-500 focus:ring-0">
                    <span class="text-[11px]">Ingat sesi saya</span>
                </label>
                <a href="{{ route('track.public') }}" class="text-[11px] text-sky-400 hover:text-sky-300 font-medium transition">
                    Lacak Resi Publik &rarr;
                </a>
            </div>

            <button type="submit"
                class="w-full py-2.5 px-4 font-semibold rounded-xl text-xs text-white shadow-sm transition
                @if(($activePortal ?? 'customer') === 'admin')
                    bg-purple-600 hover:bg-purple-500
                @elseif(($activePortal ?? 'customer') === 'operator')
                    bg-cyan-600 hover:bg-cyan-500
                @else
                    bg-sky-600 hover:bg-sky-500
                @endif">
                @if(($activePortal ?? 'customer') === 'admin')
                    Masuk Administrator
                @elseif(($activePortal ?? 'customer') === 'operator')
                    Masuk Operator
                @else
                    Masuk Portal Pelanggan
                @endif
            </button>
        </form>

        <!-- Understated Demo Account Autofill -->
        <div class="pt-4 border-t border-slate-800/80 space-y-2">
            <div class="flex items-center justify-between text-[11px] text-slate-400">
                <span class="font-medium">Akun Demo Cepat</span>
                <span class="font-mono text-slate-500">Sandi: password</span>
            </div>

            @if(($activePortal ?? 'customer') === 'admin')
                <button type="button" onclick="fillPortalCredentials('admin@cargotrace.test', 'password')"
                    class="w-full py-2 px-3 rounded-lg border border-white/[0.06] bg-slate-950/50 hover:bg-slate-800 text-slate-300 text-xs font-medium transition flex items-center justify-between">
                    <span class="flex items-center gap-2">
                        <span>🛡️</span>
                        <span>admin@cargotrace.test</span>
                    </span>
                    <span class="text-[10px] font-mono text-purple-400 bg-purple-500/10 px-1.5 py-0.5 rounded">Autofill</span>
                </button>
            @elseif(($activePortal ?? 'customer') === 'operator')
                <button type="button" onclick="fillPortalCredentials('operator@cargotrace.test', 'password')"
                    class="w-full py-2 px-3 rounded-lg border border-white/[0.06] bg-slate-950/50 hover:bg-slate-800 text-slate-300 text-xs font-medium transition flex items-center justify-between">
                    <span class="flex items-center gap-2">
                        <span>⚡</span>
                        <span>operator@cargotrace.test</span>
                    </span>
                    <span class="text-[10px] font-mono text-cyan-400 bg-cyan-500/10 px-1.5 py-0.5 rounded">Autofill</span>
                </button>
            @else
                <div class="space-y-1.5">
                    <button type="button" onclick="fillPortalCredentials('customer@cargotrace.test', 'password')"
                        class="w-full py-2 px-3 rounded-lg border border-white/[0.06] bg-slate-950/50 hover:bg-slate-800 text-slate-300 text-xs font-medium transition flex items-center justify-between">
                        <span class="flex items-center gap-2">
                            <span>👤</span>
                            <span>customer@cargotrace.test</span>
                        </span>
                        <span class="text-[10px] font-mono text-sky-400 bg-sky-500/10 px-1.5 py-0.5 rounded">Autofill</span>
                    </button>
                    <button type="button" onclick="fillPortalCredentials('customer2@cargotrace.test', 'password')"
                        class="w-full py-2 px-3 rounded-lg border border-white/[0.06] bg-slate-950/50 hover:bg-slate-800 text-slate-300 text-xs font-medium transition flex items-center justify-between">
                        <span class="flex items-center gap-2">
                            <span>👤</span>
                            <span>customer2@cargotrace.test</span>
                        </span>
                        <span class="text-[10px] font-mono text-slate-400 bg-slate-800 px-1.5 py-0.5 rounded">Autofill</span>
                    </button>
                </div>
            @endif
        </div>

        @if(($activePortal ?? 'customer') === 'customer')
        <div class="text-center pt-2">
            <span class="text-xs text-slate-400">Belum memiliki akun?</span>
            <a href="{{ route('register') }}" class="text-xs font-semibold text-sky-400 hover:text-sky-300 ml-1 transition">
                Daftar Akun Pelanggan &rarr;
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
