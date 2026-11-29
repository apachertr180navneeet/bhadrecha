@extends('admin.layouts.app')

@section('content')
@php
    $vehicleItems = $vehicles instanceof \Illuminate\Pagination\AbstractPaginator ? $vehicles->getCollection() : $vehicles;
    $totalVehicles = method_exists($vehicles, 'total') ? $vehicles->total() : $vehicles->count();
    $pageRevenue = $vehicleItems->sum('total_revenue');
    $pageExpenses = $vehicleItems->sum(fn($v) => $v->total_fuel_amount + $v->total_fasttag + $v->total_adblue + $v->total_other_expense + $v->total_advance);
    $pageNetRevenue = $pageRevenue - $pageExpenses;
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-tachometer"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Vehicle Utilization</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Reports</a></li>
                            <li class="breadcrumb-item active">Vehicle Utilization</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.reports.vehicle') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-car me-1"></i> Vehicle Report
                </a>
                <a href="{{ route('admin.reports.mis') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-bar-chart me-1"></i> MIS Report
                </a>
            </div>
        </div>
    </div>

    {{-- 4-Card KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Total Vehicles</div>
                    <div class="kpi-value">{{ $totalVehicles }}</div>
                    <div class="kpi-sub">Fleet utilization rows</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-truck"></i></div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-featured">
                <div>
                    <div class="kpi-label">Total Revenue (Page)</div>
                    <div class="kpi-value">₹{{ number_format($pageRevenue, 0) }}</div>
                    <div class="kpi-sub">Gross trip revenue</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-rupee"></i></div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-amber">
                <div>
                    <div class="kpi-label">Total Expenses (Page)</div>
                    <div class="kpi-value">₹{{ number_format($pageExpenses, 0) }}</div>
                    <div class="kpi-sub">Fuel, FastTag, AdBlue, Adv.</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-wallet"></i></div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card {{ $pageNetRevenue >= 0 ? 'kpi-emerald' : 'kpi-danger' }}">
                <div>
                    <div class="kpi-label">Net Revenue (Page)</div>
                    <div class="kpi-value">₹{{ number_format($pageNetRevenue, 0) }}</div>
                    <div class="kpi-sub">Revenue minus expenses</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-trending-up"></i></div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" action="{{ route('admin.reports.vehicle-utilization') }}" class="row g-2 align-items-end">
            @if($companies->isNotEmpty())
            <div class="col-md-3 col-sm-6">
                <label class="form-label">Company</label>
                <select name="company_id" class="form-select form-select-sm">
                    <option value="">All Companies</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}" {{ request('company_id') == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="col-md-3 col-sm-6">
                <label class="form-label">Vehicle</label>
                <select name="vehicle_id" class="form-select form-select-sm">
                    <option value="">All Vehicles</option>
                    @foreach($vehicleList as $v)
                        <option value="{{ $v->id }}" {{ request('vehicle_id') == $v->id ? 'selected' : '' }}>{{ $v->vehicle_number }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 col-sm-6">
                <label class="form-label">Date From</label>
                <input type="date" max="9999-12-31" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2 col-sm-6">
                <label class="form-label">Date To</label>
                <input type="date" max="9999-12-31" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
            </div>
            <div class="{{ $companies->isNotEmpty() ? 'col-md-2' : 'col-md-5' }} d-flex gap-2 justify-content-md-end">
                <button type="submit" class="btn btn-erp-orange btn-sm flex-fill"><i class="bx bx-filter-alt me-1"></i> Filter</button>
                <a href="{{ route('admin.reports.vehicle-utilization') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Reset</a>
            </div>
        </form>
    </div>

    {{-- Vehicle Utilization Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>Vehicle Utilization Summary</h6>
                <span class="badge bg-label-primary fw-semibold">{{ $totalVehicles }} Vehicle{{ $totalVehicles === 1 ? '' : 's' }}</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.reports.vehicle-utilization.export', 'excel') . '?' . http_build_query(request()->except('page')) }}" class="btn btn-success btn-sm">
                    <i class="bx bx-spreadsheet me-1"></i> Excel
                </a>
                <a href="{{ route('admin.reports.vehicle-utilization.export', 'pdf') . '?' . http_build_query(request()->except('page')) }}" class="btn btn-danger btn-sm">
                    <i class="bx bxs-file-pdf me-1"></i> PDF
                </a>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Vehicle</th>
                        <th>Type</th>
                        <th class="text-center">Trips</th>
                        <th class="text-end">Total KM</th>
                        <th class="text-end">Total Fuel (L)</th>
                        <th class="text-end">Avg KM/L</th>
                        <th class="text-end">Total Revenue</th>
                        <th class="text-end">Advance</th>
                        <th class="text-end">Fuel Cost</th>
                        <th class="text-end">FastTag</th>
                        <th class="text-end">AdBlue</th>
                        <th class="text-end">Other Exp</th>
                        <th class="text-end">Total Exp</th>
                        <th class="text-end">Net Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehicles as $vehicle)
                        @php
                            $avgKmL = $vehicle->total_fuel_qty > 0
                                ? round($vehicle->total_km / $vehicle->total_fuel_qty, 2)
                                : 0;
                            $totalExp = $vehicle->total_fuel_amount
                                + $vehicle->total_fasttag
                                + $vehicle->total_adblue
                                + $vehicle->total_other_expense
                                + $vehicle->total_advance;
                            $netRevenue = $vehicle->total_revenue - $totalExp;
                        @endphp
                        <tr>
                            <td class="text-nowrap">
                                <span class="billing-lr-pill">{{ $vehicle->vehicle_number }}</span>
                            </td>
                            <td class="text-muted">{{ $vehicle->vehicle_type ?? '-' }}</td>
                            <td class="text-center"><span class="badge bg-label-primary">{{ $vehicle->total_trips }}</span></td>
                            <td class="text-end text-nowrap">{{ number_format($vehicle->total_km, 2) }}</td>
                            <td class="text-end text-nowrap">{{ number_format($vehicle->total_fuel_qty, 2) }}</td>
                            <td class="text-end text-nowrap">
                                @if($avgKmL > 0)
                                    <span class="badge bg-label-success">{{ $avgKmL }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap fw-semibold text-dark">₹{{ number_format($vehicle->total_revenue, 0) }}</td>
                            <td class="text-end text-nowrap">₹{{ number_format($vehicle->total_advance, 0) }}</td>
                            <td class="text-end text-nowrap">₹{{ number_format($vehicle->total_fuel_amount, 0) }}</td>
                            <td class="text-end text-nowrap">₹{{ number_format($vehicle->total_fasttag, 0) }}</td>
                            <td class="text-end text-nowrap">₹{{ number_format($vehicle->total_adblue, 0) }}</td>
                            <td class="text-end text-nowrap">₹{{ number_format($vehicle->total_other_expense, 0) }}</td>
                            <td class="text-end text-nowrap fw-semibold">₹{{ number_format($totalExp, 0) }}</td>
                            <td class="text-end text-nowrap">
                                <span class="{{ $netRevenue >= 0 ? 'text-success fw-bold' : 'text-danger fw-bold' }}">
                                    ₹{{ number_format($netRevenue, 0) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="14" class="text-center py-5 text-muted">
                                <i class="bx bx-tachometer inv-empty-icon d-block mb-2"></i>
                                <div class="fw-semibold">No data found</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($vehicles, 'links') && $vehicles->hasPages())
            <div class="px-3 py-2 border-top bg-light">
                {{ $vehicles->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
