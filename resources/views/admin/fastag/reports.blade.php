@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">
    <!-- Hero Header -->
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-bar-chart-alt-2"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">FASTag Reports &amp; Analytics</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.fastag.index') }}">FASTag</a></li>
                            <li class="breadcrumb-item active">Reports</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div>
                <a href="{{ route('admin.fastag.index') }}" class="btn btn-erp-orange">
                    <i class="bx bx-arrow-back me-1"></i> Back to Transactions
                </a>
            </div>
        </div>
    </div>

    <!-- Date Filter -->
    <div class="fuel-filter-card mb-3">
        <div class="card-body py-2 px-3">
            <form method="GET" action="{{ route('admin.fastag.reports') }}" class="row g-2 align-items-end">
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <label class="form-label">From Date</label>
                    <input type="date" name="from_date" value="{{ $fromDate }}" class="form-control form-control-sm">
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <label class="form-label">To Date</label>
                    <input type="date" name="to_date" value="{{ $toDate }}" class="form-control form-control-sm">
                </div>
                <div class="col-lg-6 col-md-4 col-sm-12 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-filter-apply px-3 d-inline-flex align-items-center gap-1">
                        <i class="bx bx-filter"></i> Filter Report
                    </button>
                    <a href="{{ route('admin.fastag.reports', ['from_date' => now()->subDays(7)->format('Y-m-d'), 'to_date' => now()->format('Y-m-d')]) }}" class="btn btn-outline-secondary btn-filter-reset px-3">Last 7 Days</a>
                    <a href="{{ route('admin.fastag.reports', ['from_date' => now()->subDays(30)->format('Y-m-d'), 'to_date' => now()->format('Y-m-d')]) }}" class="btn btn-outline-secondary btn-filter-reset px-3">Last 30 Days</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="row g-2 mb-3">
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-featured">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Total Deductions</div>
                        <div class="kpi-val">₹{{ number_format($totalDeduction, 2) }}</div>
                        <p class="kpi-sub">In selected period</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-orange"><i class="bx bx-rupee"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Refunded / Reversals</div>
                        <div class="kpi-val kpi-val-emerald">₹{{ number_format($totalRefund, 2) }}</div>
                        <p class="kpi-sub">Credit / refund adjustments</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-emerald"><i class="bx bx-revision"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-danger">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Failed Transactions</div>
                        <div class="kpi-val kpi-val-danger">{{ $failedCount }}</div>
                        <p class="kpi-sub">Failed toll attempts</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-danger"><i class="bx bx-x-circle"></i></span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-amber">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Disputed Deductions</div>
                        <div class="kpi-val kpi-val-amber">{{ $disputedCount }}</div>
                        <p class="kpi-sub">Flagged / under review</p>
                    </div>
                    <span class="kpi-icon-box kpi-icon-amber"><i class="bx bx-error-circle"></i></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Daily Expenses & Top Plazas -->
    <div class="row g-3 mb-3">
        <!-- Daily Expenses Table -->
        <div class="col-lg-7">
            <div class="fuel-tabs-card h-100">
                <div class="billing-card-subheader d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold erp-pump-name d-flex align-items-center gap-2">
                        <i class="bx bx-calendar erp-sort-icon fs-5"></i>
                        <span>Daily Toll Expenses</span>
                    </h6>
                    <small class="text-muted fw-semibold">{{ count($dailyExpenses) }} days recorded</small>
                </div>
                <div class="fastag-scroll-box text-nowrap">
                    <table class="table table-hover align-middle fuel-table billing-create-table mb-0">
                        <thead class="sticky-top">
                            <tr>
                                <th>Date</th>
                                <th class="text-center">Txns</th>
                                <th class="text-end">Toll Deducted</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dailyExpenses as $day)
                                <tr>
                                    <td class="fw-semibold">{{ \Carbon\Carbon::parse($day->txn_date)->format('M d, Y (D)') }}</td>
                                    <td class="text-center font-monospace">
                                        <span class="badge bg-label-primary">{{ $day->count }}</span>
                                    </td>
                                    <td class="text-end font-monospace fw-bold text-danger">
                                        ₹{{ number_format($day->total_amount, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">No toll expenses recorded in this period.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Top Toll Plazas -->
        <div class="col-lg-5">
            <div class="fuel-tabs-card h-100">
                <div class="billing-card-subheader d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold erp-pump-name d-flex align-items-center gap-2">
                        <i class="bx bx-map-pin erp-sort-icon fs-5"></i>
                        <span>Top Toll Plazas</span>
                    </h6>
                    <small class="text-muted fw-semibold">By spend</small>
                </div>
                <div class="fastag-scroll-box text-nowrap">
                    <table class="table table-hover align-middle fuel-table billing-create-table mb-0">
                        <thead class="sticky-top">
                            <tr>
                                <th>Plaza Name</th>
                                <th class="text-center">Count</th>
                                <th class="text-end">Total Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topPlazas as $plaza)
                                <tr>
                                    <td>
                                        <span class="fw-semibold billing-party-cell d-inline-block" title="{{ $plaza->toll_plaza_name }}">
                                            {{ $plaza->toll_plaza_name ?: 'Unknown Plaza' }}
                                        </span>
                                    </td>
                                    <td class="text-center font-monospace">
                                        <span class="badge bg-label-secondary">{{ $plaza->count }}</span>
                                    </td>
                                    <td class="text-end font-monospace fw-semibold text-danger">
                                        ₹{{ number_format($plaza->total_amount, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">No plaza data available.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Trend & Top Vehicles -->
    <div class="row g-3">
        <!-- Monthly Breakdown -->
        <div class="col-lg-6">
            <div class="fuel-tabs-card h-100">
                <div class="billing-card-subheader d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold erp-pump-name d-flex align-items-center gap-2">
                        <i class="bx bx-bar-chart-alt erp-sort-icon fs-5"></i>
                        <span>Monthly Toll Expenditure (Last 12 Months)</span>
                    </h6>
                </div>
                <div class="fuel-table-wrap text-nowrap">
                    <table class="table table-hover align-middle fuel-table billing-create-table mb-0">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th class="text-center">Transactions</th>
                                <th class="text-end">Toll Deducted</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($monthlyExpenses as $m)
                                <tr>
                                    <td class="fw-semibold">{{ \Carbon\Carbon::parse($m->txn_month . '-01')->format('F Y') }}</td>
                                    <td class="text-center font-monospace">
                                        <span class="badge bg-label-info">{{ $m->count }}</span>
                                    </td>
                                    <td class="text-end font-monospace fw-bold text-danger">
                                        ₹{{ number_format($m->total_amount, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">No monthly records found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Top Vehicles by Toll Cost -->
        <div class="col-lg-6">
            <div class="fuel-tabs-card h-100">
                <div class="billing-card-subheader d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold erp-pump-name d-flex align-items-center gap-2">
                        <i class="bx bx-car erp-sort-icon fs-5"></i>
                        <span>Top Vehicles by Toll Deductions</span>
                    </h6>
                </div>
                <div class="fuel-table-wrap text-nowrap">
                    <table class="table table-hover align-middle fuel-table billing-create-table mb-0">
                        <thead>
                            <tr>
                                <th>Vehicle Number</th>
                                <th class="text-center">Txns</th>
                                <th class="text-end">Total Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topVehicles as $v)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.fastag.index', ['vehicle_number' => $v->vehicle_number]) }}" class="billing-lr-pill font-monospace text-decoration-none">
                                            {{ $v->vehicle_number }}
                                        </a>
                                    </td>
                                    <td class="text-center font-monospace">
                                        <span class="badge bg-label-primary">{{ $v->count }}</span>
                                    </td>
                                    <td class="text-end font-monospace fw-bold text-danger">
                                        ₹{{ number_format($v->total_amount, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">No vehicle data available.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
