<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-950 text-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'CargoTrace' }} - {{ __('app.brand_subtitle') }}</title>

    @php
        $currentRole = auth()->check() ? auth()->user()->role : 'guest';
        $roleTheme = match($currentRole) {
            'admin' => [
                'body_class' => 'theme-admin',
                'bg_gradient' => 'background: radial-gradient(circle at 10% 10%, rgba(88, 28, 135, 0.28) 0%, rgba(15, 23, 42, 0.98) 55%, #020617 100%);',
                'border_color' => 'border-purple-500/40',
                'badge_icon' => '🛡️',
                'badge_title' => 'KONSOL TATA KELOLA ADMINISTRATOR',
                'badge_desc' => 'Otoritas Tata Kelola Sistem, Konfigurasi Carrier & Hub Pelabuhan/Bandara, serta Audit Trail Logistik',
                'badge_pill' => 'bg-purple-950/80 text-purple-200 border-purple-500/40 shadow-purple-500/20',
                'brand_tag' => 'ADMIN SOVEREIGN',
                'brand_color' => 'text-purple-400',
                'active_nav' => 'bg-purple-500/15 text-purple-300 border border-purple-500/40 shadow-sm shadow-purple-500/10',
                'active_svg' => 'text-purple-400',
                'primary_btn' => 'bg-gradient-to-r from-purple-600 via-indigo-600 to-purple-700 hover:from-purple-500 hover:to-indigo-500 text-white shadow-purple-500/25',
                'portal_switch_link' => route('login.portal', 'admin'),
            ],
            'operator' => [
                'body_class' => 'theme-operator',
                'bg_gradient' => 'background: radial-gradient(circle at 10% 10%, rgba(6, 182, 212, 0.22) 0%, rgba(15, 23, 42, 0.98) 55%, #020617 100%);',
                'border_color' => 'border-cyan-500/40',
                'badge_icon' => '⚡',
                'badge_title' => 'PUSAT KENDALI DISPATCH & OPERASIONAL LOGISTIK',
                'badge_desc' => 'Konsol Monitoring Telemetri Kapal & Pesawat, Verifikasi Pembayaran Pesanan Masuk, & Evaluasi Cuaca',
                'badge_pill' => 'bg-cyan-950/80 text-cyan-200 border-cyan-500/40 shadow-cyan-500/20',
                'brand_tag' => 'DISPATCH TELEMETRY',
                'brand_color' => 'text-cyan-400',
                'active_nav' => 'bg-cyan-500/15 text-cyan-300 border border-cyan-500/40 shadow-sm shadow-cyan-500/10',
                'active_svg' => 'text-cyan-400',
                'primary_btn' => 'bg-gradient-to-r from-cyan-600 via-emerald-600 to-cyan-700 hover:from-cyan-500 hover:to-emerald-500 text-white shadow-cyan-500/25',
                'portal_switch_link' => route('login.portal', 'operator'),
            ],
            'customer' => [
                'body_class' => 'theme-customer',
                'bg_gradient' => 'background: radial-gradient(circle at 10% 10%, rgba(14, 165, 233, 0.20) 0%, rgba(245, 158, 11, 0.08) 45%, rgba(15, 23, 42, 0.98) 75%, #020617 100%);',
                'border_color' => 'border-sky-500/40',
                'badge_icon' => '👤',
                'badge_title' => 'PORTAL LAYANAN PELANGGAN & RESI CARGO',
                'badge_desc' => 'Pemesanan Kargo Laut & Udara, Pembayaran Tagihan Otomatis Terhubung ke Operator, & Tracking Resi',
                'badge_pill' => 'bg-sky-950/80 text-sky-200 border-sky-500/40 shadow-sky-500/20',
                'brand_tag' => 'LAYANAN PELANGGAN',
                'brand_color' => 'text-sky-400',
                'active_nav' => 'bg-sky-500/15 text-sky-300 border border-sky-500/40 shadow-sm shadow-sky-500/10',
                'active_svg' => 'text-sky-400',
                'primary_btn' => 'bg-gradient-to-r from-sky-600 via-blue-600 to-cyan-600 hover:from-sky-500 hover:to-cyan-500 text-white shadow-sky-500/25',
                'portal_switch_link' => route('login.portal', 'customer'),
            ],
            default => [
                'body_class' => 'theme-guest',
                'bg_gradient' => '',
                'border_color' => 'border-slate-800',
                'badge_icon' => '🌐',
                'badge_title' => 'PLATFORM VISIBILITAS LOGISTIK GLOBAL',
                'badge_desc' => 'Pelacakan Konsinyasi Kargo Maritim & Udara',
                'badge_pill' => 'bg-slate-900 text-slate-300 border-slate-700',
                'brand_tag' => 'GLOBAL VISIBILITY',
                'brand_color' => 'text-sky-400',
                'active_nav' => 'bg-sky-500/15 text-sky-400 border border-sky-500/30',
                'active_svg' => 'text-sky-400',
                'primary_btn' => 'bg-gradient-to-r from-sky-600 to-cyan-600 text-white',
                'portal_switch_link' => route('login'),
            ]
        };
    @endphp

    <!-- Google Font: Plus Jakarta Sans & JetBrains Mono -->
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

    <!-- Leaflet.js CSS & JS for OpenStreetMap & Esri Satellite -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- 3D Realistic Globe.GL Engine (WebGL 3D Earth) -->
    <script src="//unpkg.com/globe.gl"></script>

    <!-- Chart.js -->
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
<body class="h-full {{ $roleTheme['body_class'] }} text-slate-100 antialiased selection:bg-sky-500 selection:text-white" style="{{ $roleTheme['bg_gradient'] }}">

    <div class="min-h-screen flex flex-col md:flex-row">

        <!-- Mobile Top Navbar (Visible only on mobile screens) -->
        <div class="md:hidden glass-panel border-b border-slate-800/80 sticky top-0 z-40 px-4 py-3 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="flex items-center justify-center w-8 h-8 rounded-xl bg-gradient-to-tr from-sky-600 via-sky-500 to-cyan-400 text-white shadow-md shadow-sky-500/25">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </span>
                <span class="text-white text-base font-black tracking-tight">Cargo<span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-400 to-cyan-300">Trace</span></span>
            </a>

            <div class="flex items-center gap-2">
                <!-- Mobile Language Switcher Pill -->
                <div class="flex items-center bg-slate-900 border border-slate-700/80 rounded-lg p-0.5 text-xs font-bold">
                    <a href="{{ route('locale.switch', 'id') }}" class="px-2 py-0.5 rounded {{ app()->getLocale() === 'id' ? 'bg-sky-600 text-white' : 'text-slate-400' }}">ID</a>
                    <a href="{{ route('locale.switch', 'en') }}" class="px-2 py-0.5 rounded {{ app()->getLocale() === 'en' ? 'bg-sky-600 text-white' : 'text-slate-400' }}">EN</a>
                </div>

                <!-- Hamburger Button -->
                <button type="button" onclick="toggleSidebar()" class="p-2 rounded-xl bg-slate-900 border border-slate-800 text-slate-300 hover:text-white focus:outline-none" aria-label="Toggle Navigation">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        <!-- Sidebar Overlay (Mobile backdrop) -->
        <div id="sidebarOverlay" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm z-40 hidden md:hidden transition-opacity"></div>

        <!-- SIDEBAR DASHBOARD (Navigation Moved to Side) -->
        <aside id="appSidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-950/95 md:bg-slate-950 border-r {{ $roleTheme['border_color'] }} flex flex-col transition-transform duration-300 transform -translate-x-full md:translate-x-0 md:static md:h-screen md:sticky md:top-0 shadow-2xl flex-shrink-0">

            <!-- Sidebar Header / Brand Logo -->
            <div class="p-5 border-b border-slate-800/80 flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <span class="flex items-center justify-center w-10 h-10 rounded-xl bg-gradient-to-tr from-sky-600 via-sky-500 to-cyan-400 text-white shadow-lg shadow-sky-500/25 ring-1 ring-white/20 group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </span>
                    <div class="leading-none">
                        <span class="text-white text-lg font-black tracking-tight">Cargo<span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-400 to-cyan-300">Trace</span></span>
                        <div class="text-[9px] uppercase tracking-widest {{ $roleTheme['brand_color'] }} font-extrabold mt-1">{{ $roleTheme['brand_tag'] }}</div>
                    </div>
                </a>

                <!-- Mobile Close (X) Button -->
                <button type="button" onclick="toggleSidebar()" class="md:hidden text-slate-400 hover:text-white p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Quick Action: Pesan / Buat Pengiriman -->
            <div class="px-4 pt-4 pb-2">
                @auth
                <a href="{{ route('shipments.create') }}" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl {{ $roleTheme['primary_btn'] }} font-extrabold text-xs shadow-lg transition transform active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    <span>{{ auth()->user()->isCustomer() ? 'Pesan Pengiriman Baru' : 'Buat Pengiriman' }}</span>
                </a>
                @else
                <a href="{{ route('login') }}" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-sky-600 to-cyan-600 text-white font-extrabold text-xs shadow-lg shadow-sky-500/20 transition">
                    <span>{{ __('app.nav_login') }}</span>
                </a>
                @endauth
            </div>

            <!-- Scrollable Navigation Menus -->
            <div class="flex-1 px-3 py-3 overflow-y-auto space-y-6">

                <!-- 1. Navigasi Utama -->
                <div class="space-y-1">
                    <div class="px-3 pb-1.5 text-[10px] font-mono font-bold uppercase tracking-widest text-slate-400">
                        Navigasi Utama
                    </div>

                    @auth
                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('dashboard') ? $roleTheme['active_nav'] : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('dashboard') ? $roleTheme['active_svg'] : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span>{{ __('app.nav_dashboard') }}</span>
                    </a>

                    <!-- Shipments -->
                    <a href="{{ route('shipments.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('shipments.*') ? $roleTheme['active_nav'] : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('shipments.*') ? $roleTheme['active_svg'] : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        <span>{{ __('app.nav_shipments') }}</span>
                    </a>

                    <!-- Exceptions -->
                    <a href="{{ route('exceptions.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('exceptions.*') ? $roleTheme['active_nav'] : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 {{ request()->routeIs('exceptions.*') ? $roleTheme['active_svg'] : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            <span>{{ __('app.nav_exceptions') }}</span>
                        </div>
                    </a>
                    @endauth
                </div>

                <!-- 2. Manajemen Sistem (Admin Only) -->
                @auth
                @if(auth()->user()->isAdmin())
                <div class="space-y-1">
                    <div class="px-3 pb-1.5 text-[10px] font-mono font-bold uppercase tracking-widest text-slate-400">
                        Manajemen Sistem
                    </div>

                    <!-- Carriers -->
                    <a href="{{ route('carriers.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('carriers.*') ? $roleTheme['active_nav'] : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('carriers.*') ? $roleTheme['active_svg'] : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        <span>{{ __('app.nav_carriers') }}</span>
                    </a>

                    <!-- Locations -->
                    <a href="{{ route('locations.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('locations.*') ? $roleTheme['active_nav'] : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('locations.*') ? $roleTheme['active_svg'] : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>{{ __('app.nav_locations') }}</span>
                    </a>

                    <!-- Audit Logs -->
                    <a href="{{ route('audit-logs.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('audit-logs.*') ? $roleTheme['active_nav'] : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('audit-logs.*') ? $roleTheme['active_svg'] : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span>{{ __('app.nav_audit') }}</span>
                    </a>
                </div>
                @endif
                @endauth

                <!-- 3. Integrasi & Layanan Publik -->
                <div class="space-y-1">
                    <div class="px-3 pb-1.5 text-[10px] font-mono font-bold uppercase tracking-widest text-slate-400">
                        Layanan & Integrasi
                    </div>

                    <!-- Public Tracking -->
                    <a href="{{ route('track.public') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('track.public') ? 'bg-sky-500/15 text-sky-400 border border-sky-500/30 shadow-sm' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('track.public') ? 'text-sky-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <span>{{ __('app.nav_public_track') }}</span>
                    </a>

                    <!-- REST API Explorer & Docs -->
                    <a href="{{ route('api.docs') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('api.docs') ? 'bg-sky-500/15 text-sky-400 border border-sky-500/30 shadow-sm' : 'text-sky-400 hover:bg-sky-500/10 hover:text-sky-300' }}">
                        <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                        <span>REST API & Postman</span>
                    </a>
                </div>

            </div>

            <!-- Sidebar Bottom: Language Pill + Notifications + User Card -->
            <div class="p-3 border-t border-slate-800/80 bg-slate-900/60 space-y-3">

                <!-- Language Switcher & Notification Controls -->
                <div class="flex items-center justify-between gap-2 px-1">
                    <!-- Language Switcher Pill (ID / EN) -->
                    <div class="flex items-center bg-slate-950 border border-slate-700/80 rounded-xl p-0.5 shadow-sm text-xs font-bold">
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
                    <a href="{{ route('notifications.index') }}" class="relative p-2 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 transition" title="Notifikasi">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        @if($unreadCount > 0)
                        <span class="absolute top-1 right-1 inline-flex items-center justify-center px-1.5 py-0.5 text-[9px] font-extrabold text-white bg-rose-600 rounded-full ring-2 ring-slate-950 animate-pulse">
                            {{ $unreadCount }}
                        </span>
                        @endif
                    </a>
                    @endauth
                </div>

                <!-- User Profile Card -->
                @auth
                <div class="p-2.5 rounded-xl bg-slate-950/70 border border-slate-800/80 flex items-center justify-between gap-2 shadow-inner">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-sky-600 to-cyan-500 flex items-center justify-center text-white text-xs font-black shadow-sm ring-1 ring-white/10 flex-shrink-0">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-white truncate leading-tight">{{ auth()->user()->name }}</div>
                            <div class="flex items-center gap-1.5 mt-0.5">
                                <span class="inline-block w-1.5 h-1.5 rounded-full {{ auth()->user()->isAdmin() ? 'bg-purple-400 ring-2 ring-purple-400/30' : (auth()->user()->isOperator() ? 'bg-amber-400 ring-2 ring-amber-400/30' : 'bg-emerald-400 ring-2 ring-emerald-400/30') }}"></span>
                                <span class="text-[9px] uppercase font-mono font-bold text-slate-400 tracking-wider truncate">{{ auth()->user()->role }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Logout Button -->
                    <form method="POST" action="{{ route('logout') }}" class="flex-shrink-0">
                        @csrf
                        <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-400 hover:bg-slate-800 transition" title="{{ __('app.nav_logout') }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        </button>
                    </form>
                </div>
                @else
                <div class="flex items-center gap-2">
                    <a href="{{ route('login') }}" class="flex-1 text-center py-2 rounded-xl text-xs font-bold text-slate-300 hover:text-white bg-slate-800/80 transition">{{ __('app.nav_login') }}</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center py-2 rounded-xl text-xs font-bold text-white bg-sky-600 hover:bg-sky-500 transition shadow-sm">{{ __('app.nav_register') }}</a>
                </div>
                @endauth

            </div>

        </aside>

        <!-- MAIN CONTENT AREA (Occupies right side next to Sidebar) -->
        <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">

            <!-- Main Content Container -->
            <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">

                @auth
                <!-- Distinct Role Session Indicator Banner -->
                <div class="mb-5 p-3.5 rounded-2xl glass-panel border {{ $roleTheme['border_color'] }} flex flex-col sm:flex-row sm:items-center justify-between gap-3 shadow-xl">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-10 h-10 rounded-xl flex items-center justify-center text-xl flex-shrink-0 {{ $roleTheme['badge_pill'] }}">
                            {{ $roleTheme['badge_icon'] }}
                        </span>
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xs font-black uppercase tracking-wider text-white">{{ $roleTheme['badge_title'] }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[9px] font-mono font-bold {{ $roleTheme['badge_pill'] }}">
                                    {{ strtoupper(auth()->user()->role) }}
                                </span>
                            </div>
                            <div class="text-[11px] text-slate-400 mt-0.5 truncate">
                                {{ $roleTheme['badge_desc'] }}
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-xs flex-shrink-0">
                        <span class="text-[11px] text-slate-400 hidden sm:inline">Pengguna: <b class="text-white">{{ auth()->user()->name }}</b></span>
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('topRoleLogoutForm').submit();"
                           class="px-2.5 py-1.5 rounded-xl border border-slate-700 bg-slate-900/80 hover:bg-rose-950/40 hover:text-rose-300 text-slate-400 text-[11px] font-bold transition flex items-center gap-1.5 shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            <span>Keluar Sesi</span>
                        </a>
                        <form id="topRoleLogoutForm" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                    </div>
                </div>
                @endauth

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
                        Mohon periksa isian formulir:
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
                        <span><strong>CargoTrace</strong> • Platform Pemantauan & Telemetri Kargo Laut & Udara 3D</span>
                    </div>
                    <div class="flex items-center gap-4 text-[11px] text-slate-400 flex-wrap">
                        <a href="{{ route('api.docs') }}" class="text-sky-400 hover:text-sky-300 font-bold transition flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                            <span>REST API Explorer</span>
                        </a>
                        <span>•</span>
                        <a href="{{ route('api.docs.postman') }}" class="text-amber-400 hover:text-amber-300 font-bold transition">
                            Postman Collection (.json)
                        </a>
                        <span>•</span>
                        <span>Ambang Keterlambatan: <strong class="text-sky-400">{{ config('cargotrace.delay_threshold_hours') }} Jam</strong></span>
                        <span>•</span>
                        <span>Engine: <strong class="text-cyan-400">Globe.gl (WebGL 3D) + Leaflet Multi-GIS</strong></span>
                    </div>
                </div>
            </footer>

        </div>

    </div>

    <!-- Mobile Sidebar Toggle Script -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('appSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            if (sidebar && overlay) {
                const isOpen = !sidebar.classList.contains('-translate-x-full');
                if (isOpen) {
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('hidden');
                } else {
                    sidebar.classList.remove('-translate-x-full');
                    overlay.classList.remove('hidden');
                }
            }
        }
    </script>

    @stack('scripts')
</body>
</html>