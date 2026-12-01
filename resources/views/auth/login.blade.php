@extends('layouts.app', ['title' => __('app.login_title')])

@section('content')
<div class="max-w-md mx-auto my-6 space-y-4">

    <!-- Role Selection Tabs -->
    <div class="bg-slate-100 p-1.5 rounded-xl border border-slate-200/90 shadow-inner">
        <div class="grid grid-cols-3 gap-1 text-center">
            <!-- 1. Administrator Tab -->
            <a href="{{ route('login.portal', 'admin') }}" id="tab-admin"
               class="portal-tab py-2 px-3 rounded-lg text-xs font-bold transition {{ ($activePortal ?? 'customer') === 'admin' ? 'bg-gradient-to-r from-red-600 via-rose-600 to-red-700 text-white shadow-md shadow-rose-900/20 ring-1 ring-red-500/30' : 'text-slate-600 hover:text-rose-700 hover:bg-white' }}">
                {{ __('app.tab_admin') }}
            </a>

            <!-- 2. Operator Tab -->
            <a href="{{ route('login.portal', 'operator') }}" id="tab-operator"
               class="portal-tab py-2 px-3 rounded-lg text-xs font-bold transition {{ ($activePortal ?? 'customer') === 'operator' ? 'bg-gradient-to-r from-red-600 via-rose-600 to-red-700 text-white shadow-md shadow-rose-900/20 ring-1 ring-red-500/30' : 'text-slate-600 hover:text-rose-700 hover:bg-white' }}">
                {{ __('app.tab_operator') }}
            </a>

            <!-- 3. Customer Tab -->
            <a href="{{ route('login.portal', 'customer') }}" id="tab-customer"
               class="portal-tab py-2 px-3 rounded-lg text-xs font-bold transition {{ ($activePortal ?? 'customer') === 'customer' ? 'bg-gradient-to-r from-red-600 via-rose-600 to-red-700 text-white shadow-md shadow-rose-900/20 ring-1 ring-red-500/30' : 'text-slate-600 hover:text-rose-700 hover:bg-white' }}">
                {{ __('app.tab_customer') }}
            </a>
        </div>
    </div>

    <!-- Active Portal Login Card -->
    <div id="loginCard" class="bg-white p-6 sm:p-7 rounded-2xl border border-slate-200 shadow-xl space-y-5 relative overflow-hidden">
        <!-- Glowing Top Ruby Accent -->
        <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-red-600 via-rose-500 to-red-700"></div>

        <!-- Portal Header -->
        <div class="text-center pb-1">
            @if(($activePortal ?? 'customer') === 'admin')
                <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200 mb-2">
                    {{ __('app.portal_admin_badge') }}
                </span>
                <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">{{ __('app.portal_admin_title') }}</h1>
                <p class="text-xs text-slate-500 mt-1">
                    {{ __('app.portal_admin_desc') }}
                </p>
            @elseif(($activePortal ?? 'customer') === 'operator')
                <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200 mb-2">
                    {{ __('app.portal_operator_badge') }}
                </span>
                <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">{{ __('app.portal_operator_title') }}</h1>
                <p class="text-xs text-slate-500 mt-1">
                    {{ __('app.portal_operator_desc') }}
                </p>
            @else
                <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200 mb-2">
                    {{ __('app.portal_customer_badge') }}
                </span>
                <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">{{ __('app.portal_customer_title') }}</h1>
                <p class="text-xs text-slate-500 mt-1">
                    {{ __('app.portal_customer_desc') }}
                </p>
            @endif
        </div>

        <!-- Form Login -->
        @php $portalSlug = $activePortal ?? 'customer'; @endphp
        <form method="POST" action="{{ route('login.portal.post', $portalSlug) }}" class="space-y-4" id="loginForm_{{ $portalSlug }}" autocomplete="off">
            @csrf
            <input type="hidden" name="portal" value="{{ $portalSlug }}">

            <div>
                <label for="email_{{ $portalSlug }}" class="block text-xs font-bold text-slate-700 mb-1">
                    @if($portalSlug === 'admin'){{ __('app.lbl_email_admin') }}@elseif($portalSlug === 'operator'){{ __('app.lbl_email_operator') }}@else{{ __('app.lbl_email_customer') }}@endif
                </label>
                <input type="email" id="email_{{ $portalSlug }}" name="email_{{ $portalSlug }}"
                    value="{{ old('email_' . $portalSlug) }}"
                    autocomplete="off" readonly
                    onfocus="this.removeAttribute('readonly')" onmousedown="this.removeAttribute('readonly')" ontouchstart="this.removeAttribute('readonly')"
                    required
                    class="w-full px-3 py-2 rounded-lg bg-white border border-slate-300 text-xs text-slate-900 placeholder-slate-400 focus:border-red-600 focus:ring-2 focus:ring-red-100 transition"
                    placeholder="nama@email.com">
            </div>

            <div>
                <label for="password_{{ $portalSlug }}" class="block text-xs font-bold text-slate-700 mb-1">{{ __('app.lbl_password') }}</label>
                <input type="password" id="password_{{ $portalSlug }}" name="password_{{ $portalSlug }}"
                    autocomplete="new-password" readonly
                    onfocus="this.removeAttribute('readonly')" onmousedown="this.removeAttribute('readonly')" ontouchstart="this.removeAttribute('readonly')"
                    required
                    class="w-full px-3 py-2 rounded-lg bg-white border border-slate-300 text-xs text-slate-900 placeholder-slate-400 focus:border-red-600 focus:ring-2 focus:ring-red-100 transition"
                    placeholder="{{ __('app.placeholder_password') }}">
            </div>

            <div class="flex items-center justify-between text-xs text-slate-500 pt-0.5">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-red-600 focus:ring-0">
                    <span class="text-xs font-medium">{{ __('app.remember_me') }}</span>
                </label>
                <a href="{{ route('track.public') }}" class="text-xs font-bold text-rose-600 hover:text-rose-700 transition">
                    {!! __('app.track_public_link') !!}
                </a>
            </div>

            <button type="submit"
                class="w-full py-2.5 px-4 font-bold rounded-lg text-xs text-white transition shadow-md shadow-rose-900/20 bg-gradient-to-r from-red-600 via-rose-600 to-red-700 hover:from-red-700 hover:to-rose-800 border border-red-500/30">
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
                <span class="font-medium">{{ __('app.choose_demo_account') }}</span>
                <span class="font-mono text-[11px] text-rose-600 font-semibold">{{ __('app.demo_password_hint') }}</span>
            </div>

            @if(($activePortal ?? 'customer') === 'admin')
                <button type="button" onclick="fillPortalCredentials('admin@cargotrace.test', 'password')"
                    class="w-full py-1.5 px-3 rounded-lg border border-slate-200 bg-slate-50 hover:bg-rose-50/70 hover:border-rose-200 text-slate-700 text-xs transition flex items-center justify-between">
                    <span class="font-semibold text-slate-800">admin@cargotrace.test</span>
                    <span class="text-[10px] text-rose-600 font-bold">{{ __('app.autofill_btn') }}</span>
                </button>
            @elseif(($activePortal ?? 'customer') === 'operator')
                <div class="space-y-1.5">
                    <button type="button" onclick="fillPortalCredentials('operator@cargotrace.test', 'password')"
                        class="w-full py-1.5 px-3 rounded-lg border border-slate-200 bg-slate-50 hover:bg-rose-50/70 hover:border-rose-200 text-slate-700 text-xs transition flex items-center justify-between text-left">
                        <div>
                            <span class="font-semibold text-slate-800 block">operator@cargotrace.test</span>
                            <span class="text-[10px] text-slate-500">🇮🇩 Hub Padang / Indonesia</span>
                        </div>
                        <span class="text-[10px] text-rose-600 font-bold whitespace-nowrap ml-2">{{ __('app.autofill_btn') }}</span>
                    </button>
                    <button type="button" onclick="fillPortalCredentials('operator.my@cargotrace.test', 'password')"
                        class="w-full py-1.5 px-3 rounded-lg border border-rose-200 bg-rose-50/50 hover:bg-rose-50 hover:border-rose-300 text-slate-700 text-xs transition flex items-center justify-between text-left">
                        <div>
                            <span class="font-semibold text-rose-800 block">operator.my@cargotrace.test</span>
                            <span class="text-[10px] text-rose-600 font-bold">🇲🇾 Agen Port Klang / Malaysia</span>
                        </div>
                        <span class="text-[10px] text-rose-600 font-bold whitespace-nowrap ml-2">{{ __('app.autofill_btn') }}</span>
                    </button>
                </div>
            @else
                <div class="space-y-1.5">
                    <button type="button" onclick="fillPortalCredentials('customer@cargotrace.test', 'password')"
                        class="w-full py-1.5 px-3 rounded-lg border border-slate-200 bg-slate-50 hover:bg-rose-50/70 hover:border-rose-200 text-slate-700 text-xs transition flex items-center justify-between text-left">
                        <div>
                            <span class="font-semibold text-slate-800 block">customer@cargotrace.test</span>
                            <span class="text-[10px] text-slate-500">PT Hernandes Minang Niaga (Ujang Hernandes)</span>
                        </div>
                        <span class="text-[10px] text-rose-600 font-bold whitespace-nowrap ml-2">{{ __('app.autofill_btn') }}</span>
                    </button>
                    <button type="button" onclick="fillPortalCredentials('customer2@cargotrace.test', 'password')"
                        class="w-full py-1.5 px-3 rounded-lg border border-slate-200 bg-slate-50 hover:bg-rose-50/70 hover:border-rose-200 text-slate-700 text-xs transition flex items-center justify-between text-left">
                        <div>
                            <span class="font-semibold text-slate-800 block">customer2@cargotrace.test</span>
                            <span class="text-[10px] text-slate-500">Atlantic Global Corp (Sarah Jenkins)</span>
                        </div>
                        <span class="text-[10px] text-rose-600 font-bold whitespace-nowrap ml-2">{{ __('app.autofill_btn') }}</span>
                    </button>
                </div>
            @endif
        </div>

        @if(($activePortal ?? 'customer') === 'customer')
        <div class="text-center pt-1">
            <span class="text-xs text-slate-500">{{ __('app.no_account_prompt') }}</span>
            <a href="{{ route('register') }}" class="text-xs font-bold text-rose-600 hover:text-rose-700 ml-1 transition">
                {!! __('app.register_now_link') !!}
            </a>
        </div>
        @endif
    </div>
</div>

<script>
    const activePortalSlug = @json($portalSlug);
    const hasOldPortalEmail = @json((bool) old('email_' . $portalSlug));

    function fillPortalCredentials(email, pass) {
        const emailEl = document.getElementById('email_' + activePortalSlug);
        const passEl = document.getElementById('password_' + activePortalSlug);
        if (emailEl) {
            emailEl.removeAttribute('readonly');
            emailEl.value = email;
        }
        if (passEl) {
            passEl.removeAttribute('readonly');
            passEl.value = pass;
        }
    }

    function clearBrowserInjectedValues() {
        if (hasOldPortalEmail) return;
        const emailEl = document.getElementById('email_' + activePortalSlug);
        const passEl = document.getElementById('password_' + activePortalSlug);
        if (emailEl && emailEl.value !== '') emailEl.value = '';
        if (passEl && passEl.value !== '') passEl.value = '';
    }

    document.addEventListener('DOMContentLoaded', clearBrowserInjectedValues);
    window.addEventListener('pageshow', clearBrowserInjectedValues);
</script>
@endsection
