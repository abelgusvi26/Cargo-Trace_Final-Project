@extends('layouts.app', ['title' => __('app.login_title')])

@section('content')
<div class="max-w-md mx-auto my-6 space-y-4">

    <!-- Role Selection Tabs -->
    <div class="bg-[#0c0d14] p-1.5 rounded-xl border border-red-950/40 shadow-inner">
        <div class="grid grid-cols-3 gap-1 text-center">
            <!-- 1. Administrator Tab -->
            <a href="{{ route('login.portal', 'admin') }}" id="tab-admin"
               class="portal-tab py-2 px-3 rounded-lg text-xs font-semibold transition {{ ($activePortal ?? 'customer') === 'admin' ? 'bg-gradient-to-r from-red-600 via-rose-700 to-red-800 text-white shadow-md shadow-red-950/60 ring-1 ring-red-500/40' : 'text-slate-400 hover:text-white hover:bg-red-950/20' }}">
                {{ __('app.tab_admin') }}
            </a>

            <!-- 2. Operator Tab -->
            <a href="{{ route('login.portal', 'operator') }}" id="tab-operator"
               class="portal-tab py-2 px-3 rounded-lg text-xs font-semibold transition {{ ($activePortal ?? 'customer') === 'operator' ? 'bg-gradient-to-r from-red-600 via-rose-700 to-red-800 text-white shadow-md shadow-red-950/60 ring-1 ring-red-500/40' : 'text-slate-400 hover:text-white hover:bg-red-950/20' }}">
                {{ __('app.tab_operator') }}
            </a>

            <!-- 3. Customer Tab -->
            <a href="{{ route('login.portal', 'customer') }}" id="tab-customer"
               class="portal-tab py-2 px-3 rounded-lg text-xs font-semibold transition {{ ($activePortal ?? 'customer') === 'customer' ? 'bg-gradient-to-r from-red-600 via-rose-700 to-red-800 text-white shadow-md shadow-red-950/60 ring-1 ring-red-500/40' : 'text-slate-400 hover:text-white hover:bg-red-950/20' }}">
                {{ __('app.tab_customer') }}
            </a>
        </div>
    </div>

    <!-- Active Portal Login Card -->
    <div id="loginCard" class="bg-[#0e1017] p-6 sm:p-7 rounded-2xl border border-red-950/40 shadow-2xl space-y-5 relative overflow-hidden backdrop-blur-md">
        <!-- Glowing Top Ruby Accent -->
        <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-red-600 to-transparent"></div>

        <!-- Portal Header -->
        <div class="text-center pb-1">
            @if(($activePortal ?? 'customer') === 'admin')
                <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-semibold bg-red-950/70 text-rose-300 border border-red-800/40 mb-2">
                    {{ __('app.portal_admin_badge') }}
                </span>
                <h1 class="text-xl font-extrabold text-white tracking-tight">{{ __('app.portal_admin_title') }}</h1>
                <p class="text-xs text-slate-400 mt-1">
                    {{ __('app.portal_admin_desc') }}
                </p>
            @elseif(($activePortal ?? 'customer') === 'operator')
                <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-semibold bg-rose-950/70 text-rose-300 border border-rose-800/40 mb-2">
                    {{ __('app.portal_operator_badge') }}
                </span>
                <h1 class="text-xl font-extrabold text-white tracking-tight">{{ __('app.portal_operator_title') }}</h1>
                <p class="text-xs text-slate-400 mt-1">
                    {{ __('app.portal_operator_desc') }}
                </p>
            @else
                <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-semibold bg-red-950/70 text-rose-300 border border-red-800/40 mb-2">
                    {{ __('app.portal_customer_badge') }}
                </span>
                <h1 class="text-xl font-extrabold text-white tracking-tight">{{ __('app.portal_customer_title') }}</h1>
                <p class="text-xs text-slate-400 mt-1">
                    {{ __('app.portal_customer_desc') }}
                </p>
            @endif
        </div>

        <!-- Form Login -->
        <form method="POST" action="{{ route('login.portal.post', $activePortal ?? 'customer') }}" class="space-y-4" id="loginForm">
            @csrf
            <input type="hidden" name="portal" value="{{ $activePortal ?? 'customer' }}">

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-300 mb-1">
                    @if(($activePortal ?? 'customer') === 'admin'){{ __('app.lbl_email_admin') }}@elseif(($activePortal ?? 'customer') === 'operator'){{ __('app.lbl_email_operator') }}@else{{ __('app.lbl_email_customer') }}@endif
                </label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-3 py-2 rounded-lg bg-[#08090f] border border-slate-800 text-xs text-white placeholder-slate-500 focus:bg-[#0c0d15] focus:border-red-600 focus:ring-1 focus:ring-red-600/40 transition"
                    placeholder="nama@email.com">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-slate-300 mb-1">{{ __('app.lbl_password') }}</label>
                <input type="password" id="password" name="password" required
                    class="w-full px-3 py-2 rounded-lg bg-[#08090f] border border-slate-800 text-xs text-white placeholder-slate-500 focus:bg-[#0c0d15] focus:border-red-600 focus:ring-1 focus:ring-red-600/40 transition"
                    placeholder="{{ __('app.placeholder_password') }}">
            </div>

            <div class="flex items-center justify-between text-xs text-slate-400 pt-0.5">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded bg-[#08090f] border-slate-700 text-red-600 focus:ring-0">
                    <span class="text-xs">{{ __('app.remember_me') }}</span>
                </label>
                <a href="{{ route('track.public') }}" class="text-xs font-semibold text-rose-400 hover:text-rose-300 transition">
                    {!! __('app.track_public_link') !!}
                </a>
            </div>

            <button type="submit"
                class="w-full py-2.5 px-4 font-bold rounded-lg text-xs text-white transition shadow-lg shadow-red-950/50 bg-gradient-to-r from-red-600 via-rose-700 to-red-800 hover:from-red-500 hover:to-rose-600 border border-red-500/30">
                @if(($activePortal ?? 'customer') === 'admin')
                    {{ __('app.btn_login_admin') }}
                @elseif(($activePortal ?? 'customer') === 'operator')
                    {{ __('app.btn_login_operator') }}
                @else
                    {{ __('app.btn_login_customer') }}
                @endif
            </button>
        </form>

        <!-- Demo Account Autofill -->
        <div class="pt-3 border-t border-red-950/40 space-y-2">
            <div class="flex items-center justify-between text-xs text-slate-400">
                <span>{{ __('app.choose_demo_account') }}</span>
                <span class="font-mono text-[11px] text-rose-400/80">{{ __('app.demo_password_hint') }}</span>
            </div>

            @if(($activePortal ?? 'customer') === 'admin')
                <button type="button" onclick="fillPortalCredentials('admin@cargotrace.test', 'password')"
                    class="w-full py-1.5 px-3 rounded-lg border border-slate-800 bg-[#08090f] hover:bg-[#12141c] hover:border-red-900/50 text-slate-300 text-xs transition flex items-center justify-between">
                    <span class="font-medium text-slate-200">admin@cargotrace.test</span>
                    <span class="text-[10px] text-rose-400 font-semibold">{{ __('app.autofill_btn') }}</span>
                </button>
            @elseif(($activePortal ?? 'customer') === 'operator')
                <div class="space-y-1.5">
                    <button type="button" onclick="fillPortalCredentials('operator@cargotrace.test', 'password')"
                        class="w-full py-1.5 px-3 rounded-lg border border-slate-800 bg-[#08090f] hover:bg-[#12141c] hover:border-red-900/50 text-slate-300 text-xs transition flex items-center justify-between text-left">
                        <div>
                            <span class="font-medium text-slate-200 block">operator@cargotrace.test</span>
                            <span class="text-[10px] text-slate-400">🇮🇩 Hub Padang / Indonesia</span>
                        </div>
                        <span class="text-[10px] text-rose-400 font-semibold whitespace-nowrap ml-2">{{ __('app.autofill_btn') }}</span>
                    </button>
                    <button type="button" onclick="fillPortalCredentials('operator.my@cargotrace.test', 'password')"
                        class="w-full py-1.5 px-3 rounded-lg border border-red-950/70 bg-gradient-to-r from-red-950/20 to-transparent hover:bg-red-950/30 hover:border-red-800/60 text-slate-300 text-xs transition flex items-center justify-between text-left">
                        <div>
                            <span class="font-medium text-rose-200 block">operator.my@cargotrace.test</span>
                            <span class="text-[10px] text-rose-400 font-medium">🇲🇾 Agen Port Klang / Malaysia (Opsi 2)</span>
                        </div>
                        <span class="text-[10px] text-rose-400 font-semibold whitespace-nowrap ml-2">{{ __('app.autofill_btn') }}</span>
                    </button>
                </div>
            @else
                <div class="space-y-1.5">
                    <button type="button" onclick="fillPortalCredentials('customer@cargotrace.test', 'password')"
                        class="w-full py-1.5 px-3 rounded-lg border border-slate-800 bg-[#08090f] hover:bg-[#12141c] hover:border-red-900/50 text-slate-300 text-xs transition flex items-center justify-between">
                        <span class="font-medium text-slate-200">customer@cargotrace.test</span>
                        <span class="text-[10px] text-rose-400 font-semibold">{{ __('app.autofill_btn') }}</span>
                    </button>
                    <button type="button" onclick="fillPortalCredentials('customer2@cargotrace.test', 'password')"
                        class="w-full py-1.5 px-3 rounded-lg border border-slate-800 bg-[#08090f] hover:bg-[#12141c] hover:border-red-900/50 text-slate-300 text-xs transition flex items-center justify-between">
                        <span class="font-medium text-slate-200">customer2@cargotrace.test</span>
                        <span class="text-[10px] text-slate-400 font-semibold">{{ __('app.autofill_btn') }}</span>
                    </button>
                </div>
            @endif
        </div>

        @if(($activePortal ?? 'customer') === 'customer')
        <div class="text-center pt-1">
            <span class="text-xs text-slate-400">{{ __('app.no_account_prompt') }}</span>
            <a href="{{ route('register') }}" class="text-xs font-semibold text-rose-400 hover:text-rose-300 ml-1 transition">
                {!! __('app.register_now_link') !!}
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