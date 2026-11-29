@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">
    <!-- Hero Header -->
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-cloud-download"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Fetch FASTag Transactions</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.fastag.index') }}">FASTag</a></li>
                            <li class="breadcrumb-item active">Fetch Transactions</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.fastag.config') }}" class="btn btn-erp-glass-back">
                    <i class="bx bx-cog me-1"></i> API Config
                </a>
                <a href="{{ route('admin.fastag.index') }}" class="btn btn-erp-orange">
                    <i class="bx bx-receipt me-1"></i> View Transactions
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3" role="alert">
            <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-3" role="alert">
            <i class="bx bx-error-circle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Dynamic AJAX Notification Alert Box -->
    <div id="fetchAlertBox" class="d-none mb-3"></div>

    <div class="row g-3">
        <!-- Fetch Form Card -->
        <div class="col-lg-7">
            <div class="billing-panel-card h-100">
                <div class="billing-panel-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 text-white fw-bold fs-6 d-flex align-items-center gap-2">
                        <i class="bx bx-cloud-download erp-sort-icon fs-4"></i>
                        <span>Fetch Parameters (BlackBuck API)</span>
                    </h5>
                    <span class="billing-panel-count">POST Request</span>
                </div>
                <div class="card-body p-3">
                    <form id="fetchForm" method="POST" action="{{ route('admin.fastag.sync') }}">
                        @csrf

                        <!-- Account info -->
                        <div class="billing-panel-box d-flex justify-content-between align-items-center">
                            <div>
                                <div class="kpi-lbl">BlackBuck Account Phone</div>
                                <span class="fw-bold font-monospace erp-pump-name">{{ config('blackbuck.phone_number', '9829894925') }}</span>
                            </div>
                            <div class="text-end">
                                <div class="kpi-lbl">Filter Mode</div>
                                <span class="badge bg-label-primary fw-bold">SELECTIVE</span>
                            </div>
                        </div>

                        <!-- Truck Multi-Select -->
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label mb-0">Select Trucks / Vehicles <span class="text-danger">*</span></label>
                                <div class="d-flex gap-1">
                                    <button type="button" id="btnSelectAllTrucks" class="btn btn-outline-primary fastag-xs-btn">Select All</button>
                                    <button type="button" id="btnClearTrucks" class="btn btn-outline-secondary fastag-xs-btn">Clear</button>
                                </div>
                            </div>
                            <select name="truck_numbers[]" id="truckNumbersSelect" class="form-select" multiple size="8" required>
                                @foreach($vehicles as $veh)
                                    <option value="{{ $veh->vehicle_number }}">
                                        {{ $veh->vehicle_number }} &nbsp;—&nbsp; {{ $veh->make_model ?: ($veh->vehicle_type ?: 'Truck') }} {{ $veh->owner_name ? '('.$veh->owner_name.')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text">Hold <kbd>Ctrl</kbd> (or <kbd>Cmd</kbd> on Mac) to select multiple trucks.</div>
                        </div>

                        <!-- Date and Time Filters -->
                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">From Date &amp; Time <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="from_time" id="fromTimeInput" class="form-control form-control-sm" value="{{ \Carbon\Carbon::now()->subDays(3)->startOfDay()->format('Y-m-d\TH:i') }}" required>
                                <div class="form-text">Converted automatically to Unix ms.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">To Date &amp; Time <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="to_time" id="toTimeInput" class="form-control form-control-sm" value="{{ \Carbon\Carbon::now()->endOfDay()->format('Y-m-d\TH:i') }}" required>
                                <div class="form-text">Must be after or equal to From Time.</div>
                            </div>
                        </div>

                        <!-- Submit Button with Spinner -->
                        <div class="d-flex align-items-center gap-3">
                            <button type="submit" id="btnFetchSubmit" class="btn btn-erp-orange d-inline-flex align-items-center gap-2">
                                <i class="bx bx-download fs-5"></i>
                                <span id="fetchBtnText">Fetch Transactions</span>
                            </button>
                            <div id="fetchSpinner" class="d-none d-flex align-items-center gap-2 erp-pump-name small fw-semibold">
                                <span class="spinner-border spinner-border-sm" role="status"></span>
                                <span>Querying BlackBuck API... please wait</span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right Side: API Spec & Recent Runs -->
        <div class="col-lg-5">
            <!-- Specification Card -->
            <div class="fuel-tabs-card mb-3">
                <div class="billing-card-subheader d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold erp-pump-name d-flex align-items-center gap-2">
                        <i class="bx bx-code-alt erp-sort-icon fs-5"></i>
                        <span>API Request Payload Preview</span>
                    </h6>
                    <span class="badge bg-label-info">JSON</span>
                </div>
                <div class="card-body p-3">
                    <p class="small text-muted mb-2">Dispatches the following JSON body using <code>Authorization: Token ...</code>:</p>
                    <pre class="fastag-json-pre mb-3 font-monospace"><code>{
  "phone_number": {{ config('blackbuck.phone_number', 9829894925) }},
  "from_time": <span id="previewFromMs">1794444318000</span>,
  "to_time": <span id="previewToMs">1794465918000</span>,
  "truck_filter": "SELECTIVE",
  "truck_numbers": <span id="previewTrucks">["RJ19GJ3506"]</span>
}</code></pre>

                    <div class="erp-ledger-note d-flex align-items-start gap-2 mb-0">
                        <i class="bx bx-shield-check text-success fs-5"></i>
                        <span>Transactions are deduplicated using BlackBuck unique IDs via <code>updateOrCreate</code>. Existing records will not be duplicated.</span>
                    </div>
                </div>
            </div>

            <!-- Recent Syncs Card -->
            <div class="fuel-tabs-card">
                <div class="billing-card-subheader d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold erp-pump-name"><i class="bx bx-history me-1"></i> Recent Fetch Attempts</h6>
                    <a href="{{ route('admin.fastag.sync-logs') }}" class="small fw-semibold">View All</a>
                </div>
                <div class="fuel-table-wrap text-nowrap">
                    <table class="table table-hover align-middle fuel-table billing-create-table mb-0">
                        <thead>
                            <tr>
                                <th>Target</th>
                                <th>Status</th>
                                <th class="text-end">Saved</th>
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentSyncs as $sync)
                                <tr>
                                    <td>
                                        <span class="billing-lr-pill font-monospace">{{ Str::limit($sync->vehicle_number, 14) }}</span>
                                    </td>
                                    <td>
                                        @if($sync->sync_status === 'SUCCESS')
                                            <span class="badge bg-label-success inv-sub-no">OK</span>
                                        @elseif($sync->sync_status === 'FAILED')
                                            <span class="badge bg-label-danger inv-sub-no" title="{{ $sync->error_message }}">Failed</span>
                                        @else
                                            <span class="badge bg-label-warning inv-sub-no">{{ $sync->sync_status }}</span>
                                        @endif
                                    </td>
                                    <td class="text-end font-monospace fw-semibold">
                                        {{ $sync->total_records_saved }}
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $sync->created_at->diffForHumans() }}</small>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-3 text-muted small">No fetch attempts recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var truckSelect = document.getElementById('truckNumbersSelect');
    var btnSelectAll = document.getElementById('btnSelectAllTrucks');
    var btnClear = document.getElementById('btnClearTrucks');
    var fromInput = document.getElementById('fromTimeInput');
    var toInput = document.getElementById('toTimeInput');
    var previewFromMs = document.getElementById('previewFromMs');
    var previewToMs = document.getElementById('previewToMs');
    var previewTrucks = document.getElementById('previewTrucks');

    var fetchForm = document.getElementById('fetchForm');
    var btnSubmit = document.getElementById('btnFetchSubmit');
    var fetchBtnText = document.getElementById('fetchBtnText');
    var fetchSpinner = document.getElementById('fetchSpinner');
    var alertBox = document.getElementById('fetchAlertBox');

    function updatePreview() {
        if (fromInput.value) {
            previewFromMs.textContent = new Date(fromInput.value).getTime();
        }
        if (toInput.value) {
            previewToMs.textContent = new Date(toInput.value).getTime();
        }

        var selected = Array.from(truckSelect.selectedOptions).map(function (o) { return o.value; });
        previewTrucks.textContent = JSON.stringify(selected.length > 0 ? selected.slice(0, 3) : ["SELECT TRUCKS..."]);
    }

    if (btnSelectAll && truckSelect) {
        btnSelectAll.addEventListener('click', function () {
            Array.from(truckSelect.options).forEach(function (opt) { opt.selected = true; });
            updatePreview();
        });
    }

    if (btnClear && truckSelect) {
        btnClear.addEventListener('click', function () {
            Array.from(truckSelect.options).forEach(function (opt) { opt.selected = false; });
            updatePreview();
        });
    }

    if (fromInput) fromInput.addEventListener('change', updatePreview);
    if (toInput) toInput.addEventListener('change', updatePreview);
    if (truckSelect) truckSelect.addEventListener('change', updatePreview);

    updatePreview();

    // AJAX Submission with loading indicator & notifications
    if (fetchForm) {
        fetchForm.addEventListener('submit', function (e) {
            e.preventDefault();

            var selectedTrucks = Array.from(truckSelect.selectedOptions).map(function (o) { return o.value; });
            if (selectedTrucks.length === 0) {
                alertBox.className = 'alert alert-warning';
                alertBox.innerHTML = '<i class="bx bx-error me-1"></i> Please select at least one truck.';
                return;
            }

            btnSubmit.disabled = true;
            btnSubmit.querySelector('i').className = 'bx bx-loader-alt bx-spin fs-5';
            fetchBtnText.textContent = 'Fetching from BlackBuck...';
            fetchSpinner.classList.remove('d-none');
            alertBox.className = 'd-none';

            var formData = {
                truck_numbers: selectedTrucks,
                from_time: fromInput.value,
                to_time: toInput.value
            };

            fetch(fetchForm.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': "{{ csrf_token() }}",
                    'Accept': 'application/json'
                },
                body: JSON.stringify(formData)
            })
            .then(function (res) { return res.json().then(function (d) { return { ok: res.ok, status: res.status, data: d }; }); })
            .then(function (result) {
                btnSubmit.disabled = false;
                btnSubmit.querySelector('i').className = 'bx bx-download fs-5';
                fetchBtnText.textContent = 'Fetch Transactions';
                fetchSpinner.classList.add('d-none');

                alertBox.classList.remove('d-none');

                if (result.ok && result.data.success) {
                    alertBox.className = 'alert alert-success alert-dismissible fade show';
                    alertBox.innerHTML = `
                        <div class="d-flex align-items-center">
                            <i class="bx bx-check-circle fs-3 me-2"></i>
                            <div>
                                <h6 class="alert-heading mb-1 fw-bold">Transactions Fetched Successfully!</h6>
                                <p class="mb-0 small">
                                    Received: <strong>${result.data.records_received || 0}</strong> records | 
                                    Saved to Database: <strong>${result.data.records_saved || 0}</strong> records.
                                    <a href="{{ route('admin.fastag.index') }}" class="alert-link ms-2">View Transactions &rarr;</a>
                                </p>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    `;
                } else {
                    var errorMsg = result.data.error || (result.data.errors ? Object.values(result.data.errors).flat().join(', ') : 'API request failed');
                    alertBox.className = 'alert alert-danger alert-dismissible fade show';
                    alertBox.innerHTML = `
                        <div class="d-flex align-items-center">
                            <i class="bx bx-error-circle fs-3 me-2"></i>
                            <div>
                                <h6 class="alert-heading mb-1 fw-bold">Fetch Failed</h6>
                                <p class="mb-0 small">${errorMsg}</p>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    `;
                }
            })
            .catch(function (err) {
                btnSubmit.disabled = false;
                btnSubmit.querySelector('i').className = 'bx bx-download fs-5';
                fetchBtnText.textContent = 'Fetch Transactions';
                fetchSpinner.classList.add('d-none');

                alertBox.classList.remove('d-none');
                alertBox.className = 'alert alert-danger alert-dismissible fade show';
                alertBox.innerHTML = `
                    <i class="bx bx-error-circle me-1"></i> Network error: ${err.message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                `;
            });
        });
    }
});
</script>
@endsection
