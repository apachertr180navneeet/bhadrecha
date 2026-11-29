@extends('admin.layouts.app')

@section('style')
<style>
    .fuel-outstanding-wrap {
        overflow-x: clip;
    }
    .fuel-hero {
        background: linear-gradient(135deg, #041E25 0%, #062E39 62%, #0B3F4D 100%);
        border-radius: 14px;
        border-bottom: 3px solid #FD5523;
        padding: 1.25rem 1.5rem;
        color: #FFFFFF;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(4, 30, 37, 0.14);
    }
    .fuel-hero::after {
        content: "";
        position: absolute;
        top: -45px;
        right: -45px;
        width: 190px;
        height: 190px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(253, 85, 35, 0.24) 0%, transparent 70%);
        pointer-events: none;
    }
    .fuel-hero-icon {
        width: 44px;
        height: 44px;
        border-radius: 11px;
        background: rgba(253, 85, 35, 0.16);
        border: 1px solid rgba(253, 85, 35, 0.38);
        color: #FD5523;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
    }
    .fuel-hero .breadcrumb {
        margin: 0;
        font-size: 0.78rem;
    }
    .fuel-hero .breadcrumb-item a {
        color: #94A3B8;
        text-decoration: none;
    }
    .fuel-hero .breadcrumb-item a:hover {
        color: #FFFFFF;
    }
    .fuel-hero .breadcrumb-item.active,
    .fuel-hero .breadcrumb-item + .breadcrumb-item::before {
        color: #CBD5E1;
    }
    .btn-erp-orange {
        background: #FD5523;
        border: 1px solid #FD5523;
        color: #FFFFFF;
        font-weight: 600;
        font-size: 0.85rem;
        padding: 0.55rem 1.05rem;
        border-radius: 10px;
        box-shadow: 0 6px 16px rgba(253, 85, 35, 0.28);
        transition: all 0.18s ease;
    }
    .btn-erp-orange:hover {
        background: #E24415;
        border-color: #E24415;
        color: #FFFFFF;
        transform: translateY(-1px);
    }

    /* KPI Stat Cards */
    .erp-kpi-card {
        border-radius: 12px;
        border: 1px solid #E2E8F0;
        background: #FFFFFF;
        padding: 1rem 1.15rem;
        height: 100%;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    }
    .erp-kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(6, 46, 57, 0.08);
    }
    .erp-kpi-card.kpi-featured {
        background: linear-gradient(135deg, #041E25 0%, #073542 100%);
        border-color: #062E39;
        border-bottom: 3px solid #FD5523;
        color: #FFFFFF;
    }
    .erp-kpi-card.kpi-amber { border-bottom: 3px solid #F59E0B; }
    .erp-kpi-card.kpi-emerald { border-bottom: 3px solid #10B981; }
    .erp-kpi-card.kpi-danger { border-bottom: 3px solid #EF4444; }
    .kpi-lbl {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748B;
    }
    .kpi-featured .kpi-lbl { color: #94A3B8; }
    .kpi-val {
        font-size: 1.42rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        font-variant-numeric: tabular-nums;
        margin: 0.25rem 0 0.15rem;
        color: #0F172A;
    }
    .kpi-featured .kpi-val { color: #FFFFFF; }
    .kpi-sub {
        font-size: 0.74rem;
        color: #64748B;
        margin: 0;
    }
    .kpi-featured .kpi-sub { color: #CBD5E1; }
    .kpi-icon-box {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    /* Filter Card */
    .fuel-filter-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    }
    .fuel-filter-card .form-label {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #475569;
        margin-bottom: 0.3rem;
    }
    .fuel-filter-card .form-control,
    .fuel-filter-card .form-select {
        border-radius: 8px;
        border-color: #CBD5E1;
        font-size: 0.84rem;
    }
    .fuel-filter-card .form-control:focus,
    .fuel-filter-card .form-select:focus {
        border-color: #062E39;
        box-shadow: 0 0 0 0.18rem rgba(6, 46, 57, 0.12);
    }

    /* Tabs & Tables */
    .fuel-tabs-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }
    .fuel-tabs-header {
        background: #F8FAFC;
        border-bottom: 1px solid #E2E8F0;
        padding: 0.65rem 1.15rem 0;
    }
    .nav-tabs-custom {
        border-bottom: none;
        gap: 0.35rem;
        flex-wrap: nowrap;
        overflow-x: auto;
    }
    .nav-tabs-custom .nav-link {
        border: none;
        border-bottom: 3px solid transparent;
        color: #64748B;
        font-weight: 600;
        font-size: 0.85rem;
        padding: 0.65rem 1rem;
        white-space: nowrap;
        border-radius: 8px 8px 0 0;
        transition: all 0.15s ease;
    }
    .nav-tabs-custom .nav-link:hover {
        color: #062E39;
        background: rgba(6, 46, 57, 0.04);
    }
    .nav-tabs-custom .nav-link.active {
        border-bottom-color: #FD5523;
        color: #041E25;
        background: #FFFFFF;
    }
    .fuel-table-wrap {
        border-radius: 10px;
        border: 1px solid #E2E8F0;
        overflow-x: auto;
    }
    .fuel-table {
        margin-bottom: 0;
        font-size: 0.83rem;
        font-variant-numeric: tabular-nums;
    }
    .fuel-table thead th {
        background: #041E25;
        color: #E2E8F0;
        font-size: 0.71rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 0.72rem 0.75rem;
        border-bottom: 2px solid #FD5523;
        white-space: nowrap;
    }
    .fuel-table tbody td {
        padding: 0.65rem 0.75rem;
        border-color: #F1F5F9;
        vertical-align: middle;
    }
    .fuel-table tbody tr:hover {
        background-color: #F8FAFC;
    }
    .btn-tbl-action {
        width: 30px;
        height: 30px;
        padding: 0;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
    }
    .erp-ledger-note {
        background: rgba(6, 46, 57, 0.05);
        border: 1px solid rgba(6, 46, 57, 0.14);
        border-left: 4px solid #062E39;
        color: #0F172A;
        border-radius: 10px;
        padding: 0.7rem 1rem;
        font-size: 0.83rem;
    }
    .erp-modal-header {
        background: linear-gradient(135deg, #041E25 0%, #062E39 100%);
        border-bottom: 2px solid #FD5523;
        color: #FFFFFF;
    }
    @media (max-width: 767.98px) {
        .fuel-hero { padding: 1rem; }
        .kpi-val { font-size: 1.22rem; }
    }
</style>
@endsection

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">
@php
    $currentRoute = request()->routeIs('admin.reports.*') ? 'admin.reports.fuel-outstanding' : 'admin.transport.trips.fuel-outstanding';
    $netOutstanding = ($openingBalanceAll ?? 0.0) + ($totalFuelAmountAll + $totalAdvanceAmountAll) - $totalPaymentAmountAll;
@endphp

    <!-- Hero Header -->
    <div class="fuel-hero mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative" style="z-index: 1;">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-gas-pump"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1" style="font-size: 1.25rem;">
                        @if(request()->routeIs('admin.reports.*')) Outstanding Report @else Fuel Outstanding Ledger @endif
                    </h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            @if(request()->routeIs('admin.reports.*'))
                                <li class="breadcrumb-item"><a href="#">Reports</a></li>
                                <li class="breadcrumb-item active">Outstanding Report</li>
                            @else
                                <li class="breadcrumb-item"><a href="{{ route('admin.transport.trips.index') }}">Transport</a></li>
                                <li class="breadcrumb-item active">Fuel Outstanding</li>
                            @endif
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="submit" form="filterForm" name="export" value="excel" class="btn btn-sm btn-outline-light" style="border-radius: 10px; padding: 0.52rem 0.95rem; font-weight: 600;">
                    <i class="bx bx-spreadsheet me-1"></i> Export Excel
                </button>
                @if(!request()->routeIs('admin.reports.*'))
                @can('create fuel outstanding')
                <button type="button" class="btn btn-erp-orange" onclick="openPaymentModal()">
                    <i class="bx bx-plus me-1"></i> Record Pump Payment (Credit)
                </button>
                @endcan
                @endif
            </div>
        </div>
    </div>

    <!-- Summary Metrics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-featured">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Total Fuel Purchase</div>
                        <div class="kpi-val">₹{{ number_format($totalFuelAmountAll, 2) }}</div>
                        <p class="kpi-sub">Fuel transactions from trips</p>
                    </div>
                    <span class="kpi-icon-box" style="background: rgba(253, 85, 35, 0.18); color: #FD5523;">
                        <i class="bx bx-gas-pump"></i>
                    </span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-amber">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Total Driver Advances</div>
                        <div class="kpi-val text-warning">₹{{ number_format($totalAdvanceAmountAll, 2) }}</div>
                        <p class="kpi-sub">Cash advances from pumps</p>
                    </div>
                    <span class="kpi-icon-box" style="background: rgba(245, 158, 11, 0.14); color: #D97706;">
                        <i class="bx bx-wallet"></i>
                    </span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Total Payments Made</div>
                        <div class="kpi-val text-success">₹{{ number_format($totalPaymentAmountAll, 2) }}</div>
                        <p class="kpi-sub">Credit payments / deposits</p>
                    </div>
                    <span class="kpi-icon-box" style="background: rgba(16, 185, 129, 0.14); color: #059669;">
                        <i class="bx bx-credit-card"></i>
                    </span>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card {{ $netOutstanding > 0 ? 'kpi-danger' : 'kpi-emerald' }}">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="kpi-lbl">Net Outstanding Balance</div>
                        <div class="kpi-val {{ $netOutstanding > 0 ? 'text-danger' : 'text-success' }}">₹{{ number_format($netOutstanding, 2) }}</div>
                        <p class="kpi-sub">Amount owed to fuel pumps</p>
                    </div>
                    <span class="kpi-icon-box" style="background: {{ $netOutstanding > 0 ? 'rgba(239, 68, 68, 0.12)' : 'rgba(16, 185, 129, 0.14)' }}; color: {{ $netOutstanding > 0 ? '#DC2626' : '#059669' }};">
                        <i class="bx bx-money"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="fuel-filter-card mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route($currentRoute) }}" id="filterForm">
                <div class="row g-2 align-items-end">
                    @if(isset($companies) && count($companies) > 0)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <label class="form-label">Operating Company</label>
                        <select name="company_id" id="filter_company_id" class="form-select form-select-sm">
                            <option value="">All Operating Companies</option>
                            @foreach($companies as $comp)
                            <option value="{{ $comp->id }}" {{ request('company_id') == $comp->id ? 'selected' : '' }}>{{ $comp->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <label class="form-label">Fuel Company</label>
                        <select name="fuel_company_id" id="filter_fuel_company_id" class="form-select form-select-sm">
                            <option value="">All Companies</option>
                            @foreach($fuelCompanies as $company)
                            <option value="{{ $company->id }}" {{ request('fuel_company_id') == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <label class="form-label">Fuel Pump</label>
                        <select name="fuel_pump_id" id="filter_fuel_pump_id" class="form-select form-select-sm">
                            <option value="">All Pumps</option>
                            @foreach($fuelPumps as $pump)
                            <option value="{{ $pump->id }}" {{ request('fuel_pump_id') == $pump->id ? 'selected' : '' }} data-company="{{ $pump->fuel_company_id }}">{{ $pump->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <label class="form-label">Truck (Vehicle)</label>
                        <select name="vehicle_id" class="form-select form-select-sm">
                            <option value="">All Trucks</option>
                            @foreach($vehicleList as $v)
                            <option value="{{ $v->id }}" {{ request('vehicle_id') == $v->id ? 'selected' : '' }}>{{ $v->vehicle_number }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6">
                        <label class="form-label">LR No</label>
                        <input type="text" name="lr_no" class="form-control form-control-sm" placeholder="Search LR No" value="{{ request('lr_no') }}">
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6">
                        <label class="form-label">From Date</label>
                        <input type="date" max="9999-12-31" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
                    </div>
                    <div class="col-lg-2 col-md-4 col-sm-6">
                        <label class="form-label">To Date</label>
                        <input type="date" max="9999-12-31" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
                    </div>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <label class="form-label">Date Sort</label>
                        <select name="date_sort" class="form-select form-select-sm">
                            <option value="latest" {{ request('date_sort', 'latest') == 'latest' ? 'selected' : '' }}>Latest to Oldest</option>
                            <option value="oldest" {{ request('date_sort') == 'oldest' ? 'selected' : '' }}>Oldest to Latest</option>
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-8 col-sm-12 d-flex gap-2">
                        <button type="submit" class="btn btn-sm flex-grow-1 text-white fw-semibold" style="background: #062E39; border-radius: 8px; padding: 0.42rem 0.75rem;">
                            <i class="bx bx-filter-alt me-1"></i> Apply Filters
                        </button>
                        <a href="{{ route($currentRoute) }}" class="btn btn-sm btn-outline-secondary" style="border-radius: 8px; padding: 0.42rem 0.85rem;">
                            <i class="bx bx-refresh me-1"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabs Layout -->
    <div class="fuel-tabs-card">
        <div class="fuel-tabs-header">
            <ul class="nav nav-tabs nav-tabs-custom" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab">
                        <i class="bx bx-list-ul me-1"></i> Pumps Overview
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="ledger-tab" data-bs-toggle="tab" data-bs-target="#ledger" type="button" role="tab">
                        <i class="bx bx-book-open me-1"></i> Transaction Ledger
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="payments-tab" data-bs-toggle="tab" data-bs-target="#payments" type="button" role="tab">
                        <i class="bx bx-credit-card me-1"></i> Payment Logs (Credits)
                    </button>
                </li>
            </ul>
        </div>
        <div class="card-body p-3">
            <div class="tab-content p-0">
                <!-- Tab 1: Overview -->
                <div class="tab-pane fade show active" id="overview" role="tabpanel">
                    <div class="fuel-table-wrap">
                        <table class="table table-hover align-middle fuel-table">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 82px;">Actions</th>
                                    <th>Fuel Company</th>
                                    <th>Fuel Pump</th>
                                    @if(request()->filled('date_from'))
                                    <th class="text-end">Opening Balance</th>
                                    @endif
                                    <th class="text-end">Total Qty (L)</th>
                                    <th class="text-end">Fuel Amount (+)</th>
                                    <th class="text-end">Driver Advance (+)</th>
                                    <th class="text-end">Payments Made (-)</th>
                                    <th class="text-end">Net Outstanding</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($overviewData as $item)
                                <tr>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <button class="btn btn-tbl-action btn-outline-primary" onclick="viewLedgerForPump({{ $item['fuel_company_id'] }}, {{ $item['fuel_pump_id'] }})" title="View Ledger">
                                                <i class="bx bx-book-open"></i>
                                            </button>
                                            @if(!request()->routeIs('admin.reports.*'))
                                            <button class="btn btn-tbl-action btn-outline-success" onclick="recordPaymentForPump({{ $item['fuel_company_id'] }}, {{ $item['fuel_pump_id'] }})" title="Record Payment">
                                                <i class="bx bx-credit-card"></i>
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="fw-semibold text-dark">{{ $item['company_name'] }}</td>
                                    <td class="fw-semibold" style="color: #062E39;">{{ $item['pump_name'] }}</td>
                                    @if(request()->filled('date_from'))
                                    <td class="text-end fw-semibold">₹{{ number_format($item['opening_balance'] ?? 0, 2) }}</td>
                                    @endif
                                    <td class="text-end">{{ number_format($item['total_qty'], 2) }} L</td>
                                    <td class="text-end">₹{{ number_format($item['fuel_amount'], 2) }}</td>
                                    <td class="text-end">₹{{ number_format($item['advance_amount'], 2) }}</td>
                                    <td class="text-end text-success fw-semibold">₹{{ number_format($item['payment_amount'], 2) }}</td>
                                    <td class="text-end">
                                        <span class="badge {{ $item['net_outstanding'] > 0 ? 'bg-label-danger' : 'bg-label-success' }} fw-bold px-2 py-1">
                                            ₹{{ number_format($item['net_outstanding'], 2) }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">No pump outstandings found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tab 2: Transaction Ledger -->
                <div class="tab-pane fade" id="ledger" role="tabpanel">
                    <div class="erp-ledger-note d-flex align-items-center mb-3">
                        <i class="bx bx-info-circle me-2 fs-5" style="color: #062E39;"></i>
                        <span>This ledger shows chronological debits (fuel purchases, cash advances) and credits (payments) to reconcile with pump statement.</span>
                    </div>

                    <div class="fuel-table-wrap">
                        <table class="table table-hover align-middle fuel-table">
                            <thead>
                                <tr>
                                    <th>
                                        <a href="{{ request()->fullUrlWithQuery(['date_sort' => request('date_sort') === 'oldest' ? 'latest' : 'oldest']) }}#ledger" class="text-white text-decoration-none d-inline-flex align-items-center gap-1">
                                            Date
                                            <i class="bx {{ request('date_sort') === 'oldest' ? 'bx-sort-up' : 'bx-sort-down' }}" style="color: #FD5523;"></i>
                                        </a>
                                    </th>
                                    <th>Type</th>
                                    <th>Ref (LR / Method)</th>
                                    <th>Vehicle</th>
                                    <th>Pump / Company</th>
                                    <th class="text-end">Qty (L)</th>
                                    <th class="text-end">Rate</th>
                                    <th class="text-end">Debit (We Owe +)</th>
                                    <th class="text-end">Credit (Paid -)</th>
                                    <th class="text-end">Running Balance</th>
                                    <th>Remark</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($ledgerItems as $item)
                                @php $curBal = $item['balance'] ?? 0; @endphp
                                <tr>
                                    <td class="text-nowrap">{{ $item['date'] ? date('d-m-Y', strtotime($item['date'])) : '-' }}</td>
                                    <td>
                                        @if($item['type'] === 'Fuel Purchase')
                                        <span class="badge bg-label-info">Fuel Purchase</span>
                                        @elseif($item['type'] === 'Driver Advance')
                                        <span class="badge bg-label-warning">Driver Advance</span>
                                        @else
                                        <span class="badge bg-label-success">Payment (Credit)</span>
                                        @endif
                                    </td>
                                    <td class="fw-semibold">{{ $item['ref_no'] }}</td>
                                    <td><strong>{{ $item['vehicle'] }}</strong></td>
                                    <td>{{ $item['pump'] }} <br><small class="text-muted">{{ $item['company'] }}</small></td>
                                    <td class="text-end">{{ $item['qty'] !== null ? number_format($item['qty'], 2) : '-' }}</td>
                                    <td class="text-end">{{ $item['rate'] !== null ? '₹'.number_format($item['rate'], 2) : '-' }}</td>
                                    <td class="text-end fw-semibold text-danger">
                                        {{ $item['debit'] > 0 ? '₹'.number_format($item['debit'], 2) : '-' }}
                                    </td>
                                    <td class="text-end fw-semibold text-success">
                                        {{ $item['credit'] > 0 ? '₹'.number_format($item['credit'], 2) : '-' }}
                                    </td>
                                    <td class="text-end fw-bold">
                                        <span class="{{ $curBal > 0 ? 'text-danger' : 'text-success' }}">
                                            ₹{{ number_format($curBal, 2) }}
                                        </span>
                                    </td>
                                    <td><small>{{ $item['remark'] }}</small></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="11" class="text-center text-muted py-4">No transactions found for the selected filters.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tab 3: Payment Logs -->
                <div class="tab-pane fade" id="payments" role="tabpanel">
                    <div class="fuel-table-wrap">
                        <table class="table table-hover align-middle fuel-table">
                            <thead>
                                <tr>
                                    @if(!request()->routeIs('admin.reports.*'))
                                    <th class="text-center" style="width: 90px;">Actions</th>
                                    @endif
                                    <th>Date</th>
                                    <th>Operating Company</th>
                                    <th>Fuel Company</th>
                                    <th>Fuel Pump</th>
                                    <th>Method</th>
                                    <th class="text-end">Amount</th>
                                    <th>Remark</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($payments as $p)
                                <tr>
                                    @if(!request()->routeIs('admin.reports.*'))
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            @can('edit fuel outstanding')
                                            <button class="btn btn-tbl-action btn-outline-warning" onclick="editPayment({{ $p->id }})" title="Edit">
                                                <i class="bx bx-edit"></i>
                                            </button>
                                            @endcan
                                            @can('delete fuel outstanding')
                                            <button class="btn btn-tbl-action btn-outline-danger" onclick="deletePayment({{ $p->id }})" title="Delete">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                            @endcan
                                        </div>
                                    </td>
                                    @endif
                                    <td class="text-nowrap">{{ $p->date ? $p->date->format('d-m-Y') : '-' }}</td>
                                    <td><span class="badge bg-label-info">{{ $p->company->name ?? '-' }}</span></td>
                                    <td>{{ $p->fuelCompany->name ?? '-' }}</td>
                                    <td class="fw-semibold" style="color: #062E39;">{{ $p->fuelPump->name ?? '-' }}</td>
                                    <td><span class="badge bg-label-secondary">{{ $p->payment_method ?? 'Bank Transfer' }}</span></td>
                                    <td class="text-end fw-bold text-success">₹{{ number_format($p->amount, 2) }}</td>
                                    <td>{{ $p->remark ?? '-' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="{{ request()->routeIs('admin.reports.*') ? 7 : 8 }}" class="text-center text-muted py-4">No payment logs found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if(method_exists($payments, 'links'))
                    <div class="mt-3">
                        {{ $payments->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="paymentForm" onsubmit="savePayment(event)">
            @csrf
            <input type="hidden" name="_method" id="payment_method_field" value="POST">
            <input type="hidden" name="id" id="payment_id">

            <div class="modal-content border-0 shadow-lg" style="border-radius: 14px; overflow: hidden;">
                <div class="modal-header erp-modal-header">
                    <h5 class="modal-title text-white fw-bold" id="paymentModalTitle">Record Credit Payment</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase text-muted">Select Operating Company *</label>
                        <select name="company_id" id="pay_company_id" class="form-select" required>
                            <option value="">Select Company</option>
                            @if(isset($companies))
                            @foreach($companies as $company)
                            <option value="{{ $company->id }}">{{ $company->name }}</option>
                            @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase text-muted">Payment Date *</label>
                        <input type="date" max="9999-12-31" name="date" id="pay_date" class="form-control" required value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase text-muted">Fuel Company *</label>
                        <select name="fuel_company_id" id="pay_fuel_company_id" class="form-select" required onchange="loadPumpsForModal(this.value)">
                            <option value="">Select Company</option>
                            @foreach($fuelCompanies as $company)
                            <option value="{{ $company->id }}">{{ $company->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase text-muted">Fuel Pump *</label>
                        <select name="fuel_pump_id" id="pay_fuel_pump_id" class="form-select" required>
                            <option value="">Select Pump</option>
                            @foreach($fuelPumps as $pump)
                            <option value="{{ $pump->id }}" data-company="{{ $pump->fuel_company_id }}">{{ $pump->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase text-muted">Amount Paid (₹) *</label>
                        <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="number" step="0.01" name="amount" id="pay_amount" class="form-control" required placeholder="0.00" min="0.01">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase text-muted">Payment Method</label>
                        <select name="payment_method" id="pay_method" class="form-select">
                            <option value="Bank Transfer">Bank Transfer (IMPS/NEFT/RTGS)</option>
                            <option value="UPI">UPI (PhonePe/GPay/Paytm)</option>
                            <option value="Cash">Cash</option>
                            <option value="Cheque">Cheque</option>
                            <option value="Direct Deposit">Direct Deposit</option>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-bold text-uppercase text-muted">Remark / Reference</label>
                        <textarea name="remark" id="pay_remark" class="form-control" rows="2" placeholder="e.g. Reference No, Cheque No, deposited by Harish Bhaiya" maxlength="500"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-erp-orange" id="savePaymentBtn">Save Record</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('script')
<script>
    $(document).ready(function() {
        // Handle dynamic pumps filtering in the main form
        var allFilterPumps = $('#filter_fuel_pump_id option').clone();
        $('#filter_fuel_company_id').on('change', function() {
            var companyId = $(this).val();
            var $pumpSelect = $('#filter_fuel_pump_id');
            var selectedPump = $pumpSelect.val();
            $pumpSelect.empty();

            allFilterPumps.each(function() {
                var optCompany = $(this).data('company');
                if (!companyId || optCompany == companyId || $(this).val() == "") {
                    $pumpSelect.append($(this).clone());
                }
            });
            $pumpSelect.val(selectedPump);
        });

        // Parse query params to auto-open specific tabs if requested
        var urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('fuel_company_id') || urlParams.has('fuel_pump_id') || urlParams.has('vehicle_id')) {
            var triggerEl = document.querySelector('#ledger-tab');
            if (triggerEl) {
                var tab = new bootstrap.Tab(triggerEl);
                tab.show();
            }
        }
    });

    // Modal Operations defined globally on window object so HTML onclick handlers can invoke them
    window.loadPumpsForModal = function(companyId) {
        var $pumpSelect = $('#pay_fuel_pump_id');
        $pumpSelect.empty().append('<option value="">Select Pump</option>');

        if (!companyId) {
            $pumpSelect.trigger('change');
            return;
        }

        $.ajax({
            url: "{{ url('admin/transport/trips/pumps-by-company') }}/" + companyId,
            type: 'GET',
            success: function(data) {
                $.each(data, function(index, pump) {
                    $pumpSelect.append('<option value="' + pump.id + '">' + pump.name + '</option>');
                });
                $pumpSelect.trigger('change');
            },
            error: function() {
                alert('Error loading pumps for company.');
            }
        });
    };

    window.openPaymentModal = function() {
        $('#payment_id').val('');
        $('#payment_method_field').val('POST');
        $('#pay_amount').val('');
        $('#pay_method').val('Bank Transfer');
        $('#pay_remark').val('');
        $('#paymentModalTitle').text('Record Credit Payment');
        
        var filterComp = $('#filter_company_id').length ? $('#filter_company_id').val() : '';
        var targetCompany = filterComp ? filterComp : '{{ session("current_company_id") != "all" ? session("current_company_id") : "" }}';

        // Reset select dropdowns properly
        $('#pay_company_id').val('').trigger('change');
        $('#pay_fuel_company_id').val('').trigger('change');
        $('#pay_fuel_pump_id').empty().append('<option value="">Select Pump</option>').trigger('change');

        $('#paymentModal').modal('show');

        setTimeout(function() {
            if (targetCompany) {
                $('#pay_company_id').val(targetCompany).trigger('change');
            }
        }, 100);
    };

    window.recordPaymentForPump = function(companyId, pumpId) {
        openPaymentModal();
        setTimeout(function() {
            $('#pay_fuel_company_id').val(companyId).trigger('change');
            // onchange -> loadPumpsForModal will load pumps, wait then select the right one
            var checkPumps = setInterval(function() {
                if ($('#pay_fuel_pump_id option').length > 1) {
                    clearInterval(checkPumps);
                    $('#pay_fuel_pump_id').val(pumpId).trigger('change');
                }
            }, 100);
            setTimeout(function() { clearInterval(checkPumps); }, 5000);
        }, 200);
    }

    window.viewLedgerForPump = function(companyId, pumpId) {
        $('#filter_fuel_company_id').val(companyId).trigger('change');
        // Brief timeout for select updates
        setTimeout(function() {
            $('#filter_fuel_pump_id').val(pumpId).trigger('change');
            var triggerEl = document.querySelector('#ledger-tab');
            if (triggerEl) {
                var tab = new bootstrap.Tab(triggerEl);
                tab.show();
            }
            $('#filterForm').submit();
        }, 100);
    };

    window.savePayment = function(e) {
        e.preventDefault();
        var id = $('#payment_id').val();
        var isEdit = id !== '';
        var url = isEdit ? "{{ url('admin/transport/trips/fuel-payments') }}/" + id : "{{ route('admin.transport.trips.fuel-payments.store') }}";
        
        // Update method field
        $('#payment_method_field').val(isEdit ? 'PUT' : 'POST');

        var formData = $('#paymentForm').serialize();

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    $('#paymentModal').modal('hide');
                    Swal.fire({ icon: 'success', title: 'Success!', text: response.message, toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
                    setTimeout(function(){ window.location.reload(); }, 1500);
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Error saving payment: ' + response.message, toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
                }
            },
            error: function(xhr) {
                var errors = xhr.responseJSON.errors;
                var errMessage = '';
                if (errors) {
                    $.each(errors, function(key, val) {
                        errMessage += val[0] + '<br>';
                    });
                    Swal.fire({ icon: 'error', title: 'Validation errors', html: errMessage, toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'An error occurred. Please try again.', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
                }
            }
        });
    };

    window.editPayment = function(id) {
        $.ajax({
            url: "{{ url('admin/transport/trips/fuel-payments') }}/" + id + "/edit",
            type: 'GET',
            success: function(payment) {
                $('#payment_id').val(payment.id);
                $('#paymentModalTitle').text('Edit Payment Record');
                $('#pay_date').val(payment.date.substring(0, 10));
                $('#pay_amount').val(payment.amount);
                $('#pay_method').val(payment.payment_method);
                $('#pay_remark').val(payment.remark);
                $('#payment_method_field').val('PUT');
                if ($('#pay_company_id').length) {
                    $('#pay_company_id').val(payment.company_id).trigger('change');
                }

                // Set Company - triggers loadPumpsForModal via onchange
                $('#pay_fuel_company_id').val(payment.fuel_company_id).trigger('change');
                
                // Wait for pumps to load via onchange, then select the right pump
                var pumpId = payment.fuel_pump_id;
                var checkPumps = setInterval(function() {
                    if ($('#pay_fuel_pump_id option').length > 1) {
                        clearInterval(checkPumps);
                        $('#pay_fuel_pump_id').val(pumpId).trigger('change');
                        $('#paymentModal').modal('show');
                    }
                }, 100);
                setTimeout(function() {
                    clearInterval(checkPumps);
                    $('#paymentModal').modal('show');
                }, 5000);
            },
            error: function() {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Could not fetch payment record.', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
            }
        });
    };

    window.deletePayment = function(id) {
        if (confirm('Are you sure you want to delete this payment record? This action will restore outstanding balance.')) {
            $.ajax({
                url: "{{ url('admin/transport/trips/fuel-payments') }}/" + id,
                type: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    _method: 'DELETE'
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire({ icon: 'success', title: 'Success!', text: response.message, toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
                        setTimeout(function(){ window.location.reload(); }, 1500);
                    } else {
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Could not delete payment: ' + response.message, toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
                    }
                },
                error: function() {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Error deleting payment.', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
                }
            });
        }
    };
</script>
@endsection