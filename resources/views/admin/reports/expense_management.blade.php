@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-wallet"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Expense Management Report</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Reports</a></li>
                            <li class="breadcrumb-item active">Expense Management</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.reports.expense-management.export', 'excel') . '?' . http_build_query(request()->except('page')) }}" class="btn btn-success btn-sm">
                    <i class="bx bx-spreadsheet me-1"></i> Export Excel
                </a>
                <a href="{{ route('admin.reports.expense-management.export', 'pdf') . '?' . http_build_query(request()->except('page')) }}" class="btn btn-danger btn-sm">
                    <i class="bx bxs-file-pdf me-1"></i> Export PDF
                </a>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" action="{{ route('admin.reports.expense-management') }}" class="row g-2 align-items-end">
            <div class="col-md-3 col-sm-6">
                <label class="form-label">From Date</label>
                <input type="date" max="9999-12-31" name="from_date" class="form-control form-control-sm" value="{{ $fromDate }}">
            </div>
            <div class="col-md-3 col-sm-6">
                <label class="form-label">To Date</label>
                <input type="date" max="9999-12-31" name="to_date" class="form-control form-control-sm" value="{{ $toDate }}">
            </div>
            <div class="col-md-3 col-sm-6">
                <label class="form-label">Vehicle</label>
                <select name="vehicle_id" class="form-select form-select-sm">
                    <option value="">All Vehicles</option>
                    @foreach(\App\Models\Vehicle::where('status', 'active')->orderBy('vehicle_number')->get() as $vehicle)
                        <option value="{{ $vehicle->id }}" {{ request('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                            {{ $vehicle->vehicle_number }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 col-sm-6 d-flex gap-2">
                <button type="submit" class="btn btn-erp-orange btn-sm flex-fill"><i class="bx bx-filter-alt me-1"></i> Filter</button>
                <a href="{{ route('admin.reports.expense-management') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Reset</a>
            </div>
        </form>
    </div>

    {{-- 3-Card Primary KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-amber">
                <div>
                    <div class="kpi-label">Trip Expenses</div>
                    <div class="kpi-value">₹{{ number_format($totalTripExpenses, 0) }}</div>
                    <div class="kpi-sub">Fuel · FastTag · AdBlue · Other · Advance</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-trip"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Maintenance Expenses</div>
                    <div class="kpi-value">₹{{ number_format($totalMaintenanceExpenses, 0) }}</div>
                    <div class="kpi-sub">Service · Breakdown · Spare Parts</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-wrench"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-featured">
                <div>
                    <div class="kpi-label">Grand Total</div>
                    <div class="kpi-value">₹{{ number_format($grandTotal, 0) }}</div>
                    <div class="kpi-sub">Combined operational spend</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-rupee"></i></div>
            </div>
        </div>
    </div>

    {{-- 8-Head Category Breakdown --}}
    <div class="billing-panel-card mb-3">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bx bx-category me-2"></i>Expense Breakdown by Head</h5>
            <span class="billing-panel-count">8 Categories</span>
        </div>
        <div class="card-body p-3">
            <div class="row g-2">
                <div class="col-xl-3 col-md-4 col-6">
                    <div class="billing-panel-box-white h-100 mb-0">
                        <div class="small text-muted fw-semibold mb-1"><i class="bx bx-gas-pump me-1 text-info"></i>Fuel</div>
                        <div class="fs-5 fw-bold text-dark">₹{{ number_format($totalFuelAmt, 0) }}</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-4 col-6">
                    <div class="billing-panel-box-white h-100 mb-0">
                        <div class="small text-muted fw-semibold mb-1"><i class="bx bx-credit-card me-1 text-warning"></i>FastTag</div>
                        <div class="fs-5 fw-bold text-dark">₹{{ number_format($totalFastTag, 0) }}</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-4 col-6">
                    <div class="billing-panel-box-white h-100 mb-0">
                        <div class="small text-muted fw-semibold mb-1"><i class="bx bx-droplet me-1 text-primary"></i>AdBlue</div>
                        <div class="fs-5 fw-bold text-dark">₹{{ number_format($totalAdBlue, 0) }}</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-4 col-6">
                    <div class="billing-panel-box-white h-100 mb-0">
                        <div class="small text-muted fw-semibold mb-1"><i class="bx bx-receipt me-1 text-secondary"></i>Other Trip Expenses</div>
                        <div class="fs-5 fw-bold text-dark">₹{{ number_format($totalOtherExp, 0) }}</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-4 col-6">
                    <div class="billing-panel-box-white h-100 mb-0">
                        <div class="small text-muted fw-semibold mb-1"><i class="bx bx-wrench me-1 text-success"></i>Maintenance</div>
                        <div class="fs-5 fw-bold text-dark">₹{{ number_format($totalMaintenance, 0) }}</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-4 col-6">
                    <div class="billing-panel-box-white h-100 mb-0">
                        <div class="small text-muted fw-semibold mb-1"><i class="bx bx-error-alt me-1 text-danger"></i>Breakdown</div>
                        <div class="fs-5 fw-bold text-dark">₹{{ number_format($totalBreakdown, 0) }}</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-4 col-6">
                    <div class="billing-panel-box-white h-100 mb-0">
                        <div class="small text-muted fw-semibold mb-1"><i class="bx bx-cog me-1 text-primary"></i>Spare Parts</div>
                        <div class="fs-5 fw-bold text-dark">₹{{ number_format($totalSparePart, 0) }}</div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-4 col-6">
                    <div class="billing-panel-box-white h-100 mb-0">
                        <div class="small text-muted fw-semibold mb-1"><i class="bx bx-money me-1 text-success"></i>Trip Advance</div>
                        <div class="fs-5 fw-bold text-success">₹{{ number_format($totalTripAdvance, 0) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Vehicle-wise Expense Summary Table --}}
    <div class="fuel-table-card mb-3">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>Vehicle-wise Expense Summary</h6>
            <span class="badge bg-label-primary fw-semibold">{{ count($vehicles) }} Vehicle{{ count($vehicles) === 1 ? '' : 's' }}</span>
        </div>
        <div class="table-responsive">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Vehicle</th>
                        <th class="text-end">Fuel</th>
                        <th class="text-end">FastTag</th>
                        <th class="text-end">AdBlue</th>
                        <th class="text-end">Other Trip</th>
                        <th class="text-end">Advance</th>
                        <th class="text-end">Maintenance</th>
                        <th class="text-end">Breakdown</th>
                        <th class="text-end">Spare Parts</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehicles as $i => $v)
                    <tr>
                        <td class="text-muted fw-semibold">{{ $i + 1 }}</td>
                        <td class="text-nowrap">
                            <span class="billing-lr-pill">{{ $v->vehicle_number }}</span>
                        </td>
                        <td class="text-end text-nowrap">₹{{ number_format($v->fuel_expense, 0) }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($v->fasttag_expense, 0) }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($v->adblue_expense, 0) }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($v->other_expense, 0) }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($v->advance_expense, 0) }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($v->maintenance_cost, 0) }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($v->breakdown_cost, 0) }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($v->spare_part_cost, 0) }}</td>
                        <td class="text-end text-nowrap fw-bold text-dark">₹{{ number_format($v->total_expense, 0) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="text-center py-5 text-muted">
                            <i class="bx bx-wallet inv-empty-icon d-block mb-2"></i>
                            <div class="fw-semibold">No expense data found for the selected period.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent Expense Detail Tables --}}
    <div class="row g-3">
        <div class="col-lg-6">
            <div class="fuel-table-card h-100">
                <div class="px-3 py-2 border-bottom bg-light d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-gas-pump me-1 text-info"></i>Recent Fuel Expenses</h6>
                    <span class="badge bg-label-info fw-semibold">{{ count($recentFuelDetails) }}</span>
                </div>
                <div class="table-responsive">
                    <table class="table fuel-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Vehicle</th>
                                <th>Pump</th>
                                <th class="text-end">Qty (L)</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentFuelDetails as $fd)
                            <tr>
                                <td class="text-nowrap">{{ $fd->date->format('d-m-Y') }}</td>
                                <td class="text-nowrap fw-semibold text-dark">{{ $fd->trip?->builty?->vehicle?->vehicle_number ?? '-' }}</td>
                                <td class="text-muted">{{ $fd->fuelPump?->name ?? '-' }}</td>
                                <td class="text-end text-nowrap">{{ number_format($fd->quantity, 2) }}</td>
                                <td class="text-end text-nowrap fw-bold text-dark">₹{{ number_format($fd->amount, 0) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No fuel expenses</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="fuel-table-card h-100">
                <div class="px-3 py-2 border-bottom bg-light d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-credit-card me-1 text-warning"></i>Recent FastTag Expenses</h6>
                    <span class="badge bg-label-warning fw-semibold">{{ count($recentFastTagDetails) }}</span>
                </div>
                <div class="table-responsive">
                    <table class="table fuel-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Vehicle</th>
                                <th>Description</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentFastTagDetails as $ft)
                            <tr>
                                <td class="text-nowrap">{{ $ft->transaction_time ? $ft->transaction_time->format('d-m-Y') : ($ft->created_at ? $ft->created_at->format('d-m-Y') : '-') }}</td>
                                <td class="text-nowrap fw-semibold text-dark">{{ $ft->trip?->builty?->vehicle?->vehicle_number ?? '-' }}</td>
                                <td class="text-muted">{{ Str::limit($ft->description, 30) }}</td>
                                <td class="text-end text-nowrap fw-bold text-dark">₹{{ number_format($ft->amount, 0) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">No FastTag expenses</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="fuel-table-card h-100">
                <div class="px-3 py-2 border-bottom bg-light d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-droplet me-1 text-primary"></i>Recent AdBlue Expenses</h6>
                    <span class="badge bg-label-primary fw-semibold">{{ count($recentAdBlueDetails) }}</span>
                </div>
                <div class="table-responsive">
                    <table class="table fuel-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Vehicle</th>
                                <th class="text-end">Qty</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentAdBlueDetails as $ab)
                            <tr>
                                <td class="text-nowrap">{{ $ab->date->format('d-m-Y') }}</td>
                                <td class="text-nowrap fw-semibold text-dark">{{ $ab->trip?->builty?->vehicle?->vehicle_number ?? '-' }}</td>
                                <td class="text-end text-nowrap">{{ number_format($ab->quantity, 2) }}</td>
                                <td class="text-end text-nowrap fw-bold text-dark">₹{{ number_format($ab->amount, 0) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">No AdBlue expenses</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="fuel-table-card h-100">
                <div class="px-3 py-2 border-bottom bg-light d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-receipt me-1 text-secondary"></i>Recent Other Trip Expenses</h6>
                    <span class="badge bg-label-secondary fw-semibold">{{ count($recentOtherDetails) }}</span>
                </div>
                <div class="table-responsive">
                    <table class="table fuel-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Vehicle</th>
                                <th>Title</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOtherDetails as $od)
                            <tr>
                                <td class="text-nowrap">{{ $od->date->format('d-m-Y') }}</td>
                                <td class="text-nowrap fw-semibold text-dark">{{ $od->trip?->builty?->vehicle?->vehicle_number ?? '-' }}</td>
                                <td class="text-muted">{{ $od->title }}</td>
                                <td class="text-end text-nowrap fw-bold text-dark">₹{{ number_format($od->amount, 0) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">No other expenses</td>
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
