@extends('layouts.app')

@section('title', 'Dokumentasi & Penjelajah REST API')

@section('content')
<div class="space-y-8">
    <!-- Hero Header -->
    <div class="relative overflow-hidden rounded-3xl glass-panel border border-slate-800 p-6 sm:p-8 shadow-2xl">
        <div class="absolute -right-16 -top-16 w-72 h-72 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-16 -bottom-16 w-72 h-72 bg-cyan-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
            <div>
                <div class="flex items-center gap-2 mb-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-sky-500/15 text-sky-400 border border-sky-500/30">
                        <span class="w-1.5 h-1.5 rounded-full bg-sky-400 animate-pulse"></span>
                        REST API v1.0
                    </span>
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-800/80 text-slate-300 border border-slate-700/60">
                        JSON Contract
                    </span>
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                        Sanctum Bearer Auth
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">
                    Dokumentasi & Penjelajah REST API
                </h1>
                <p class="mt-2 text-sm text-slate-300 max-w-2xl leading-relaxed">
                    CargoTrace menyediakan antarmuka REST API lengkap untuk integrasi scanner mobile, sistem ERP logistik eksternal, dan aplikasi pelacakan publik. Seluruh endpoint mengembalikan respons format JSON standar.
                </p>
            </div>

            <!-- Actions: Postman Download & Base URL -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full lg:w-auto">
                <a href="{{ route('api.docs.postman') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-400 hover:to-amber-400 text-white font-extrabold text-xs shadow-lg shadow-orange-500/25 transition">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 14.5v-5.09L7.9 14.5 6.5 13.09 10.59 9H5.5V7h9v9.5h-2v-5.09l-3.09 3.09L8 13.09 12.09 9H7V7h9v9.5h-2z"/></svg>
                    <span>Unduh Koleksi Postman (.json)</span>
                </a>
                <div class="flex items-center justify-between gap-2 px-4 py-2.5 rounded-2xl bg-slate-900/90 border border-slate-700/80 text-xs">
                    <span class="text-slate-400 font-mono">Base URL:</span>
                    <span id="baseUrlText" class="font-mono text-sky-300 font-bold select-all">{{ url('/api') }}</span>
                    <button onclick="copyToClipboard('{{ url('/api') }}', this)" class="p-1 rounded-lg hover:bg-slate-800 text-slate-400 hover:text-white transition" title="Salin Base URL">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Live Interactive API Tester -->
    <div class="rounded-3xl glass-panel border border-sky-500/30 p-6 sm:p-8 shadow-2xl relative overflow-hidden">
        <div class="flex items-center justify-between mb-4 flex-wrap gap-2">
            <div class="flex items-center gap-2.5">
                <span class="flex items-center justify-center w-8 h-8 rounded-xl bg-sky-500/20 text-sky-400 ring-1 ring-sky-500/40">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </span>
                <div>
                    <h2 class="text-base sm:text-lg font-black text-white">Live API Explorer & Tester</h2>
                    <p class="text-xs text-slate-400">Jalankan dan uji coba endpoint API langsung dari browser dengan data live.</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-[11px] font-bold text-slate-400">Pilih Preset Cepat:</span>
                <select id="presetSelect" onchange="applyPreset(this.value)" class="text-xs font-semibold rounded-xl bg-slate-900 border border-slate-700 text-slate-200 px-3 py-1.5 focus:ring-1 focus:ring-sky-500">
                    <option value="track">GET /api/track/{number} (Pelacakan Publik)</option>
                    <option value="carriers">GET /api/carriers (Daftar Maskapai)</option>
                    <option value="locations">GET /api/locations (Daftar Hub Pelabuhan)</option>
                    <option value="weather">GET /api/locations/1/weather (Telemetri Cuaca Maritim)</option>
                    <option value="dashboard">GET /api/dashboard (Ringkasan Statistik)</option>
                    <option value="shipments">GET /api/shipments (Daftar Pengiriman)</option>
                </select>
            </div>
        </div>

        <!-- Request Controls -->
        <div class="space-y-4">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                <select id="httpMethod" class="w-full sm:w-28 text-xs font-black rounded-xl bg-slate-900 border border-slate-700 text-sky-400 px-3 py-2.5 focus:ring-1 focus:ring-sky-500">
                    <option value="GET">GET</option>
                    <option value="POST">POST</option>
                </select>
                <div class="relative flex-1">
                    <input type="text" id="endpointUrl" value="/api/track/{{ $sampleShipments->first()->shipment_number ?? 'CT-202611-A8912' }}" class="w-full text-xs font-mono rounded-xl bg-slate-950/80 border border-slate-700/80 text-white pl-4 pr-10 py-2.5 focus:border-sky-500 focus:ring-1 focus:ring-sky-500" placeholder="/api/track/CT-xxxxxx">
                </div>
                <button type="button" id="btnSendApi" onclick="sendApiRequest()" class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-gradient-to-r from-sky-600 to-cyan-600 hover:from-sky-500 hover:to-cyan-500 text-white font-extrabold text-xs shadow-lg shadow-sky-500/25 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    <span>Kirim Request</span>
                </button>
            </div>

            <!-- Optional Token & Body Row -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 text-xs">
                <div>
                    <label class="block text-[11px] font-bold text-slate-400 mb-1">Bearer Token (Opsional, untuk endpoint berautentikasi):</label>
                    <input type="text" id="bearerToken" class="w-full text-xs font-mono rounded-xl bg-slate-950/60 border border-slate-800 text-slate-300 px-3 py-2 placeholder-slate-600" placeholder="Masukkan token jika menguji endpoint terproteksi...">
                </div>
                <div id="requestBodyWrapper" class="hidden">
                    <label class="block text-[11px] font-bold text-slate-400 mb-1">Request Body (JSON):</label>
                    <textarea id="requestBody" rows="2" class="w-full text-xs font-mono rounded-xl bg-slate-950/60 border border-slate-800 text-slate-300 px-3 py-1.5 placeholder-slate-600" placeholder='{"email": "operator@cargotrace.test", "password": "password"}'></textarea>
                </div>
            </div>

            <!-- Live Response Console -->
            <div class="mt-4 rounded-2xl bg-slate-950 border border-slate-800 overflow-hidden shadow-inner">
                <div class="flex items-center justify-between px-4 py-2.5 bg-slate-900/80 border-b border-slate-800 text-xs">
                    <div class="flex items-center gap-3">
                        <span class="font-bold text-slate-300">Live HTTP Response:</span>
                        <span id="responseStatusBadge" class="hidden px-2 py-0.5 rounded-md text-[10px] font-black uppercase">200 OK</span>
                        <span id="responseTime" class="text-slate-400 text-[11px] font-mono"></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <button onclick="copyResponseJson()" class="text-slate-400 hover:text-white text-[11px] font-bold flex items-center gap-1 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            <span>Salin JSON</span>
                        </button>
                    </div>
                </div>
                <pre id="responseJsonPre" class="p-4 text-xs font-mono text-emerald-400 max-h-96 overflow-y-auto leading-relaxed select-all">// Klik tombol "Kirim Request" di atas untuk melihat respon JSON live dari server...</pre>
            </div>
        </div>
    </div>

    <!-- API Specification Groups -->
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-black text-white flex items-center gap-2.5">
                <svg class="w-5 h-5 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                <span>Katalog Lengkap Endpoint REST API</span>
            </h2>
            <span class="text-xs text-slate-400 font-semibold">Total 15+ Endpoint Terdaftar</span>
        </div>

        <div class="grid grid-cols-1 gap-4">
            <!-- 1. Public Tracking -->
            <div class="rounded-2xl glass-panel border border-slate-800 p-5 hover:border-slate-700 transition">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                    <div class="flex items-center gap-2.5">
                        <span class="px-2.5 py-1 rounded-lg text-xs font-black bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">GET</span>
                        <code class="text-xs sm:text-sm font-black text-white">/api/track/{number}</code>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-800 text-slate-300">Public (No Auth)</span>
                    </div>
                    <button onclick="testSpecificEndpoint('GET', '/api/track/{{ $sampleShipments->first()->shipment_number ?? 'CT-202611-A8912' }}')" class="text-xs font-bold text-sky-400 hover:text-sky-300 flex items-center gap-1 transition">
                        <span>Coba Endpoint Ini</span> &rarr;
                    </button>
                </div>
                <p class="text-xs text-slate-300">Mengambil detail manifes pengiriman lengkap, riwayat checkpoint waktu nyata, status keterlambatan (ETA), dan koordinat waypoints untuk rendering peta.</p>
                <div class="mt-3 flex items-center gap-4 text-[11px] text-slate-400 font-mono">
                    <span>Contoh: <code class="text-sky-300">/api/track/{{ $sampleShipments->first()->shipment_number ?? 'CT-202611-A8912' }}</code></span>
                </div>
            </div>

            <!-- 2. Authentication -->
            <div class="rounded-2xl glass-panel border border-slate-800 p-5 hover:border-slate-700 transition">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                    <div class="flex items-center gap-2.5">
                        <span class="px-2.5 py-1 rounded-lg text-xs font-black bg-amber-500/20 text-amber-400 border border-amber-500/30">POST</span>
                        <code class="text-xs sm:text-sm font-black text-white">/api/login</code>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-800 text-slate-300">Public (Guest)</span>
                    </div>
                </div>
                <p class="text-xs text-slate-300">Autentikasi kredensial pengguna (email & password) dan menghasilkan Sanctum Bearer Token untuk otorisasi endpoint berikutnya.</p>
                <div class="mt-2 text-[11px] text-slate-400">
                    Endpoint terkait: <code class="text-slate-300">POST /api/register</code> (Registrasi Pelanggan), <code class="text-slate-300">GET /api/user</code> (Profil User), <code class="text-slate-300">POST /api/logout</code> (Revoke Token).
                </div>
            </div>

            <!-- 3. Dashboard Analytics -->
            <div class="rounded-2xl glass-panel border border-slate-800 p-5 hover:border-slate-700 transition">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                    <div class="flex items-center gap-2.5">
                        <span class="px-2.5 py-1 rounded-lg text-xs font-black bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">GET</span>
                        <code class="text-xs sm:text-sm font-black text-white">/api/dashboard</code>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-sky-950 text-sky-400 border border-sky-800">Bearer Token</span>
                    </div>
                    <button onclick="testSpecificEndpoint('GET', '/api/dashboard')" class="text-xs font-bold text-sky-400 hover:text-sky-300 flex items-center gap-1 transition">
                        <span>Coba Endpoint Ini</span> &rarr;
                    </button>
                </div>
                <p class="text-xs text-slate-300">Mengembalikan metrik KPI operasional: total pengiriman aktif, tingkat keterlambatan (delay rate %), jumlah insiden terbuka, dan distribusi status.</p>
            </div>

            <!-- 4. Shipments CRUD & State Machine -->
            <div class="rounded-2xl glass-panel border border-slate-800 p-5 hover:border-slate-700 transition">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <span class="px-2.5 py-1 rounded-lg text-xs font-black bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">GET</span>
                        <span class="px-2.5 py-1 rounded-lg text-xs font-black bg-amber-500/20 text-amber-400 border border-amber-500/30">POST</span>
                        <code class="text-xs sm:text-sm font-black text-white">/api/shipments</code>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-sky-950 text-sky-400 border border-sky-800">Bearer Token</span>
                    </div>
                    <button onclick="testSpecificEndpoint('GET', '/api/shipments')" class="text-xs font-bold text-sky-400 hover:text-sky-300 flex items-center gap-1 transition">
                        <span>Coba Endpoint Ini</span> &rarr;
                    </button>
                </div>
                <p class="text-xs text-slate-300">Mendaftar seluruh pengiriman (paginasi & filter pencarian) atau membuat pesanan kargo baru lengkap dengan manifest items.</p>
                <div class="mt-2 text-[11px] text-slate-400">
                    Endpoint detail: <code class="text-slate-300">GET /api/shipments/{id}</code>, <code class="text-slate-300">PATCH /api/shipments/{id}/status</code> (Transisi State Machine), <code class="text-slate-300">DELETE /api/shipments/{id}</code>.
                </div>
            </div>

            <!-- 5. Tracking Checkpoint Telemetry -->
            <div class="rounded-2xl glass-panel border border-slate-800 p-5 hover:border-slate-700 transition">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                    <div class="flex items-center gap-2.5">
                        <span class="px-2.5 py-1 rounded-lg text-xs font-black bg-amber-500/20 text-amber-400 border border-amber-500/30">POST</span>
                        <code class="text-xs sm:text-sm font-black text-white">/api/shipments/{id}/tracking</code>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-sky-950 text-sky-400 border border-sky-800">Operator / Admin</span>
                    </div>
                </div>
                <p class="text-xs text-slate-300">Mencatat event milestone kronologis baru (misal: sandar di pelabuhan, lolos bea cukai) lengkap dengan koordinat latitude/longitude dan catatan status.</p>
            </div>

            <!-- 6. Exceptions Incident Management -->
            <div class="rounded-2xl glass-panel border border-slate-800 p-5 hover:border-slate-700 transition">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                    <div class="flex items-center gap-2.5">
                        <span class="px-2.5 py-1 rounded-lg text-xs font-black bg-rose-500/20 text-rose-400 border border-rose-500/30">POST / PATCH</span>
                        <code class="text-xs sm:text-sm font-black text-white">/api/shipments/{id}/exceptions</code>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-sky-950 text-sky-400 border border-sky-800">Operator / Admin</span>
                    </div>
                </div>
                <p class="text-xs text-slate-300">Mencatat insiden kendala operasional (<code class="text-rose-300">CUSTOMS_HOLD</code>, <code class="text-rose-300">WEATHER_DELAY</code>, <code class="text-rose-300">PORT_CONGESTION</code>, dll.) dan memperbarui status investigasi/resolusi catatan mitigasi.</p>
            </div>

            <!-- 7. Maritime Hubs & Open-Meteo Weather -->
            <div class="rounded-2xl glass-panel border border-slate-800 p-5 hover:border-slate-700 transition">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                    <div class="flex items-center gap-2.5">
                        <span class="px-2.5 py-1 rounded-lg text-xs font-black bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">GET</span>
                        <code class="text-xs sm:text-sm font-black text-white">/api/locations/{id}/weather</code>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-sky-950 text-sky-400 border border-sky-800">Bearer Token</span>
                    </div>
                    <button onclick="testSpecificEndpoint('GET', '/api/locations/1/weather')" class="text-xs font-bold text-sky-400 hover:text-sky-300 flex items-center gap-1 transition">
                        <span>Coba Endpoint Ini</span> &rarr;
                    </button>
                </div>
                <p class="text-xs text-slate-300">Mengambil data telemetri cuaca maritim waktu nyata (suhu, kecepatan angin, kondisi laut) langsung dari layanan eksternal Open-Meteo API berbasis koordinat pelabuhan.</p>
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
            btn.innerHTML = '<span class="text-emerald-400 font-bold text-[10px]">Tersalin!</span>';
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
