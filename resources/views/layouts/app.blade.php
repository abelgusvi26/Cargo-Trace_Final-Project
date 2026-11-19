<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-950 text-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'CargoTrace' }} - {{ __('app.brand_subtitle') }}</title>

    <!-- Google Font: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&family=JetBrains+Mono:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        brand: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                            950: '#082f49',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Leaflet.js CSS & JS for OpenStreetMap (Slide 9) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- 3D Realistic Globe.GL Engine (WebGL 3D Earth) -->
    <script src="//unpkg.com/globe.gl"></script>

    <!-- Chart.js (Slide 10 & 14) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        .leaflet-container { font-family: inherit; }
        .glass-panel {
            background: rgba(15, 23, 42, 0.75);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(51, 65, 85, 0.5);
        }
        .globe-container {
            width: 100%;
            height: 520px;
            position: relative;
            background: radial-gradient(circle at center, #091a38 0%, #030816 75%, #01040a 100%);
            border-radius: 1rem;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: auto;
            margin-right: auto;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #0b0f19; }
        ::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #334155; }
    </style>
</head>
<body class="h-full flex flex-col font-sans bg-slate-950 text-slate-100 antialiased selection:bg-sky-500 selection:text-white">

    <!-- Top Navigation Header -->
    <header class="glass-panel sticky top-0 z-50 border-b border-slate-800/80 shadow-2xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Brand Logo -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-white font-extrabold text-xl tracking-tight hover:opacity-90 transition">
                        <span class="flex items-center justify-center w-10 h-10 rounded-xl bg-gradient-to-tr from-sky-600 via-sky-500 to-cyan-400 text-white shadow-lg shadow-sky-500/25 ring-1 ring-white/20">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </span>
                        <div class="leading-none">
                            <span class="text-white text-lg font-black tracking-tight">Cargo<span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-400 to-cyan-300">Trace</span></span>
                            <div class="text-[9px] uppercase tracking-widest text-sky-400 font-bold mt-0.5">Global 3D Visibility</div>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                @auth
                <nav class="hidden md:flex items-center space-x-1">
                    <a href="{{ route('dashboard') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wider {{ request()->routeIs('dashboard') ? 'bg-sky-500/15 text-sky-400 ring-1 ring-sky-500/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }} transition">
                        {{ __('app.nav_dashboard') }}
                    </a>
                    <a href="{{ route('shipments.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wider {{ request()->routeIs('shipments.*') ? 'bg-sky-500/15 text-sky-400 ring-1 ring-sky-500/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }} transition">
                        {{ __('app.nav_shipments') }}
                    </a>
                    <a href="{{ route('exceptions.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wider {{ request()->routeIs('exceptions.*') ? 'bg-sky-500/15 text-sky-400 ring-1 ring-sky-500/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }} transition">
                        {{ __('app.nav_exceptions') }}
                    </a>
                    @if(auth()->user()->isAdmin())
                    <a href="{{ route('carriers.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wider {{ request()->routeIs('carriers.*') ? 'bg-sky-500/15 text-sky-400 ring-1 ring-sky-500/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }} transition">
                        {{ __('app.nav_carriers') }}
                    </a>
                    <a href="{{ route('locations.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wider {{ request()->routeIs('locations.*') ? 'bg-sky-500/15 text-sky-400 ring-1 ring-sky-500/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }} transition">
                        {{ __('app.nav_locations') }}
                    </a>
                    <a href="{{ route('audit-logs.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wider {{ request()->routeIs('audit-logs.*') ? 'bg-sky-500/15 text-sky-400 ring-1 ring-sky-500/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }} transition">
                        {{ __('app.nav_audit') }}
                    </a>
                    @endif
                    <a href="{{ route('track.public') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wider text-slate-300 hover:bg-slate-800/60 hover:text-white transition">
                        {{ __('app.nav_public_track') }}
                    </a>
                    <a href="{{ route('api.docs') }}" class="px-3.5 py-2 rounded-xl text-xs font-black uppercase tracking-wider {{ request()->routeIs('api.docs') ? 'bg-sky-500/15 text-sky-400 ring-1 ring-sky-500/30' : 'text-sky-400 hover:bg-sky-500/10 hover:text-sky-300' }} transition flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                        <span>REST API</span>
                    </a>
                </nav>
                @endauth

                <!-- Right Controls: Quick Action + Language Switcher + User State -->
                <div class="flex items-center gap-3">
                    @auth
                    <!-- Quick Order / Create Shipment Button -->
                    <a href="{{ route('shipments.create') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-gradient-to-r from-sky-600 to-cyan-600 hover:from-sky-500 hover:to-cyan-500 text-white font-extrabold text-xs shadow-md shadow-sky-500/20 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        <span>{{ auth()->user()->isCustomer() ? 'Pesan Kargo' : 'Buat Pengiriman' }}</span>
                    </a>
                    @endauth

                    <!-- Language Switcher Pill (ID / EN) -->
                    <div class="flex items-center bg-slate-900 border border-slate-700/80 rounded-xl p-0.5 shadow-sm text-xs font-bold">
                        <a href="{{ route('locale.switch', 'id') }}"
                           class="flex items-center gap-1 px-2.5 py-1 rounded-lg transition {{ app()->getLocale() === 'id' ? 'bg-sky-600 text-white shadow-sm' : 'text-slate-400 hover:text-white' }}"
                           title="Ganti ke Bahasa Indonesia">
                            <span>🇮🇩</span> <span class="text-[11px] font-bold">ID</span>
                        </a>
                        <a href="{{ route('locale.switch', 'en') }}"
                           class="flex items-center gap-1 px-2.5 py-1 rounded-lg transition {{ app()->getLocale() === 'en' ? 'bg-sky-600 text-white shadow-sm' : 'text-slate-400 hover:text-white' }}"
                           title="Switch to English">
                            <span>🇬🇧</span> <span class="text-[11px] font-bold">EN</span>
                        </a>
                    </div>

                    @auth
                    <!-- Notifications Pill -->
                    @php
                        $unreadCount = auth()->user()->unreadNotifications()->count();
                    @endphp
                    <a href="{{ route('notifications.index') }}" class="relative p-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 transition" title="Notifications">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        @if($unreadCount > 0)
                        <span class="absolute top-1 right-1 inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-extrabold text-white bg-rose-600 rounded-full ring-2 ring-slate-950 animate-pulse">
                            {{ $unreadCount }}
                        </span>
                        @endif
                    </a>

                    <!-- User Pill -->
                    <div class="flex items-center gap-2.5 pl-3 border-l border-slate-800">
                        <div class="text-right hidden sm:block">
                            <div class="text-xs font-bold text-white leading-tight">{{ auth()->user()->name }}</div>
                            <div class="flex items-center justify-end gap-1.5 mt-0.5">
                                <span class="inline-block w-1.5 h-1.5 rounded-full {{ auth()->user()->isAdmin() ? 'bg-purple-400 ring-2 ring-purple-400/30' : (auth()->user()->isOperator() ? 'bg-amber-400 ring-2 ring-amber-400/30' : 'bg-emerald-400 ring-2 ring-emerald-400/30') }}"></span>
                                <span class="text-[9px] uppercase font-mono font-bold text-slate-400 tracking-wider">{{ auth()->user()->role }}</span>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="p-2 rounded-xl text-slate-400 hover:text-rose-400 hover:bg-slate-800 transition" title="{{ __('app.nav_logout') }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            </button>
                        </form>
                    </div>
                    @else
                    <div class="flex items-center gap-2">
                        <a href="{{ route('api.docs') }}" class="hidden sm:inline-flex items-center gap-1.5 text-xs font-bold text-sky-400 hover:text-sky-300 px-3 py-1.5 rounded-xl border border-sky-500/30 hover:bg-sky-500/10 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                            <span>Dokumentasi API</span>
                        </a>
                        <a href="{{ route('login') }}" class="text-xs font-bold text-slate-300 hover:text-white px-3 py-1.5 rounded-xl transition">{{ __('app.nav_login') }}</a>
                        <a href="{{ route('register') }}" class="text-xs font-bold text-white bg-gradient-to-r from-sky-600 to-cyan-600 hover:from-sky-500 hover:to-cyan-500 px-3.5 py-1.5 rounded-xl shadow-md transition">{{ __('app.nav_register') }}</a>
                    </div>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Flash Alerts -->
        @if(session('success'))
        <div class="mb-5 p-4 rounded-2xl glass-panel border border-emerald-500/30 text-emerald-300 flex items-start gap-3 shadow-lg">
            <svg class="w-5 h-5 text-emerald-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div class="text-xs font-semibold">{{ session('success') }}</div>
        </div>
        @endif

        @if(session('warning'))
        <div class="mb-5 p-4 rounded-2xl glass-panel border border-amber-500/30 text-amber-300 flex items-start gap-3 shadow-lg">
            <svg class="w-5 h-5 text-amber-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <div class="text-xs font-semibold">{{ session('warning') }}</div>
        </div>
        @endif

        @if($errors->any())
        <div class="mb-5 p-4 rounded-2xl glass-panel border border-rose-500/30 text-rose-300 shadow-lg">
            <div class="flex items-center gap-2 font-bold text-xs mb-1">
                <svg class="w-4 h-4 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Please verify the input fields:
            </div>
            <ul class="list-disc list-inside text-[11px] space-y-0.5 text-rose-200">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @yield('content')
    </main>

    <!-- Modern Dark Footer -->
    <footer class="border-t border-slate-900 bg-slate-950/80 py-5 text-xs text-slate-500 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <span class="inline-block w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span><strong>CargoTrace</strong> • Global 3D Visibility & Tracking Telemetry Platform</span>
            </div>
            <div class="flex items-center gap-4 text-[11px] text-slate-400">
                <a href="{{ route('api.docs') }}" class="text-sky-400 hover:text-sky-300 font-bold transition flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                    <span>REST API Explorer</span>
                </a>
                <span>•</span>
                <a href="{{ route('api.docs.postman') }}" class="text-amber-400 hover:text-amber-300 font-bold transition">
                    Postman Collection (.json)
                </a>
                <span>•</span>
                <span>Threshold: <strong class="text-sky-400">{{ config('cargotrace.delay_threshold_hours') }}h</strong></span>
                <span>•</span>
                <span>Engine: <strong class="text-cyan-400">Globe.gl (WebGL) + Leaflet</strong></span>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
