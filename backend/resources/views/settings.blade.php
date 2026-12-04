@extends('layouts.app')

@section('title', 'System Settings - NIS Medical Services Portal')

@section('content')
<div class="space-y-6 max-w-3xl mx-auto pb-10">
    <!-- Title -->
    <div>
        <h1 class="text-xl font-bold text-slate-800 dark:text-white flex items-center gap-2">
            <i data-lucide="settings" class="text-emerald-600"></i> Hospital Administration & Settings
        </h1>
        <p class="text-xs text-slate-800 dark:text-slate-200 font-sans">Configure clinic metadata variables, branches, parameters, and branding assets</p>
    </div>

    <!-- Main System Form -->
    <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm">
        <form id="settings-form" onsubmit="handleSaveSettings(event)" class="space-y-6">
            <div class="space-y-4">
                <h3 class="text-xs font-bold text-slate-800 dark:text-slate-200 uppercase tracking-wider">Demographic branding</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-[10px] font-bold text-slate-800 dark:text-slate-200">Hospital Facility Name</label>
                        <input type="text" id="facility_name" required class="w-full mt-1.5 px-3 py-2 border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 rounded-xl text-xs text-slate-800 dark:text-slate-100 focus:ring-1 focus:ring-emerald-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="text-[10px] font-bold text-slate-800 dark:text-slate-200">Active Branch Division</label>
                        <input type="text" id="active_branch" required class="w-full mt-1.5 px-3 py-2 border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 rounded-xl text-xs text-slate-800 dark:text-slate-100 focus:ring-1 focus:ring-emerald-500 focus:outline-none">
                    </div>
                </div>
            </div>

            <!-- System Controls -->
            <div class="space-y-4 border-t border-slate-100 dark:border-slate-800 pt-4">
                <h3 class="text-xs font-bold text-slate-800 dark:text-slate-200 uppercase tracking-wider">System Operations</h3>
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label class="text-[10px] font-bold text-slate-800 dark:text-slate-200 block mb-1">Maintenance Mode</label>
                        <select id="maintenance_mode" required class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl px-3 py-2 text-xs text-slate-800 dark:text-slate-200 focus:ring-1 focus:ring-emerald-500 focus:outline-none">
                            <option value="0">Inactive (Public Portal Online)</option>
                            <option value="1">Active (Public Portal Offline / Under Maintenance)</option>
                        </select>
                        <p class="text-[9px] text-slate-500 dark:text-slate-400 mt-1 font-semibold leading-relaxed flex items-center gap-1">
                            <i data-lucide="shield-alert" class="w-3.5 h-3.5 text-amber-500 shrink-0"></i>
                            When active, members of the public visiting the landing page will see a Maintenance notice page. Staff access and internal dashboards will remain fully operational.
                        </p>
                    </div>
                </div>
            </div>

            <!-- RESTFUL API HOOKS & INTEGRATIONS -->
            <div class="space-y-6 border-t border-slate-100 dark:border-slate-800 pt-6">
                <div>
                    <h3 class="text-xs font-bold text-slate-800 dark:text-slate-200 uppercase tracking-wider flex items-center gap-1.5">
                        <i data-lucide="webhook" class="w-4 h-4 text-emerald-600"></i> RESTful API Hooks & Integrations
                    </h3>
                    <p class="text-[10px] text-slate-500 dark:text-slate-400 font-sans mt-0.5">Manage real-time data sync channels with state departments and external health systems</p>
                </div>

                <!-- 1. Incoming API (Other systems pull from this app) -->
                <div class="p-4 bg-slate-50 dark:bg-slate-950 rounded-2xl border border-slate-200/80 dark:border-slate-800/80 space-y-4">
                    <div>
                        <h4 class="text-xs font-bold text-slate-800 dark:text-white flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Incoming API Integration (Data Pull)
                        </h4>
                        <p class="text-[10px] text-slate-500 dark:text-slate-400 font-sans mt-0.5">Allows external medical authorities to query patients records and triage data in real-time.</p>
                    </div>

                    <div class="space-y-3">
                        <div>
                            <label class="text-[10px] font-bold text-slate-700 dark:text-slate-350 block mb-1">External API Access Key</label>
                            <div class="flex gap-2">
                                <input type="text" id="external_api_token" placeholder="Generate secure token for authentication" class="flex-grow px-3 py-2 border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 rounded-xl text-xs text-slate-850 dark:text-slate-100 font-mono focus:outline-none focus:ring-1 focus:ring-emerald-500">
                                <button type="button" onclick="generateApiKey()" class="bg-slate-800 hover:bg-slate-900 text-white text-xs px-4 py-2 rounded-xl font-bold transition shrink-0 cursor-pointer">
                                    Generate Key
                                </button>
                            </div>
                        </div>

                        <div class="p-3 bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 space-y-1.5">
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest block">Integration URL endpoint</span>
                            <code class="text-[10px] text-emerald-600 dark:text-emerald-400 font-mono break-all select-all block" id="incoming_endpoint_preview">
                                GET /api/external/sync-patients?api_key=[TOKEN]
                            </code>
                        </div>
                    </div>
                </div>

                <!-- 2. Outgoing API (This app pulls from / pushes to other systems) -->
                <div class="p-4 bg-slate-50 dark:bg-slate-950 rounded-2xl border border-slate-200/80 dark:border-slate-800/80 space-y-5">
                    <div>
                        <h4 class="text-xs font-bold text-slate-800 dark:text-white flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-blue-500"></span> Outgoing API Hooks (Data Fetch & Push)
                        </h4>
                        <p class="text-[10px] text-slate-500 dark:text-slate-400 font-sans mt-0.5">Configure endpoints to push events (Webhooks) or fetch global registries from external state portals.</p>
                    </div>

                    <div class="grid grid-cols-1 gap-4">
                        <!-- Fetch -->
                        <div>
                            <label class="text-[10px] font-bold text-slate-700 dark:text-slate-350 block mb-1">External Data Registry Source URL (GET)</label>
                            <input type="url" id="integration_fetch_url" placeholder="e.g. https://api.health.gov.ng/drugs/registry" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 rounded-xl text-xs text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                            <p class="text-[9px] text-slate-500 mt-1 font-semibold leading-relaxed">
                                URL endpoint to fetch real-time drug guidelines or security clearance datasets from external directories.
                            </p>
                        </div>

                        <!-- Webhook URL -->
                        <div class="border-t border-slate-200/50 dark:border-slate-800/50 pt-4">
                            <label class="text-[10px] font-bold text-slate-700 dark:text-slate-350 block mb-1">Webhook Delivery Destination URL (POST)</label>
                            <input type="url" id="webhook_url" placeholder="e.g. https://external-system.com/webhooks/nis-sync" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 rounded-xl text-xs text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Webhook Secret -->
                            <div>
                                <label class="text-[10px] font-bold text-slate-700 dark:text-slate-350 block mb-1">Webhook HMAC Signature Secret</label>
                                <input type="text" id="webhook_secret" placeholder="Secret key to sign payload signatures" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 rounded-xl text-xs text-slate-800 dark:text-slate-100 font-mono focus:outline-none focus:ring-1 focus:ring-emerald-500">
                            </div>

                            <!-- Webhook Events -->
                            <div>
                                <label class="text-[10px] font-bold text-slate-700 dark:text-slate-350 block mb-1">Trigger Webhook Events</label>
                                <select id="webhook_events" class="w-full px-3 py-2 border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 rounded-xl text-xs text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                                    <option value="patient.registered">Patient Registered (patient.registered)</option>
                                    <option value="triage.completed">Triage Vitals Captured (triage.completed)</option>
                                    <option value="consultation.submitted">SOAP Encounter Filed (consultation.submitted)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Integration Live Testing Section -->
                    <div class="border-t border-slate-200/50 dark:border-slate-800/50 pt-4 space-y-3">
                        <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest block">Connection Testing Console</span>
                        <div class="flex flex-wrap gap-2.5">
                            <button type="button" onclick="testOutgoingFetch()" class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-4 py-2.5 rounded-xl font-bold transition flex items-center gap-1.5 cursor-pointer shadow-md shadow-blue-500/10">
                                <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i> Test Source Pull
                            </button>
                            <button type="button" onclick="testWebhookDispatch()" class="bg-amber-600 hover:bg-amber-700 text-white text-xs px-4 py-2.5 rounded-xl font-bold transition flex items-center gap-1.5 cursor-pointer shadow-md shadow-amber-500/10">
                                <i data-lucide="send" class="w-3.5 h-3.5"></i> Test Dispatch Webhook
                            </button>
                        </div>

                        <!-- Console Output Block -->
                        <div id="test_console_wrapper" class="hidden p-3 bg-slate-900 dark:bg-black rounded-xl border border-slate-800 space-y-2">
                            <div class="flex items-center justify-between text-[9px] font-bold text-slate-500">
                                <span>INTEGRATION TEST RESULTS OUTPUT</span>
                                <button type="button" onclick="clearConsole()" class="text-red-400 hover:text-red-300">Clear</button>
                            </div>
                            <pre class="text-[10px] text-emerald-400 font-mono overflow-x-auto whitespace-pre-wrap leading-relaxed max-h-48" id="test_console">{}</pre>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4 border-t border-slate-100 dark:border-slate-800">
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-xl text-xs font-semibold shadow-lg shadow-emerald-650/10 transition cursor-pointer">
                    Save Configuration
                </button>
            </div>
        </form>
    </div>

    <!-- Landing Page Medical Team Manager (Doctors & Healthcare Workers) -->
    <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-sm space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 dark:border-slate-800 pb-4">
            <div>
                <h2 class="text-sm font-bold text-slate-800 dark:text-white flex items-center gap-2">
                    <i data-lucide="users" class="w-4 h-4 text-emerald-600"></i>
                    Landing Page — Doctors & Healthcare Workers
                </h2>
                <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5">
                    Add, edit, reorder, or remove the doctors and healthcare workers featured on the public landing page.
                </p>
            </div>
            <button type="button" onclick="openTeamModal()" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5 cursor-pointer shrink-0 shadow-sm">
                <i data-lucide="user-plus" class="w-3.5 h-3.5"></i> Add Doctor / Health Worker
            </button>
        </div>

        <div id="medical-team-grid" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="col-span-full text-center py-8 text-xs text-slate-400">
                Loading doctors & healthcare workers...
            </div>
        </div>
    </div>
