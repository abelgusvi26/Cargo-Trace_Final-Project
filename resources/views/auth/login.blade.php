@extends('layouts.app', ['title' => 'Sign In'])

@section('content')
<div class="max-w-md mx-auto my-8">
    <div class="bg-white p-8 rounded-2xl shadow-xl border border-slate-200">
        <div class="text-center mb-6">
            <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-sky-500 text-white shadow-md mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </span>
            <h1 class="text-2xl font-bold text-slate-900">CargoTrace Access</h1>
            <p class="text-xs text-slate-500 mt-1">Sign in to manage shipments, tracking events, and visibility alerts.</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-4" id="loginForm">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 uppercase mb-1">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-sm text-slate-900 transition"
                    placeholder="name@company.com">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label for="password" class="block text-xs font-semibold text-slate-700 uppercase">Password</label>
                </div>
                <input type="password" id="password" name="password" required
                    class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-sm text-slate-900 transition"
                    placeholder="••••••••">
            </div>

            <div class="flex items-center justify-between text-xs text-slate-600">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                    <span>Remember me</span>
                </label>
                <a href="{{ route('track.public') }}" class="text-sky-600 hover:underline">Track without login &rarr;</a>
            </div>

            <button type="submit"
                class="w-full py-2.5 px-4 bg-sky-600 hover:bg-sky-500 text-white font-semibold rounded-lg text-sm shadow-md hover:shadow transition">
                Sign In to Platform
            </button>
        </form>

        <!-- One-Click Demo Credentials (Slide 18 & 19) -->
        <div class="mt-6 pt-5 border-t border-slate-200">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2.5 text-center">
                Demo Accounts (One-Click Fill)
            </p>
            <div class="grid grid-cols-3 gap-2">
                <button type="button" onclick="fillDemo('admin@cargotrace.test')"
                    class="px-2 py-1.5 text-xs font-semibold rounded border border-purple-200 bg-purple-50 text-purple-700 hover:bg-purple-100 transition text-center">
                    Administrator
                </button>
                <button type="button" onclick="fillDemo('operator@cargotrace.test')"
                    class="px-2 py-1.5 text-xs font-semibold rounded border border-amber-200 bg-amber-50 text-amber-700 hover:bg-amber-100 transition text-center">
                    Operator
                </button>
                <button type="button" onclick="fillDemo('customer@cargotrace.test')"
                    class="px-2 py-1.5 text-xs font-semibold rounded border border-emerald-200 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 transition text-center">
                    Customer
                </button>
            </div>
            <p class="text-[10px] text-center text-slate-400 mt-2">All demo accounts use password: <code class="text-slate-600">password</code></p>
        </div>

        <div class="mt-4 text-center">
            <span class="text-xs text-slate-500">Don't have an account?</span>
            <a href="{{ route('register') }}" class="text-xs font-semibold text-sky-600 hover:underline">Register customer</a>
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
