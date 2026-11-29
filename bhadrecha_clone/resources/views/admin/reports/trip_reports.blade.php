@extends('admin.layouts.app')

@section('content')
@php
    $tripItems = $trips instanceof \Illuminate\Pagination\AbstractPaginator ? $trips->getCollection() : $trips;
    $totalTrips = method_exists($trips, 'total') ? $trips->total() : $trips->count();
    $pageTotalAmount = $tripItems->sum('total_amount');
    $pageTripExpenses = $tripItems->sum(fn($b) => ($b->trip?->total_fuel_amount ?? 0) + ($b->trip?->total_fasttag_amount ?? 0) + ($b->trip?->total_adblue_amount ?? 0) + ($b->trip?->total_other_amount ?? 0));
    $pageNetProfit = $tripItems->sum(fn($b) => $b->trip ? $b->trip->net_profit : $b->total_amount);
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-trip"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Trip Reports</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Reports</a></li>
                            <li class="breadcrumb-item active">Trip Reports</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.reports.vehicle') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-car me-1"></i> Vehicle Report
                </a>
                <a href="{{ route('admin.reports.driver-trip') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-user me-1"></i> Driver Trip
                </a>
                <a href="{{ route('admin.reports.fuel') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-gas-pump me-1"></i> Fuel Report
                </a>
            </div>
        </div>
    </div>

    {{-- 4-Card KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Total Trips</div>
                    <div class="kpi-value">{{ $totalTrips }}</div>
                    <div class="kpi-sub">Matching trip records</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-list-ul"></i></div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-featured">
                <div>
                    <div class="kpi-label">Billed Total (Page)</div>
                    <div class="kpi-value">₹{{ number_format($pageTotalAmount, 0) }}</div>
                    <div class="kpi-sub">Freight + GST + Other</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-rupee"></i></div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-amber">
                <div>
                    <div class="kpi-label">Trip Expenses (Page)</div>
                    <div class="kpi-value">₹{{ number_format($pageTripExpenses, 0) }}</div>
                    <div class="kpi-sub">Fuel, FastTag, AdBlue, Other</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-gas-pump"></i></div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card {{ $pageNetProfit >= 0 ? 'kpi-emerald' : 'kpi-danger' }}">
                <div>
                    <div class="kpi-label">Net Profit (Page)</div>
                    <div class="kpi-value">₹{{ number_format($pageNetProfit, 0) }}</div>
                    <div class="kpi-sub">Revenue minus expenses</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-trending-up"></i></div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" action="{{ route('admin.reports.trip-reports') }}" class="row g-2 align-items-end">
            <div class="col-md-2 col-sm-6">
                <label class="form-label">Vehicle</label>
                <select name="vehicle_id" class="form-select form-select-sm">
                    <option value="">All Vehicles</option>
                    @foreach($vehicleList as $v)
                    <option value="{{ $v->id }}" {{ request('vehicle_id') == $v->id ? 'selected' : '' }}>{{ $v->vehicle_number }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 col-sm-6">
                <label class="form-label">Trip Status</label>
                <select name="trip_status" class="form-select form-select-sm">
                    <option value="">All</option>
                    <option value="pending" {{ request('trip_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="active" {{ request('trip_status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="complete" {{ request('trip_status') == 'complete' ? 'selected' : '' }}>Complete</option>
                    <option value="reject" {{ request('trip_status') == 'reject' ? 'selected' : '' }}>Reject</option>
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
            <div class="col-md-2 col-sm-6">
                <label class="form-label">Date Sort</label>
                <select name="date_sort" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="latest" {{ request('date_sort', 'latest') == 'latest' ? 'selected' : '' }}>Latest to Oldest</option>
                    <option value="oldest" {{ request('date_sort') == 'oldest' ? 'selected' : '' }}>Oldest to Latest</option>
                </select>
            </div>
            <div class="col-md-2 col-sm-6 d-flex gap-2">
                <button type="submit" class="btn btn-erp-orange btn-sm flex-fill"><i class="bx bx-filter-alt me-1"></i> Filter</button>
                <a href="{{ route('admin.reports.trip-reports') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Reset</a>
            </div>
        </form>
    </div>

    {{-- Detailed Trip Report Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>Detailed Trip Report</h6>
                <span class="badge bg-label-primary fw-semibold">{{ $totalTrips }} Record{{ $totalTrips === 1 ? '' : 's' }}</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.reports.trip-reports.export', 'excel') . '?' . http_build_query(request()->except('page')) }}" class="btn btn-success btn-sm">
                    <i class="bx bx-spreadsheet me-1"></i> Excel
                </a>
                <a href="{{ route('admin.reports.trip-reports.export', 'pdf') . '?' . http_build_query(request()->except('page')) }}" class="btn btn-danger btn-sm">
                    <i class="bx bxs-file-pdf me-1"></i> PDF
                </a>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>LR No</th>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['date_sort' => request('date_sort') === 'oldest' ? 'latest' : 'oldest']) }}" class="text-white text-decoration-none d-inline-flex align-items-center gap-1">
                                Date
                                <i class="bx {{ request('date_sort') === 'oldest' ? 'bx-sort-up' : 'bx-sort-down' }}"></i>
                            </a>
                        </th>
                        <th>Vehicle</th>
                        <th>Driver</th>
                        <th>Route</th>
                        <th class="text-end">Freight</th>
                        <th class="text-end">GST</th>
                        <th class="text-end">Other</th>
                        <th class="text-end">Total</th>
                        <th class="text-end">Bilty Advance</th>
                        <th class="text-end">Trip Advance</th>
                        <th>Payment</th>
                        <th>Trip Status</th>
                        <th class="text-end">Fuel Exp</th>
                        <th class="text-end">FastTag</th>
                        <th class="text-end">AdBlue</th>
                        <th class="text-end">Other Exp</th>
                        <th class="text-end">Net Profit</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($trips as $builty)
                    @php
                        $trip = $builty->trip;
                        $fuelAmt = $trip?->total_fuel_amount ?? 0;
                        $fasttagAmt = $trip?->total_fasttag_amount ?? 0;
                        $adblueAmt = $trip?->total_adblue_amount ?? 0;
                        $otherAmt = $trip?->total_other_amount ?? 0;
                        $advanceAmt = $trip?->total_advance_amount ?? 0;
                        $netProfit = $trip ? $trip->net_profit : $builty->total_amount;
                    @endphp
                    <tr>
                        <td class="text-nowrap">
                            <span class="billing-lr-pill">{{ $builty->lr_no }}</span>
                        </td>
                        <td class="text-nowrap">{{ $builty->lr_date?->format('d-m-Y') ?? '-' }}</td>
                        <td class="text-nowrap fw-semibold text-dark">{{ $builty->vehicle?->vehicle_number ?? '-' }}</td>
                        <td class="text-nowrap">{{ $builty->driver?->name ?? '-' }}</td>
                        <td class="text-nowrap text-muted">{{ $builty->originCity?->name ?? $builty->from_city }} → {{ $builty->destinationCity?->name ?? $builty->to_city }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($builty->freight_charges, 0) }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($builty->gst_amount, 0) }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($builty->other_charges, 0) }}</td>
                        <td class="text-end text-nowrap fw-bold text-dark">₹{{ number_format($builty->total_amount, 0) }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($builty->advance_amount, 0) }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($advanceAmt, 0) }}</td>
                        <td><span class="badge bg-label-{{ $builty->payment_type == 'paid' ? 'success' : 'warning' }}">{{ ucfirst($builty->payment_type) }}</span></td>
                        <td>
                            @if($trip)
                                <span class="badge bg-label-{{ $trip->status === 'complete' ? 'success' : ($trip->status === 'reject' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($trip->status) }}
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">₹{{ number_format($fuelAmt, 0) }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($fasttagAmt, 0) }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($adblueAmt, 0) }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($otherAmt, 0) }}</td>
                        <td class="text-end text-nowrap">
                            <span class="{{ $netProfit >= 0 ? 'text-success fw-bold' : 'text-danger fw-bold' }}">
                                ₹{{ number_format($netProfit, 0) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="18" class="text-center py-5 text-muted">
                            <i class="bx bx-trip inv-empty-icon d-block mb-2"></i>
                            <div class="fw-semibold">No data found</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($trips, 'links') && $trips->hasPages())
            <div class="px-3 py-2 border-top bg-light">
                {{ $trips->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
