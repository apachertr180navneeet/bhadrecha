@extends('admin.layouts.app')

@section('content')
@php
    $tripItems = $trips instanceof \Illuminate\Pagination\AbstractPaginator ? $trips->getCollection() : $trips;
    $totalTrips = method_exists($trips, 'total') ? $trips->total() : $trips->count();
    $pageFuelQty = $tripItems->sum(fn($b) => $b->trip?->total_fuel_quantity ?? 0);
    $pageFuelAmt = $tripItems->sum(fn($b) => $b->trip?->total_fuel_amount ?? 0);
    $pageOtherExtras = $tripItems->sum(fn($b) => ($b->trip?->total_fasttag_amount ?? 0) + ($b->trip?->total_adblue_amount ?? 0) + ($b->trip?->total_other_amount ?? 0) + ($b->trip?->total_advance_amount ?? 0));
    $groupedByDriver = $tripItems->groupBy('driver_id');
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-user-check"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Driver-wise Trip Report</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Reports</a></li>
                            <li class="breadcrumb-item active">Driver Trip Report</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.reports.vehicle') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-car me-1"></i> Vehicle Report
                </a>
                <a href="{{ route('admin.reports.trip') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-trip me-1"></i> Trip Report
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
                        <div class="kpi-label">Total Records</div>
                        <div class="kpi-value">{{ $totalTrips }}</div>
                        <div class="kpi-sub">Driver trip entries</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-list-ul"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-amber">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Fuel Qty (Page)</div>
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
                        <div class="kpi-label">Fuel Amount (Page)</div>
                        <div class="kpi-value">₹{{ number_format($pageFuelAmt, 2) }}</div>
                        <div class="kpi-sub">Total fuel spend</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-rupee"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Extras &amp; Advance (Page)</div>
                        <div class="kpi-value">₹{{ number_format($pageOtherExtras, 2) }}</div>
                        <div class="kpi-sub">FastTag, AdBlue, Other, Adv.</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-wallet"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter & Export Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" action="{{ route('admin.reports.driver-trip') }}" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label">Select Driver</label>
                <select name="driver_id" class="form-select form-select-sm">
                    <option value="">All Drivers</option>
                    @foreach($drivers as $driver)
                        <option value="{{ $driver->id }}" {{ request('driver_id') == $driver->id ? 'selected' : '' }}>{{ $driver->name }} ({{ $driver->phone ?? 'N/A' }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-erp-orange btn-sm flex-fill"><i class="bx bx-filter-alt me-1"></i> Filter</button>
                <a href="{{ route('admin.reports.driver-trip') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Reset</a>
            </div>
            <div class="col-md-3 d-flex justify-content-md-end gap-2">
                <a href="{{ route('admin.reports.driver-trip.export', 'excel') . '?' . http_build_query(request()->except('page')) }}" class="btn btn-success btn-sm">
                    <i class="bx bx-spreadsheet me-1"></i> Excel
                </a>
                <a href="{{ route('admin.reports.driver-trip.export', 'pdf') . '?' . http_build_query(request()->except('page')) }}" class="btn btn-danger btn-sm">
                    <i class="bx bxs-file-pdf me-1"></i> PDF
                </a>
            </div>
        </form>
    </div>

    {{-- Driver Grouped Tables --}}
    @forelse($groupedByDriver as $driverId => $driverTrips)
        @php
            $firstDriver = $driverTrips->first()->driver;
        @endphp
        <div class="fuel-table-card mb-3">
            <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <h6 class="mb-0 fw-bold text-dark">
                        <i class="bx bx-user me-1 text-primary"></i>{{ $firstDriver?->name ?? 'N/A' }}
                    </h6>
                    @if($firstDriver?->phone)
                        <span class="small text-muted">{{ $firstDriver->phone }}</span>
                    @endif
                    @if($firstDriver?->driver_id)
                        <span class="badge bg-label-secondary">ID: {{ $firstDriver->driver_id }}</span>
                    @endif
                </div>
                <span class="badge bg-label-primary fw-semibold">{{ $driverTrips->count() }} Trip{{ $driverTrips->count() === 1 ? '' : 's' }}</span>
            </div>
            <div class="table-responsive">
                <table class="table fuel-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>LR No</th>
                            <th>Vehicle</th>
                            <th class="text-end">Fuel (L)</th>
                            <th class="text-end">Fuel Amt</th>
                            <th class="text-end">FastTag</th>
                            <th class="text-end">AdBlue</th>
                            <th class="text-end">Other</th>
                            <th class="text-end">Advance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($driverTrips as $builty)
                        @php
                            $trip = $builty->trip;
                            $totalFuelQty = $trip?->total_fuel_quantity ?? 0;
                            $totalFuelAmt = $trip?->total_fuel_amount ?? 0;
                            $fasttagAmt = $trip?->total_fasttag_amount ?? 0;
                            $adblueAmt = $trip?->total_adblue_amount ?? 0;
                            $otherAmt = $trip?->total_other_amount ?? 0;
                            $advanceAmt = $trip?->total_advance_amount ?? 0;
                        @endphp
                        <tr>
                            <td class="text-nowrap">
                                <span class="billing-lr-pill">{{ $builty->lr_no }}</span>
                            </td>
                            <td class="text-nowrap fw-semibold text-dark">{{ $builty->vehicle?->vehicle_number ?? '-' }}</td>
                            <td class="text-end text-nowrap">{{ number_format($totalFuelQty, 2) }}</td>
                            <td class="text-end text-nowrap fw-semibold text-dark">₹{{ number_format($totalFuelAmt, 2) }}</td>
                            <td class="text-end text-nowrap">{{ $trip ? '₹' . number_format($fasttagAmt, 2) : '-' }}</td>
                            <td class="text-end text-nowrap">{{ $trip ? '₹' . number_format($adblueAmt, 2) : '-' }}</td>
                            <td class="text-end text-nowrap">{{ $trip ? '₹' . number_format($otherAmt, 2) : '-' }}</td>
                            <td class="text-end text-nowrap">{{ $trip ? '₹' . number_format($advanceAmt, 2) : '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <div class="fuel-table-card">
            <div class="text-center py-5 text-muted">
                <i class="bx bx-user-x inv-empty-icon d-block mb-2"></i>
                <div class="fw-semibold">No data found</div>
            </div>
        </div>
    @endforelse

    @if(method_exists($trips, 'links') && $trips->hasPages())
        <div class="fuel-table-card px-3 py-2 bg-light">
            {{ $trips->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection
