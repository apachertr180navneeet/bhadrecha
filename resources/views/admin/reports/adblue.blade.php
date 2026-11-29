@extends('admin.layouts.app')

@section('content')
@php
    $totalAdblueRows = method_exists($adblueDetails, 'total') ? $adblueDetails->total() : $adblueDetails->count();
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-droplet"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">AdBlue Report</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Reports</a></li>
                            <li class="breadcrumb-item active">AdBlue Report</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.reports.vehicle') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-car me-1"></i> Vehicle Report
                </a>
                <a href="{{ route('admin.reports.trip-reports') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-trip me-1"></i> Trip Reports
                </a>
                <a href="{{ route('admin.reports.fuel') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-gas-pump me-1"></i> Fuel Report
                </a>
            </div>
        </div>
    </div>

    @if($summary)
    {{-- 3-Card KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-amber">
                <div>
                    <div class="kpi-label">Total Quantity</div>
                    <div class="kpi-value">{{ number_format($summary->total_qty, 2) }} L</div>
                    <div class="kpi-sub">Total AdBlue dispensed</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-droplet"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-featured">
                <div>
                    <div class="kpi-label">Total Amount</div>
                    <div class="kpi-value">₹{{ number_format($summary->total_amount, 2) }}</div>
                    <div class="kpi-sub">Filtered AdBlue spend</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-rupee"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-emerald">
                <div>
                    <div class="kpi-label">Total KM</div>
                    <div class="kpi-value">{{ number_format($summary->total_km, 2) }}</div>
                    <div class="kpi-sub">Recorded odometer distance</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-tachometer"></i></div>
            </div>
        </div>
    </div>
    @endif

    {{-- Filter Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" action="{{ route('admin.reports.adblue') }}" class="row g-2 align-items-end">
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
                <label class="form-label">AdBlue Company</label>
                <select name="adblue_company_id" id="adblue_company_id" class="form-select form-select-sm">
                    <option value="">All Companies</option>
                    @foreach($adblueCompanies as $ac)
                    <option value="{{ $ac->id }}" {{ request('adblue_company_id') == $ac->id ? 'selected' : '' }}>{{ $ac->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 col-sm-6">
                <label class="form-label">Payment Type</label>
                <select name="payment_type" class="form-select form-select-sm">
                    <option value="">All Types</option>
                    <option value="credit" {{ request('payment_type') == 'credit' ? 'selected' : '' }}>Credit</option>
                    <option value="debit" {{ request('payment_type') == 'debit' ? 'selected' : '' }}>Debit</option>
                    <option value="cash" {{ request('payment_type') == 'cash' ? 'selected' : '' }}>Cash</option>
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
            <div class="col-12 d-flex justify-content-end gap-2 pt-1">
                <button type="submit" class="btn btn-erp-orange btn-sm"><i class="bx bx-filter-alt me-1"></i> Filter</button>
                <a href="{{ route('admin.reports.adblue') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Reset</a>
            </div>
        </form>
    </div>

    {{-- AdBlue Consumption Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>AdBlue Consumption Details</h6>
                <span class="badge bg-label-primary fw-semibold">{{ $totalAdblueRows }} Record{{ $totalAdblueRows === 1 ? '' : 's' }}</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.reports.adblue.export', 'excel') . '?' . http_build_query(request()->except('page')) }}" class="btn btn-success btn-sm">
                    <i class="bx bx-spreadsheet me-1"></i> Excel
                </a>
                <a href="{{ route('admin.reports.adblue.export', 'pdf') . '?' . http_build_query(request()->except('page')) }}" class="btn btn-danger btn-sm">
                    <i class="bx bxs-file-pdf me-1"></i> PDF
                </a>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>
                            <a href="{{ request()->fullUrlWithQuery(['date_sort' => request('date_sort') === 'oldest' ? 'latest' : 'oldest']) }}" class="text-white text-decoration-none d-inline-flex align-items-center gap-1">
                                Date
                                <i class="bx {{ request('date_sort') === 'oldest' ? 'bx-sort-up' : 'bx-sort-down' }}"></i>
                            </a>
                        </th>
                        <th>Vehicle</th>
                        <th>Company</th>
                        <th>Payment Type</th>
                        <th class="text-end">Qty (L)</th>
                        <th class="text-end">Rate</th>
                        <th class="text-end">Amount</th>
                        <th class="text-end">KM</th>
                        <th>LR No</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($adblueDetails as $ad)
                    <tr>
                        <td class="text-nowrap">{{ $ad->date?->format('d-m-Y') ?? '-' }}</td>
                        <td class="text-nowrap">
                            @if($ad->trip?->builty?->vehicle?->vehicle_number)
                                <span class="billing-lr-pill">{{ $ad->trip->builty->vehicle->vehicle_number }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="fw-semibold text-dark">{{ $ad->adblueCompany?->name ?? '-' }}</td>
                        <td>
                            @php
                                $pt = strtolower($ad->payment_type ?? '');
                                $badgeClass = match($pt) {
                                    'cash' => 'bg-label-success',
                                    'debit' => 'bg-label-info',
                                    'credit' => 'bg-label-warning',
                                    default => 'bg-label-secondary',
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ ucfirst($ad->payment_type ?? '-') }}</span>
                        </td>
                        <td class="text-end text-nowrap">{{ number_format($ad->quantity, 2) }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($ad->rate, 2) }}</td>
                        <td class="text-end text-nowrap fw-bold text-dark">₹{{ number_format($ad->amount, 2) }}</td>
                        <td class="text-end text-nowrap">{{ number_format($ad->km, 2) }}</td>
                        <td class="text-nowrap text-muted">{{ $ad->trip?->builty?->lr_no ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="bx bx-droplet inv-empty-icon d-block mb-2"></i>
                            <div class="fw-semibold">No data found</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($adblueDetails, 'links'))
            @if($adblueDetails->hasPages())
            <div class="px-3 py-2 border-top bg-light">
                {{ $adblueDetails->withQueryString()->links() }}
            </div>
            @endif
        @endif
    </div>
</div>
@endsection
