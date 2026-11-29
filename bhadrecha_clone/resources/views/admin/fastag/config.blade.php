@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">
    <!-- Hero Header -->
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-cog"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">FASTag API Configuration</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.fastag.index') }}">FASTag</a></li>
                            <li class="breadcrumb-item active">API Configuration</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.fastag.index') }}" class="btn btn-erp-glass-back">
                    <i class="bx bx-arrow-back me-1"></i> Transactions
                </a>
                <button type="button" id="btnTestConn" class="btn btn-erp-orange d-inline-flex align-items-center gap-2">
                    <i class="bx bx-broadcast fs-5"></i>
                    <span id="testConnText">Test API Connection</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Live Test Connection Alert Box (Dynamic) -->
    <div id="testConnResultBox" class="d-none mb-3"></div>

    <!-- Health Check Status Cards -->
    <div class="row g-2 mb-3">
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-featured">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Config Status</div>
                        <div class="kpi-val">{{ $validation['is_valid'] ? 'Configured' : 'Incomplete' }}</div>
                        <p class="kpi-sub">{{ $validation['is_valid'] ? 'All credentials set in .env' : count($validation['missing']) . ' settings missing' }}</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-orange">
                        <i class="bx {{ $validation['is_valid'] ? 'bx-check-shield' : 'bx-alarm-exclamation' }}"></i>
                    </span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Auth Scheme</div>
                        <div class="kpi-val kpi-val-emerald text-uppercase">{{ $validation['auth_type'] ?? config('blackbuck.auth_type', 'Token') }}</div>
                        <p class="kpi-sub"><code>BLACKBUCK_AUTH_TYPE</code></p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-emerald"><i class="bx bx-key"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-amber">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Transaction Endpoint</div>
                        <div class="kpi-val kpi-val-amber font-monospace billing-party-cell" title="{{ $validation['transaction_endpoint'] }}">
                            {{ $validation['transaction_endpoint'] }}
                        </div>
                        <p class="kpi-sub">Configured endpoint path</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-amber"><i class="bx bx-link-external"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Last Sync Event</div>
                        <div class="kpi-val kpi-val-emerald">{{ $lastSync ? $lastSync->created_at->diffForHumans() : 'No runs yet' }}</div>
                        <p class="kpi-sub">{{ $lastSync ? 'Status: ' . $lastSync->sync_status : 'Pending initial run' }}</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-emerald"><i class="bx bx-time"></i></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Parameters & Dependencies -->
    <div class="row g-3">
        <!-- Configuration Parameters Table -->
        <div class="col-lg-7">
            <div class="fuel-tabs-card h-100">
                <div class="billing-card-subheader d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold erp-pump-name d-flex align-items-center gap-2">
                        <i class="bx bx-slider-alt erp-sort-icon fs-5"></i>
                        <span>Active Parameters (.env)</span>
                    </h6>
                    <span class="badge bg-label-secondary">Read-only</span>
                </div>
                <div class="fuel-table-wrap text-nowrap">
                    <table class="table table-hover align-middle fuel-table billing-create-table mb-0">
                        <thead>
                            <tr>
                                <th>Setting / Variable</th>
                                <th>Value / Status</th>
                                <th>Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><code>BLACKBUCK_BASE_URL</code></td>
                                <td><span class="font-monospace small">{{ config('blackbuck.base_url') }}</span></td>
                                <td><small class="text-muted">Root API host</small></td>
                            </tr>
                            <tr>
                                <td><code>BLACKBUCK_TRANSACTION_ENDPOINT</code></td>
                                <td><span class="font-monospace small">{{ config('blackbuck.transaction_endpoint') }}</span></td>
                                <td><small class="text-muted">Transactions path</small></td>
                            </tr>
                            <tr>
                                <td><code>BLACKBUCK_AUTH_TYPE</code></td>
                                <td><span class="badge bg-label-info text-uppercase">{{ config('blackbuck.auth_type', 'Token') }}</span></td>
                                <td><small class="text-muted">Header: <code>Authorization: Token &lt;token&gt;</code></small></td>
                            </tr>
                            <tr>
                                <td><code>BLACKBUCK_TOKEN</code></td>
                                <td>
                                    @if(config('blackbuck.token') && config('blackbuck.token') !== 'YOUR_TEST_TOKEN')
                                        <span class="badge bg-label-success">CONFIGURED ({{ Str::mask(config('blackbuck.token'), '*', 4, -4) }})</span>
                                    @elseif(config('blackbuck.token'))
                                        <span class="badge bg-label-warning">PLACEHOLDER ({{ config('blackbuck.token') }})</span>
                                    @else
                                        <span class="badge bg-label-danger">NOT SET</span>
                                    @endif
                                </td>
                                <td><small class="text-muted">API Auth Token</small></td>
                            </tr>
                            <tr>
                                <td><code>BLACKBUCK_PHONE_NUMBER</code></td>
                                <td>
                                    <span class="billing-lr-pill font-monospace">{{ config('blackbuck.phone_number', '9829894925') }}</span>
                                </td>
                                <td><small class="text-muted">BlackBuck Account Phone</small></td>
                            </tr>
                            <tr>
                                <td><code>BLACKBUCK_TIMEOUT</code></td>
                                <td><span class="font-monospace small">{{ config('blackbuck.timeout', 60) }}s</span></td>
                                <td><small class="text-muted">HTTP Client Timeout</small></td>
                            </tr>
                            <tr>
                                <td><code>BLACKBUCK_RETRY_COUNT</code></td>
                                <td><span class="font-monospace small">{{ config('blackbuck.retry_count', 3) }}</span></td>
                                <td><small class="text-muted">Automatic Retry Attempts</small></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Specifications & Dependencies Checklist -->
        <div class="col-lg-5">
            <div class="billing-panel-card h-100">
                <div class="billing-panel-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0 text-white fw-bold fs-6 d-flex align-items-center gap-2">
                        <i class="bx bx-list-check erp-sort-icon fs-5"></i>
                        <span>Integration Checklist</span>
                    </h5>
                    <span class="billing-panel-count">Dependencies</span>
                </div>
                <div class="card-body p-3">
                    <p class="small text-muted mb-3">
                        Ensure the following specifications from BlackBuck have been received and populated for live production sync:
                    </p>

                    <div class="list-group list-group-flush mb-3">
                        <div class="list-group-item px-0 py-2 d-flex align-items-start gap-2">
                            <i class="bx {{ config('blackbuck.base_url') ? 'bx-check-circle text-success' : 'bx-circle text-muted' }} fs-5 mt-1"></i>
                            <div>
                                <strong class="small d-block">1. BlackBuck API Base URL &amp; Gateway IP</strong>
                                <small class="text-muted">Production endpoint (e.g., <code>https://api.blackbuck.com</code>) or staging sandbox.</small>
                            </div>
                        </div>

                        <div class="list-group-item px-0 py-2 d-flex align-items-start gap-2">
                            <i class="bx {{ config('blackbuck.api_key') || config('blackbuck.username') ? 'bx-check-circle text-success' : 'bx-circle text-warning' }} fs-5 mt-1"></i>
                            <div>
                                <strong class="small d-block">2. API Credentials (Key / Secret / User)</strong>
                                <small class="text-muted">Merchant credentials issued by your BlackBuck relationship manager.</small>
                            </div>
                        </div>

                        <div class="list-group-item px-0 py-2 d-flex align-items-start gap-2">
                            <i class="bx bx-check-circle text-success fs-5 mt-1"></i>
                            <div>
                                <strong class="small d-block">3. Automated Daily Scheduler</strong>
                                <small class="text-muted">Registered in <code>Kernel.php</code> to run daily at 02:00 AM with overlap protection.</small>
                            </div>
                        </div>

                        <div class="list-group-item px-0 py-2 d-flex align-items-start gap-2">
                            <i class="bx bx-check-circle text-success fs-5 mt-1"></i>
                            <div>
                                <strong class="small d-block">4. Server IP Whitelisting</strong>
                                <small class="text-muted">Provide your production web server IP to BlackBuck support if IP restrictions apply.</small>
                            </div>
                        </div>
                    </div>

                    <div class="erp-ledger-note d-flex align-items-start gap-2 mb-0">
                        <i class="bx bx-lock-alt erp-pump-name fs-5"></i>
                        <span>Credentials are never exposed in JavaScript, logs, or API responses. Update them inside your server <code>.env</code> file.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var btnTestConn = document.getElementById('btnTestConn');
    var testConnText = document.getElementById('testConnText');
    var testConnResultBox = document.getElementById('testConnResultBox');

    if (btnTestConn && testConnResultBox) {
        btnTestConn.addEventListener('click', function () {
            btnTestConn.disabled = true;
            btnTestConn.querySelector('i').className = 'bx bx-loader-alt bx-spin fs-5';
            testConnText.textContent = 'Testing BlackBuck API Connection...';
            testConnResultBox.className = 'd-none';

            fetch("{{ route('admin.fastag.test-connection') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}",
                    'Accept': 'application/json'
                }
            })
            .then(function (res) { return res.json().then(function (d) { return { ok: res.ok, status: res.status, data: d }; }); })
            .then(function (result) {
                btnTestConn.disabled = false;
                btnTestConn.querySelector('i').className = 'bx bx-broadcast fs-5';
                testConnText.textContent = 'Test API Connection';

                testConnResultBox.classList.remove('d-none');
                if (result.ok && result.data.success) {
                    testConnResultBox.innerHTML = `
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bx bx-check-circle me-1"></i> <strong>Connection Succeeded!</strong> ${result.data.message}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `;
                } else {
                    var errorMsg = result.data.message || 'API connection returned an error.';
                    testConnResultBox.innerHTML = `
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <i class="bx bx-alarm-exclamation me-1"></i> <strong>Connection Test Notice:</strong> ${errorMsg}
                            <div class="small text-muted mt-1">Status code: ${result.status} | Verify your BlackBuck credentials and endpoint in <code>.env</code>.</div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `;
                }
            })
            .catch(function (err) {
                btnTestConn.disabled = false;
                btnTestConn.querySelector('i').className = 'bx bx-broadcast fs-5';
                testConnText.textContent = 'Test API Connection';

                testConnResultBox.classList.remove('d-none');
                testConnResultBox.innerHTML = `
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bx bx-error-circle me-1"></i> <strong>Network Error:</strong> ${err.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
            });
        });
    }
});
</script>
@endsection
