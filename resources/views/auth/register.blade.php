@extends('layouts.app', ['title' => 'Customer Registration'])

@section('content')
<div class="max-w-md mx-auto my-8">
    <div class="bg-white p-8 rounded-2xl shadow-xl border border-slate-200">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-slate-900">Create Customer Account</h1>
            <p class="text-xs text-slate-500 mt-1">Register to monitor your consignments, routes, and visibility milestones.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-xs font-semibold text-slate-700 uppercase mb-1">Full Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                    class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-sm text-slate-900 transition"
                    placeholder="John Doe">
            </div>

            <div>
                <label for="company" class="block text-xs font-semibold text-slate-700 uppercase mb-1">Company / Organization</label>
                <input type="text" id="company" name="company" value="{{ old('company') }}"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-sm text-slate-900 transition"
                    placeholder="Acme International Ltd">
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 uppercase mb-1">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-sm text-slate-900 transition"
                    placeholder="john@example.com">
            </div>

            <div>
                <label for="phone" class="block text-xs font-semibold text-slate-700 uppercase mb-1">Phone Number</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                    class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-sm text-slate-900 transition"
                    placeholder="+62 812 3456 7890">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 uppercase mb-1">Password</label>
                <input type="password" id="password" name="password" required
                    class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-sm text-slate-900 transition"
                    placeholder="Minimum 8 characters">
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 uppercase mb-1">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                    class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-sky-500 focus:border-sky-500 text-sm text-slate-900 transition"
                    placeholder="Repeat password">
            </div>

            <button type="submit"
                class="w-full py-2.5 px-4 bg-sky-600 hover:bg-sky-500 text-white font-semibold rounded-lg text-sm shadow-md hover:shadow transition">
                Create Account
            </button>
        </form>

        <div class="mt-4 text-center">
            <span class="text-xs text-slate-500">Already registered?</span>
            <a href="{{ route('login') }}" class="text-xs font-semibold text-sky-600 hover:underline">Log in</a>
        </div>
    </div>
</div>
@endsection
