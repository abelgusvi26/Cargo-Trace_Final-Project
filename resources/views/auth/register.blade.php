@extends('layouts.app', ['title' => __('app.register_title')])

@section('content')
<div class="max-w-md mx-auto my-8">
    <div class="bg-white p-8 rounded-xl shadow-sm border border-slate-200 space-y-6">
        <div class="text-center">
            <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-blue-50 text-blue-600 border border-blue-200 mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            </span>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">{{ __('app.register_title') }}</h1>
            <p class="text-xs text-slate-500 mt-1">{{ __('app.register_subtitle') }}</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-xs font-medium text-slate-700 mb-1">{{ __('app.lbl_full_name') }} <span class="text-rose-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                    class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 placeholder-slate-400 focus:bg-white focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition"
                    placeholder="Budi Santoso">
            </div>

            <div>
                <label for="company" class="block text-xs font-medium text-slate-700 mb-1">{{ __('app.lbl_company') }}</label>
                <input type="text" id="company" name="company" value="{{ old('company') }}"
                    class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 placeholder-slate-400 focus:bg-white focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition"
                    placeholder="PT Samudera Logistik Indonesia">
            </div>

            <div>
                <label for="email" class="block text-xs font-medium text-slate-700 mb-1">{{ __('app.lbl_email_address') }} <span class="text-rose-500">*</span></label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 placeholder-slate-400 focus:bg-white focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition"
                    placeholder="budi@perusahaan.com">
            </div>

            <div>
                <label for="phone" class="block text-xs font-medium text-slate-700 mb-1">{{ __('app.lbl_phone') }}</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                    class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 placeholder-slate-400 focus:bg-white focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition"
                    placeholder="+62 812 3456 7890">
            </div>

            <div>
                <label for="password" class="block text-xs font-medium text-slate-700 mb-1">{{ __('app.lbl_password') }} <span class="text-rose-500">*</span></label>
                <input type="password" id="password" name="password" required
                    class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 placeholder-slate-400 focus:bg-white focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition"
                    placeholder="{{ __('app.placeholder_password') }}">
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-medium text-slate-700 mb-1">{{ __('app.lbl_confirm_password') }} <span class="text-rose-500">*</span></label>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                    class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900 placeholder-slate-400 focus:bg-white focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition"
                    placeholder="{{ __('app.placeholder_confirm_password') }}">
            </div>

            <button type="submit"
                class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-500 text-white font-semibold rounded-lg text-xs shadow-sm transition">
                {{ __('app.btn_register_submit') }}
            </button>
        </form>

        <div class="text-center pt-2">
            <span class="text-xs text-slate-500">{{ __('app.already_have_account') }}</span>
            <a href="{{ route('login') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 ml-1">{{ __('app.login_platform_link') }}</a>
        </div>
    </div>
</div>
@endsection
