@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">
    <!-- Hero Header -->
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-receipt"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Generate Bill</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.transport.bulties.index') }}">Transport</a></li>
                            <li class="breadcrumb-item active">Generate Bill</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="button" class="btn btn-erp-orange" data-bs-toggle="modal" data-bs-target="#enterLrModal">
                    <i class="bx bx-list-plus me-1"></i> Enter / Paste LR Numbers
                </button>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="fuel-filter-card mb-3">
        <div class="card-body py-2 px-3">
            <form method="GET" action="{{ route('admin.transport.billing') }}" class="row g-2 align-items-end">
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="LR No, PO No, Consignor, Consignee..." value="{{ request('search') }}">
                </div>
                <div class="col-xl-2 col-lg-4 col-md-6">
                    <label class="form-label">Consignor</label>
                    <select name="consignor_id" class="form-select form-select-sm">
                        <option value="">All Consignors</option>
                        @foreach($consignors as $consignor)
                            <option value="{{ $consignor->id }}" {{ request('consignor_id') == $consignor->id ? 'selected' : '' }}>
                                {{ $consignor->name }} ({{ $consignor->phone }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-xl-2 col-lg-4 col-md-4">
                    <label class="form-label">From Date</label>
                    <input type="date" name="from_date" class="form-control form-control-sm" value="{{ request('from_date') }}">
                </div>
                <div class="col-xl-2 col-lg-4 col-md-4">
                    <label class="form-label">To Date</label>
                    <input type="date" name="to_date" class="form-control form-control-sm" value="{{ request('to_date') }}">
                </div>
                <div class="col-xl-1 col-lg-4 col-md-4">
                    <label class="form-label">Sort</label>
                    <select name="date_sort" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="latest" {{ request('date_sort', 'latest') == 'latest' ? 'selected' : '' }}>Latest</option>
                        <option value="oldest" {{ request('date_sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                    </select>
                </div>
                <div class="col-xl-2 col-lg-4 col-md-12 d-flex gap-2">
                    <button type="submit" class="btn btn-filter-apply flex-grow-1">
                        <i class="bx bx-filter-alt me-1"></i> Filter
                    </button>
                    @if(request()->filled('search') || request()->filled('consignor_id') || request()->filled('from_date') || request()->filled('to_date') || request('date_sort') === 'oldest')
                    <a href="{{ route('admin.transport.billing') }}" class="btn btn-outline-secondary btn-filter-reset px-2" title="Clear Filters">
                        <i class="bx bx-refresh"></i>
                    </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Selected Count Bar -->
    <div id="selectedBar" class="billing-selected-bar d-none mb-3">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="bx bx-check-circle fs-5 erp-sort-icon"></i>
                <span><strong id="selectedCount">0</strong> LR(s) selected across pages</span>
                <button type="button" id="clearSelectionBtn" class="btn btn-clear-sel btn-sm ms-2">
                    <i class="bx bx-x me-1"></i> Clear Selection
                </button>
            </div>
            <button id="generateBillBtn" class="btn btn-erp-orange btn-sm" disabled>
                <i class="bx bx-receipt me-1"></i> Generate Bill
            </button>
        </div>
    </div>

    <!-- Table -->
    <div class="fuel-tabs-card">
        <div class="card-body p-0">
            <div class="fuel-table-wrap">
                <table class="table table-hover align-middle fuel-table billing-table">
                    <thead>
                        <tr>
                            <th class="text-center th-checkbox-col"><input type="checkbox" class="form-check-input" id="selectAll"></th>
                            <th class="text-center th-actions-xs">Action</th>
                            <th>LR No</th>
                            <th>
                                <a href="{{ request()->fullUrlWithQuery(['date_sort' => request('date_sort') === 'oldest' ? 'latest' : 'oldest']) }}" class="text-white text-decoration-none d-inline-flex align-items-center gap-1">
                                    Date
                                    <i class="bx {{ request('date_sort') === 'oldest' ? 'bx-sort-up' : 'bx-sort-down' }} erp-sort-icon"></i>
                                </a>
                            </th>
                            <th>Consignor</th>
                            <th>Consignee</th>
                            <th>From → To</th>
                            <th>PO No</th>
                            <th class="text-end">Freight (₹)</th>
                            <th class="text-end">GST (₹)</th>
                            <th class="text-end">Other (₹)</th>
                            <th class="text-end">Total (₹)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bulties as $bulty)
                        <tr>
                            <td class="text-center"><input type="checkbox" class="form-check-input bulty-checkbox" value="{{ $bulty->id }}"></td>
                            <td class="text-center">
                                <a href="{{ route('admin.transport.bulties.show', $bulty->id) }}" class="btn btn-tbl-action btn-tbl-view" title="View">
                                    <i class="bx bx-show"></i>
                                </a>
                            </td>
                            <td class="fw-bold erp-pump-name">{{ $bulty->lr_no }}</td>
                            <td class="text-nowrap">{{ $bulty->lr_date->format('d M Y') }}</td>
                            <td class="billing-party-cell" title="{{ $bulty->consignor->name ?? '-' }}">{{ $bulty->consignor->name ?? '-' }}</td>
                            <td class="billing-party-cell" title="{{ $bulty->consignee->name ?? '-' }}">{{ $bulty->consignee->name ?? '-' }}</td>
                            <td class="text-nowrap">
                                {{ $bulty->originCity->name ?? '-' }}
                                <span class="billing-route-arrow"><i class="bx bx-chevron-right bx-xs"></i></span>
                                {{ $bulty->destinationCity->name ?? '-' }}
                            </td>
                            <td>{{ $bulty->bultyDetail->po_no ?? '-' }}</td>
                            <td class="text-end">₹{{ number_format($bulty->freight_charges, 2) }}</td>
                            <td class="text-end">₹{{ number_format($bulty->gst_amount, 2) }}</td>
                            <td class="text-end">₹{{ number_format($bulty->other_charges, 2) }}</td>
                            <td class="text-end fw-bold erp-pump-name">₹{{ number_format($bulty->total_amount, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="12" class="text-center py-4 text-muted">No unbilled LRs found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($bulties->hasPages())
        <div class="px-3 py-2 border-top bg-light">
            {{ $bulties->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Modal to Enter/Paste Multiple LR Numbers -->
<div class="modal fade" id="enterLrModal" tabindex="-1" aria-labelledby="enterLrModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="true" data-bs-focus="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg border-0 erp-modal-content">
            <div class="modal-header erp-modal-header">
                <div class="d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-2 erp-modal-icon">
                        <i class="bx bx-receipt fs-5"></i>
                    </span>
                    <h5 class="modal-title text-white fw-bold mb-0 erp-modal-title" id="enterLrModalLabel">Enter / Paste Multiple LR Numbers</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body erp-modal-body p-4">
                <p class="text-muted small mb-2">
                    Enter or paste multiple LR numbers below separated by commas, spaces, or new lines (e.g. paste 44 LR numbers from Excel or WhatsApp).
                </p>
                <div class="mb-3">
                    <textarea class="form-control font-monospace" id="pasteLrNumbersInput" rows="6" placeholder="LR-1001, LR-1002, LR-1003&#10;or one LR number per line..."></textarea>
                </div>
                <div id="matchLrStatus" class="d-none alert mb-0"></div>
            </div>
            <div class="modal-footer border-top bg-light px-4 py-3 justify-content-between">
                <div>
                    <span id="lrCountPill" class="badge bg-label-secondary">0 LR numbers entered</span>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-secondary erp-btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-filter-apply" id="validateLrsBtn">
                        <i class="bx bx-check-double me-1"></i> Check & Match LRs
                    </button>
                    <button type="button" class="btn btn-erp-orange" id="proceedWithLrsBtn" disabled>
                        <i class="bx bx-right-arrow-alt me-1"></i> Generate Bill
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    const STORAGE_KEY = 'selected_billing_lrs';
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.bulty-checkbox');
    const selectedBar = document.getElementById('selectedBar');
    const selectedCount = document.getElementById('selectedCount');
    const generateBtn = document.getElementById('generateBillBtn');
    const clearSelectionBtn = document.getElementById('clearSelectionBtn');

    function getSelectedIds() {
        try {
            const raw = sessionStorage.getItem(STORAGE_KEY);
            return raw ? JSON.parse(raw) : [];
        } catch (e) {
            return [];
        }
    }

    function saveSelectedIds(ids) {
        try {
            sessionStorage.setItem(STORAGE_KEY, JSON.stringify(ids));
        } catch (e) {}
    }

    function updateSelectedBar() {
        const ids = getSelectedIds();
        const count = ids.length;
        if (count > 0) {
            selectedBar.classList.remove('d-none');
            selectedCount.textContent = count;
            generateBtn.disabled = false;
        } else {
            selectedBar.classList.add('d-none');
            generateBtn.disabled = true;
        }
    }

    function syncUIFromStorage() {
        const ids = getSelectedIds();
        const idSet = new Set(ids.map(String));
        let allPageChecked = checkboxes.length > 0;

        checkboxes.forEach(cb => {
            if (idSet.has(String(cb.value))) {
                cb.checked = true;
            } else {
                cb.checked = false;
                allPageChecked = false;
            }
        });

        if (selectAll) {
            selectAll.checked = allPageChecked && checkboxes.length > 0;
        }

        updateSelectedBar();
    }

    selectAll?.addEventListener('change', function() {
        let ids = getSelectedIds();
        const isChecked = this.checked;

        checkboxes.forEach(cb => {
            cb.checked = isChecked;
            const val = String(cb.value);
            if (isChecked) {
                if (!ids.includes(val)) {
                    ids.push(val);
                }
            } else {
                ids = ids.filter(id => id !== val);
            }
        });

        saveSelectedIds(ids);
        updateSelectedBar();
    });

    checkboxes.forEach(cb => {
        cb.addEventListener('change', function() {
            let ids = getSelectedIds();
            const val = String(this.value);

            if (this.checked) {
                if (!ids.includes(val)) {
                    ids.push(val);
                }
            } else {
                ids = ids.filter(id => id !== val);
            }

            saveSelectedIds(ids);

            if (selectAll) {
                selectAll.checked = Array.from(checkboxes).every(c => c.checked) && checkboxes.length > 0;
            }

            updateSelectedBar();
        });
    });

    clearSelectionBtn?.addEventListener('click', function() {
        sessionStorage.removeItem(STORAGE_KEY);
        checkboxes.forEach(cb => cb.checked = false);
        if (selectAll) selectAll.checked = false;
        updateSelectedBar();
    });

    generateBtn?.addEventListener('click', function() {
        const ids = getSelectedIds();
        if (ids.length > 0) {
            window.location.href = '{{ route("admin.transport.billing.create") }}?ids=' + ids.join(',');
        }
    });

    // Enter / Paste Multiple LR Numbers Logic
    function getEnteredLrs() {
        const raw = document.getElementById('pasteLrNumbersInput')?.value || '';
        return raw.split(/[\s,\r\n\t]+/).map(s => s.trim()).filter(Boolean);
    }

    document.getElementById('pasteLrNumbersInput')?.addEventListener('input', function() {
        const lrs = getEnteredLrs();
        const pill = document.getElementById('lrCountPill');
        if (pill) {
            pill.textContent = `${lrs.length} LR number(s) entered`;
        }
    });

    const enterLrModalEl = document.getElementById('enterLrModal');
    if (enterLrModalEl) {
        enterLrModalEl.addEventListener('shown.bs.modal', function () {
            document.getElementById('pasteLrNumbersInput')?.focus();
        });
    }

    document.getElementById('validateLrsBtn')?.addEventListener('click', function() {
        const lrs = getEnteredLrs();
        if (lrs.length === 0) {
            alert('Please enter at least one LR number.');
            return;
        }

        const btn = $(this);
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Checking...');

        fetch('{{ route("admin.transport.billing.match-lrs") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ lr_numbers: lrs.join(',') })
        })
        .then(r => r.json())
        .then(data => {
            btn.prop('disabled', false).html('<i class="bx bx-check-double me-1"></i> Check & Match LRs');
            const statusDiv = $('#matchLrStatus');
            statusDiv.removeClass('d-none alert-success alert-warning alert-danger');

            if (data.matched_count > 0) {
                let msg = `<strong>Found ${data.matched_count} unbilled LR(s) matching in database.</strong>`;
                if (data.missing_count > 0) {
                    msg += `<div class="mt-1 small text-danger">${data.missing_count} LR(s) not found or already billed: ${data.missing_lr_nos.join(', ')}</div>`;
                    statusDiv.addClass('alert-warning');
                } else {
                    statusDiv.addClass('alert-success');
                }
                statusDiv.html(msg);

                $('#proceedWithLrsBtn').prop('disabled', false).data('matched-ids', data.matched_ids).data('matched-lrs', data.matched_lr_nos);

                // Merge into sessionStorage
                let currentIds = getSelectedIds();
                data.matched_ids.forEach(id => {
                    const sId = String(id);
                    if (!currentIds.includes(sId)) {
                        currentIds.push(sId);
                    }
                });
                saveSelectedIds(currentIds);
                syncUIFromStorage();
            } else {
                statusDiv.addClass('alert-danger').html(`<strong>No unbilled LRs found.</strong> All ${lrs.length} entered LR(s) are either not in the system or already billed.`);
                $('#proceedWithLrsBtn').prop('disabled', true);
            }
        })
        .catch(err => {
            btn.prop('disabled', false).html('<i class="bx bx-check-double me-1"></i> Check & Match LRs');
            alert('Error verifying LR numbers. Please try again.');
        });
    });

    document.getElementById('proceedWithLrsBtn')?.addEventListener('click', function() {
        const ids = $(this).data('matched-ids');
        const lrNos = $(this).data('matched-lrs');
        if (ids && ids.length > 0) {
            let url = '{{ route("admin.transport.billing.create") }}?ids=' + ids.join(',');
            if (lrNos && lrNos.length > 0) {
                url += '&lr_nos=' + encodeURIComponent(lrNos.join(','));
            }
            window.location.href = url;
        }
    });

    // Run on initial load
    document.addEventListener('DOMContentLoaded', syncUIFromStorage);
    syncUIFromStorage();
</script>
@endsection
