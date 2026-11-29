@extends('admin.layouts.app')

@section('content')
@php
    $totalOperatingExp = $totalFuelAmt + $totalFastTag + $totalAdBlue + $totalOtherExp + $totalTripAdvance;
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-bar-chart-alt-2"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">MIS Report</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Reports</a></li>
                            <li class="breadcrumb-item active">MIS Report</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.reports.vehicle-utilization') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-car me-1"></i> Vehicle Utilization
                </a>
                <a href="{{ route('admin.reports.mis.export', 'excel') . '?' . http_build_query(request()->except('page')) }}" class="btn btn-success btn-sm">
                    <i class="bx bx-spreadsheet me-1"></i> Export Excel
                </a>
                <a href="{{ route('admin.reports.mis.export', 'pdf') . '?' . http_build_query(request()->except('page')) }}" class="btn btn-danger btn-sm">
                    <i class="bx bxs-file-pdf me-1"></i> Export PDF
                </a>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" action="{{ route('admin.reports.mis') }}" class="row g-2 align-items-end">
            <div class="col-md-4 col-lg-3">
                <label class="form-label">From Date (LR Date)</label>
                <input type="date" max="9999-12-31" name="from_date" class="form-control form-control-sm" value="{{ request('from_date', $fromDate) }}">
            </div>
            <div class="col-md-4 col-lg-3">
                <label class="form-label">To Date (LR Date)</label>
                <input type="date" max="9999-12-31" name="to_date" class="form-control form-control-sm" value="{{ request('to_date', $toDate) }}">
            </div>
            <div class="col-md-4 col-lg-3 d-flex gap-2">
                <button type="submit" class="btn btn-erp-orange btn-sm flex-fill"><i class="bx bx-filter-alt me-1"></i> Apply Filter</button>
                <a href="{{ route('admin.reports.mis') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Reset</a>
            </div>
            <div class="col-lg-3 text-lg-end small text-muted">
                <i class="bx bx-calendar me-1"></i>
                {{ $fromDate ? \Carbon\Carbon::parse($fromDate)->format('d M Y') : 'All Time' }}
                &ndash;
                {{ $toDate ? \Carbon\Carbon::parse($toDate)->format('d M Y') : 'Today' }}
            </div>
        </form>
    </div>

    {{-- Primary Financial KPIs --}}
    <div class="row g-3 mb-3">
        <div class="col-xl-3 col-md-6">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Total LRs</div>
                    <div class="kpi-value">{{ number_format($totalLR) }}</div>
                    <div class="kpi-sub">Total consignments</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-file"></i></div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="erp-kpi-card kpi-emerald">
                <div>
                    <div class="kpi-label">Total Revenue</div>
                    <div class="kpi-value">₹{{ number_format($totalRevenue, 0) }}</div>
                    <div class="kpi-sub">Gross billed value</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-rupee"></i></div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="erp-kpi-card kpi-amber">
                <div>
                    <div class="kpi-label">Bilty Advance</div>
                    <div class="kpi-value">₹{{ number_format($totalAdvance, 0) }}</div>
                    <div class="kpi-sub">Advances collected</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-wallet"></i></div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="erp-kpi-card kpi-danger">
                <div>
                    <div class="kpi-label">Total Due / Outstanding</div>
                    <div class="kpi-value">₹{{ number_format($totalDue, 0) }}</div>
                    <div class="kpi-sub">Pending receivables</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-error-circle"></i></div>
            </div>
        </div>
    </div>

    {{-- Fleet & Monthly Operations --}}
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-3 mb-3">
        <div class="col">
            <div class="erp-kpi-card h-100">
                <div>
                    <div class="kpi-label">Active Vehicles</div>
                    <div class="kpi-value">{{ number_format($totalVehicles) }}</div>
                    <div class="kpi-sub">Fleet strength</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-car"></i></div>
            </div>
        </div>
        <div class="col">
            <div class="erp-kpi-card h-100">
                <div>
                    <div class="kpi-label">Active Drivers</div>
                    <div class="kpi-value">{{ number_format($totalDrivers) }}</div>
                    <div class="kpi-sub">On-roll drivers</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-user"></i></div>
            </div>
        </div>
        <div class="col">
            <div class="erp-kpi-card kpi-amber h-100">
                <div>
                    <div class="kpi-label">Active Trips</div>
                    <div class="kpi-value">{{ number_format($activeTrips) }}</div>
                    <div class="kpi-sub">Currently in progress</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-navigation"></i></div>
            </div>
        </div>
        <div class="col">
            <div class="erp-kpi-card h-100">
                <div>
                    <div class="kpi-label">This Month LR</div>
                    <div class="kpi-value">{{ number_format($monthLR) }}</div>
                    <div class="kpi-sub">Monthly volume</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-calendar-event"></i></div>
            </div>
        </div>
        <div class="col">
            <div class="erp-kpi-card kpi-emerald h-100">
                <div>
                    <div class="kpi-label">Month Revenue</div>
                    <div class="kpi-value">₹{{ number_format($monthRevenue, 0) }}</div>
                    <div class="kpi-sub">Current month billing</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-trending-up"></i></div>
            </div>
        </div>
    </div>

    {{-- Fleet Operating Expenses --}}
    <div class="billing-panel-card mb-3">
        <div class="billing-panel-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="card-title mb-0"><i class="bx bx-receipt me-2"></i>Fleet Operating Expenses</h5>
            <span class="billing-panel-count">Total Operating Cost: ₹{{ number_format($totalOperatingExp, 0) }}</span>
        </div>
        <div class="card-body p-3">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-2">
                <div class="col">
                    <div class="billing-panel-box-white h-100 mb-0">
                        <div class="small text-muted fw-semibold mb-1"><i class="bx bx-gas-pump me-1 text-info"></i>Fuel Expense</div>
                        <div class="fs-5 fw-bold text-dark">₹{{ number_format($totalFuelAmt, 0) }}</div>
                        <div class="small text-muted">{{ number_format($totalFuelQty, 2) }} Liters</div>
                    </div>
                </div>
                <div class="col">
                    <div class="billing-panel-box-white h-100 mb-0">
                        <div class="small text-muted fw-semibold mb-1"><i class="bx bx-credit-card me-1 text-warning"></i>FastTag Toll</div>
                        <div class="fs-5 fw-bold text-dark">₹{{ number_format($totalFastTag, 0) }}</div>
                        <div class="small text-muted">Toll charges</div>
                    </div>
                </div>
                <div class="col">
                    <div class="billing-panel-box-white h-100 mb-0">
                        <div class="small text-muted fw-semibold mb-1"><i class="bx bx-water me-1 text-primary"></i>AdBlue Fluid</div>
                        <div class="fs-5 fw-bold text-dark">₹{{ number_format($totalAdBlue, 0) }}</div>
                        <div class="small text-muted">AdBlue total</div>
                    </div>
                </div>
                <div class="col">
                    <div class="billing-panel-box-white h-100 mb-0">
                        <div class="small text-muted fw-semibold mb-1"><i class="bx bx-user-voice me-1 text-success"></i>Driver Advance</div>
                        <div class="fs-5 fw-bold text-dark">₹{{ number_format($totalTripAdvance, 0) }}</div>
                        <div class="small text-muted">Trip advances</div>
                    </div>
                </div>
                <div class="col">
                    <div class="billing-panel-box-white h-100 mb-0">
                        <div class="small text-muted fw-semibold mb-1"><i class="bx bx-dots-horizontal-rounded me-1 text-danger"></i>Other Expenses</div>
                        <div class="fs-5 fw-bold text-dark">₹{{ number_format($totalOtherExp, 0) }}</div>
                        <div class="small text-muted">Miscellaneous</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Data Insight Tables --}}
    <div class="row g-3">
        {{-- Top Vehicles --}}
        <div class="col-lg-6">
            <div class="fuel-table-card h-100">
                <div class="px-3 py-2 border-bottom bg-light d-flex align-items-center justify-content-between">
                    <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-trophy text-warning me-1"></i>Top 10 Vehicles by Activity</h6>
                    <span class="badge bg-label-primary fw-semibold">Leaderboard</span>
                </div>
                <div class="table-responsive">
                    <table class="table fuel-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Vehicle</th>
                                <th class="text-center">Trips</th>
                                <th class="text-end">Freight</th>
                                <th class="text-end">Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topVehicles as $i => $tv)
                            <tr>
                                <td>
                                    @if($i == 0)
                                        <span class="badge bg-warning text-dark rounded-circle">1</span>
                                    @elseif($i == 1)
                                        <span class="badge bg-secondary text-white rounded-circle">2</span>
                                    @elseif($i == 2)
                                        <span class="badge bg-danger text-white rounded-circle">3</span>
                                    @else
                                        <span class="text-muted fw-semibold">{{ $i + 1 }}</span>
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    <span class="billing-lr-pill">{{ $tv->vehicle?->vehicle_number ?? 'Unknown' }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-label-primary rounded-pill">{{ $tv->trip_count }}</span>
                                </td>
                                <td class="text-end text-nowrap fw-semibold">₹{{ number_format($tv->freight, 0) }}</td>
                                <td class="text-end text-nowrap fw-bold text-success">₹{{ number_format($tv->revenue, 0) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="bx bx-folder-open inv-empty-icon d-block mb-2"></i>
                                    <div class="fw-semibold">No vehicle activity records found</div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Recent Trips --}}
        <div class="col-lg-6">
            <div class="fuel-table-card h-100">
                <div class="px-3 py-2 border-bottom bg-light d-flex align-items-center justify-content-between">
                    <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-time text-primary me-1"></i>Recent Trip Entries</h6>
                    <span class="badge bg-label-info fw-semibold">Latest</span>
                </div>
                <div class="table-responsive">
                    <table class="table fuel-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>LR No</th>
                                <th>Vehicle</th>
                                <th>Driver</th>
                                <th>Route</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTrips as $rt)
                            <tr>
                                <td class="text-nowrap">
                                    <span class="billing-lr-pill">#{{ $rt->lr_no }}</span>
                                </td>
                                <td class="text-nowrap fw-semibold text-dark">{{ $rt->vehicle?->vehicle_number ?? '-' }}</td>
                                <td class="text-nowrap">{{ $rt->driver?->name ?? '-' }}</td>
                                <td class="text-muted">
                                    {{ $rt->originCity?->name ?? $rt->from_city }}
                                    <i class="bx bx-right-arrow-alt text-primary mx-1"></i>
                                    {{ $rt->destinationCity?->name ?? $rt->to_city }}
                                </td>
                                <td>
                                    @if($rt->trip)
                                        @php
                                            $st = strtolower($rt->trip->status);
                                            $badgeClass = match($st) {
                                                'complete', 'completed' => 'bg-label-success',
                                                'running', 'in_transit' => 'bg-label-primary',
                                                'reject', 'cancelled' => 'bg-label-danger',
                                                default => 'bg-label-warning'
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeClass }} rounded-pill">{{ ucfirst($rt->trip->status) }}</span>
                                    @else
                                        <span class="badge bg-label-secondary rounded-pill">No Trip</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="bx bx-map-pin inv-empty-icon d-block mb-2"></i>
                                    <div class="fw-semibold">No recent trip entries found</div>
                                </td>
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
