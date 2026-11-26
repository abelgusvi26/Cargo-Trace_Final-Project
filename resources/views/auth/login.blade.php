@extends('layouts.app', ['title' => 'Masuk ke Akun'])

@section('content')
<div class="max-w-md mx-auto my-6 space-y-4">

    <!-- Role Selection Tabs -->
    <div class="bg-slate-900 p-1 rounded-lg border border-slate-800">
        <div class="grid grid-cols-3 gap-1 text-center">
            <!-- 1. Administrator Tab -->
            <a href="{{ route('login.portal', 'admin') }}" id="tab-admin"
               class="portal-tab py-2 px-3 rounded text-xs font-medium transition {{ ($activePortal ?? 'customer') === 'admin' ? 'bg-purple-600 text-white font-semibold' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800' }}">
                Admin
            </a>

            <!-- 2. Operator Tab -->
            <a href="{{ route('login.portal', 'operator') }}" id="tab-operator"
               class="portal-tab py-2 px-3 rounded text-xs font-medium transition {{ ($activePortal ?? 'customer') === 'operator' ? 'bg-teal-600 text-white font-semibold' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800' }}">
                Operator
            </a>

            <!-- 3. Customer Tab -->
            <a href="{{ route('login.portal', 'customer') }}" id="tab-customer"
               class="portal-tab py-2 px-3 rounded text-xs font-medium transition {{ ($activePortal ?? 'customer') === 'customer' ? 'bg-blue-600 text-white font-semibold' : 'text-slate-400 hover:text-slate-200 hover:bg-slate-800' }}">
                Pelanggan
            </a>
        </div>
    </div>

    <!-- Active Portal Login Card -->
    <div id="loginCard" class="bg-slate-900 p-6 sm:p-7 rounded-xl border border-slate-800 shadow-sm space-y-5">

        <!-- Portal Header -->
        <div class="text-center pb-1">
            @if(($activePortal ?? 'customer') === 'admin')
                <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-medium bg-purple-950/60 text-purple-300 border border-purple-800 mb-2">
                    Portal Otorisasi Administrator Sistem
                </span>
                <h1 class="text-xl font-bold text-white">Login Administrator</h1>
                <p class="text-xs text-slate-400 mt-1">
                    Kelola data master pengiriman, pengguna, armada, dan riwayat audit.
                </p>
            @elseif(($activePortal ?? 'customer') === 'operator')
                <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-medium bg-teal-950/60 text-teal-300 border border-teal-800 mb-2">
                    Portal Operasional &amp; Dispatch Kargo
                </span>
                <h1 class="text-xl font-bold text-white">Login Operator</h1>
                <p class="text-xs text-slate-400 mt-1">
                    Kelola jadwal keberangkatan, rute, pembaruan status, dan penanganan kendala.
                </p>
            @else
                <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-medium bg-blue-950/60 text-blue-300 border border-blue-800 mb-2">
                    Portal Pelanggan &amp; Pemesanan Mandiri
                </span>
                <h1 class="text-xl font-bold text-white">Login Pelanggan</h1>
                <p class="text-xs text-slate-400 mt-1">
                    Buat pesanan pengiriman baru, selesaikan pembayaran, dan lacak status kargo Anda.
                </p>
            @endif
        </div>

        <!-- Form Login -->
        <form method="POST" action="{{ route('login.portal.post', $activePortal ?? 'customer') }}" class="space-y-4" id="loginForm">
            @csrf
            <input type="hidden" name="portal" value="{{ $activePortal ?? 'customer' }}">

            <div>
                <label for="email" class="block text-xs font-medium text-slate-300 mb-1">
                    Email @if(($activePortal ?? 'customer') === 'admin')(Admin)@elseif(($activePortal ?? 'customer') === 'operator')(Operator)@else(Pelanggan)@endif
                </label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white placeholder-slate-500 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition"
                    placeholder="nama@email.com">
            </div>

            <div>
                <label for="password" class="block text-xs font-medium text-slate-300 mb-1">Kata Sandi</label>
                <input type="password" id="password" name="password" required
                    class="w-full px-3 py-2 rounded-lg bg-slate-950 border border-slate-700 text-xs text-white placeholder-slate-500 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition"
                    placeholder="Masukkan kata sandi">
            </div>

            <div class="flex items-center justify-between text-xs text-slate-400 pt-0.5">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded bg-slate-950 border-slate-700 text-blue-600 focus:ring-0">
                    <span class="text-xs">Ingat saya</span>
                </label>
                <a href="{{ route('track.public') }}" class="text-xs text-blue-400 hover:text-blue-300 transition">
                    Lacak Resi Publik &rarr;
                </a>
            </div>

            <button type="submit"
                class="w-full py-2.5 px-4 font-semibold rounded-lg text-xs text-white transition
                @if(($activePortal ?? 'customer') === 'admin')
                    bg-purple-600 hover:bg-purple-500
                @elseif(($activePortal ?? 'customer') === 'operator')
                    bg-teal-600 hover:bg-teal-500
                @else
                    bg-blue-600 hover:bg-blue-500
                @endif">
                @if(($activePortal ?? 'customer') === 'admin')
                    Masuk sebagai Administrator
                @elseif(($activePortal ?? 'customer') === 'operator')
                    Masuk sebagai Operator
                @else
                    Masuk sebagai Pelanggan
                @endif
            </button>
        </form>

        <!-- Demo Account Autofill -->
        <div class="pt-3 border-t border-slate-800 space-y-2">
            <div class="flex items-center justify-between text-xs text-slate-400">
                <span>Pilih Akun Demo:</span>
                <span class="font-mono text-[11px] text-slate-500">Sandi: password</span>
            </div>

            @if(($activePortal ?? 'customer') === 'admin')
                <button type="button" onclick="fillPortalCredentials('admin@cargotrace.test', 'password')"
                    class="w-full py-1.5 px-3 rounded-lg border border-slate-700 bg-slate-950 hover:bg-slate-800 text-slate-300 text-xs transition flex items-center justify-between">
                    <span>admin@cargotrace.test</span>
                    <span class="text-[10px] text-purple-400 font-medium">Isi Otomatis</span>
                </button>
            @elseif(($activePortal ?? 'customer') === 'operator')
                <button type="button" onclick="fillPortalCredentials('operator@cargotrace.test', 'password')"
                    class="w-full py-1.5 px-3 rounded-lg border border-slate-700 bg-slate-950 hover:bg-slate-800 text-slate-300 text-xs transition flex items-center justify-between">
                    <span>operator@cargotrace.test</span>
                    <span class="text-[10px] text-teal-400 font-medium">Isi Otomatis</span>
                </button>
            @else
                <div class="space-y-1.5">
                    <button type="button" onclick="fillPortalCredentials('customer@cargotrace.test', 'password')"
                        class="w-full py-1.5 px-3 rounded-lg border border-slate-700 bg-slate-950 hover:bg-slate-800 text-slate-300 text-xs transition flex items-center justify-between">
                        <span>customer@cargotrace.test</span>
                        <span class="text-[10px] text-blue-400 font-medium">Isi Otomatis</span>
                    </button>
                    <button type="button" onclick="fillPortalCredentials('customer2@cargotrace.test', 'password')"
                        class="w-full py-1.5 px-3 rounded-lg border border-slate-700 bg-slate-950 hover:bg-slate-800 text-slate-300 text-xs transition flex items-center justify-between">
                        <span>customer2@cargotrace.test</span>
                        <span class="text-[10px] text-slate-400 font-medium">Isi Otomatis</span>
                    </button>
                </div>
            @endif
        </div>

        @if(($activePortal ?? 'customer') === 'customer')
        <div class="text-center pt-1">
            <span class="text-xs text-slate-400">Belum punya akun?</span>
            <a href="{{ route('register') }}" class="text-xs font-medium text-blue-400 hover:text-blue-300 ml-1 transition">
                Daftar sekarang &rarr;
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
