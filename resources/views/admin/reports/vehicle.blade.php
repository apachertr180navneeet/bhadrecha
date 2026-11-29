@extends('admin.layouts.app')

@section('content')
@php
    $totalVehicles = method_exists($vehicles, 'total') ? $vehicles->total() : $vehicles->count();
    $pageTrips = $vehicles->sum('total_trips');
    $pageFuelQty = $vehicles->sum('total_fuel_qty');
    $pageFuelAmount = $vehicles->sum('total_fuel_amount');
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-car"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Vehicle Report</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Reports</a></li>
                            <li class="breadcrumb-item active">Vehicle Performance</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.reports.trip') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-trip me-1"></i> Trip Report
                </a>
                <a href="{{ route('admin.reports.driver-trip') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-user me-1"></i> Driver Trip Report
                </a>
            </div>
        </div>
    </div>

    {{-- 4-Card KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Total Vehicles</div>
                        <div class="kpi-value">{{ $totalVehicles }}</div>
                        <div class="kpi-sub">Matching fleet records</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-truck"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Trips (Page)</div>
                        <div class="kpi-value">{{ number_format($pageTrips) }}</div>
                        <div class="kpi-sub">Completed &amp; logged trips</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-trip"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-amber">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Total Fuel (Page)</div>
                        <div class="kpi-value">{{ number_format($pageFuelQty, 2) }} L</div>
                        <div class="kpi-sub">Litres consumed</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-gas-pump"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-featured">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Fuel Spend (Page)</div>
                        <div class="kpi-value">₹{{ number_format($pageFuelAmount, 2) }}</div>
                        <div class="kpi-sub">Total fuel amount</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-rupee"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter & Export Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" action="{{ route('admin.reports.vehicle') }}" class="row g-2 align-items-end">
            @if($companies->isNotEmpty())
            <div class="col-md-3">
                <label class="form-label">Company</label>
                <select name="company_id" class="form-select form-select-sm">
                    <option value="">All Companies</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}" {{ request('company_id') == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="col-md-3">
                <label class="form-label">Vehicle</label>
                <select name="vehicle_id" class="form-select form-select-sm">
                    <option value="">All Vehicles</option>
                    @foreach($vehicleList as $v)
                        <option value="{{ $v->id }}" {{ request('vehicle_id') == $v->id ? 'selected' : '' }}>{{ $v->vehicle_number }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-erp-orange btn-sm flex-fill"><i class="bx bx-filter-alt me-1"></i> Filter</button>
                <a href="{{ route('admin.reports.vehicle') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Reset</a>
            </div>
            <div class="{{ $companies->isNotEmpty() ? 'col-md-3' : 'col-md-6' }} d-flex justify-content-md-end gap-2">
                <a href="{{ route('admin.reports.vehicle.export', 'excel') . '?' . http_build_query(request()->except('page')) }}" class="btn btn-success btn-sm">
                    <i class="bx bx-spreadsheet me-1"></i> Excel
                </a>
                <a href="{{ route('admin.reports.vehicle.export', 'pdf') . '?' . http_build_query(request()->except('page')) }}" class="btn btn-danger btn-sm">
                    <i class="bx bxs-file-pdf me-1"></i> PDF
                </a>
            </div>
        </form>
    </div>

    {{-- Vehicle Report Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>Vehicle &amp; Driver Fuel Report</h6>
            <span class="badge bg-label-primary fw-semibold">{{ $totalVehicles }} Vehicle{{ $totalVehicles === 1 ? '' : 's' }}</span>
        </div>
        <div class="table-responsive">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Vehicle</th>
                        <th>Type</th>
                        <th class="text-center">Trips</th>
                        <th class="text-end">Total Fuel (L)</th>
                        <th class="text-end">Total Amount (₹)</th>
                        <th class="text-end">Total KM</th>
                        <th class="text-end">Avg KM/L</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehicles as $vehicle)
                        @php
                            $avgKmL = $vehicle->total_fuel_qty > 0
                                ? round($vehicle->total_km / $vehicle->total_fuel_qty, 2)
                                : 0;
                        @endphp
                        <tr>
                            <td class="text-muted fw-semibold">{{ $loop->iteration }}</td>
                            <td class="text-nowrap">
                                <span class="billing-lr-pill">{{ $vehicle->vehicle_number }}</span>
                            </td>
                            <td class="text-muted">{{ $vehicle->vehicle_type ?? '-' }}</td>
                            <td class="text-center"><span class="badge bg-label-primary">{{ $vehicle->total_trips }}</span></td>
                            <td class="text-end text-nowrap">{{ number_format($vehicle->total_fuel_qty, 2) }}</td>
                            <td class="text-end text-nowrap fw-semibold text-dark">₹{{ number_format($vehicle->total_fuel_amount, 2) }}</td>
                            <td class="text-end text-nowrap">{{ number_format($vehicle->total_km, 2) }}</td>
                            <td class="text-end text-nowrap">
                                @if($avgKmL > 0)
                                    <span class="badge bg-label-success">{{ $avgKmL }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bx bx-car inv-empty-icon d-block mb-2"></i>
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
