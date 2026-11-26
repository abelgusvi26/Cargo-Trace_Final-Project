@extends('layouts.app')

@section('title', __('app.api_docs_title'))

@section('content')
<div class="space-y-8">
    <!-- Hero Header -->
    <div class="relative overflow-hidden rounded-2xl bg-white border border-slate-200 p-6 sm:p-8 shadow-sm">
        <div class="relative z-10 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                        REST API v1.0
                    </span>
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700 border border-slate-200">
                        JSON Contract
                    </span>
                    <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Sanctum Bearer Auth
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                    {{ __('app.api_docs_title') }}
                </h1>
                <p class="mt-2 text-sm text-slate-600 max-w-2xl leading-relaxed">
                    {{ __('app.api_docs_subtitle') }}
                </p>
            </div>

            <!-- Actions: Postman Download & Base URL -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full lg:w-auto">
                <a href="{{ route('api.docs.postman') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-orange-600 hover:bg-orange-500 text-white font-semibold text-xs shadow-sm transition">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14.5v-5.09L7.9 14.5 6.5 13.09 10.59 9H5.5V7h9v9.5h-2v-5.09l-3.09 3.09L8 13.09 12.09 9H7V7h9v9.5h-2z"/></svg>
                    <span>{{ __('app.download_postman_btn') }}</span>
                </a>
                <div class="flex items-center justify-between gap-2 px-4 py-2 rounded-lg bg-slate-50 border border-slate-200 text-xs">
                    <span class="text-slate-500 font-mono">{{ __('app.base_url_label') }}</span>
                    <span id="baseUrlText" class="font-mono text-blue-600 font-bold select-all">{{ url('/api') }}</span>
                    <button onclick="copyToClipboard('{{ url('/api') }}', this)" class="p-1 rounded hover:bg-slate-200 text-slate-500 hover:text-slate-800 transition" title="{{ __('app.copy_base_url') }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Live Interactive API Tester -->
    <div class="rounded-xl bg-white border border-slate-200 p-6 sm:p-8 shadow-sm relative overflow-hidden">
        <div class="flex items-center justify-between mb-4 flex-wrap gap-2">
            <div class="flex items-center gap-2.5">
                <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-blue-50 text-blue-600 border border-blue-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </span>
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-900">{{ __('app.live_api_tester') }}</h2>
                    <p class="text-xs text-slate-500">{{ __('app.live_api_tester_desc') }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-xs font-medium text-slate-500">{{ __('app.quick_preset') }}</span>
                <select id="presetSelect" onchange="applyPreset(this.value)" class="text-xs font-medium rounded-lg bg-slate-50 border border-slate-300 text-slate-800 px-3 py-1.5 focus:bg-white focus:ring-1 focus:ring-blue-500">
                    <option value="track">GET /api/track/{number} ({{ __('app.preset_track') }})</option>
                    <option value="carriers">GET /api/carriers ({{ __('app.preset_carriers') }})</option>
                    <option value="locations">GET /api/locations ({{ __('app.preset_locations') }})</option>
                    <option value="weather">GET /api/locations/1/weather ({{ __('app.preset_weather') }})</option>
                    <option value="dashboard">GET /api/dashboard ({{ __('app.preset_dashboard') }})</option>
                    <option value="shipments">GET /api/shipments ({{ __('app.preset_shipments') }})</option>
                </select>
            </div>
        </div>

        <!-- Request Controls -->
        <div class="space-y-4">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                <select id="httpMethod" class="w-full sm:w-28 text-xs font-bold rounded-lg bg-slate-50 border border-slate-300 text-blue-600 px-3 py-2.5 focus:bg-white focus:ring-1 focus:ring-blue-500">
                    <option value="GET">GET</option>
                    <option value="POST">POST</option>
                </select>
                <div class="relative flex-1">
                    <input type="text" id="endpointUrl" value="/api/track/{{ $sampleShipments->first()->shipment_number ?? 'CT-202611-A8912' }}" class="w-full text-xs font-mono rounded-lg bg-slate-50 border border-slate-300 text-slate-900 pl-4 pr-10 py-2.5 focus:bg-white focus:border-blue-500 focus:ring-1 focus:ring-blue-500" placeholder="/api/track/CT-xxxxxx">
                </div>
                <button type="button" id="btnSendApi" onclick="sendApiRequest()" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-500 text-white font-semibold text-xs shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    <span>{{ __('app.btn_send_request') }}</span>
                </button>
            </div>

            <!-- Optional Token & Body Row -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 text-xs">
                <div>
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">{{ __('app.bearer_token_label') }}</label>
                    <input type="text" id="bearerToken" class="w-full text-xs font-mono rounded-lg bg-slate-50 border border-slate-300 text-slate-800 px-3 py-2 placeholder-slate-400 focus:bg-white focus:ring-1 focus:ring-blue-500" placeholder="{{ __('app.bearer_token_placeholder') }}">
                </div>
                <div id="requestBodyWrapper" class="hidden">
                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Request Body (JSON):</label>
                    <textarea id="requestBody" rows="2" class="w-full text-xs font-mono rounded-lg bg-slate-50 border border-slate-300 text-slate-800 px-3 py-1.5 placeholder-slate-400 focus:bg-white focus:ring-1 focus:ring-blue-500" placeholder='{"email": "operator@cargotrace.test", "password": "password"}'></textarea>
                </div>
            </div>

            <!-- Live Response Console -->
            <div class="mt-4 rounded-xl bg-slate-900 border border-slate-800 overflow-hidden shadow-inner">
                <div class="flex items-center justify-between px-4 py-2 bg-slate-800 border-b border-slate-700 text-xs">
                    <div class="flex items-center gap-3">
                        <span class="font-semibold text-slate-200">{{ __('app.live_http_response') }}</span>
                        <span id="responseStatusBadge" class="hidden px-2 py-0.5 rounded text-[10px] font-bold uppercase">200 OK</span>
                        <span id="responseTime" class="text-slate-400 text-[11px] font-mono"></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <button onclick="copyResponseJson()" class="text-slate-300 hover:text-white text-xs font-medium flex items-center gap-1 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            <span>{{ __('app.copy_json_btn') }}</span>
                        </button>
                    </div>
                </div>
                <pre id="responseJsonPre" class="p-4 text-xs font-mono text-emerald-400 max-h-96 overflow-y-auto leading-relaxed select-all">{{ __('app.click_send_hint') }}</pre>
            </div>
        </div>
    </div>

    <!-- API Specification Groups -->
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-slate-900 flex items-center gap-2.5">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                <span>{{ __('app.api_catalog_title') }}</span>
            </h2>
            <span class="text-xs text-slate-500 font-medium">{{ __('app.api_catalog_total') }}</span>
        </div>

        <div class="grid grid-cols-1 gap-4">
            <!-- 1. Public Tracking -->
            <div class="rounded-xl bg-white border border-slate-200 p-5 hover:border-slate-300 transition shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                    <div class="flex items-center gap-2.5">
                        <span class="px-2.5 py-1 rounded text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">GET</span>
                        <code class="text-xs sm:text-sm font-bold text-slate-900">/api/track/{number}</code>
                        <span class="px-2 py-0.5 rounded text-[10px] font-medium bg-slate-100 text-slate-700">Public (No Auth)</span>
                    </div>
                    <button onclick="testSpecificEndpoint('GET', '/api/track/{{ $sampleShipments->first()->shipment_number ?? 'CT-202611-A8912' }}')" class="text-xs font-semibold text-blue-600 hover:text-blue-700 flex items-center gap-1 transition">
                        <span>{!! __('app.try_endpoint_btn') !!}</span>
                    </button>
                </div>
                <p class="text-xs text-slate-600">{{ __('app.api_track_desc') }}</p>
                <div class="mt-3 flex items-center gap-4 text-[11px] text-slate-500 font-mono">
                    <span>Contoh: <code class="text-blue-600 font-semibold">/api/track/{{ $sampleShipments->first()->shipment_number ?? 'CT-202611-A8912' }}</code></span>
                </div>
            </div>

            <!-- 2. Authentication -->
            <div class="rounded-xl bg-white border border-slate-200 p-5 hover:border-slate-300 transition shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                    <div class="flex items-center gap-2.5">
                        <span class="px-2.5 py-1 rounded text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">POST</span>
                        <code class="text-xs sm:text-sm font-bold text-slate-900">/api/login</code>
                        <span class="px-2 py-0.5 rounded text-[10px] font-medium bg-slate-100 text-slate-700">Public (Guest)</span>
                    </div>
                </div>
                <p class="text-xs text-slate-600">{{ __('app.api_login_desc') }}</p>
                <div class="mt-2 text-[11px] text-slate-500">
                    Endpoint terkait: <code class="text-slate-700">POST /api/register</code> (Registrasi Pelanggan), <code class="text-slate-700">GET /api/user</code> (Profil User), <code class="text-slate-700">POST /api/logout</code> (Revoke Token).
                </div>
            </div>

            <!-- 3. Dashboard Analytics -->
            <div class="rounded-xl bg-white border border-slate-200 p-5 hover:border-slate-300 transition shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                    <div class="flex items-center gap-2.5">
                        <span class="px-2.5 py-1 rounded text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">GET</span>
                        <code class="text-xs sm:text-sm font-bold text-slate-900">/api/dashboard</code>
                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">Bearer Token</span>
                    </div>
                    <button onclick="testSpecificEndpoint('GET', '/api/dashboard')" class="text-xs font-semibold text-blue-600 hover:text-blue-700 flex items-center gap-1 transition">
                        <span>{!! __('app.try_endpoint_btn') !!}</span>
                    </button>
                </div>
                <p class="text-xs text-slate-600">{{ __('app.api_dashboard_desc') }}</p>
            </div>

            <!-- 4. Shipments CRUD & State Machine -->
            <div class="rounded-xl bg-white border border-slate-200 p-5 hover:border-slate-300 transition shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <span class="px-2.5 py-1 rounded text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">GET</span>
                        <span class="px-2.5 py-1 rounded text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">POST</span>
                        <code class="text-xs sm:text-sm font-bold text-slate-900">/api/shipments</code>
                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">Bearer Token</span>
                    </div>
                    <button onclick="testSpecificEndpoint('GET', '/api/shipments')" class="text-xs font-semibold text-blue-600 hover:text-blue-700 flex items-center gap-1 transition">
                        <span>{!! __('app.try_endpoint_btn') !!}</span>
                    </button>
                </div>
                <p class="text-xs text-slate-600">{{ __('app.api_shipments_desc') }}</p>
                <div class="mt-2 text-[11px] text-slate-500">
                    Endpoint detail: <code class="text-slate-700">GET /api/shipments/{id}</code>, <code class="text-slate-700">PATCH /api/shipments/{id}/status</code> (Transisi State Machine), <code class="text-slate-700">DELETE /api/shipments/{id}</code>.
                </div>
            </div>

            <!-- 5. Tracking Checkpoint Telemetry -->
            <div class="rounded-xl bg-white border border-slate-200 p-5 hover:border-slate-300 transition shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                    <div class="flex items-center gap-2.5">
                        <span class="px-2.5 py-1 rounded text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">POST</span>
                        <code class="text-xs sm:text-sm font-bold text-slate-900">/api/shipments/{id}/tracking</code>
                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">{{ __('app.role_operator_tag') }} / {{ __('app.role_admin_tag') }}</span>
                    </div>
                </div>
                <p class="text-xs text-slate-600">{{ __('app.api_checkpoint_desc') }}</p>
            </div>

            <!-- 6. Exceptions Incident Management -->
            <div class="rounded-xl bg-white border border-slate-200 p-5 hover:border-slate-300 transition shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                    <div class="flex items-center gap-2.5">
                        <span class="px-2.5 py-1 rounded text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">POST / PATCH</span>
                        <code class="text-xs sm:text-sm font-bold text-slate-900">/api/shipments/{id}/exceptions</code>
                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">{{ __('app.role_operator_tag') }} / {{ __('app.role_admin_tag') }}</span>
                    </div>
                </div>
                <p class="text-xs text-slate-600">{{ __('app.api_exceptions_desc') }}</p>
            </div>

            <!-- 7. Maritime Hubs & Open-Meteo Weather -->
            <div class="rounded-xl bg-white border border-slate-200 p-5 hover:border-slate-300 transition shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                    <div class="flex items-center gap-2.5">
                        <span class="px-2.5 py-1 rounded text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">GET</span>
                        <code class="text-xs sm:text-sm font-bold text-slate-900">/api/locations/{id}/weather</code>
                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">Bearer Token</span>
                    </div>
                    <button onclick="testSpecificEndpoint('GET', '/api/locations/1/weather')" class="text-xs font-semibold text-blue-600 hover:text-blue-700 flex items-center gap-1 transition">
                        <span>{!! __('app.try_endpoint_btn') !!}</span>
                    </button>
                </div>
                <p class="text-xs text-slate-600">{{ __('app.api_weather_desc') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const sampleShipmentNumber = "{{ $sampleShipments->first()->shipment_number ?? 'CT-202611-A8912' }}";

    function applyPreset(val) {
        const methodSelect = document.getElementById('httpMethod');
        const urlInput = document.getElementById('endpointUrl');
        const bodyWrapper = document.getElementById('requestBodyWrapper');

        if (val === 'track') {
            methodSelect.value = 'GET';
            urlInput.value = `/api/track/${sampleShipmentNumber}`;
            bodyWrapper.classList.add('hidden');
        } else if (val === 'carriers') {
            methodSelect.value = 'GET';
            urlInput.value = '/api/carriers';
            bodyWrapper.classList.add('hidden');
        } else if (val === 'locations') {
            methodSelect.value = 'GET';
            urlInput.value = '/api/locations';
            bodyWrapper.classList.add('hidden');
        } else if (val === 'weather') {
            methodSelect.value = 'GET';
            urlInput.value = '/api/locations/1/weather';
            bodyWrapper.classList.add('hidden');
        } else if (val === 'dashboard') {
            methodSelect.value = 'GET';
            urlInput.value = '/api/dashboard';
            bodyWrapper.classList.add('hidden');
        } else if (val === 'shipments') {
            methodSelect.value = 'GET';
            urlInput.value = '/api/shipments';
            bodyWrapper.classList.add('hidden');
        }
    }

    function testSpecificEndpoint(method, endpoint) {
        document.getElementById('httpMethod').value = method;
        document.getElementById('endpointUrl').value = endpoint;
        window.scrollTo({ top: 300, behavior: 'smooth' });
        sendApiRequest();
    }

    async function sendApiRequest() {
        const method = document.getElementById('httpMethod').value;
        const endpoint = document.getElementById('endpointUrl').value.trim();
        const token = document.getElementById('bearerToken').value.trim();
        const statusBadge = document.getElementById('responseStatusBadge');
        const timeBadge = document.getElementById('responseTime');
        const pre = document.getElementById('responseJsonPre');

        pre.textContent = '// Mengirim request ke ' + endpoint + '...';
        pre.className = 'p-4 text-xs font-mono text-slate-400 max-h-96 overflow-y-auto leading-relaxed';
        statusBadge.className = 'hidden';

        const startTime = performance.now();

        try {
            const headers = {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            };

            if (token) {
                headers['Authorization'] = `Bearer ${token}`;
            }

            const options = {
                method: method,
                headers: headers
            };

            if (method !== 'GET' && method !== 'HEAD') {
                const bodyContent = document.getElementById('requestBody').value.trim();
                if (bodyContent) {
                    options.body = bodyContent;
                }
            }

            const response = await fetch(endpoint, options);
            const endTime = performance.now();
            const elapsed = Math.round(endTime - startTime);

            let data;
            const text = await response.text();
            try {
                data = JSON.parse(text);
            } catch (e) {
                data = text;
            }

            statusBadge.classList.remove('hidden');
            statusBadge.textContent = `${response.status} ${response.statusText || ''}`;
            if (response.ok) {
                statusBadge.className = 'px-2 py-0.5 rounded-md text-[10px] font-black uppercase bg-emerald-500/20 text-emerald-400 border border-emerald-500/40';
                pre.className = 'p-4 text-xs font-mono text-emerald-400 max-h-96 overflow-y-auto leading-relaxed select-all';
            } else {
                statusBadge.className = 'px-2 py-0.5 rounded-md text-[10px] font-black uppercase bg-rose-500/20 text-rose-400 border border-rose-500/40';
                pre.className = 'p-4 text-xs font-mono text-rose-400 max-h-96 overflow-y-auto leading-relaxed select-all';
            }

            timeBadge.textContent = `• ${elapsed}ms`;
            pre.textContent = typeof data === 'object' ? JSON.stringify(data, null, 2) : data;

        } catch (err) {
            const endTime = performance.now();
            const elapsed = Math.round(endTime - startTime);
            statusBadge.classList.remove('hidden');
            statusBadge.textContent = 'NETWORK ERROR';
            statusBadge.className = 'px-2 py-0.5 rounded-md text-[10px] font-black uppercase bg-rose-500/20 text-rose-400 border border-rose-500/40';
            timeBadge.textContent = `• ${elapsed}ms`;
            pre.className = 'p-4 text-xs font-mono text-rose-400 max-h-96 overflow-y-auto leading-relaxed';
            pre.textContent = '// Gagal terhubung ke server:\n' + err.message;
        }
    }

    function copyToClipboard(text, btn) {
        navigator.clipboard.writeText(text).then(() => {
            const original = btn.innerHTML;
            btn.innerHTML = '<span class="text-emerald-600 font-bold text-[10px]">Tersalin!</span>';
            setTimeout(() => btn.innerHTML = original, 2000);
        });
    }

    function copyResponseJson() {
        const text = document.getElementById('responseJsonPre').textContent;
        navigator.clipboard.writeText(text).then(() => {
            alert('JSON respons berhasil disalin ke clipboard!');
        });
    }

    // Auto run first sample lookup on page load
    window.addEventListener('DOMContentLoaded', () => {
        sendApiRequest();
    });
</script>
@endpush
