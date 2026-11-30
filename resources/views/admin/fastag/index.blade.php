@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">
    <!-- Hero Header -->
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-credit-card"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">FASTag Transactions</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.transport.trips.index') }}">Transport</a></li>
                            <li class="breadcrumb-item active">FASTag</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.fastag.reports') }}" class="btn btn-erp-glass-back">
                    <i class="bx bx-bar-chart me-1"></i> Reports
                </a>
                <button type="button" class="btn btn-erp-orange" data-bs-toggle="modal" data-bs-target="#syncModal">
                    <i class="bx bx-sync me-1"></i> Sync Transactions
                </button>
            </div>
        </div>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3" role="alert">
            <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show shadow-sm mb-3" role="alert">
            <i class="bx bx-alarm-exclamation me-1"></i> {{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-3" role="alert">
            <i class="bx bx-error-circle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Dashboard Summary Cards -->
    <div class="row g-2 mb-3">
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-featured">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Total Transactions</div>
                        <div class="kpi-val">{{ number_format($totalTransactions) }}</div>
                        <p class="kpi-sub">Recorded toll events</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-orange"><i class="bx bx-receipt"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-danger">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Total Toll Expenses</div>
                        <div class="kpi-val kpi-val-danger">₹{{ number_format($totalTollExpenses, 2) }}</div>
                        <p class="kpi-sub">Total debit amount</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-danger"><i class="bx bx-rupee"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-amber">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Today's Toll</div>
                        <div class="kpi-val kpi-val-amber">₹{{ number_format($todayTollExpenses, 2) }}</div>
                        <p class="kpi-sub">Debited today</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-amber"><i class="bx bx-time"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">FASTag Active Trucks</div>
                        <div class="kpi-val kpi-val-emerald">{{ $fastagVehiclesCount }} / {{ $registeredVehiclesCount }}</div>
                        <p class="kpi-sub text-truncate" title="{{ $lastSync ? $lastSync->completed_at?->format('M d, Y h:i A') : 'No sync recorded' }}">
                            Last Sync: {{ $lastSync ? $lastSync->completed_at?->diffForHumans() : 'Never' }}
                        </p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-emerald"><i class="bx bx-check-shield"></i></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Card -->
    <div class="fuel-filter-card mb-3">
        <div class="card-body py-2 px-3">
            <form method="GET" action="{{ route('admin.fastag.index') }}" class="row g-2 align-items-end">
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label">Vehicle Number</label>
                    <input type="text" name="vehicle_number" value="{{ request('vehicle_number') }}" class="form-control form-control-sm text-uppercase" placeholder="e.g. RJ09GA1234">
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <label class="form-label">From Date &amp; Time</label>
                    <input type="datetime-local" name="from_date" value="{{ preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) request('from_date')) ? request('from_date') . 'T00:00' : request('from_date') }}" class="form-control form-control-sm">
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <label class="form-label">To Date &amp; Time</label>
                    <input type="datetime-local" name="to_date" value="{{ preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) request('to_date')) ? request('to_date') . 'T23:59' : request('to_date') }}" class="form-control form-control-sm">
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">All Statuses</option>
                        <option value="SUCCESS" {{ request('status') === 'SUCCESS' ? 'selected' : '' }}>SUCCESS</option>
                        <option value="FAILED" {{ request('status') === 'FAILED' ? 'selected' : '' }}>FAILED</option>
                        <option value="PENDING" {{ request('status') === 'PENDING' ? 'selected' : '' }}>PENDING</option>
                        <option value="DISPUTED" {{ request('status') === 'DISPUTED' ? 'selected' : '' }}>DISPUTED</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-select form-select-sm">
                        <option value="">All Types</option>
                        <option value="DEBIT" {{ request('type') === 'DEBIT' ? 'selected' : '' }}>DEBIT</option>
                        <option value="CREDIT" {{ request('type') === 'CREDIT' ? 'selected' : '' }}>CREDIT</option>
                        <option value="REFUND" {{ request('type') === 'REFUND' ? 'selected' : '' }}>REFUND</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <label class="form-label">Toll Plaza</label>
                    <input type="text" name="plaza" value="{{ request('plaza') }}" class="form-control form-control-sm" placeholder="Search toll plaza...">
                </div>
                <div class="col-12 d-flex justify-content-end gap-2 pt-1">
                    @if(request()->anyFilled(['vehicle_number', 'from_date', 'to_date', 'status', 'plaza', 'type']))
                        <a href="{{ route('admin.fastag.index') }}" class="btn btn-outline-secondary btn-filter-reset px-3">
                            <i class="bx bx-reset me-1"></i> Clear Filters
                        </a>
                    @endif
                    <button type="submit" class="btn btn-filter-apply px-4">
                        <i class="bx bx-search me-1"></i> Apply Filters
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="fuel-tabs-card">
        <div class="billing-card-subheader d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold erp-pump-name"><i class="bx bx-list-ul me-1"></i> FASTag Toll Transactions</h6>
            <small class="text-muted fw-semibold">Showing {{ $transactions->firstItem() ?? 0 }} to {{ $transactions->lastItem() ?? 0 }} of {{ $transactions->total() }}</small>
        </div>
        <div class="card-body p-0">
            <div class="fuel-table-wrap text-nowrap">
                <table class="table table-hover align-middle fuel-table billing-create-table mb-0">
                    <thead>
                        <tr>
                            <th>Transaction ID</th>
                            <th>Vehicle Number</th>
                            <th>Toll Plaza</th>
                            <th class="text-end">Amount</th>
                            <th>Date &amp; Time</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th class="text-center th-actions-xs">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $txn)
                            <tr>
                                <td>
                                    <span class="font-monospace fw-semibold erp-pump-name" title="{{ $txn->transaction_id }}">
                                        {{ Str::limit($txn->transaction_id, 16) }}
                                    </span>
                                    @if($txn->tag_id)
                                        <br><small class="font-monospace inv-sub-no">Tag: {{ $txn->tag_id }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="billing-lr-pill font-monospace">{{ $txn->vehicle_number }}</span>
                                    @if($txn->vehicle)
                                        <br><small class="inv-sub-no">{{ $txn->vehicle->make_model ?: $txn->vehicle->vehicle_type }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="fw-semibold">{{ $txn->toll_plaza_name ?: 'N/A' }}</span>
                                    @if($txn->lane_code)
                                        <br><small class="inv-sub-no">Lane: {{ $txn->lane_code }}</small>
                                    @endif
                                </td>
                                <td class="text-end">
                                    @php $isCredit = in_array($txn->transaction_type, ['CREDIT', 'REFUND'], true); @endphp
                                    <span class="fw-bold font-monospace {{ $isCredit ? 'text-success' : 'text-danger' }}">
                                        {{ $isCredit ? '+' : '-' }}₹{{ number_format($txn->amount, 2) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="text-nowrap">{{ $txn->transaction_date->format('M d, Y') }}</span>
                                    <br><small class="font-monospace inv-sub-no">{{ $txn->transaction_date->format('h:i:s A') }}</small>
                                </td>
                                <td>
                                    @if($txn->transaction_type === 'DEBIT')
                                        <span class="badge bg-label-danger">DEBIT</span>
                                    @elseif($txn->transaction_type === 'REFUND')
                                        <span class="badge bg-label-success">REFUND</span>
                                    @else
                                        <span class="badge bg-label-info">{{ $txn->transaction_type }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($txn->transaction_status === 'SUCCESS')
                                        <span class="badge bg-label-success"><i class="bx bx-check-circle me-1"></i>SUCCESS</span>
                                    @elseif($txn->transaction_status === 'FAILED')
                                        <span class="badge bg-label-danger"><i class="bx bx-x-circle me-1"></i>FAILED</span>
                                    @elseif($txn->transaction_status === 'PENDING')
                                        <span class="badge bg-label-warning"><i class="bx bx-time me-1"></i>PENDING</span>
                                    @else
                                        <span class="badge bg-label-secondary">{{ $txn->transaction_status }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-tbl-action btn-tbl-view btn-view-txn" data-id="{{ $txn->id }}" title="View Full Payload &amp; Details">
                                        <i class="bx bx-show"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bx bx-receipt inv-empty-icon"></i>
                                    <h6>No FASTag transactions found</h6>
                                    <p class="small text-muted mb-3">Sync transactions from BlackBuck API or adjust your search filters.</p>
                                    <button type="button" class="btn btn-erp-orange btn-sm" data-bs-toggle="modal" data-bs-target="#syncModal">
                                        <i class="bx bx-sync me-1"></i> Sync Transactions Now
                                    </button>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($transactions->hasPages())
            <div class="px-3 py-2 border-top bg-light d-flex justify-content-end">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Sync Transactions Modal -->
<div class="modal fade" id="syncModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg erp-modal-content">
            <form id="syncForm" method="POST" action="{{ route('admin.fastag.sync') }}">
                @csrf
                <div class="modal-header erp-modal-header">
                    <h5 class="modal-title text-white fw-bold erp-modal-title d-flex align-items-center gap-2">
                        <i class="bx bx-sync erp-sort-icon fs-4"></i>
                        <span>Sync FASTag Transactions</span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body erp-modal-body p-4">
                    <p class="text-muted small">
                        Fetch real-time FASTag toll deductions from BlackBuck API and update the local database.
                    </p>

                    <!-- Scope selection -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Synchronization Scope</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="sync_scope" id="scopeSingle" value="single" checked>
                                <label class="form-check-label" for="scopeSingle">Single Truck</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="sync_scope" id="scopeAll" value="all">
                                <label class="form-check-label" for="scopeAll">All Registered Trucks</label>
                            </div>
                        </div>
                    </div>

                    <!-- Single vehicle picker -->
                    <div class="mb-3" id="vehiclePickerGroup">
                        <label class="form-label fw-semibold">Select Vehicle <span class="text-danger">*</span></label>
                        <select name="vehicle_number" id="vehicleSelect" class="form-select" required>
                            <option value="">-- Choose Truck / Vehicle ({{ count($vehicles) }} Registered) --</option>
                            @foreach($vehicles as $veh)
                                <option value="{{ $veh->vehicle_number }}">{{ $veh->vehicle_number }} &nbsp;—&nbsp; {{ $veh->make_model ?: ($veh->vehicle_type ?: 'Truck') }}</option>
                            @endforeach
                        </select>
                        <div class="mt-2">
                            <label class="form-label small text-muted mb-1"><i class="bx bx-search"></i> Quick search or enter manual truck number:</label>
                            <input type="text" id="manualVehicleInput" class="form-control form-control-sm text-uppercase font-monospace" placeholder="Type truck number (e.g. RJ19GJ3506)...">
                        </div>
                    </div>

                    <!-- Date range -->
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">From Date</label>
                            <input type="date" name="from_date" class="form-control" min="{{ \Carbon\Carbon::now()->subDays(30)->format('Y-m-d') }}" max="{{ \Carbon\Carbon::now()->format('Y-m-d') }}" value="{{ \Carbon\Carbon::now()->subDays(3)->format('Y-m-d') }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">To Date</label>
                            <input type="date" name="to_date" class="form-control" min="{{ \Carbon\Carbon::now()->subDays(30)->format('Y-m-d') }}" max="{{ \Carbon\Carbon::now()->format('Y-m-d') }}" value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}">
                        </div>
                        <div class="col-12">
                            <span class="text-muted small"><i class="bx bx-time-five"></i> BlackBuck API provides transactions up to the last 30 days.</span>
                        </div>
                    </div>

                    <div class="alert alert-light border small text-muted mb-0">
                        <i class="bx bx-info-circle me-1"></i> Transactions are deduplicated automatically based on the BlackBuck Transaction ID.
                    </div>
                </div>
                <div class="modal-footer border-top bg-light px-4 py-3 d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary erp-btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="btnSubmitSync" class="btn btn-erp-orange d-inline-flex align-items-center gap-2">
                        <i class="bx bx-sync"></i>
                        <span id="syncBtnText">Start Synchronization</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Transaction Details Modal -->
<div class="modal fade" id="txnDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg erp-modal-content">
            <div class="modal-header erp-modal-header">
                <h5 class="modal-title text-white fw-bold erp-modal-title d-flex align-items-center gap-2">
                    <i class="bx bx-detail erp-sort-icon fs-4"></i>
                    <span>FASTag Transaction Details</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="txnModalBody">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var scopeSingle = document.getElementById('scopeSingle');
    var scopeAll = document.getElementById('scopeAll');
    var vehiclePickerGroup = document.getElementById('vehiclePickerGroup');
    var syncForm = document.getElementById('syncForm');
    var vehicleSelect = document.getElementById('vehicleSelect');
    var manualVehicleInput = document.getElementById('manualVehicleInput');
    var btnSubmitSync = document.getElementById('btnSubmitSync');
    var syncBtnText = document.getElementById('syncBtnText');

    function toggleScope() {
        if (scopeAll.checked) {
            vehiclePickerGroup.style.display = 'none';
            syncForm.action = "{{ route('admin.fastag.sync-all') }}";
            vehicleSelect.removeAttribute('required');
        } else {
            vehiclePickerGroup.style.display = 'block';
            syncForm.action = "{{ route('admin.fastag.sync') }}";
            vehicleSelect.setAttribute('required', 'required');
        }
    }

    if (scopeSingle && scopeAll) {
        scopeSingle.addEventListener('change', toggleScope);
        scopeAll.addEventListener('change', toggleScope);
    }

    // Live quick filter & manual vehicle support
    if (manualVehicleInput && vehicleSelect) {
        var originalOptions = Array.from(vehicleSelect.options).map(function(opt) {
            return { value: opt.value, text: opt.text };
        });

        manualVehicleInput.addEventListener('input', function () {
            var search = this.value.trim().toUpperCase();
            vehicleSelect.innerHTML = '';

            var defaultOpt = document.createElement('option');
            defaultOpt.value = '';
            defaultOpt.text = search ? '-- Filtered Results (' + search + ') --' : '-- Choose Truck / Vehicle (' + (originalOptions.length - 1) + ' Registered) --';
            vehicleSelect.appendChild(defaultOpt);

            var matches = [];
            if (search) {
                matches = originalOptions.filter(function(o) {
                    return o.value && (o.value.toUpperCase().indexOf(search) !== -1 || o.text.toUpperCase().indexOf(search) !== -1);
                });
            } else {
                matches = originalOptions.filter(function(o) { return o.value !== ''; });
            }

            matches.forEach(function(o) {
                var opt = document.createElement('option');
                opt.value = o.value;
                opt.text = o.text;
                vehicleSelect.appendChild(opt);
            });

            if (search && matches.length === 0) {
                var manualOpt = document.createElement('option');
                manualOpt.value = search;
                manualOpt.text = search + ' (Manual Entry)';
                manualOpt.selected = true;
                vehicleSelect.appendChild(manualOpt);
            } else if (matches.length === 1) {
                vehicleSelect.options[1].selected = true;
            }
        });

        vehicleSelect.addEventListener('change', function () {
            if (this.value) {
                manualVehicleInput.value = this.value;
            }
        });
    }

    if (syncForm) {
        syncForm.addEventListener('submit', function () {
            btnSubmitSync.disabled = true;
            btnSubmitSync.querySelector('i').className = 'bx bx-loader-alt bx-spin';
            syncBtnText.textContent = 'Synchronizing with BlackBuck...';
        });
    }

    // Modal details viewer
    var detailButtons = document.querySelectorAll('.btn-view-txn');
    var txnModal = new bootstrap.Modal(document.getElementById('txnDetailModal'));
    var txnModalBody = document.getElementById('txnModalBody');

    detailButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var id = this.getAttribute('data-id');
            txnModalBody.innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary" role="status"></div></div>';
            txnModal.show();

            fetch("{{ url('admin/fastag') }}/" + id, {
                headers: { 'Accept': 'application/json' }
            })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data.success && data.data) {
                    var t = data.data;
                    var rawJson = JSON.stringify(t.raw_response, null, 2);
                    txnModalBody.innerHTML = `
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="text-muted small d-block">Transaction ID</label>
                                <strong class="font-monospace">${t.transaction_id || 'N/A'}</strong>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small d-block">Vehicle Number</label>
                                <span class="badge bg-label-dark font-monospace fw-bold fs-6">${t.vehicle_number || 'N/A'}</span>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small d-block">Toll Plaza Name</label>
                                <strong>${t.toll_plaza_name || 'N/A'}</strong>
                            </div>
                            <div class="col-md-3">
                                <label class="text-muted small d-block">Lane / Plaza Code</label>
                                <span>${t.lane_code || '-'} / ${t.plaza_code || '-'}</span>
                            </div>
                            <div class="col-md-3">
                                <label class="text-muted small d-block">Tag ID</label>
                                <span class="font-monospace">${t.tag_id || 'N/A'}</span>
                            </div>
                            <div class="col-md-4">
                                <label class="text-muted small d-block">Amount</label>
                                <h5 class="${['CREDIT', 'REFUND'].includes(t.transaction_type) ? 'text-success' : 'text-danger'} font-monospace mb-0">${['CREDIT', 'REFUND'].includes(t.transaction_type) ? '+' : '-'}₹${parseFloat(t.amount).toFixed(2)}</h5>
                            </div>
                            <div class="col-md-4">
                                <label class="text-muted small d-block">Transaction Time</label>
                                <span>${new Date(t.transaction_date).toLocaleString()}</span>
                            </div>
                            <div class="col-md-4">
                                <label class="text-muted small d-block">Status / Type</label>
                                <span class="badge bg-label-success">${t.transaction_status}</span>
                                <span class="badge bg-label-primary">${t.transaction_type}</span>
                            </div>
                        </div>
                        <h6 class="border-top pt-3 mb-2 font-monospace small">Raw Provider JSON Payload</h6>
                        <pre class="bg-light p-3 rounded small text-dark" style="max-height: 280px; overflow-y: auto;"><code>${rawJson || 'No raw payload'}</code></pre>
                    `;
                } else {
                    txnModalBody.innerHTML = '<div class="alert alert-danger">Failed to load transaction details.</div>';
                }
            })
            .catch(function (err) {
                txnModalBody.innerHTML = '<div class="alert alert-danger">Error: ' + err.message + '</div>';
            });
        });
    });
});
</script>
@endsection
