@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">
    <!-- Hero Header -->
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-history"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Bill Receiving History</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.reports.sales-ledger') }}">Sales Ledger</a></li>
                            <li class="breadcrumb-item active">History</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.reports.tds-report') }}" class="btn btn-erp-glass-back">
                    <i class="bx bx-receipt me-1"></i> TDS Report
                </a>
                <a href="{{ route('admin.reports.sales-ledger') }}" class="btn btn-erp-orange">
                    <i class="bx bx-arrow-back me-1"></i> Back to Sales Ledger
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible shadow-sm mb-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Page Summary KPI Strip -->
    <div class="row g-2 mb-3">
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-featured">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Page Receiving Amt</div>
                        <div class="kpi-val">₹{{ number_format($receivings->sum('receiving_amount'), 2) }}</div>
                        <p class="kpi-sub">{{ $receivings->total() }} record(s)</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-orange"><i class="bx bx-rupee"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Receiving GST</div>
                        <div class="kpi-val kpi-val-emerald">₹{{ number_format($receivings->sum('receiving_gst'), 2) }}</div>
                        <p class="kpi-sub">Current page GST</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-emerald"><i class="bx bx-calculator"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-amber">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Page TDS</div>
                        <div class="kpi-val kpi-val-amber">₹{{ number_format($receivings->sum('tds'), 2) }}</div>
                        <p class="kpi-sub">Tax deducted</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-amber"><i class="bx bx-receipt"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-danger">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Page Deduction</div>
                        <div class="kpi-val kpi-val-danger">₹{{ number_format($receivings->sum('deduction'), 2) }}</div>
                        <p class="kpi-sub">Other deductions</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-danger"><i class="bx bx-minus-circle"></i></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="fuel-filter-card mb-3">
        <div class="card-body py-2 px-3">
            <form method="GET" action="{{ route('admin.reports.sales-ledger.history') }}" class="row g-2 align-items-end">
                @if(auth()->user()->isSuperAdmin())
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <label class="form-label">Company</label>
                    <select name="company_id" class="form-select form-select-sm">
                        <option value="all">All Companies</option>
                        @foreach($companies as $company)
                        <option value="{{ $company->id }}" {{ request('company_id') == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <label class="form-label">Branch</label>
                    <select name="branch_id" class="form-select form-select-sm">
                        <option value="">All Branches</option>
                        @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <label class="form-label">Consigner</label>
                    <select name="consignor_id" class="form-select form-select-sm">
                        <option value="">All Consigners</option>
                        @foreach($consignors as $consignor)
                        <option value="{{ $consignor->id }}" {{ request('consignor_id') == $consignor->id ? 'selected' : '' }}>{{ $consignor->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <label class="form-label">Bill Number</label>
                    <input type="text" name="bill_number" class="form-control form-control-sm" value="{{ request('bill_number') }}" placeholder="Search by Bill No">
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <label class="form-label">Date From</label>
                    <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <label class="form-label">Date To</label>
                    <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
                </div>
                <div class="col-lg-6 col-md-12 d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.reports.sales-ledger.history') }}" class="btn btn-outline-secondary btn-filter-reset px-3">
                        <i class="bx bx-refresh me-1"></i> Reset
                    </a>
                    <button type="submit" class="btn btn-filter-apply px-4">
                        <i class="bx bx-search me-1"></i> Search
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table Card -->
    <div class="fuel-tabs-card">
        <div class="card-body p-0">
            <div class="fuel-table-wrap text-nowrap">
                <table class="table table-hover align-middle fuel-table billing-create-table mb-0">
                    <thead>
                        <tr>
                            @if(auth()->user()->can('edit sales ledger') || auth()->user()->isSuperAdmin())
                            <th class="text-center th-actions-sm">Action</th>
                            @endif
                            <th>Date</th>
                            <th>Bill Number</th>
                            <th>Bill To</th>
                            <th>Company</th>
                            <th>Branch</th>
                            <th class="text-end">Receiving Amt</th>
                            <th class="text-end">Receiving GST</th>
                            <th class="text-end">TDS</th>
                            <th class="text-end">Deduction</th>
                            <th>Deduction Reason</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($receivings as $receiving)
                            @php
                                $billNo = !empty($receiving->invoice?->bill_number) ? $receiving->invoice?->bill_number : ($receiving->invoice?->invoice_no ?? ('#'.$receiving->invoice_id));
                            @endphp
                            <tr>
                                @if(auth()->user()->can('edit sales ledger') || auth()->user()->isSuperAdmin())
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <button type="button" class="btn btn-tbl-action btn-tbl-edit btn-edit-receiving" data-id="{{ $receiving->id }}" title="Edit Receive Amount">
                                            <i class="bx bx-edit"></i>
                                        </button>
                                        <form action="{{ route('admin.reports.sales-ledger.delete-receiving', $receiving->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this receiving entry? This will automatically recalculate the bill totals.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-tbl-action btn-tbl-del" title="Delete Receiving">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                @endif
                                <td class="text-nowrap">{{ $receiving->date?->format('d-m-Y') }}</td>
                                <td class="text-nowrap"><span class="billing-lr-pill">{{ $billNo }}</span></td>
                                <td class="billing-party-cell" title="{{ $receiving->invoice?->consignor_name }}">{{ $receiving->invoice?->consignor_name }}</td>
                                <td>{{ $receiving->company?->name ?? 'N/A' }}</td>
                                <td>{{ $receiving->branch?->name ?? 'N/A' }}</td>
                                <td class="text-end text-success fw-bold">₹{{ number_format($receiving->receiving_amount, 2) }}</td>
                                <td class="text-end text-success fw-semibold">₹{{ number_format($receiving->receiving_gst, 2) }}</td>
                                <td class="text-end text-danger fw-semibold">₹{{ number_format($receiving->tds, 2) }}</td>
                                <td class="text-end text-danger">₹{{ number_format($receiving->deduction, 2) }}</td>
                                <td>{{ $receiving->deduction_reason ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ (auth()->user()->can('edit sales ledger') || auth()->user()->isSuperAdmin()) ? 11 : 10 }}" class="text-center py-4 text-muted">No receiving history found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($receivings->hasPages())
        <div class="px-3 py-2 border-top bg-light d-flex justify-content-end">
            {{ $receivings->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>

@if(auth()->user()->can('edit sales ledger') || auth()->user()->isSuperAdmin())
<!-- Edit Receiving Modal -->
<div class="modal fade" id="editReceivingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <form id="editReceivingForm" action="" method="POST" class="w-100">
            @csrf
            @method('PUT')
            <div class="modal-content border-0 shadow-lg erp-modal-content">
                <div class="modal-header erp-modal-header">
                    <h5 class="modal-title text-white fw-bold erp-modal-title"><i class="bx bx-edit me-1 erp-sort-icon"></i> Edit Receive Amount</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body erp-modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Date <span class="text-danger">*</span></label>
                            <input type="date" name="date" id="edit_date" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Bill Number</label>
                            <input type="text" id="edit_bill_number" class="form-control bg-light" readonly>
                        </div>
                        
                        <!-- Auto Filled Fields -->
                        <div class="col-md-12">
                            <label class="form-label">Bill To</label>
                            <input type="text" id="edit_bill_to" class="form-control bg-light" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Company</label>
                            <input type="text" id="edit_company" class="form-control bg-light" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Branch</label>
                            <input type="text" id="edit_branch" class="form-control bg-light" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Net Payable Amount (₹)</label>
                            <input type="text" id="edit_net_payable" class="form-control bg-light fw-bold" readonly value="0.00">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Outstanding (₹)</label>
                            <input type="text" id="edit_outstanding" class="form-control bg-light fw-bold" readonly value="0.00">
                        </div>
                        
                        <!-- Amount Inputs -->
                        <div class="col-md-6">
                            <label class="form-label">Receiving Amount (₹)</label>
                            <input type="number" step="0.01" name="receiving_amount" id="edit_receiving_amount" class="form-control" value="0.00">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Receiving GST (₹)</label>
                            <input type="number" step="0.01" name="receiving_gst" id="edit_receiving_gst" class="form-control" value="0.00">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">TDS (%)</label>
                            <input type="number" step="0.01" id="edit_tds_percentage" class="form-control" value="1.00" placeholder="1.00">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">TDS Amount (₹)</label>
                            <input type="number" step="0.01" name="tds" id="edit_auto_tds" class="form-control" value="0.00" placeholder="0.00">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Deduction (₹)</label>
                            <input type="number" step="0.01" name="deduction" id="edit_modal_deduction" class="form-control" value="0.00">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Deduction Reason</label>
                            <input type="text" name="deduction_reason" id="edit_deduction_reason" class="form-control" placeholder="Enter reason if deduction applied">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light px-4 py-3 d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary erp-btn-cancel" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-erp-orange"><i class="bx bx-save me-1"></i> Update Entry</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@if(auth()->user()->can('edit sales ledger') || auth()->user()->isSuperAdmin())
@section('script')
<script>
    $(document).ready(function() {
        var editGrossBaseAmount = 0;

        function calculateEditTdsFromPercentage() {
            var deduction = parseFloat($('#edit_modal_deduction').val()) || 0;
            var baseAmount = editGrossBaseAmount - deduction;
            if (baseAmount < 0) baseAmount = 0;

            var percentage = parseFloat($('#edit_tds_percentage').val()) || 0;
            var tdsAmount = (baseAmount * percentage) / 100;
            $('#edit_auto_tds').val(tdsAmount.toFixed(2));
        }

        function calculateEditPercentageFromTds() {
            var deduction = parseFloat($('#edit_modal_deduction').val()) || 0;
            var baseAmount = editGrossBaseAmount - deduction;
            var tdsAmount = parseFloat($('#edit_auto_tds').val()) || 0;

            if (baseAmount > 0) {
                var percentage = (tdsAmount / baseAmount) * 100;
                $('#edit_tds_percentage').val(percentage.toFixed(2));
            }
        }

        $(document).on('click', '.btn-edit-receiving', function() {
            var receivingId = $(this).data('id');
            if (!receivingId) return;

            $.ajax({
                url: "{{ url('admin/reports/sales-ledger/receiving') }}/" + receivingId,
                type: "GET",
                success: function(response) {
                    if (response.success) {
                        var d = response.data;
                        $('#editReceivingForm').attr('action', "{{ url('admin/reports/sales-ledger/receiving') }}/" + receivingId);
                        $('#edit_date').val(d.date);
                        $('#edit_bill_number').val(d.bill_number);
                        $('#edit_bill_to').val(d.bill_to);
                        $('#edit_company').val(d.company_name);
                        $('#edit_branch').val(d.branch_name);
                        $('#edit_net_payable').val('₹ ' + parseFloat(d.net_payable_amount).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                        $('#edit_outstanding').val('₹ ' + parseFloat(d.outstanding_amount).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                        
                        $('#edit_receiving_amount').val(parseFloat(d.receiving_amount).toFixed(2));
                        $('#edit_receiving_gst').val(parseFloat(d.receiving_gst).toFixed(2));
                        $('#edit_auto_tds').val(parseFloat(d.tds).toFixed(2));
                        $('#edit_modal_deduction').val(parseFloat(d.deduction).toFixed(2));
                        $('#edit_deduction_reason').val(d.deduction_reason);

                        editGrossBaseAmount = parseFloat(d.gross_base_amount) || 0;
                        calculateEditPercentageFromTds();

                        $('#editReceivingModal').modal('show');
                    } else {
                        alert(response.message || 'Failed to fetch receiving details.');
                    }
                },
                error: function() {
                    alert('Error fetching receiving details.');
                }
            });
        });

        $(document).on('input change', '#edit_tds_percentage', function() {
            calculateEditTdsFromPercentage();
        });

        $(document).on('input change', '#edit_auto_tds', function() {
            calculateEditPercentageFromTds();
        });

        $(document).on('input change', '#edit_modal_deduction', function() {
            calculateEditTdsFromPercentage();
        });
    });
</script>
@endsection
@endif
