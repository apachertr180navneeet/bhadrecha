@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">
    <!-- Hero Header -->
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-receipt"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">TDS Report</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.reports.sales-ledger') }}">Sales Ledger</a></li>
                            <li class="breadcrumb-item active">TDS Report</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.reports.sales-ledger') }}" class="btn btn-erp-glass-back">
                    <i class="bx bx-arrow-back me-1"></i> Back to Sales Ledger
                </a>
                <a href="{{ route('admin.reports.sales-ledger.history') }}" class="btn btn-erp-orange">
                    <i class="bx bx-history me-1"></i> Receiving History
                </a>
            </div>
        </div>
    </div>

    <!-- Page Summary KPI Strip -->
    <div class="row g-2 mb-3">
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-featured">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Page TDS Total</div>
                        <div class="kpi-val">₹{{ number_format($receivings->sum('tds'), 2) }}</div>
                        <p class="kpi-sub">{{ $receivings->total() }} record(s)</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-orange"><i class="bx bx-receipt"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Receiving Amount</div>
                        <div class="kpi-val kpi-val-emerald">₹{{ number_format($receivings->sum('receiving_amount'), 2) }}</div>
                        <p class="kpi-sub">Current page total</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-emerald"><i class="bx bx-rupee"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-amber">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Receiving GST</div>
                        <div class="kpi-val kpi-val-amber">₹{{ number_format($receivings->sum('receiving_gst'), 2) }}</div>
                        <p class="kpi-sub">Current page GST</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-amber"><i class="bx bx-calculator"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-danger">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Other Deduction</div>
                        <div class="kpi-val kpi-val-danger">₹{{ number_format($receivings->sum('deduction'), 2) }}</div>
                        <p class="kpi-sub">Current page deductions</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-danger"><i class="bx bx-minus-circle"></i></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="fuel-filter-card mb-3">
        <div class="card-body py-2 px-3">
            <form method="GET" action="{{ route('admin.reports.tds-report') }}" class="row g-2 align-items-end">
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
                    <a href="{{ route('admin.reports.tds-report') }}" class="btn btn-outline-secondary btn-filter-reset px-3">
                        <i class="bx bx-refresh me-1"></i> Reset
                    </a>
                    <button type="submit" class="btn btn-filter-apply px-4">
                        <i class="bx bx-search me-1"></i> Search
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- TDS Table Card -->
    <div class="fuel-tabs-card">
        <div class="card-body p-0">
            <div class="fuel-table-wrap text-nowrap">
                <table class="table table-hover align-middle fuel-table billing-create-table mb-0">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Receiving Date</th>
                            <th>Bill Number</th>
                            <th>Consigner / Bill To</th>
                            <th>Company</th>
                            <th>Branch</th>
                            <th class="text-end">Receiving Amt</th>
                            <th class="text-end">Receiving GST</th>
                            <th class="text-end">TDS Amount</th>
                            <th class="text-end">Other Deduction</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $totalRecv = 0;
                            $totalGst = 0;
                            $totalTds = 0;
                            $totalDeduction = 0;
                        @endphp
                        @forelse($receivings as $index => $receiving)
                            @php
                                $totalRecv += $receiving->receiving_amount;
                                $totalGst += $receiving->receiving_gst;
                                $totalTds += $receiving->tds;
                                $totalDeduction += $receiving->deduction;
                                $billNo = !empty($receiving->invoice?->bill_number) ? $receiving->invoice?->bill_number : ($receiving->invoice?->invoice_no ?? ('#'.$receiving->invoice_id));
                            @endphp
                            <tr>
                                <td class="text-muted">{{ $receivings->firstItem() + $index }}</td>
                                <td class="text-nowrap">{{ $receiving->date?->format('d-m-Y') }}</td>
                                <td class="text-nowrap"><span class="billing-lr-pill">{{ $billNo }}</span></td>
                                <td class="billing-party-cell" title="{{ $receiving->invoice?->consignor_name }}">{{ $receiving->invoice?->consignor_name }}</td>
                                <td>{{ $receiving->company?->name ?? 'N/A' }}</td>
                                <td>{{ $receiving->branch?->name ?? 'N/A' }}</td>
                                <td class="text-end text-success fw-semibold">₹{{ number_format($receiving->receiving_amount, 2) }}</td>
                                <td class="text-end text-success">₹{{ number_format($receiving->receiving_gst, 2) }}</td>
                                <td class="text-end text-danger fw-bold">₹{{ number_format($receiving->tds, 2) }}</td>
                                <td class="text-end text-warning fw-semibold">₹{{ number_format($receiving->deduction, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-4 text-muted">No TDS records found</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if($receivings->count() > 0)
                    <tfoot class="billing-tfoot">
                        <tr>
                            <th colspan="6" class="text-end">Total Page Amount:</th>
                            <th class="text-end text-success">₹{{ number_format($totalRecv, 2) }}</th>
                            <th class="text-end text-success">₹{{ number_format($totalGst, 2) }}</th>
                            <th class="text-end text-danger">₹{{ number_format($totalTds, 2) }}</th>
                            <th class="text-end text-warning">₹{{ number_format($totalDeduction, 2) }}</th>
                        </tr>
                    </tfoot>
                    @endif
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
@endsection
