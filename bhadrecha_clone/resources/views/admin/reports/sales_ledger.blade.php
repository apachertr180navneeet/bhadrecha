@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">
    <!-- Hero Header -->
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-book-open"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Sales Ledger &amp; Outstanding Report</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="#">Reports</a></li>
                            <li class="breadcrumb-item active">Sales Ledger</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.reports.sales-ledger.history') }}" class="btn btn-erp-glass-back">
                    <i class="bx bx-history me-1"></i> Receiving History
                </a>
                <a href="{{ route('admin.reports.tds-report') }}" class="btn btn-erp-glass-back">
                    <i class="bx bx-receipt me-1"></i> TDS Report
                </a>
                <div class="btn-group">
                    <button type="button" class="btn btn-erp-export dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bx bx-spreadsheet me-1"></i> Export Excel
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.reports.sales-ledger.export-excel', array_merge(request()->all(), ['export_type' => 'detailed'])) }}">
                                <i class="bx bx-list-ul me-1 text-primary"></i> Detailed Ledger Export
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.reports.sales-ledger.export-excel', array_merge(request()->all(), ['export_type' => 'branch_overview'])) }}">
                                <i class="bx bx-buildings me-1 text-success"></i> Branch Overview Export
                            </a>
                        </li>
                    </ul>
                </div>
                @if(auth()->user()->can('edit sales ledger') || auth()->user()->isSuperAdmin())
                <button type="button" class="btn btn-erp-orange" data-bs-toggle="modal" data-bs-target="#receiveAmountModal">
                    <i class="bx bx-rupee me-1"></i> Receive Amount
                </button>
                @endif
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible shadow-sm mb-3" role="alert">
            <div class="d-flex align-items-center">
                <i class="bx bx-check-circle fs-4 me-2"></i>
                <div>{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible shadow-sm mb-3" role="alert">
            <div class="d-flex align-items-center">
                <i class="bx bx-error-circle fs-4 me-2"></i>
                <div>{{ session('error') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible shadow-sm mb-3" role="alert">
            <div class="d-flex align-items-center">
                <i class="bx bx-error-circle fs-4 me-2"></i>
                <div>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Summary Metrics Cards -->
    <div class="row g-2 mb-3">
        <div class="col-xl col-md-4 col-sm-6 col-12">
            <div class="erp-kpi-card kpi-featured">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Total Receivable</div>
                        <div class="kpi-val">₹{{ number_format($totalReceivableAll ?? 0, 2) }}</div>
                        <p class="kpi-sub">Net Payable Amount</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-orange"><i class="bx bx-money"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl col-md-4 col-sm-6 col-12">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Base Amount</div>
                        <div class="kpi-val kpi-val-emerald">₹{{ number_format($totalAmountWithoutGstAll ?? 0, 2) }}</div>
                        <p class="kpi-sub">w/o GST</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-emerald"><i class="bx bx-calculator"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl col-md-4 col-sm-6 col-12">
            <div class="erp-kpi-card kpi-amber">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Total GST</div>
                        <div class="kpi-val kpi-val-amber">₹{{ number_format($totalGstAll ?? 0, 2) }}</div>
                        <p class="kpi-sub">GST Charged</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-amber"><i class="bx bx-receipt"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl col-md-6 col-sm-6 col-12">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Total Received</div>
                        <div class="kpi-val kpi-val-emerald">₹{{ number_format($totalReceivedAll ?? 0, 2) }}</div>
                        <p class="kpi-sub">Recv. Amt + GST</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-emerald"><i class="bx bx-check-double"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl col-md-6 col-sm-12 col-12">
            @php $netOut = $netOutstandingAll ?? 0.0; @endphp
            <div class="erp-kpi-card {{ $netOut > 0 ? 'kpi-danger' : 'kpi-emerald' }}">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Net Outstanding</div>
                        <div class="kpi-val {{ $netOut > 0 ? 'kpi-val-danger' : 'kpi-val-emerald' }}">₹{{ number_format($netOut, 2) }}</div>
                        <p class="kpi-sub">Pending from Customers</p>
                    </div>
                    <span class="kpi-icon-box {{ $netOut > 0 ? 'kpi-icon-danger' : 'kpi-icon-emerald' }}"><i class="bx bx-wallet"></i></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Section (Collapsible) -->
    <div class="fuel-filter-card mb-3">
        <div class="billing-card-subheader d-flex justify-content-between align-items-center">
            <button type="button" class="billing-collapse-btn" data-bs-toggle="collapse" data-bs-target="#collapseSalesFilter" aria-expanded="true" aria-controls="collapseSalesFilter">
                <span class="billing-sec-title"><i class="bx bx-filter-alt me-1"></i> Filter Records</span>
                <i class="bx bx-chevron-down fs-5"></i>
            </button>
        </div>
        <div class="collapse show" id="collapseSalesFilter">
            <div class="card-body py-2 px-3">
                <form method="GET" action="{{ route('admin.reports.sales-ledger') }}" class="row g-2 align-items-end" id="salesLedgerFilterForm">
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
                        <input type="text" name="bill_number" class="form-control form-control-sm" value="{{ request('bill_number') }}" placeholder="Search Bill No or Case ID">
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <label class="form-label">E-Invoice / EE-Invoice</label>
                        <input type="text" name="e_invoice_no" class="form-control form-control-sm" value="{{ request('e_invoice_no') }}" placeholder="Search E-Invoice or EE-Invoice">
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <label class="form-label">Case ID / Number</label>
                        <input type="text" name="case_id" class="form-control form-control-sm" value="{{ request('case_id') }}" placeholder="Search Case ID">
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <label class="form-label">Bill To</label>
                        <input type="text" name="bill_to" class="form-control form-control-sm" value="{{ request('bill_to') }}" placeholder="Search Bill To">
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="">All</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6">
                        <label class="form-label">Receiving Amt</label>
                        <select name="receiving_amount_status" class="form-select form-select-sm">
                            <option value="">All</option>
                            <option value="paid" {{ request('receiving_amount_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="unpaid" {{ request('receiving_amount_status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6">
                        <label class="form-label">Receiving GST</label>
                        <select name="receiving_gst_status" class="form-select form-select-sm">
                            <option value="">All</option>
                            <option value="paid" {{ request('receiving_gst_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="unpaid" {{ request('receiving_gst_status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6">
                        <label class="form-label">From Date</label>
                        <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6">
                        <label class="form-label">To Date</label>
                        <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6">
                        <label class="form-label">Date Sort</label>
                        <select name="date_sort" class="form-select form-select-sm">
                            <option value="latest" {{ request('date_sort', 'latest') == 'latest' ? 'selected' : '' }}>Latest to Oldest</option>
                            <option value="oldest" {{ request('date_sort') == 'oldest' ? 'selected' : '' }}>Oldest to Latest</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-8 col-sm-12 d-flex gap-2">
                        <button type="submit" class="btn btn-filter-apply flex-grow-1"><i class="bx bx-search me-1"></i> Apply</button>
                        <a href="{{ route('admin.reports.sales-ledger') }}" class="btn btn-outline-secondary btn-filter-reset px-2" title="Reset"><i class="bx bx-refresh"></i></a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @php
        $hasInvoiceQuery = request()->filled('bill_number') || request()->filled('case_id') || request()->filled('e_invoice_no') || request()->filled('ee_invoice_no') || request()->filled('bill_to') || request()->filled('status') || request()->filled('receiving_amount_status') || request()->filled('receiving_gst_status') || request()->filled('page');
    @endphp
    <!-- Tabs Layout -->
    <div class="fuel-tabs-card">
        <div class="fuel-tabs-header">
            <ul class="nav nav-tabs nav-tabs-custom" id="salesLedgerTabs" role="tablist">
                <li class="nav-item">
                    <button class="nav-link {{ $hasInvoiceQuery ? '' : 'active' }}" id="branch-overview-tab" data-bs-toggle="tab" data-bs-target="#branch-overview" type="button" role="tab">
                        <i class="bx bx-buildings me-1"></i> Branch Overview
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link {{ $hasInvoiceQuery ? 'active' : '' }}" id="sales-ledger-tab" data-bs-toggle="tab" data-bs-target="#sales-ledger" type="button" role="tab">
                        <i class="bx bx-book-open me-1"></i> Sales Ledger (Bills &amp; Invoices)
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="payment-logs-tab" data-bs-toggle="tab" data-bs-target="#payment-logs" type="button" role="tab">
                        <i class="bx bx-credit-card me-1"></i> Payment Logs
                    </button>
                </li>
            </ul>
        </div>
        <div class="card-body p-0">
            <div class="tab-content p-0">
                <!-- TAB 1: Branch Overview (Outstanding Report) -->
                <div class="tab-pane fade {{ $hasInvoiceQuery ? '' : 'show active' }}" id="branch-overview" role="tabpanel">
                    <div class="erp-ledger-note d-flex align-items-center m-3 mb-2">
                        <i class="bx bx-info-circle me-2 fs-5 erp-pump-name"></i>
                        <span>This report provides a branch-wise calculation of total receivable amount, GST, received amounts, and outstanding balances.</span>
                    </div>

                    <div class="fuel-table-wrap">
                        <table class="table table-hover align-middle fuel-table billing-create-table text-nowrap">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th class="text-center th-actions-md">Action</th>
                                    <th>Company</th>
                                    <th>Branch Name</th>
                                    <th class="text-center">Total Bills</th>
                                    <th class="text-end">Total Amt (w/o GST)</th>
                                    <th class="text-end">Total GST</th>
                                    <th class="text-end">Total Receivable</th>
                                    <th class="text-end">Total Received</th>
                                    <th class="text-end">Outstanding Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $bSno = 1;
                                    $bSumBills = 0; $bSumWoGst = 0; $bSumGst = 0; $bSumRecv = 0; $bSumTotRecv = 0; $bSumOut = 0;
                                @endphp
                                @forelse($branchOverviewData as $item)
                                @php
                                    $bSumBills += $item['total_bills'];
                                    $bSumWoGst += $item['total_amount_without_gst'];
                                    $bSumGst += $item['total_gst'];
                                    $bSumRecv += $item['total_receivable'];
                                    $bSumTotRecv += $item['total_received'];
                                    $bSumOut += $item['outstanding_amount'];
                                @endphp
                                <tr>
                                    <td>{{ $bSno++ }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.reports.sales-ledger', array_merge(request()->except('branch_id', 'page'), ['branch_id' => $item['branch_id']])) }}#sales-ledger" class="btn btn-sm btn-outline-primary" title="View Invoices for this Branch">
                                            <i class="bx bx-list-ul me-1"></i> View Bills
                                        </a>
                                    </td>
                                    <td><span class="fw-semibold text-dark">{{ $item['company_name'] }}</span></td>
                                    <td><span class="fw-bold text-primary">{{ $item['branch_name'] }}</span></td>
                                    <td class="text-center"><span class="badge bg-label-info">{{ $item['total_bills'] }}</span></td>
                                    <td class="text-end fw-semibold">₹ {{ number_format($item['total_amount_without_gst'], 2) }}</td>
                                    <td class="text-end">₹ {{ number_format($item['total_gst'], 2) }}</td>
                                    <td class="text-end fw-bold text-primary">₹ {{ number_format($item['total_receivable'], 2) }}</td>
                                    <td class="text-end fw-bold text-success">₹ {{ number_format($item['total_received'], 2) }}</td>
                                    <td class="text-end">
                                        <span class="badge {{ $item['outstanding_amount'] > 0 ? 'bg-label-danger' : 'bg-label-success' }} fw-bold fs-6">
                                            ₹ {{ number_format($item['outstanding_amount'], 2) }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center py-4 text-muted">No branch records found for the selected filters.</td>
                                </tr>
                                @endforelse
                            </tbody>
                            @if(count($branchOverviewData) > 0)
                            <tfoot class="table-light fw-bold border-top border-dark">
                                <tr>
                                    <th colspan="4" class="text-end">GRAND TOTAL:</th>
                                    <th class="text-center"><span class="badge bg-primary">{{ $bSumBills }}</span></th>
                                    <th class="text-end">₹ {{ number_format($bSumWoGst, 2) }}</th>
                                    <th class="text-end">₹ {{ number_format($bSumGst, 2) }}</th>
                                    <th class="text-end text-primary">₹ {{ number_format($bSumRecv, 2) }}</th>
                                    <th class="text-end text-success">₹ {{ number_format($bSumTotRecv, 2) }}</th>
                                    <th class="text-end text-danger">₹ {{ number_format($bSumOut, 2) }}</th>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                </div>

                <!-- TAB 2: Sales Ledger (Bills & Invoices) -->
                <div class="tab-pane fade {{ $hasInvoiceQuery ? 'show active' : '' }}" id="sales-ledger" role="tabpanel">
                    <div class="fuel-table-wrap text-nowrap">
                        <table class="table table-hover align-middle fuel-table billing-create-table">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    @if(auth()->user()->can('edit sales ledger') || auth()->user()->isSuperAdmin())
                                    <th class="text-center th-actions-md">Action</th>
                                    @endif
                                    <th>
                                        <a href="{{ request()->fullUrlWithQuery(['date_sort' => request('date_sort') === 'oldest' ? 'latest' : 'oldest']) }}#sales-ledger" class="text-white text-decoration-none d-inline-flex align-items-center gap-1">
                                            Date
                                            <i class="bx {{ request('date_sort') === 'oldest' ? 'bx-sort-up' : 'bx-sort-down' }} erp-sort-icon"></i>
                                        </a>
                                    </th>
                                    <th>Company</th>
                                    <th>Branch</th>
                                    <th>Bill No (Edit)</th>
                                    <th>Case ID</th>
                                    <th>Bill To</th>
                                    <th class="text-end">Total Amt (w/o GST)</th>
                                    <th class="text-end">GST</th>
                                    <th class="text-end">TDS</th>
                                    <th class="text-end">Deduction</th>
                                    <th class="text-end">Net Payable</th>
                                    <th class="text-end">Recv. Amt</th>
                                    <th class="text-end">Recv. GST</th>
                                    <th class="text-end">Total Recv.</th>
                                    <th class="text-end">Outstanding</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                @forelse($invoices as $index => $invoice)
                                    @php
                                        $amountWithoutGst = $invoice->total_freight + $invoice->total_other;
                                        $netPayable = $invoice->net_payable_amount;
                                        $totalReceived = $invoice->total_received_amount;
                                        $outstanding = $invoice->outstanding_amount;
                                        $displayBillNo = !empty($invoice->bill_number) ? $invoice->bill_number : ($invoice->invoice_no ?? ('INV-' . $invoice->id));
                                    @endphp
                                    <tr>
                                        <td>{{ $invoices->firstItem() + $index }}</td>
                                        @if(auth()->user()->can('edit sales ledger') || auth()->user()->isSuperAdmin())
                                        <td class="text-center">
                                            @if($invoice->billReceivings->isNotEmpty())
                                                @if($invoice->billReceivings->count() === 1)
                                                    @php $singleRec = $invoice->billReceivings->first(); @endphp
                                                    <div class="btn-group btn-group-sm">
                                                        <button type="button" class="btn btn-outline-primary btn-sm btn-edit-receiving" data-id="{{ $singleRec->id }}" title="Edit Receive Amount">
                                                            <i class="bx bx-edit me-1"></i> Edit Recv
                                                        </button>
                                                        @if($invoice->status !== 'paid')
                                                        <button type="button" class="btn btn-outline-success btn-sm btn-add-receiving" data-invoice-id="{{ $invoice->id }}" title="Add Another Receiving">
                                                            <i class="bx bx-plus"></i>
                                                        </button>
                                                        @endif
                                                    </div>
                                                @else
                                                    <div class="btn-group btn-group-sm">
                                                        <button type="button" class="btn btn-outline-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                            <i class="bx bx-edit me-1"></i> Edit ({{ $invoice->billReceivings->count() }})
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            @foreach($invoice->billReceivings as $rec)
                                                                <li>
                                                                    <a class="dropdown-item btn-edit-receiving" href="javascript:void(0);" data-id="{{ $rec->id }}">
                                                                        <i class="bx bx-receipt me-1 text-primary"></i> {{ $rec->date?->format('d-m-Y') }}: ₹{{ number_format($rec->receiving_amount + $rec->receiving_gst, 2) }}
                                                                    </a>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                        @if($invoice->status !== 'paid')
                                                        <button type="button" class="btn btn-outline-success btn-sm btn-add-receiving" data-invoice-id="{{ $invoice->id }}" title="Add Another Receiving">
                                                            <i class="bx bx-plus"></i>
                                                        </button>
                                                        @endif
                                                    </div>
                                                @endif
                                            @else
                                                @if($invoice->status !== 'paid')
                                                <button type="button" class="btn btn-outline-success btn-sm btn-add-receiving" data-invoice-id="{{ $invoice->id }}" title="Receive Amount">
                                                    <i class="bx bx-rupee me-1"></i> Receive
                                                </button>
                                                @else
                                                <span class="text-muted small">-</span>
                                                @endif
                                            @endif
                                        </td>
                                        @endif
                                        <td>{{ $invoice->invoice_date?->format('d-m-Y') }}</td>
                                        <td>{{ $invoice->company?->name ?? 'N/A' }}</td>
                                        <td>{{ $invoice->branch?->name ?? 'N/A' }}</td>
                                        <td>
                                            <div class="bill-no-cell">
                                                <a href="{{ route('admin.transport.invoices.show', $invoice->id) }}" class="fw-bold text-primary" title="View / Print Invoice" target="_blank">
                                                    {{ $displayBillNo }}
                                                </a>
                                                @if(auth()->user()->can('edit sales ledger') || auth()->user()->isSuperAdmin())
                                                <button type="button" class="btn btn-xs btn-outline-primary p-1 btn-edit-bill" data-id="{{ $invoice->id }}" title="Edit Bill Details & Case ID">
                                                    <i class="bx bx-edit fs-6"></i>
                                                </button>
                                                @endif
                                            </div>
                                            @if(!empty($invoice->effective_e_invoice_no))
                                                <div class="mt-1">
                                                    <span class="badge bg-label-secondary inv-sub-no" title="E-Invoice Number">
                                                        <i class="bx bx-file me-1"></i>E-Inv: {{ $invoice->effective_e_invoice_no }}
                                                    </span>
                                                </div>
                                            @endif
                                            @if(!empty($invoice->ee_invoice_no))
                                                <div class="mt-1">
                                                    <span class="badge bg-label-warning text-dark inv-sub-no" title="EE Invoice Number">
                                                        <i class="bx bx-receipt me-1"></i>EE-Inv: {{ $invoice->ee_invoice_no }}
                                                    </span>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            @if(!empty($invoice->case_id))
                                                <span class="badge bg-label-info fw-bold">{{ $invoice->case_id }}</span>
                                            @else
                                                @if(auth()->user()->can('edit sales ledger') || auth()->user()->isSuperAdmin())
                                                    <button type="button" class="btn btn-xs btn-outline-secondary p-1 btn-edit-bill text-nowrap" data-id="{{ $invoice->id }}" title="Add Case ID">
                                                        <i class="bx bx-plus-circle me-1"></i> Add Case ID
                                                    </button>
                                                @else
                                                    <span class="text-muted small">-</span>
                                                @endif
                                            @endif
                                        </td>
                                        <td>{{ $invoice->consignor_name }}</td>
                                        <td class="text-end">₹ {{ number_format($amountWithoutGst, 2) }}</td>
                                        <td class="text-end">₹ {{ number_format($invoice->total_gst, 2) }}</td>
                                        <td class="text-end text-danger">₹ {{ number_format($invoice->tds, 2) }}</td>
                                        <td class="text-end text-danger">₹ {{ number_format($invoice->deduction, 2) }}</td>
                                        <td class="text-end fw-bold">₹ {{ number_format($netPayable, 2) }}</td>
                                        <td class="text-end text-success">₹ {{ number_format($invoice->receiving_amount, 2) }}</td>
                                        <td class="text-end text-success">₹ {{ number_format($invoice->receiving_gst, 2) }}</td>
                                        <td class="text-end fw-bold text-success">₹ {{ number_format($totalReceived, 2) }}</td>
                                        <td class="text-end fw-bold {{ $outstanding > 0 ? 'text-danger' : 'text-success' }}">₹ {{ number_format($outstanding, 2) }}</td>
                                        <td>
                                            @if($invoice->status == 'paid')
                                                <span class="badge bg-label-success">Paid</span>
                                            @elseif($invoice->status == 'pending')
                                                <span class="badge bg-label-warning">Pending</span>
                                            @else
                                                <span class="badge bg-label-danger">{{ ucfirst($invoice->status) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ (auth()->user()->can('edit sales ledger') || auth()->user()->isSuperAdmin()) ? 18 : 17 }}" class="text-center py-4 text-muted">No records found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if($invoices->hasPages())
                    <div class="card-footer d-flex justify-content-end py-3">
                        {{ $invoices->withQueryString()->links() }}
                    </div>
                    @endif
                </div>

                <!-- TAB 3: Payment Logs (Receiving History) -->
                <div class="tab-pane fade" id="payment-logs" role="tabpanel">
                    <div class="fuel-table-wrap text-nowrap">
                        <table class="table table-hover align-middle fuel-table billing-create-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    @if(auth()->user()->can('edit sales ledger') || auth()->user()->isSuperAdmin())
                                    <th class="text-center th-actions-sm">Action</th>
                                    @endif
                                    <th>Date</th>
                                    <th>Bill No</th>
                                    <th>Consigner</th>
                                    <th>Company</th>
                                    <th>Branch</th>
                                    <th class="text-end">Recv. Amount</th>
                                    <th class="text-end">Recv. GST</th>
                                    <th class="text-end">Total Recv.</th>
                                    <th class="text-end">TDS</th>
                                    <th class="text-end">Deduction</th>
                                    <th>Reason</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentReceivings as $idx => $rec)
                                @php
                                    $recBillNo = $rec->invoice ? (!empty($rec->invoice->bill_number) ? $rec->invoice->bill_number : ($rec->invoice->invoice_no ?? 'INV-'.$rec->invoice->id)) : 'N/A';
                                @endphp
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    @if(auth()->user()->can('edit sales ledger') || auth()->user()->isSuperAdmin())
                                    <td class="text-center">
                                        <button type="button" class="btn btn-xs btn-outline-primary btn-edit-receiving" data-id="{{ $rec->id }}" title="Edit">
                                            <i class="bx bx-edit"></i>
                                        </button>
                                        <form action="{{ route('admin.reports.sales-ledger.delete-receiving', $rec->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this receiving entry?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-xs btn-outline-danger" title="Delete">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                    @endif
                                    <td>{{ $rec->date?->format('d-m-Y') }}</td>
                                    <td><strong class="text-primary">{{ $recBillNo }}</strong></td>
                                    <td>{{ $rec->invoice?->consignor_name ?? 'N/A' }}</td>
                                    <td>{{ $rec->company?->name ?? 'N/A' }}</td>
                                    <td>{{ $rec->branch?->name ?? 'N/A' }}</td>
                                    <td class="text-end text-success fw-semibold">₹ {{ number_format($rec->receiving_amount, 2) }}</td>
                                    <td class="text-end text-success">₹ {{ number_format($rec->receiving_gst, 2) }}</td>
                                    <td class="text-end fw-bold text-success">₹ {{ number_format($rec->receiving_amount + $rec->receiving_gst, 2) }}</td>
                                    <td class="text-end text-danger">₹ {{ number_format($rec->tds, 2) }}</td>
                                    <td class="text-end text-danger">₹ {{ number_format($rec->deduction, 2) }}</td>
                                    <td><small class="text-muted">{{ $rec->deduction_reason ?: '-' }}</small></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="13" class="text-center py-4 text-muted">No recent payment logs found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(auth()->user()->can('edit sales ledger') || auth()->user()->isSuperAdmin())
<!-- Edit Bill Modal -->
<div class="modal fade" id="editBillModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form id="editBillForm" action="" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-content border-0 shadow-lg erp-modal-content">
                <div class="modal-header erp-modal-header">
                    <h5 class="modal-title text-white fw-bold erp-modal-title"><i class="bx bx-edit me-1 erp-sort-icon"></i> Edit Bill Details</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body erp-modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Bill Number <span class="text-danger">*</span></label>
                            <input type="text" name="bill_number" id="eb_bill_number" class="form-control fw-bold text-primary" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Case ID / Case Number</label>
                            <input type="text" name="case_id" id="eb_case_id" class="form-control fw-bold text-info" placeholder="Enter Case ID / Case Number">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">E-Invoice Number</label>
                            <input type="text" name="e_invoice_no" id="eb_e_invoice_no" class="form-control" placeholder="Enter E-Invoice Number">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">EE Invoice Number (Special/Toll)</label>
                            <input type="text" name="ee_invoice_no" id="eb_ee_invoice_no" class="form-control" placeholder="Enter EE Invoice Number (if applicable)">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Bill Date <span class="text-danger">*</span></label>
                            <input type="date" name="invoice_date" id="eb_invoice_date" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Company</label>
                            <input type="text" id="eb_company" class="form-control bg-light" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Branch</label>
                            <input type="text" id="eb_branch" class="form-control bg-light" readonly>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Bill To / Consigner Name</label>
                            <input type="text" name="consignor_name" id="eb_consignor_name" class="form-control">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Billing Address</label>
                            <textarea name="billing_address" id="eb_billing_address" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Bill Status <span class="text-danger">*</span></label>
                            <select name="status" id="eb_status" class="form-select" required>
                                <option value="pending">Pending</option>
                                <option value="paid">Paid</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Net Payable (₹)</label>
                            <input type="text" id="eb_net_payable" class="form-control bg-light fw-bold" readonly>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Outstanding (₹)</label>
                            <input type="text" id="eb_outstanding" class="form-control bg-light fw-bold" readonly>
                        </div>
                    </div>
                </div>
                <div class="modal-footer d-flex justify-content-between">
                    <div>
                        <a href="#" id="eb_view_invoice_link" class="btn btn-outline-info btn-sm me-1" target="_blank">
                            <i class="bx bx-printer me-1"></i> View / Print Bill
                        </a>
                        <a href="#" id="eb_generate_link" class="btn btn-outline-secondary btn-sm" target="_blank">
                            <i class="bx bx-list-check me-1"></i> Manage LRs
                        </a>
                    </div>
                    <div>
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary"><i class="bx bx-save me-1"></i> Save Changes</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Receive Amount Modal -->
<div class="modal fade" id="receiveAmountModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form action="{{ route('admin.reports.sales-ledger.receive') }}" method="POST">
            @csrf
            <div class="modal-content border-0 shadow-lg erp-modal-content">
                <div class="modal-header erp-modal-header">
                    <h5 class="modal-title text-white fw-bold erp-modal-title"><i class="bx bx-rupee me-1 erp-sort-icon"></i> Receive Amount</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body erp-modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Date <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Bill Number <span class="text-danger">*</span></label>
                            <select name="invoice_id" id="invoice_id" class="form-select" required>
                                <option value="">Select Bill Number</option>
                                @foreach($allBills as $bill)
                                    @php
                                        $displayBillNo = !empty($bill->bill_number) ? $bill->bill_number : ($bill->invoice_no ?? ('INV-' . $bill->id));
                                        $statusBadge = ($bill->status === 'paid') ? ' (Paid)' : ($bill->status === 'pending' ? ' (Pending)' : '');
                                    @endphp
                                    <option value="{{ $bill->id }}">{{ $displayBillNo }} - {{ $bill->consignor_name }}{{ $statusBadge }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <!-- Auto Filled Fields -->
                        <div class="col-md-12">
                            <label class="form-label">Bill To</label>
                            <input type="text" id="auto_bill_to" class="form-control bg-light" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Company</label>
                            <input type="text" id="auto_company" class="form-control bg-light" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Branch</label>
                            <input type="text" id="auto_branch" class="form-control bg-light" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Bill Amount (₹)</label>
                            <input type="text" id="auto_bill_amount" class="form-control bg-light fw-bold" readonly value="0.00">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Outstanding (₹)</label>
                            <input type="text" id="auto_outstanding" class="form-control bg-light fw-bold" readonly value="0.00">
                        </div>
                        
                        <!-- Amount Inputs -->
                        <div class="col-md-6">
                            <label class="form-label">Receiving Amount (₹)</label>
                            <input type="number" step="0.01" name="receiving_amount" class="form-control" value="0.00">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Receiving GST (₹)</label>
                            <input type="number" step="0.01" name="receiving_gst" class="form-control" value="0.00">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">TDS (%)</label>
                            <input type="number" step="0.01" id="tds_percentage" class="form-control" value="1.00" placeholder="1.00">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">TDS Amount (₹)</label>
                            <input type="number" step="0.01" name="tds" id="auto_tds" class="form-control" value="0.00" placeholder="0.00">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Deduction (₹)</label>
                            <input type="number" step="0.01" name="deduction" id="modal_deduction" class="form-control" value="0.00">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Deduction Reason</label>
                            <input type="text" name="deduction_reason" class="form-control" placeholder="Enter reason if deduction applied">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary"><i class="bx bx-save me-1"></i> Save Entry</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Edit Receiving Modal -->
<div class="modal fade" id="editReceivingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form id="editReceivingForm" action="" method="POST">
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
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary"><i class="bx bx-save me-1"></i> Update Entry</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@section('script')
<script>
    $(document).ready(function() {
        // Tab preservation from URL hash and session
        var hash = window.location.hash;
        if (hash) {
            var tabBtn = $('button[data-bs-target="' + hash + '"]');
            if (tabBtn.length) {
                tabBtn.tab('show');
            }
        } else if (!{{ $hasInvoiceQuery ? 'true' : 'false' }}) {
            var savedTab = sessionStorage.getItem('activeSalesLedgerTab');
            if (savedTab) {
                var tabBtn = $('button[data-bs-target="' + savedTab + '"]');
                if (tabBtn.length) {
                    tabBtn.tab('show');
                }
            }
        }

        $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
            var target = $(e.target).attr('data-bs-target');
            if (target) {
                sessionStorage.setItem('activeSalesLedgerTab', target);
                history.replaceState(null, null, target);
            }
        });

        // Edit Bill Handler
        $(document).on('click', '.btn-edit-bill', function() {
            var invoiceId = $(this).data('id');
            if (!invoiceId) return;

            $.ajax({
                url: "{{ url('admin/reports/sales-ledger/bill-details') }}/" + invoiceId,
                type: "GET",
                success: function(response) {
                    if (response.success) {
                        var d = response.data;
                        $('#editBillForm').attr('action', "{{ url('admin/reports/sales-ledger/bill') }}/" + invoiceId);
                        $('#eb_bill_number').val(d.bill_number);
                        $('#eb_e_invoice_no').val(d.e_invoice_no || '');
                        $('#eb_ee_invoice_no').val(d.ee_invoice_no || '');
                        $('#eb_case_id').val(d.case_id || '');
                        $('#eb_invoice_date').val(d.invoice_date);
                        $('#eb_company').val(d.company_name);
                        $('#eb_branch').val(d.branch_name);
                        $('#eb_consignor_name').val(d.consignor_name);
                        $('#eb_billing_address').val(d.billing_address);
                        $('#eb_status').val(d.status);
                        $('#eb_net_payable').val('₹ ' + parseFloat(d.net_payable_amount).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                        $('#eb_outstanding').val('₹ ' + parseFloat(d.outstanding_amount).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                        $('#eb_view_invoice_link').attr('href', d.show_url);
                        $('#eb_generate_link').attr('href', d.generate_url);

                        $('#editBillModal').modal('show');
                    } else {
                        alert(response.message || 'Failed to fetch bill details.');
                    }
                },
                error: function() {
                    alert('Error fetching bill details.');
                }
            });
        });

        $('#editBillModal').on('hidden.bs.modal', function () {
            $('#eb_bill_number').val('');
            $('#eb_e_invoice_no').val('');
            $('#eb_ee_invoice_no').val('');
            $('#eb_case_id').val('');
            $('#eb_invoice_date').val('');
            $('#eb_company').val('');
            $('#eb_branch').val('');
            $('#eb_consignor_name').val('');
            $('#eb_billing_address').val('');
            $('#eb_status').val('pending');
        });

        @if(auth()->user()->can('edit sales ledger') || auth()->user()->isSuperAdmin())
        var currentGrossBaseAmount = 0;
        var editGrossBaseAmount = 0;

        function calculateTdsFromPercentage() {
            var deduction = parseFloat($('#modal_deduction').val()) || 0;
            var baseAmount = currentGrossBaseAmount - deduction;
            if (baseAmount < 0) baseAmount = 0;

            var percentage = parseFloat($('#tds_percentage').val()) || 0;
            var tdsAmount = (baseAmount * percentage) / 100;
            $('#auto_tds').val(tdsAmount.toFixed(2));
        }

        function calculatePercentageFromTds() {
            var deduction = parseFloat($('#modal_deduction').val()) || 0;
            var baseAmount = currentGrossBaseAmount - deduction;
            var tdsAmount = parseFloat($('#auto_tds').val()) || 0;

            if (baseAmount > 0) {
                var percentage = (tdsAmount / baseAmount) * 100;
                $('#tds_percentage').val(percentage.toFixed(2));
            }
        }

        function fetchInvoiceDetails(invoiceId) {
            if(invoiceId) {
                $.ajax({
                    url: "{{ url('admin/reports/sales-ledger/invoice-details') }}/" + invoiceId,
                    type: "GET",
                    success: function(response) {
                        if(response.success) {
                            $('#auto_bill_to').val(response.data.bill_to);
                            $('#auto_company').val(response.data.company_name);
                            $('#auto_branch').val(response.data.branch_name);
                            $('#auto_bill_amount').val('₹ ' + parseFloat(response.data.net_payable_amount).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2}));
                            $('#auto_outstanding').val('₹ ' + parseFloat(response.data.outstanding_amount).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2}));

                            currentGrossBaseAmount = parseFloat(response.data.gross_base_amount) || 0;
                            $('#tds_percentage').val('1.00');
                            calculateTdsFromPercentage();
                        } else {
                            alert('Failed to fetch invoice details.');
                        }
                    },
                    error: function() {
                        alert('Error fetching invoice details.');
                    }
                });
            } else {
                currentGrossBaseAmount = 0;
                $('#auto_bill_to').val('');
                $('#auto_company').val('');
                $('#auto_branch').val('');
                $('#auto_bill_amount').val('₹ 0.00');
                $('#auto_outstanding').val('₹ 0.00');
                $('#tds_percentage').val('1.00');
                $('#auto_tds').val('0.00');
            }
        }

        $(document).on('change', '#invoice_id', function() {
            fetchInvoiceDetails($(this).val());
        });

        $(document).on('input change', '#tds_percentage', function() {
            calculateTdsFromPercentage();
        });

        $(document).on('input change', '#auto_tds', function() {
            calculatePercentageFromTds();
        });

        $(document).on('input change', '#modal_deduction', function() {
            calculateTdsFromPercentage();
        });

        $('#receiveAmountModal').on('hidden.bs.modal', function () {
            currentGrossBaseAmount = 0;
            $('#invoice_id').val('');
            $('#auto_bill_to').val('');
            $('#auto_company').val('');
            $('#auto_branch').val('');
            $('#auto_bill_amount').val('₹ 0.00');
            $('#auto_outstanding').val('₹ 0.00');
            $('#tds_percentage').val('1.00');
            $('#auto_tds').val('0.00');
            $('#modal_deduction').val('0.00');
        });

        // Edit Receiving Handler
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

        $(document).on('click', '.btn-add-receiving', function() {
            var invoiceId = $(this).data('invoice-id');
            $('#receiveAmountModal').modal('show');
            if (invoiceId) {
                $('#invoice_id').val(invoiceId).trigger('change');
            }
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
        @endif
    });
</script>
@endsection
