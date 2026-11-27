@extends('layouts.app', ['title' => __('app.login_title')])

@section('content')
<div class="max-w-md mx-auto my-6 space-y-4">

    <!-- Role Selection Tabs -->
    <div class="bg-slate-100 p-1 rounded-lg border border-slate-200">
        <div class="grid grid-cols-3 gap-1 text-center">
            <!-- 1. Administrator Tab -->
            <a href="{{ route('login.portal', 'admin') }}" id="tab-admin"
               class="portal-tab py-2 px-3 rounded text-xs font-medium transition {{ ($activePortal ?? 'customer') === 'admin' ? 'bg-purple-600 text-white font-semibold shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-white' }}">
                {{ __('app.tab_admin') }}
            </a>

            <!-- 2. Operator Tab -->
            <a href="{{ route('login.portal', 'operator') }}" id="tab-operator"
               class="portal-tab py-2 px-3 rounded text-xs font-medium transition {{ ($activePortal ?? 'customer') === 'operator' ? 'bg-teal-600 text-white font-semibold shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-white' }}">
                {{ __('app.tab_operator') }}
            </a>

            <!-- 3. Customer Tab -->
            <a href="{{ route('login.portal', 'customer') }}" id="tab-customer"
               class="portal-tab py-2 px-3 rounded text-xs font-medium transition {{ ($activePortal ?? 'customer') === 'customer' ? 'bg-blue-600 text-white font-semibold shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-white' }}">
                {{ __('app.tab_customer') }}
            </a>
        </div>
    </div>

    <!-- Active Portal Login Card -->
    <div id="loginCard" class="bg-white p-6 sm:p-7 rounded-xl border border-slate-200 shadow-sm space-y-5">

        <!-- Portal Header -->
        <div class="text-center pb-1">
            @if(($activePortal ?? 'customer') === 'admin')
                <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-semibold bg-purple-50 text-purple-700 border border-purple-200 mb-2">
                    {{ __('app.portal_admin_badge') }}
                </span>
                <h1 class="text-xl font-bold text-slate-900">{{ __('app.portal_admin_title') }}</h1>
                <p class="text-xs text-slate-500 mt-1">
                    {{ __('app.portal_admin_desc') }}
                </p>
            @elseif(($activePortal ?? 'customer') === 'operator')
                <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-semibold bg-teal-50 text-teal-700 border border-teal-200 mb-2">
                    {{ __('app.portal_operator_badge') }}
                </span>
                <h1 class="text-xl font-bold text-slate-900">{{ __('app.portal_operator_title') }}</h1>
                <p class="text-xs text-slate-500 mt-1">
                    {{ __('app.portal_operator_desc') }}
                </p>
            @else
                <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200 mb-2">
                    {{ __('app.portal_customer_badge') }}
                </span>
                <h1 class="text-xl font-bold text-slate-900">{{ __('app.portal_customer_title') }}</h1>
                <p class="text-xs text-slate-500 mt-1">
                    {{ __('app.portal_customer_desc') }}
                </p>
            @endif
        </div>

        <!-- Form Login -->
        <form method="POST" action="{{ route('login.portal.post', $activePortal ?? 'customer') }}" class="space-y-4" id="loginForm">
            @csrf
            <input type="hidden" name="portal" value="{{ $activePortal ?? 'customer' }}">

            <div>
                <label for="email" class="block text-xs font-medium text-slate-700 mb-1">
                    @if(($activePortal ?? 'customer') === 'admin'){{ __('app.lbl_email_admin') }}@elseif(($activePortal ?? 'customer') === 'operator'){{ __('app.lbl_email_operator') }}@else{{ __('app.lbl_email_customer') }}@endif
                </label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 placeholder-slate-400 focus:bg-white focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition"
                    placeholder="nama@email.com">
            </div>

            <div>
                <label for="password" class="block text-xs font-medium text-slate-700 mb-1">{{ __('app.lbl_password') }}</label>
                <input type="password" id="password" name="password" required
                    class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 placeholder-slate-400 focus:bg-white focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition"
                    placeholder="{{ __('app.placeholder_password') }}">
            </div>

            <div class="flex items-center justify-between text-xs text-slate-600 pt-0.5">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded bg-white border-slate-300 text-blue-600 focus:ring-0">
                    <span class="text-xs">{{ __('app.remember_me') }}</span>
                </label>
                <a href="{{ route('track.public') }}" class="text-xs font-medium text-blue-600 hover:text-blue-700 transition">
                    {!! __('app.track_public_link') !!}
                </a>
            </div>

            <button type="submit"
                class="w-full py-2.5 px-4 font-semibold rounded-lg text-xs text-white transition shadow-sm
                @if(($activePortal ?? 'customer') === 'admin')
                    bg-purple-600 hover:bg-purple-500
                @elseif(($activePortal ?? 'customer') === 'operator')
                    bg-teal-600 hover:bg-teal-500
                @else
                    bg-blue-600 hover:bg-blue-500
                @endif">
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
        <div class="pt-3 border-t border-slate-200 space-y-2">
            <div class="flex items-center justify-between text-xs text-slate-500">
                <span>{{ __('app.choose_demo_account') }}</span>
                <span class="font-mono text-[11px] text-slate-400">{{ __('app.demo_password_hint') }}</span>
            </div>

            @if(($activePortal ?? 'customer') === 'admin')
                <button type="button" onclick="fillPortalCredentials('admin@cargotrace.test', 'password')"
                    class="w-full py-1.5 px-3 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs transition flex items-center justify-between">
                    <span class="font-medium">admin@cargotrace.test</span>
                    <span class="text-[10px] text-purple-600 font-semibold">{{ __('app.autofill_btn') }}</span>
                </button>
            @elseif(($activePortal ?? 'customer') === 'operator')
                <div class="space-y-1.5">
                    <button type="button" onclick="fillPortalCredentials('operator@cargotrace.test', 'password')"
                        class="w-full py-1.5 px-3 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs transition flex items-center justify-between text-left">
                        <div>
                            <span class="font-medium text-slate-800 block">operator@cargotrace.test</span>
                            <span class="text-[10px] text-slate-500">🇮🇩 Hub Padang / Indonesia</span>
                        </div>
                        <span class="text-[10px] text-teal-600 font-semibold whitespace-nowrap ml-2">{{ __('app.autofill_btn') }}</span>
                    </button>
                    <button type="button" onclick="fillPortalCredentials('operator.my@cargotrace.test', 'password')"
                        class="w-full py-1.5 px-3 rounded-lg border border-teal-200 bg-teal-50/50 hover:bg-teal-100/50 text-slate-700 text-xs transition flex items-center justify-between text-left">
                        <div>
                            <span class="font-medium text-slate-800 block">operator.my@cargotrace.test</span>
                            <span class="text-[10px] text-teal-700 font-medium">🇲🇾 Agen Port Klang / Malaysia (Opsi 2)</span>
                        </div>
                        <span class="text-[10px] text-teal-600 font-semibold whitespace-nowrap ml-2">{{ __('app.autofill_btn') }}</span>
                    </button>
                </div>
            @else
                <div class="space-y-1.5">
                    <button type="button" onclick="fillPortalCredentials('customer@cargotrace.test', 'password')"
                        class="w-full py-1.5 px-3 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs transition flex items-center justify-between">
                        <span class="font-medium">customer@cargotrace.test</span>
                        <span class="text-[10px] text-blue-600 font-semibold">{{ __('app.autofill_btn') }}</span>
                    </button>
                    <button type="button" onclick="fillPortalCredentials('customer2@cargotrace.test', 'password')"
                        class="w-full py-1.5 px-3 rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs transition flex items-center justify-between">
                        <span class="font-medium">customer2@cargotrace.test</span>
                        <span class="text-[10px] text-slate-500 font-semibold">{{ __('app.autofill_btn') }}</span>
                    </button>
                </div>
            @endif
        </div>

        @if(($activePortal ?? 'customer') === 'customer')
        <div class="text-center pt-1">
            <span class="text-xs text-slate-500">{{ __('app.no_account_prompt') }}</span>
            <a href="{{ route('register') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 ml-1 transition">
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