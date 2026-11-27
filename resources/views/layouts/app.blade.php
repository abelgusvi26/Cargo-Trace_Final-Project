<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-[#08090d] text-slate-100 dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Talamau Logistic Cargo' }} - {{ __('app.brand_subtitle') }}</title>

    @php
        $currentRole = auth()->check() ? auth()->user()->role : 'guest';
        $roleTheme = match($currentRole) {
            'admin' => [
                'body_class' => 'theme-admin',
                'bg_color' => 'background-color: #08090d;',
                'border_color' => 'border-red-950/40',
                'badge_title' => __('app.role_admin_label'),
                'badge_desc' => 'Master Platform, Pengguna, Armada, & Jejak Audit',
                'badge_pill' => 'bg-red-950/70 text-rose-300 border border-red-800/40',
                'brand_tag' => __('app.role_admin_tag'),
                'brand_color' => 'text-rose-500',
                'active_nav' => 'bg-gradient-to-r from-red-950/70 via-red-900/20 to-transparent border-l-4 border-red-500 text-white font-semibold shadow-inner',
                'active_svg' => 'text-rose-400',
                'primary_btn' => 'bg-gradient-to-r from-red-600 via-rose-700 to-red-800 hover:from-red-500 hover:to-rose-600 text-white shadow-md shadow-red-950/50 border border-red-500/30',
                'portal_switch_link' => route('login.portal', 'admin'),
            ],
            'operator' => [
                'body_class' => 'theme-operator',
                'bg_color' => 'background-color: #08090d;',
                'border_color' => 'border-red-950/40',
                'badge_title' => __('app.role_operator_label'),
                'badge_desc' => 'Operasional Armada Laut & Udara, Checkpoint & Dispatch',
                'badge_pill' => 'bg-rose-950/70 text-rose-300 border border-rose-800/40',
                'brand_tag' => __('app.role_operator_tag'),
                'brand_color' => 'text-rose-500',
                'active_nav' => 'bg-gradient-to-r from-red-950/70 via-red-900/20 to-transparent border-l-4 border-red-500 text-white font-semibold shadow-inner',
                'active_svg' => 'text-rose-400',
                'primary_btn' => 'bg-gradient-to-r from-red-600 via-rose-700 to-red-800 hover:from-red-500 hover:to-rose-600 text-white shadow-md shadow-red-950/50 border border-red-500/30',
                'portal_switch_link' => route('login.portal', 'operator'),
            ],
            'customer' => [
                'body_class' => 'theme-customer',
                'bg_color' => 'background-color: #08090d;',
                'border_color' => 'border-red-950/40',
                'badge_title' => __('app.role_customer_label'),
                'badge_desc' => 'Pemesanan Kargo Laut & Udara, Tagihan Online, & Pelacakan Resi',
                'badge_pill' => 'bg-red-950/70 text-rose-300 border border-red-800/40',
                'brand_tag' => __('app.role_customer_tag'),
                'brand_color' => 'text-rose-500',
                'active_nav' => 'bg-gradient-to-r from-red-950/70 via-red-900/20 to-transparent border-l-4 border-red-500 text-white font-semibold shadow-inner',
                'active_svg' => 'text-rose-400',
                'primary_btn' => 'bg-gradient-to-r from-red-600 via-rose-700 to-red-800 hover:from-red-500 hover:to-rose-600 text-white shadow-md shadow-red-950/50 border border-red-500/30',
                'portal_switch_link' => route('login.portal', 'customer'),
            ],
            default => [
                'body_class' => 'theme-guest',
                'bg_color' => 'background-color: #08090d;',
                'border_color' => 'border-red-950/40',
                'badge_title' => __('app.role_guest_label'),
                'badge_desc' => 'Pelacakan Konsinyasi Kargo Maritim & Udara',
                'badge_pill' => 'bg-slate-900 text-slate-300 border border-slate-700',
                'brand_tag' => __('app.role_guest_tag'),
                'brand_color' => 'text-slate-400',
                'active_nav' => 'bg-gradient-to-r from-red-950/70 via-red-900/20 to-transparent border-l-4 border-red-500 text-white font-semibold shadow-inner',
                'active_svg' => 'text-rose-400',
                'primary_btn' => 'bg-gradient-to-r from-red-600 via-rose-700 to-red-800 hover:from-red-600 hover:to-rose-600 text-white shadow-md shadow-red-950/50 border border-red-500/30',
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
                            50: '#fff1f2',
                            100: '#ffe4e6',
                            200: '#fecdd3',
                            300: '#fda4af',
                            400: '#fb7185',
                            500: '#f43f5e',
                            600: '#e11d48',
                            700: '#be123c',
                            800: '#9f1239',
                            900: '#881337',
                            950: '#4c0519',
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
        
        /* ============================================================
           LUXURY CRIMSON & OBSIDIAN (MERAH & HITAM MEWAH) PALETTE
           ============================================================ */
        :root {
            --luxury-bg: #08090d;
            --luxury-card: #0e1017;
            --luxury-card-hover: #141724;
            --luxury-border: #1e2230;
            --luxury-border-accent: rgba(225, 29, 72, 0.35);
            --luxury-red: #e11d48;
            --luxury-crimson: #be123c;
            --luxury-wine: #4c0519;
        }

        /* Glass Panel in Luxury Theme */
        .glass-panel {
            background: rgba(14, 16, 23, 0.92) !important;
            backdrop-filter: blur(14px) !important;
            border: 1px solid rgba(225, 29, 72, 0.20) !important;
            box-shadow: 0 12px 35px -5px rgba(0, 0, 0, 0.6) !important;
        }

        .globe-container {
            width: 100%;
            height: 520px;
            position: relative;
            background: #06070a;
            border-radius: 0.75rem;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: auto;
            margin-right: auto;
            border: 1px solid #22151b;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.8), inset 0 0 40px rgba(190, 18, 60, 0.08);
        }

        /* Luxury Scrollbar */
        ::-webkit-scrollbar { width: 7px; height: 7px; }
        ::-webkit-scrollbar-track { background: #08090d; }
        ::-webkit-scrollbar-thumb { background: #4c0519; border-radius: 4px; border: 1px solid #1e2230; }
        ::-webkit-scrollbar-thumb:hover { background: #be123c; }

        /* Global Dark Luxury Element Overrides */
        .bg-white {
            background-color: #0e1017 !important;
            border-color: #1e2230 !important;
            color: #f1f5f9;
        }
        .bg-slate-50 {
            background-color: #090a10 !important;
            border-color: #1e2230 !important;
        }
        .bg-slate-100 {
            background-color: #141724 !important;
            border-color: #24293c !important;
        }
        .bg-slate-200 {
            background-color: #1a1e2e !important;
            border-color: #2a3148 !important;
        }

        .border-slate-100, .border-slate-200, .border-slate-300 {
            border-color: #1e2230 !important;
        }

        .text-slate-900, .text-slate-800 {
            color: #f8fafc !important;
        }
        .text-slate-700, .text-slate-600 {
            color: #cbd5e1 !important;
        }
        .text-slate-500, .text-slate-400 {
            color: #94a3b8 !important;
        }

        /* Inputs & Form Controls */
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        input[type="datetime-local"],
        input[type="date"],
        select,
        textarea {
            background-color: #08090f !important;
            border-color: #222636 !important;
            color: #f8fafc !important;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #e11d48 !important;
            box-shadow: 0 0 0 1px rgba(225, 29, 72, 0.4), 0 4px 15px rgba(225, 29, 72, 0.2) !important;
            outline: none !important;
        }

        /* Tables in Luxury Theme */
        table {
            border-color: #1e2230 !important;
        }
        thead tr {
            background-color: #090a10 !important;
            border-bottom: 1px solid #1e2230 !important;
        }
        tbody tr {
            border-bottom: 1px solid #141724 !important;
            transition: background-color 0.15s ease;
        }
        tbody tr:hover {
            background-color: #151824 !important;
        }

        /* Buttons: Royal Crimson & Ruby Gradients */
        .bg-blue-600,
        .bg-blue-700,
        .bg-purple-600,
        .bg-teal-600 {
            background: linear-gradient(135deg, #e11d48 0%, #be123c 50%, #881337 100%) !important;
            border: 1px solid rgba(244, 63, 94, 0.3) !important;
            box-shadow: 0 4px 18px -2px rgba(190, 18, 60, 0.35) !important;
            color: #ffffff !important;
        }

        .bg-blue-600:hover,
        .bg-blue-700:hover,
        .bg-purple-600:hover,
        .bg-teal-600:hover,
        .bg-blue-500:hover,
        .bg-purple-500:hover,
        .bg-teal-500:hover {
            background: linear-gradient(135deg, #f43f5e 0%, #e11d48 50%, #9f1239 100%) !important;
            box-shadow: 0 6px 24px -2px rgba(244, 63, 94, 0.45) !important;
            color: #ffffff !important;
        }

        /* Text Links */
        .text-blue-600, .text-purple-600, .text-teal-600 {
            color: #fb7185 !important;
        }
        .text-blue-600:hover, .text-purple-600:hover, .text-teal-600:hover,
        .text-blue-700:hover, .text-blue-800:hover {
            color: #fda4af !important;
        }

        /* ============================================================
           EFEK MENGAMBANG (FLOATING MICRO-INTERACTIONS)
           ============================================================ */

        button:not(:disabled):not([class*="leaflet"]),
        a[class*="rounded"]:not([class*="leaflet"]):not([class*="line"]):not([class*="sr-only"]):not(nav[role="navigation"] a),
        input[type="submit"],
        input[type="button"],
        .portal-tab,
        .btn-float {
            transition: transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.22s cubic-bezier(0.34, 1.56, 0.64, 1), background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
            will-change: transform, box-shadow;
        }

        button:not(:disabled):not([class*="leaflet"]):hover,
        a[class*="rounded"]:not([class*="leaflet"]):not([class*="line"]):not([class*="sr-only"]):not(nav[role="navigation"] a):hover,
        input[type="submit"]:hover,
        input[type="button"]:hover,
        .portal-tab:hover,
        .btn-float:hover {
            transform: translateY(-3px) scale(1.015);
            box-shadow: 0 10px 22px -3px rgba(190, 18, 60, 0.20), 0 4px 10px -2px rgba(0, 0, 0, 0.5);
        }

        button:not(:disabled):not([class*="leaflet"]):active,
        a[class*="rounded"]:not([class*="leaflet"]):not([class*="line"]):not([class*="sr-only"]):not(nav[role="navigation"] a):active,
        input[type="submit"]:active,
        input[type="button"]:active,
        .portal-tab:active,
        .btn-float:active {
            transform: translateY(0px) scale(0.98);
            box-shadow: 0 2px 6px -1px rgba(0, 0, 0, 0.5);
        }

        .kpi-card,
        .metric-card,
        .float-card {
            transition: transform 0.24s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.24s cubic-bezier(0.34, 1.56, 0.64, 1), border-color 0.2s ease !important;
            will-change: transform, box-shadow;
        }
        .kpi-card:hover,
        .metric-card:hover,
        .float-card:hover {
            transform: translateY(-4px) !important;
            box-shadow: 0 14px 28px -4px rgba(190, 18, 60, 0.20), 0 6px 14px -2px rgba(0, 0, 0, 0.7) !important;
            border-color: rgba(225, 29, 72, 0.45) !important;
        }

        label.cursor-pointer > div {
            transition: transform 0.22s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.22s cubic-bezier(0.34, 1.56, 0.64, 1), border-color 0.15s ease;
            will-change: transform, box-shadow;
        }
        label.cursor-pointer:hover > div {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px -4px rgba(190, 18, 60, 0.18), 0 4px 10px rgba(0, 0, 0, 0.5);
            border-color: rgba(225, 29, 72, 0.5) !important;
        }
        label.cursor-pointer:active > div {
            transform: translateY(0px) scale(0.98);
        }

        aside nav a {
            transition: transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1), background-color 0.15s ease, color 0.15s ease, box-shadow 0.2s ease;
        }
        aside nav a:hover {
            transform: translateX(4px) translateY(-1px);
            box-shadow: 0 4px 12px -2px rgba(190, 18, 60, 0.15);
        }
        aside nav a:active {
            transform: translateX(2px) scale(0.99);
        }
    </style>
</head>
<body class="h-full {{ $roleTheme['body_class'] }} text-slate-200 antialiased font-sans" style="background: radial-gradient(circle at 10% 10%, rgba(185, 28, 28, 0.12) 0%, transparent 45%), radial-gradient(circle at 90% 90%, rgba(153, 27, 27, 0.08) 0%, transparent 45%), #08090d; background-attachment: fixed;">

    <div class="min-h-screen flex flex-col md:flex-row">

        <!-- Mobile Top Navbar (Visible only on mobile screens) -->
        <div class="md:hidden bg-[#090a10] border-b border-red-950/40 sticky top-0 z-40 px-4 py-3 flex items-center justify-between shadow-md">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-gradient-to-br from-red-600 via-rose-700 to-red-950 text-white font-bold shadow-lg shadow-red-950/60 ring-1 ring-red-500/40">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </span>
                <span class="text-white text-base font-extrabold tracking-tight">Talamau Logistic Cargo</span>
            </a>

            <div class="flex items-center gap-2">
                <!-- Mobile Language Switcher Pill -->
                <div class="flex items-center bg-[#12141c] border border-red-950/50 rounded-lg p-0.5 text-xs font-semibold">
                    <a href="{{ route('locale.switch', 'id') }}" class="px-2 py-0.5 rounded {{ app()->getLocale() === 'id' ? 'bg-gradient-to-r from-red-600 to-rose-700 text-white font-bold' : 'text-slate-400' }}">ID</a>
                    <a href="{{ route('locale.switch', 'en') }}" class="px-2 py-0.5 rounded {{ app()->getLocale() === 'en' ? 'bg-gradient-to-r from-red-600 to-rose-700 text-white font-bold' : 'text-slate-400' }}">EN</a>
                </div>

                <!-- Hamburger Button -->
                <button type="button" onclick="toggleSidebar()" class="p-2 rounded-lg bg-[#141724] text-slate-300 hover:text-white focus:outline-none" aria-label="Toggle Navigation">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>
        </div>

        <!-- Sidebar Overlay (Mobile backdrop) -->
        <div id="sidebarOverlay" onclick="toggleSidebar()" class="fixed inset-0 bg-black/60 backdrop-blur-xs z-40 hidden md:hidden transition-opacity"></div>

        <!-- SIDEBAR DASHBOARD -->
        <aside id="appSidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-[#090a10] border-r border-red-950/40 flex flex-col transition-transform duration-300 transform -translate-x-full md:translate-x-0 md:static md:h-screen md:sticky md:top-0 flex-shrink-0 shadow-2xl">

            <!-- Sidebar Header / Brand Logo -->
            <div class="p-4 border-b border-red-950/40 flex items-center justify-between bg-gradient-to-r from-red-950/20 via-transparent to-transparent">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-gradient-to-br from-red-600 via-rose-700 to-red-950 text-white font-bold shadow-lg shadow-red-950/60 ring-1 ring-red-500/40">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </span>
                    <div>
                        <span class="text-white text-sm font-extrabold tracking-tight leading-tight block">Talamau Logistic Cargo</span>
                        <div class="text-[10px] text-rose-400 font-medium">{{ __('app.portal_brand_prefix') }} {{ $roleTheme['badge_title'] }}</div>
                    </div>
                </a>

                <!-- Mobile Close (X) Button -->
                <button type="button" onclick="toggleSidebar()" class="md:hidden text-slate-400 hover:text-white p-1 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Quick Action: Khusus Customer --}}
            <div class="px-3 pt-3 pb-1">
                @auth
                @if(auth()->user()->isCustomer())
                <a href="{{ route('shipments.create') }}" class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-lg {{ $roleTheme['primary_btn'] }} font-semibold text-xs transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>{{ __('app.btn_order_shipment_new') }}</span>
                </a>
                @endif
                @else
                <a href="{{ route('login') }}" class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-lg bg-blue-600 text-white font-semibold text-xs transition">
                    <span>{{ __('app.nav_login') }}</span>
                </a>
                @endauth
            </div>

            <!-- Scrollable Navigation Menus -->
            <div class="flex-1 px-3 py-3 overflow-y-auto space-y-5">

                <!-- 1. Navigasi Utama -->
                <div class="space-y-1">
                    <div class="px-2 pb-1 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                        {{ __('app.section_main_menu') }}
                    </div>

                    @auth
                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-xs transition {{ request()->routeIs('dashboard') ? $roleTheme['active_nav'] : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('dashboard') ? $roleTheme['active_svg'] : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span>{{ __('app.nav_dashboard') }}</span>
                    </a>

                    <!-- Shipments -->
                    <a href="{{ route('shipments.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-xs transition {{ request()->routeIs('shipments.*') ? $roleTheme['active_nav'] : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('shipments.*') ? $roleTheme['active_svg'] : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        <span>{{ __('app.nav_shipments') }}</span>
                    </a>

                    <!-- Exceptions -->
                    <a href="{{ route('exceptions.index') }}" class="flex items-center justify-between px-2.5 py-2 rounded-lg text-xs transition {{ request()->routeIs('exceptions.*') ? $roleTheme['active_nav'] : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <div class="flex items-center gap-2.5">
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
                    <div class="px-2 pb-1 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                        {{ __('app.section_system') }}
                    </div>

                    <!-- Carriers -->
                    <a href="{{ route('carriers.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-xs transition {{ request()->routeIs('carriers.*') ? $roleTheme['active_nav'] : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('carriers.*') ? $roleTheme['active_svg'] : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        <span>{{ __('app.nav_carriers') }}</span>
                    </a>

                    <!-- Locations -->
                    <a href="{{ route('locations.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-xs transition {{ request()->routeIs('locations.*') ? $roleTheme['active_nav'] : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('locations.*') ? $roleTheme['active_svg'] : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>{{ __('app.nav_locations') }}</span>
                    </a>

                    <!-- Audit Logs -->
                    <a href="{{ route('audit-logs.index') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-xs transition {{ request()->routeIs('audit-logs.*') ? $roleTheme['active_nav'] : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 {{ request()->routeIs('audit-logs.*') ? $roleTheme['active_svg'] : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span>{{ __('app.nav_audit') }}</span>
                    </a>
                </div>
                @endif
                @endauth

                <!-- 3. Integrasi & Layanan Publik -->
                <div class="space-y-1">
                    <div class="px-2 pb-1 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
                        {{ __('app.section_services') }}
                    </div>

                    <!-- Public Tracking -->
                    <a href="{{ route('track.public') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-xs transition {{ request()->routeIs('track.public') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <span>{{ __('app.nav_public_track') }}</span>
                    </a>

                    <!-- REST API Explorer & Docs -->
                    <a href="{{ route('api.docs') }}" class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-xs transition {{ request()->routeIs('api.docs') ? 'bg-slate-100 text-slate-900 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                        <span>{{ __('app.nav_api_docs') }}</span>
                    </a>
                </div>

            </div>

            <!-- Sidebar Bottom: Language Pill + Notifications + User Card -->
            <div class="p-3 border-t border-slate-200 bg-white space-y-2.5">

                <!-- Language Switcher & Notification Controls -->
                <div class="flex items-center justify-between gap-2 px-1">
                    <!-- Language Switcher Pill (ID / EN) -->
                    <div class="flex items-center bg-[#12141c] border border-red-950/50 rounded-lg p-0.5 text-xs font-semibold">
                        <a href="{{ route('locale.switch', 'id') }}"
                           class="flex items-center gap-1 px-2 py-0.5 rounded transition {{ app()->getLocale() === 'id' ? 'bg-gradient-to-r from-red-600 to-rose-700 text-white font-bold shadow-xs' : 'text-slate-400 hover:text-white' }}"
                           title="Bahasa Indonesia">
                            <span class="text-[11px] font-semibold">ID</span>
                        </a>
                        <a href="{{ route('locale.switch', 'en') }}"
                           class="flex items-center gap-1 px-2 py-0.5 rounded transition {{ app()->getLocale() === 'en' ? 'bg-gradient-to-r from-red-600 to-rose-700 text-white font-bold shadow-xs' : 'text-slate-400 hover:text-white' }}"
                           title="English">
                            <span class="text-[11px] font-semibold">EN</span>
                        </a>
                    </div>

                    <div class="flex items-center gap-1">
                        <!-- Audio Chime Test Button -->
                        <button type="button" onclick="playNotificationChime('success'); showAudioToast();" 
                            class="p-1.5 rounded-lg text-slate-400 hover:text-rose-400 hover:bg-red-950/30 transition flex items-center justify-center border border-transparent hover:border-red-950/50" 
                            title="{{ __('app.audio_chime_test') }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/></svg>
                        </button>

                        @auth
                        <!-- Notifications Pill -->
                        @php
                            $unreadCount = auth()->user()->unreadNotifications()->count();
                        @endphp
                        <a href="{{ route('notifications.index') }}" class="relative p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-red-950/30 transition border border-transparent hover:border-red-950/50" title="{{ __('app.nav_notifications') }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            @if($unreadCount > 0)
                            <span class="absolute top-0 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-[9px] font-bold text-white bg-gradient-to-r from-red-600 to-rose-600 rounded-full shadow-sm">
                                {{ $unreadCount }}
                            </span>
                            @endif
                        </a>
                        @endauth
                    </div>
                </div>

                <!-- User Profile Card -->
                @auth
                <div class="p-2.5 rounded-xl bg-gradient-to-br from-[#12141c] to-[#0c0d15] border border-red-950/40 flex items-center justify-between gap-2 shadow-sm">
                    <div class="flex items-center gap-2 min-w-0">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-red-900/60 to-slate-900 border border-red-700/40 flex items-center justify-center text-rose-200 text-xs font-bold flex-shrink-0 shadow-inner">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-white truncate">{{ auth()->user()->name }}</div>
                            <div class="text-[10px] text-slate-400 capitalize truncate">
                                {{ auth()->user()->role }}
                                @if(auth()->user()->isRegionalOperator())
                                    &bull; <span class="text-rose-400 font-semibold">🇲🇾 {{ auth()->user()->assignedCountry() }}</span>
                                @elseif(auth()->user()->isOperator())
                                    &bull; <span class="text-slate-300">🇮🇩 Hub Padang</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Logout Button -->
                    <form method="POST" action="{{ route('logout') }}" class="flex-shrink-0">
                        @csrf
                        <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-400 hover:bg-red-950/40 transition" title="{{ __('app.nav_logout') }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        </button>
                    </form>
                </div>
                @else
                <div class="flex items-center gap-2">
                    <a href="{{ route('login') }}" class="flex-1 text-center py-2 rounded-lg text-xs font-bold text-white bg-gradient-to-r from-red-600 via-rose-700 to-red-800 hover:from-red-500 hover:to-rose-600 transition shadow-md shadow-red-950/50 border border-red-500/30">{{ __('app.nav_login') }}</a>
                    <a href="{{ route('register') }}" class="flex-1 text-center py-2 rounded-lg text-xs font-semibold text-rose-300 bg-[#141724] hover:bg-red-950/40 border border-red-950/60 transition">{{ __('app.nav_register') }}</a>
                </div>
                @endauth

            </div>

        </aside>

        <!-- MAIN CONTENT AREA -->
        <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">

            <!-- Main Content Container -->
            <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-5">

                @auth
                <!-- Simple Role Session Bar -->
                <div class="mb-5 px-3.5 py-2.5 rounded-xl bg-[#0e1017] border border-red-950/40 flex items-center justify-between text-xs text-slate-300 shadow-md">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded text-[11px] font-semibold {{ $roleTheme['badge_pill'] }}">
                            {{ $roleTheme['badge_title'] }}
                        </span>
                        <span class="text-red-950 hidden sm:inline">•</span>
                        <span class="text-slate-400 hidden sm:inline text-xs truncate">{{ $roleTheme['badge_desc'] }}</span>
                    </div>
                    <div class="flex items-center gap-3 flex-shrink-0">
                        <span class="text-xs text-slate-300 hidden md:inline">
                            {{ __('app.user_prefix') }} <strong class="text-white">{{ auth()->user()->name }}</strong>
                            @if(auth()->user()->isRegionalOperator())
                                <span class="ml-1 px-1.5 py-0.5 rounded text-[10px] bg-red-950 text-rose-300 font-semibold border border-red-800/40">🇲🇾 Agen Malaysia</span>
                            @elseif(auth()->user()->isOperator())
                                <span class="ml-1 px-1.5 py-0.5 rounded text-[10px] bg-slate-800 text-slate-300 font-semibold border border-slate-700">🇮🇩 Hub Padang</span>
                            @endif
                        </span>
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('topRoleLogoutForm').submit();"
                           class="px-2.5 py-1 rounded-lg border border-red-950/60 bg-[#141724] hover:bg-red-950/40 text-rose-300 text-xs font-semibold transition">
                            {{ __('app.nav_logout') }}
                        </a>
                        <form id="topRoleLogoutForm" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
                    </div>
                </div>
                @endauth

                <!-- Flash Alerts -->
                @if(session('success'))
                <div class="mb-4 p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-emerald-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div class="text-xs font-medium">{{ session('success') }}</div>
                </div>
                @endif

                @if(session('warning'))
                <div class="mb-4 p-3.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <div class="text-xs font-medium">{{ session('warning') }}</div>
                </div>
                @endif

                @if($errors->any())
                <div class="mb-4 p-3.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-800">
                    <div class="flex items-center gap-2 font-semibold text-xs mb-1">
                        <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ __('app.check_form_errors') }}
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

            <!-- Clean Standard Footer -->
            <footer class="border-t border-slate-200 bg-white py-4 text-xs text-slate-500 mt-auto">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <span><strong>Talamau Logistic Cargo</strong> — {{ __('app.brand_tagline') }}</span>
                    </div>
                    <div class="flex items-center gap-3 text-xs text-slate-400 flex-wrap">
                        <a href="{{ route('api.docs') }}" class="hover:text-white transition">
                            REST API
                        </a>
                        <span>•</span>
                        <a href="{{ route('api.docs.postman') }}" class="hover:text-white transition">
                            Postman (.json)
                        </a>
                        <span>•</span>
                        <span>{{ __('app.footer_delay_tolerance') }}: {{ config('cargotrace.delay_threshold_hours') }} {{ __('app.unit_hours') }}</span>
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

        // Web Audio API: Airport & Dispatch Terminal Dual-Tone Chime
        window.playNotificationChime = function(type = 'success') {
            try {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (!AudioCtx) return;
                const ctx = new AudioCtx();

                if (ctx.state === 'suspended') {
                    ctx.resume();
                }

                const now = ctx.currentTime;
                const osc1 = ctx.createOscillator();
                const osc2 = ctx.createOscillator();
                const gain = ctx.createGain();

                osc1.type = 'sine';
                osc2.type = 'triangle';

                if (type === 'warning' || type === 'exception') {
                    // Alert tone (F5 -> D5)
                    osc1.frequency.setValueAtTime(698.46, now);
                    osc1.frequency.setValueAtTime(587.33, now + 0.14);
                    osc2.frequency.setValueAtTime(349.23, now);
                    osc2.frequency.setValueAtTime(293.66, now + 0.14);
                } else {
                    // Pleasant two-tone dispatch chime (D5 -> A5)
                    osc1.frequency.setValueAtTime(587.33, now);
                    osc1.frequency.setValueAtTime(880.00, now + 0.12);
                    osc2.frequency.setValueAtTime(440.00, now);
                    osc2.frequency.setValueAtTime(659.25, now + 0.12);
                }

                gain.gain.setValueAtTime(0.0001, now);
                gain.gain.linearRampToValueAtTime(0.2, now + 0.02);
                gain.gain.exponentialRampToValueAtTime(0.0001, now + 0.58);

                osc1.connect(gain);
                osc2.connect(gain);
                gain.connect(ctx.destination);

                osc1.start(now);
                osc2.start(now);
                osc1.stop(now + 0.59);
                osc2.stop(now + 0.59);
            } catch (err) {
                console.log('Audio autoplay policy note:', err);
            }
        };

        function showAudioToast() {
            const toast = document.createElement('div');
            toast.className = 'fixed bottom-5 right-5 z-50 bg-slate-900 text-white text-xs px-4 py-2.5 rounded-lg shadow-lg flex items-center gap-2 transition-all transform duration-300';
            toast.innerHTML = '<span>🔊</span> <span>{{ __('app.audio_chime_played') }}</span>';
            document.body.appendChild(toast);
            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 300);
            }, 2000);
        }

        // Auto trigger chime when flash messages are present
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('success'))
                setTimeout(() => window.playNotificationChime('success'), 350);
            @elseif(session('warning'))
                setTimeout(() => window.playNotificationChime('warning'), 350);
            @endif
        });
    </script>

    @stack('scripts')
</body>
</html>