</div>

<!-- Add / Edit Medical Team Member Modal -->
<div id="team-member-modal" class="hidden fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm">
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 w-full max-w-lg shadow-2xl relative">
        <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100 dark:border-slate-800">
            <h3 id="team-modal-title" class="text-sm font-bold text-slate-800 dark:text-white flex items-center gap-2">
                <i data-lucide="user-plus" class="w-4 h-4 text-emerald-600"></i>
                Add Doctor / Healthcare Worker
            </h3>
            <button type="button" onclick="closeTeamModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <form id="team-member-form" onsubmit="handleSaveTeamMember(event)" class="space-y-4">
            <input type="hidden" id="tm-id">

            <!-- Photo Preview -->
            <div class="flex items-center gap-4 p-3 rounded-2xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800">
                <img id="tm-photo-preview" src="/images/nis_logo.jpg" alt="Preview" class="w-16 h-16 rounded-xl object-cover border border-slate-200 dark:border-slate-700 bg-white shrink-0">
                <div class="flex-1 space-y-1.5">
                    <label class="block text-[10px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Upload Photo (JPG, PNG, WEBP — max 4MB)</label>
                    <input type="file" id="tm-photo-file" accept="image/jpeg,image/png,image/webp" onchange="previewTeamPhotoFile(event)" class="w-full text-[11px] text-slate-600 dark:text-slate-300">
                </div>
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Or Direct Photo URL (e.g. Unsplash link)</label>
                <input type="text" id="tm-photo-url" oninput="previewTeamPhotoUrl(this.value)" placeholder="https://images.unsplash.com/photo-..." class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl px-3 py-2 text-xs text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Full Name *</label>
                    <input type="text" id="tm-name" required placeholder="e.g. Dr. Chinedu Okafor" class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl px-3 py-2 text-xs text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Role / Title *</label>
                    <input type="text" id="tm-title" required placeholder="e.g. Chief Surgical Officer" class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl px-3 py-2 text-xs text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                </div>
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Department / Clinical Unit *</label>
                <input type="text" id="tm-department" required placeholder="e.g. General & Minimal Access Surgery Unit" class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl px-3 py-2 text-xs text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Display Order</label>
                    <input type="number" id="tm-order" min="0" value="0" class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl px-3 py-2 text-xs text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Visibility</label>
                    <select id="tm-active" class="w-full bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 rounded-xl px-3 py-2 text-xs text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        <option value="1">Visible on Landing Page</option>
                        <option value="0">Hidden (Draft)</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-3 border-t border-slate-100 dark:border-slate-800">
                <button type="button" onclick="closeTeamModal()" class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition cursor-pointer">Cancel</button>
                <button type="submit" id="tm-submit-btn" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 text-xs font-bold rounded-xl transition shadow-md cursor-pointer">Save Member</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    async function loadSettings() {
        try {
            const res = await api.get('/settings');
            const settings = res.settings;

            document.getElementById('facility_name').value = settings.facility_name;
            document.getElementById('active_branch').value = settings.active_branch;
            document.getElementById('maintenance_mode').value = settings.maintenance_mode;
            document.getElementById('external_api_token').value = settings.external_api_token || '';
            document.getElementById('webhook_url').value = settings.webhook_url || '';
            document.getElementById('webhook_secret').value = settings.webhook_secret || '';
            document.getElementById('webhook_events').value = settings.webhook_events || 'patient.registered';
            document.getElementById('integration_fetch_url').value = settings.integration_fetch_url || '';

            updateEndpointPreview(settings.external_api_token || '[TOKEN]');
        } catch (err) {
            alert('Failed to load system settings: ' + (err.message || 'connection error'));
        }
    }

    async function handleSaveSettings(e) {
        e.preventDefault();
        const submitBtn = e.target.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerText = 'Saving...';

        const payload = {
            facility_name: document.getElementById('facility_name').value,
            active_branch: document.getElementById('active_branch').value,
            maintenance_mode: document.getElementById('maintenance_mode').value,
            external_api_token: document.getElementById('external_api_token').value,
            webhook_url: document.getElementById('webhook_url').value,
            webhook_secret: document.getElementById('webhook_secret').value,
            webhook_events: document.getElementById('webhook_events').value,
            integration_fetch_url: document.getElementById('integration_fetch_url').value,
        };

        try {
            await api.post('/settings', payload);
            alert('Settings and REST API hooks updated successfully in database!');
            loadSettings();
        } catch (err) {
            alert('Failed to save settings: ' + (err.message || 'connection error'));
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerText = 'Save Configuration';
        }
    }

    function generateApiKey() {
        const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
        let result = 'nis_msp_';
        for (let i = 0; i < 32; i++) {
            result += characters.charAt(Math.floor(Math.random() * characters.length));
        }
        document.getElementById('external_api_token').value = result;
        updateEndpointPreview(result);
    }

    function updateEndpointPreview(token) {
        const preview = document.getElementById('incoming_endpoint_preview');
        const host = window.location.origin;
        preview.innerText = `${host}/api/external/sync-patients?api_key=${token}`;
    }

    document.getElementById('external_api_token').addEventListener('input', (e) => {
        updateEndpointPreview(e.target.value || '[TOKEN]');
    });

    function showConsole(data) {
        const wrapper = document.getElementById('test_console_wrapper');
        const consoleEl = document.getElementById('test_console');
        wrapper.classList.remove('hidden');
        consoleEl.innerText = typeof data === 'string' ? data : JSON.stringify(data, null, 4);
    }

    function clearConsole() {
        document.getElementById('test_console_wrapper').classList.add('hidden');
        document.getElementById('test_console').innerText = '{}';
    }

    async function testOutgoingFetch() {
        showConsole('Fetching external data... Please wait.');
        try {
            const res = await api.post('/settings/test-fetch');
            showConsole(res);
        } catch (err) {
            showConsole({
                success: false,
                error: err.message || 'Connection failed',
                details: 'Please ensure the registry source URL is correct and online.'
            });
        }
    }

    async function testWebhookDispatch() {
        showConsole('Dispatching real-time test event webhook... Please wait.');
        try {
            const res = await api.post('/settings/test-webhook');
            showConsole(res);
        } catch (err) {
            showConsole({
                success: false,
                error: err.message || 'Dispatch failed',
                details: 'Please ensure the Webhook destination URL is correct and accepts POST requests.'
            });
        }
    }

    // =========================================================================
    // LANDING PAGE — DOCTORS & HEALTHCARE WORKERS MANAGER
    // =========================================================================
    let medicalTeamCache = [];

    async function loadMedicalTeam() {
        const grid = document.getElementById('medical-team-grid');
        try {
            const res = await api.get('/admin/medical-team');
            medicalTeamCache = res.data || [];
            renderMedicalTeam();
        } catch (err) {
            if (grid) {
                grid.innerHTML = `<div class="col-span-full text-center py-6 text-xs text-red-500">Failed to load medical team: ${err.message || 'error'}</div>`;
            }
        }
    }

    function escapeHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function renderMedicalTeam() {
        const grid = document.getElementById('medical-team-grid');
        if (!grid) return;

        if (!medicalTeamCache.length) {
            grid.innerHTML = `<div class="col-span-full text-center py-8 text-xs text-slate-400">No doctors or healthcare workers added yet. Click "Add Doctor / Health Worker" to add one.</div>`;
            return;
        }

        grid.innerHTML = medicalTeamCache.map(m => `
            <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-slate-50 dark:bg-slate-950 border border-slate-200 dark:border-slate-800">
                <img src="${escapeHtml(m.photo_url || '/images/nis_logo.jpg')}" onerror="this.src='/images/nis_logo.jpg'" alt="${escapeHtml(m.name)}" class="w-16 h-16 rounded-xl object-cover object-top border border-slate-200 dark:border-slate-700 bg-white shrink-0">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[9px] font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-400 truncate">${escapeHtml(m.title)}</span>
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold shrink-0 ${m.is_active ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-slate-200 text-slate-600 dark:bg-slate-800 dark:text-slate-400'}">
                            ${m.is_active ? 'Visible' : 'Hidden'}
                        </span>
                    </div>
                    <h4 class="text-xs font-bold text-slate-900 dark:text-white truncate mt-0.5">${escapeHtml(m.name)}</h4>
                    <p class="text-[10px] text-slate-500 dark:text-slate-400 truncate mt-0.5">${escapeHtml(m.department)}</p>
                    <div class="flex items-center gap-2 mt-2.5">
                        <button type="button" onclick="openTeamModal(${m.id})" class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 hover:border-emerald-500 transition cursor-pointer">
                            Edit
                        </button>
                        <button type="button" onclick="deleteTeamMember(${m.id}, '${escapeHtml(m.name).replace(/'/g, "\\'")}')" class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-red-50 dark:bg-red-950/40 text-red-600 dark:text-red-400 hover:bg-red-100 transition cursor-pointer">
                            Remove
                        </button>
                        <span class="ml-auto text-[9px] text-slate-400 font-mono">Order #${m.display_order}</span>
                    </div>
                </div>
            </div>
        `).join('');
    }

    function openTeamModal(id = null) {
        const form = document.getElementById('team-member-form');
        form.reset();
        document.getElementById('tm-id').value = '';
        document.getElementById('tm-photo-file').value = '';

        if (id) {
            const member = medicalTeamCache.find(m => m.id === id);
            if (!member) return;
            document.getElementById('team-modal-title').innerHTML = `<i data-lucide="edit-3" class="w-4 h-4 text-emerald-600"></i> Edit Doctor / Healthcare Worker`;
            document.getElementById('tm-id').value = member.id;
            document.getElementById('tm-name').value = member.name || '';
            document.getElementById('tm-title').value = member.title || '';
            document.getElementById('tm-department').value = member.department || '';
            document.getElementById('tm-photo-url').value = member.photo_url || '';
            document.getElementById('tm-order').value = member.display_order ?? 0;
            document.getElementById('tm-active').value = member.is_active ? '1' : '0';
            document.getElementById('tm-photo-preview').src = member.photo_url || '/images/nis_logo.jpg';
        } else {
            document.getElementById('team-modal-title').innerHTML = `<i data-lucide="user-plus" class="w-4 h-4 text-emerald-600"></i> Add Doctor / Healthcare Worker`;
            document.getElementById('tm-order').value = medicalTeamCache.length + 1;
            document.getElementById('tm-active').value = '1';
            document.getElementById('tm-photo-preview').src = '/images/nis_logo.jpg';
        }

        document.getElementById('team-member-modal').classList.remove('hidden');
        if (window.lucide) lucide.createIcons();
    }

    function closeTeamModal() {
        document.getElementById('team-member-modal').classList.add('hidden');
    }

    function previewTeamPhotoFile(e) {
        const file = e.target.files?.[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (ev) => {
            document.getElementById('tm-photo-preview').src = ev.target.result;
        };
        reader.readAsDataURL(file);
    }

    function previewTeamPhotoUrl(url) {
        if (url && url.trim()) {
            document.getElementById('tm-photo-preview').src = url.trim();
        }
    }

    async function handleSaveTeamMember(e) {
        e.preventDefault();
        const btn = document.getElementById('tm-submit-btn');
        btn.disabled = true;
        btn.innerText = 'Saving...';

        const id = document.getElementById('tm-id').value;
        const formData = new FormData();
        formData.append('name', document.getElementById('tm-name').value.trim());
        formData.append('title', document.getElementById('tm-title').value.trim());
        formData.append('department', document.getElementById('tm-department').value.trim());
        formData.append('photo_url', document.getElementById('tm-photo-url').value.trim());
        formData.append('display_order', document.getElementById('tm-order').value || '0');
        formData.append('is_active', document.getElementById('tm-active').value);

        const photoFile = document.getElementById('tm-photo-file').files?.[0];
        if (photoFile) {
            formData.append('photo', photoFile);
        }

        const endpoint = id ? `${api.baseUrl}/admin/medical-team/${id}` : `${api.baseUrl}/admin/medical-team`;

        try {
            const res = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Authorization': `Bearer ${localStorage.getItem('nis_hms_token')}`,
                    'Accept': 'application/json'
                },
                body: formData
            });
            const data = await res.json();
            if (!res.ok) {
                throw new Error(data.message || 'Failed to save member');
            }
            closeTeamModal();
            await loadMedicalTeam();
            alert(data.message || 'Saved successfully!');
        } catch (err) {
            alert('Error: ' + (err.message || 'Could not save member'));
        } finally {
            btn.disabled = false;
            btn.innerText = 'Save Member';
        }
    }

    async function deleteTeamMember(id, name) {
        if (!confirm(`Remove "${name}" from the landing page medical team?`)) return;
        try {
            await api.request(`/admin/medical-team/${id}`, { method: 'DELETE' });
            await loadMedicalTeam();
        } catch (err) {
            alert('Failed to remove member: ' + (err.message || 'error'));
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        loadSettings();
        loadMedicalTeam();
        setTimeout(() => {
            lucide.createIcons();
        }, 100);
    });
</script>
@endsection
