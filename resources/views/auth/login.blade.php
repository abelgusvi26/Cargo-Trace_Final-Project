@extends('layouts.app', ['title' => 'Masuk ke Platform'])

@section('content')
<div class="max-w-md mx-auto my-8">
    <div class="glass-panel p-8 rounded-2xl shadow-2xl border border-slate-800 space-y-6">
        <div class="text-center">
            <span class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-tr from-sky-600 via-sky-500 to-cyan-400 text-white shadow-lg shadow-sky-500/25 mb-3 ring-1 ring-white/20">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </span>
            <h1 class="text-2xl font-black text-white tracking-tight">Cargo<span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-400 to-cyan-300">Trace</span> Masuk</h1>
            <p class="text-xs text-slate-400 mt-1">Platform visibilitas logistik maritim global, monitoring resi, dan telemetri rute bola dunia 3D.</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-4" id="loginForm">
            @csrf

            <div>
                <label for="email" class="block text-xs font-bold text-slate-300 uppercase mb-1.5">Alamat Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-500 focus:ring-2 focus:ring-sky-500 transition"
                    placeholder="nama@perusahaan.com">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block text-xs font-bold text-slate-300 uppercase">Kata Sandi</label>
                </div>
                <input type="password" id="password" name="password" required
                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-500 focus:ring-2 focus:ring-sky-500 transition"
                    placeholder="••••••••">
            </div>

            <div class="flex items-center justify-between text-xs text-slate-400">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded bg-slate-900 border-slate-700 text-sky-500 focus:ring-sky-500">
                    <span>Ingat saya</span>
                </label>
                <a href="{{ route('track.public') }}" class="text-sky-400 hover:text-sky-300 font-bold transition">Lacak tanpa login &rarr;</a>
            </div>

            <button type="submit"
                class="w-full py-2.5 px-4 bg-gradient-to-r from-sky-600 to-cyan-600 hover:from-sky-500 hover:to-cyan-500 text-white font-extrabold rounded-xl text-xs shadow-lg shadow-sky-500/25 transition">
                Masuk ke Menara Kontrol
            </button>
        </form>

        <!-- One-Click Demo Credentials -->
        <div class="pt-5 border-t border-slate-800 space-y-2.5">
            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 text-center">
                Akun Demo Cepat (Klik untuk Mengisi Langsung)
            </p>
            <div class="grid grid-cols-3 gap-2">
                <button type="button" onclick="fillDemo('admin@cargotrace.test')"
                    class="px-2 py-2 text-[11px] font-extrabold rounded-xl border border-purple-500/30 bg-purple-950/30 text-purple-300 hover:bg-purple-900/40 transition text-center shadow-sm">
                    Admin
                </button>
                <button type="button" onclick="fillDemo('operator@cargotrace.test')"
                    class="px-2 py-2 text-[11px] font-extrabold rounded-xl border border-amber-500/30 bg-amber-950/30 text-amber-300 hover:bg-amber-900/40 transition text-center shadow-sm">
                    Operator
                </button>
                <button type="button" onclick="fillDemo('customer@cargotrace.test')"
                    class="px-2 py-2 text-[11px] font-extrabold rounded-xl border border-emerald-500/30 bg-emerald-950/30 text-emerald-300 hover:bg-emerald-900/40 transition text-center shadow-sm">
                    Pelanggan
                </button>
            </div>
            <p class="text-[10px] text-center text-slate-500">Semua akun demo menggunakan kata sandi: <code class="text-sky-400 font-bold">password</code></p>
        </div>

        <div class="text-center pt-2">
            <span class="text-xs text-slate-400">Belum memiliki akun?</span>
            <a href="{{ route('register') }}" class="text-xs font-bold text-sky-400 hover:text-sky-300 hover:underline ml-1">Daftar Akun Baru</a>
        </div>
    </div>
</div>

<script>
    function fillDemo(email) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = 'password';
    }
</script>
@endsection
