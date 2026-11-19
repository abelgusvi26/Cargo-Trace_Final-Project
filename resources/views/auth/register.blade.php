@extends('layouts.app', ['title' => 'Pendaftaran Akun Pelanggan'])

@section('content')
<div class="max-w-md mx-auto my-8">
    <div class="glass-panel p-8 rounded-2xl shadow-2xl border border-slate-800 space-y-6">
        <div class="text-center">
            <span class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-tr from-sky-600 via-sky-500 to-cyan-400 text-white shadow-lg shadow-sky-500/25 mb-3 ring-1 ring-white/20">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            </span>
            <h1 class="text-2xl font-black text-white tracking-tight">Daftar Akun Pelanggan</h1>
            <p class="text-xs text-slate-400 mt-1">Daftar untuk memantau muatan kargo Anda, rute perjalanan, dan estimasi waktu tiba.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-xs font-bold text-slate-300 uppercase mb-1.5">Nama Lengkap <span class="text-rose-400">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-500 focus:ring-2 focus:ring-sky-500 transition"
                    placeholder="Budi Santoso">
            </div>

            <div>
                <label for="company" class="block text-xs font-bold text-slate-300 uppercase mb-1.5">Perusahaan / Organisasi</label>
                <input type="text" id="company" name="company" value="{{ old('company') }}"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-500 focus:ring-2 focus:ring-sky-500 transition"
                    placeholder="PT Samudera Logistik Indonesia">
            </div>

            <div>
                <label for="email" class="block text-xs font-bold text-slate-300 uppercase mb-1.5">Alamat Email <span class="text-rose-400">*</span></label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-500 focus:ring-2 focus:ring-sky-500 transition"
                    placeholder="budi@perusahaan.com">
            </div>

            <div>
                <label for="phone" class="block text-xs font-bold text-slate-300 uppercase mb-1.5">Nomor Telepon / WhatsApp</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-500 focus:ring-2 focus:ring-sky-500 transition"
                    placeholder="+62 812 3456 7890">
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-slate-300 uppercase mb-1.5">Kata Sandi <span class="text-rose-400">*</span></label>
                <input type="password" id="password" name="password" required
                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-500 focus:ring-2 focus:ring-sky-500 transition"
                    placeholder="Minimal 8 karakter">
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-bold text-slate-300 uppercase mb-1.5">Konfirmasi Kata Sandi <span class="text-rose-400">*</span></label>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                    class="w-full px-3.5 py-2.5 rounded-xl bg-slate-900 border border-slate-700 text-xs text-white placeholder-slate-500 focus:ring-2 focus:ring-sky-500 transition"
                    placeholder="Ulangi kata sandi">
            </div>

            <button type="submit"
                class="w-full py-2.5 px-4 bg-gradient-to-r from-sky-600 to-cyan-600 hover:from-sky-500 hover:to-cyan-500 text-white font-extrabold rounded-xl text-xs shadow-lg shadow-sky-500/25 transition">
                Daftar Akun Sekarang
            </button>
        </form>

        <div class="text-center pt-2">
            <span class="text-xs text-slate-400">Sudah memiliki akun?</span>
            <a href="{{ route('login') }}" class="text-xs font-bold text-sky-400 hover:text-sky-300 hover:underline ml-1">Masuk ke Platform</a>
        </div>
    </div>
</div>
@endsection
