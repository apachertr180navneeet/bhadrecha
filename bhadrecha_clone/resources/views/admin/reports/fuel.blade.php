@extends('admin.layouts.app')

@section('content')
@php
    $totalFuelRows = method_exists($fuelDetails, 'total') ? $fuelDetails->total() : $fuelDetails->count();
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-gas-pump"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Fuel Report</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Reports</a></li>
                            <li class="breadcrumb-item active">Fuel Report</li>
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
                    <div class="kpi-sub">Total fuel dispensed</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-gas-pump"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-featured">
                <div>
                    <div class="kpi-label">Total Amount</div>
                    <div class="kpi-value">₹{{ number_format($summary->total_amount, 2) }}</div>
                    <div class="kpi-sub">Filtered fuel spend</div>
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
        <form method="GET" action="{{ route('admin.reports.fuel') }}" class="row g-2 align-items-end">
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
                <label class="form-label">Fuel Company</label>
                <select name="fuel_company_id" id="fuel_company_id" class="form-select form-select-sm">
                    <option value="">All Companies</option>
                    @foreach($fuelCompanies as $fc)
                    <option value="{{ $fc->id }}" {{ request('fuel_company_id') == $fc->id ? 'selected' : '' }}>{{ $fc->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 col-sm-6">
                <label class="form-label">Fuel Pump</label>
                <select name="fuel_pump_id" id="fuel_pump_id" class="form-select form-select-sm">
                    <option value="">All Pumps</option>
                    @foreach($fuelPumps as $fp)
                    <option value="{{ $fp->id }}" data-company-id="{{ $fp->fuel_company_id }}" {{ request('fuel_pump_id') == $fp->id ? 'selected' : '' }}>{{ $fp->name }}</option>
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
            <div class="col-md-10 d-flex justify-content-md-end gap-2 pt-1">
                <button type="submit" class="btn btn-erp-orange btn-sm"><i class="bx bx-filter-alt me-1"></i> Filter</button>
                <a href="{{ route('admin.reports.fuel') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Reset</a>
            </div>
        </form>
    </div>

    {{-- Fuel Consumption Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>Fuel Consumption Details</h6>
                <span class="badge bg-label-primary fw-semibold">{{ $totalFuelRows }} Record{{ $totalFuelRows === 1 ? '' : 's' }}</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.reports.fuel.export', 'excel') . '?' . http_build_query(request()->except('page')) }}" class="btn btn-success btn-sm">
                    <i class="bx bx-spreadsheet me-1"></i> Excel
                </a>
                <a href="{{ route('admin.reports.fuel.export', 'pdf') . '?' . http_build_query(request()->except('page')) }}" class="btn btn-danger btn-sm">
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
                        <th>Pump</th>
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
                    @forelse($fuelDetails as $fd)
                    <tr>
                        <td class="text-nowrap">{{ $fd->date?->format('d-m-Y') ?? '-' }}</td>
                        <td class="text-nowrap">
                            @if($fd->trip?->builty?->vehicle?->vehicle_number)
                                <span class="billing-lr-pill">{{ $fd->trip->builty->vehicle->vehicle_number }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="fw-semibold text-dark">{{ $fd->fuelPump?->name ?? '-' }}</td>
                        <td class="text-muted">{{ $fd->fuelCompany?->name ?? '-' }}</td>
                        <td>
                            @php
                                $pt = strtolower($fd->payment_type ?? '');
                                $badgeClass = match($pt) {
                                    'cash' => 'bg-label-success',
                                    'debit' => 'bg-label-info',
                                    'credit' => 'bg-label-warning',
                                    default => 'bg-label-secondary',
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ ucfirst($fd->payment_type ?? '-') }}</span>
                        </td>
                        <td class="text-end text-nowrap">{{ number_format($fd->quantity, 2) }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($fd->rate, 2) }}</td>
                        <td class="text-end text-nowrap fw-bold text-dark">₹{{ number_format($fd->amount, 2) }}</td>
                        <td class="text-end text-nowrap">{{ number_format($fd->km, 2) }}</td>
                        <td class="text-nowrap text-muted">{{ $fd->trip?->builty?->lr_no ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-5 text-muted">
                            <i class="bx bx-gas-pump inv-empty-icon d-block mb-2"></i>
                            <div class="fw-semibold">No data found</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($fuelDetails, 'links') && $fuelDetails->hasPages())
            <div class="px-3 py-2 border-top bg-light">
                {{ $fuelDetails->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const companySelect = document.getElementById('fuel_company_id');
        const pumpSelect = document.getElementById('fuel_pump_id');

        if (companySelect && pumpSelect) {
            const pumpOptions = Array.from(pumpSelect.options).filter(opt => opt.value !== "");

            function filterPumps() {
                const selectedCompany = companySelect.value;

                pumpOptions.forEach(opt => {
                    opt.hidden = !(selectedCompany === "" || opt.dataset.companyId === selectedCompany);
                });

                const selectedPumpOption = pumpSelect.options[pumpSelect.selectedIndex];
                if (selectedPumpOption && selectedPumpOption.value !== "" && selectedPumpOption.hidden) {
                    pumpSelect.value = "";
                }
            }

            companySelect.addEventListener('change', filterPumps);
            filterPumps();
        }
    });
</script>
@endpush
