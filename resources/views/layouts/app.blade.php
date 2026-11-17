<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'CargoTrace' }} - Global Shipment Visibility & Tracking Platform</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0284c7',
                            600: '#0369a1',
                            700: '#075985',
                            800: '#0c4a6e',
                            900: '#082f49',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Leaflet.js CSS & JS for OpenStreetMap (Slide 9) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- Chart.js (Slide 10 & 14) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Custom inline styles -->
    <style>
        .leaflet-container { font-family: inherit; }
    </style>
</head>
<body class="h-full flex flex-col font-sans text-slate-800 antialiased">

    <!-- Top Navigation Header -->
    <header class="bg-slate-900 border-b border-slate-800 sticky top-0 z-50 shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Brand Logo -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 text-white font-bold text-xl tracking-tight hover:opacity-90 transition">
                        <span class="flex items-center justify-center w-9 h-9 rounded-lg bg-sky-500 text-white font-black text-lg shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </span>
                        <span>Cargo<span class="text-sky-400">Trace</span></span>
                    </a>
                    <span class="hidden md:inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-sky-950 text-sky-300 border border-sky-800">
                        Visibility Platform
                    </span>
                </div>

                <!-- Navigation Links -->
                @auth
                <nav class="hidden md:flex items-center space-x-1">
                    <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-slate-800 text-sky-400' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} transition">
                        Dashboard
                    </a>
                    <a href="{{ route('shipments.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('shipments.*') ? 'bg-slate-800 text-sky-400' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} transition">
                        Shipments
                    </a>
                    <a href="{{ route('exceptions.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('exceptions.*') ? 'bg-slate-800 text-sky-400' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} transition">
                        Exceptions
                    </a>
                    @if(auth()->user()->isAdmin())
                    <a href="{{ route('carriers.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('carriers.*') ? 'bg-slate-800 text-sky-400' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} transition">
                        Carriers
                    </a>
                    <a href="{{ route('locations.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('locations.*') ? 'bg-slate-800 text-sky-400' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} transition">
                        Locations
                    </a>
                    <a href="{{ route('audit-logs.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('audit-logs.*') ? 'bg-slate-800 text-sky-400' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }} transition">
                        Audit Trail
                    </a>
                    @endif
                    <a href="{{ route('track.public') }}" class="px-3 py-2 rounded-md text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition">
                        Public Track
                    </a>
                </nav>
                @endauth

                <!-- User Profile / Auth State -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('track.public') }}" class="text-xs text-sky-300 hover:text-sky-200 hidden sm:inline-flex items-center gap-1 bg-slate-800/80 px-2.5 py-1.5 rounded border border-slate-700">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        Track Shipment
                    </a>

                    @auth
                    <!-- Notifications Pill -->
                    @php
                        $unreadCount = auth()->user()->unreadNotifications()->count();
                    @endphp
                    <a href="{{ route('notifications.index') }}" class="relative p-2 text-slate-300 hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        @if($unreadCount > 0)
                        <span class="absolute top-1 right-1 inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-bold leading-none text-white bg-red-600 rounded-full">
                            {{ $unreadCount }}
                        </span>
                        @endif
                    </a>

                    <!-- User Pill -->
                    <div class="flex items-center gap-2 pl-2 border-l border-slate-700">
                        <div class="text-right hidden sm:block">
                            <div class="text-xs font-semibold text-white leading-tight">{{ auth()->user()->name }}</div>
                            <div class="flex items-center justify-end gap-1">
                                <span class="inline-block w-1.5 h-1.5 rounded-full {{ auth()->user()->isAdmin() ? 'bg-purple-400' : (auth()->user()->isOperator() ? 'bg-amber-400' : 'bg-emerald-400') }}"></span>
                                <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">{{ auth()->user()->role }}</span>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="p-2 text-slate-400 hover:text-red-400 transition" title="Log Out">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            </button>
                        </form>
                    </div>
                    @else
                    <div class="flex items-center gap-2">
                        <a href="{{ route('login') }}" class="text-xs font-medium text-slate-300 hover:text-white px-3 py-1.5 rounded">Log In</a>
                        <a href="{{ route('register') }}" class="text-xs font-medium text-white bg-sky-600 hover:bg-sky-500 px-3 py-1.5 rounded transition">Register</a>
                    </div>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Flash Alerts -->
        @if(session('success'))
        <div class="mb-4 p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-start gap-3 shadow-sm">
            <svg class="w-5 h-5 text-emerald-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div class="text-sm font-medium">{{ session('success') }}</div>
        </div>
        @endif

        @if(session('warning'))
        <div class="mb-4 p-4 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 flex items-start gap-3 shadow-sm">
            <svg class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <div class="text-sm font-medium">{{ session('warning') }}</div>
        </div>
        @endif

        @if(session('info'))
        <div class="mb-4 p-4 rounded-lg bg-sky-50 border border-sky-200 text-sky-800 flex items-start gap-3 shadow-sm">
            <svg class="w-5 h-5 text-sky-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div class="text-sm font-medium">{{ session('info') }}</div>
        </div>
        @endif

        @if($errors->any())
        <div class="mb-4 p-4 rounded-lg bg-red-50 border border-red-200 text-red-800 shadow-sm">
            <div class="flex items-center gap-2 font-semibold text-sm mb-1">
                <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Please correct the following errors:
            </div>
            <ul class="list-disc list-inside text-xs space-y-0.5">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-4 text-xs text-slate-500 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2">
            <div>
                <strong>CargoTrace</strong> • Global Shipment Visibility & Tracking Platform (Web Programming 2 Final Project)
            </div>
            <div class="flex items-center gap-4">
                <span>Threshold: <strong>{{ config('cargotrace.delay_threshold_hours') }}h</strong></span>
                <span>•</span>
                <span>Weather Provider: <strong>{{ config('cargotrace.weather_provider') }}</strong></span>
                <span>•</span>
                <span>Map: <strong>OpenStreetMap + Leaflet.js</strong></span>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
