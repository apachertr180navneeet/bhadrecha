@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-book-open"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Customer Ledger</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Reports</a></li>
                            <li class="breadcrumb-item active">Customer Ledger</li>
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
                <a href="{{ route('admin.reports.driver-trip') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-user me-1"></i> Driver Trip
                </a>
            </div>
        </div>
    </div>

    {{-- Filter & Export Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" action="{{ route('admin.reports.customer-ledger') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label">Select Customer (Consignee) <span class="text-danger">*</span></label>
                <select name="consignee_id" class="form-select form-select-sm" required>
                    <option value="">Select Customer</option>
                    @foreach($consignees as $consignee)
                    <option value="{{ $consignee->id }}" {{ request('consignee_id') == $consignee->id ? 'selected' : '' }}>{{ $consignee->name }} {{ $consignee->phone ? '(' . $consignee->phone . ')' : '' }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Date Sort</label>
                <select name="date_sort" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="latest" {{ request('date_sort', 'latest') == 'latest' ? 'selected' : '' }}>Latest to Oldest</option>
                    <option value="oldest" {{ request('date_sort') == 'oldest' ? 'selected' : '' }}>Oldest to Latest</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-erp-orange btn-sm flex-fill"><i class="bx bx-search me-1"></i> View Ledger</button>
                <a href="{{ route('admin.reports.customer-ledger') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Reset</a>
            </div>
            @if(request('consignee_id'))
            <div class="col-md-2 d-flex justify-content-md-end gap-2">
                <a href="{{ route('admin.reports.customer-ledger.export', 'excel') . '?' . http_build_query(request()->except('page')) }}" class="btn btn-success btn-sm">
                    <i class="bx bx-spreadsheet me-1"></i> Excel
                </a>
                <a href="{{ route('admin.reports.customer-ledger.export', 'pdf') . '?' . http_build_query(request()->except('page')) }}" class="btn btn-danger btn-sm">
                    <i class="bx bxs-file-pdf me-1"></i> PDF
                </a>
            </div>
            @endif
        </form>
    </div>

    @if($selectedConsignee)
    {{-- Customer Details Panel --}}
    <div class="billing-panel-card mb-3">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bx bx-user-pin me-2"></i>Customer Details</h5>
            <span class="billing-panel-count">{{ $selectedConsignee->city ?? 'Customer' }}</span>
        </div>
        <div class="card-body p-3">
            <div class="billing-panel-box-white mb-0">
                <div class="row g-2">
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Name</div>
                        <div class="fw-bold text-dark">{{ $selectedConsignee->name }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Phone</div>
                        <div class="fw-semibold text-dark">{{ $selectedConsignee->phone ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Email</div>
                        <div class="fw-semibold text-dark">{{ $selectedConsignee->email ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">GSTIN</div>
                        <div class="fw-semibold text-dark">{{ $selectedConsignee->gstin ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">City</div>
                        <div class="fw-semibold text-dark">{{ $selectedConsignee->city ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Address</div>
                        <div class="fw-semibold text-dark">{{ $selectedConsignee->address ?? 'N/A' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($summary)
    {{-- 6-Card Summary KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-xl-2 col-md-4 col-6">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Total LR</div>
                    <div class="kpi-value">{{ $summary->total_lr }}</div>
                    <div class="kpi-sub">Bilty count</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-receipt"></i></div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-6">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Freight</div>
                    <div class="kpi-value">₹{{ number_format($summary->total_freight, 0) }}</div>
                    <div class="kpi-sub">Base freight</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-package"></i></div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-6">
            <div class="erp-kpi-card kpi-amber">
                <div>
                    <div class="kpi-label">GST</div>
                    <div class="kpi-value">₹{{ number_format($summary->total_gst, 0) }}</div>
                    <div class="kpi-sub">Tax billed</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-calculator"></i></div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-6">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Other</div>
                    <div class="kpi-value">₹{{ number_format($summary->total_other, 0) }}</div>
                    <div class="kpi-sub">Extra charges</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-plus-circle"></i></div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-6">
            <div class="erp-kpi-card kpi-emerald">
                <div>
                    <div class="kpi-label">Total</div>
                    <div class="kpi-value">₹{{ number_format($summary->total_amount, 0) }}</div>
                    <div class="kpi-sub">Gross billed</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-rupee"></i></div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 col-6">
            <div class="erp-kpi-card kpi-danger">
                <div>
                    <div class="kpi-label">Due</div>
                    <div class="kpi-value">₹{{ number_format($summary->total_remaining, 0) }}</div>
                    <div class="kpi-sub">Outstanding</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-error-circle"></i></div>
            </div>
        </div>
    </div>
    @endif

    {{-- Transactions Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>Transactions</h6>
            <span class="badge bg-label-primary fw-semibold">
                Showing {{ $transactions->firstItem() ?? 0 }} - {{ $transactions->lastItem() ?? 0 }} of {{ $transactions->total() ?? 0 }}
            </span>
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
                        <th>From → To</th>
                        <th>Vehicle</th>
                        <th class="text-end">Freight</th>
                        <th class="text-end">GST</th>
                        <th class="text-end">Other</th>
                        <th class="text-end">Total</th>
                        <th class="text-end">Paid</th>
                        <th class="text-end">Due</th>
                        <th>Payment</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $b)
                    @php
                        $due = $b->remaining_amount ?? ($b->total_amount - $b->advance_amount);
                    @endphp
                    <tr>
                        <td class="text-nowrap">
                            <span class="billing-lr-pill">{{ $b->lr_no }}</span>
                        </td>
                        <td class="text-nowrap">{{ $b->lr_date?->format('d-m-Y') ?? '-' }}</td>
                        <td class="text-muted">{{ $b->originCity?->name ?? $b->from_city }} → {{ $b->destinationCity?->name ?? $b->to_city }}</td>
                        <td class="text-nowrap fw-semibold text-dark">{{ $b->vehicle?->vehicle_number ?? '-' }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($b->freight_charges, 2) }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($b->gst_amount, 2) }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($b->other_charges, 2) }}</td>
                        <td class="text-end text-nowrap fw-bold text-dark">₹{{ number_format($b->total_amount, 2) }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($b->advance_amount, 2) }}</td>
                        <td class="text-end text-nowrap">
                            <span class="{{ $due > 0 ? 'text-danger fw-bold' : 'text-success fw-semibold' }}">₹{{ number_format($due, 2) }}</span>
                        </td>
                        <td><span class="badge bg-label-{{ $b->payment_type == 'paid' ? 'success' : 'warning' }}">{{ ucfirst($b->payment_type) }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="text-center py-5 text-muted">
                            <i class="bx bx-book-open inv-empty-icon d-block mb-2"></i>
                            <div class="fw-semibold">No transactions found for this customer</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
                @if($summary && $transactions->count() > 0)
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="4" class="text-end">Totals:</td>
                        <td class="text-end text-nowrap">₹{{ number_format($summary->total_freight, 2) }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($summary->total_gst, 2) }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($summary->total_other, 2) }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($summary->total_amount, 2) }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($summary->total_advance, 2) }}</td>
                        <td class="text-end text-nowrap text-danger">₹{{ number_format($summary->total_remaining, 2) }}</td>
                        <td></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
        @if(method_exists($transactions, 'links') && $transactions->hasPages())
        <div class="px-3 py-2 border-top bg-light">
            {{ $transactions->withQueryString()->links() }}
        </div>
        @endif
    </div>
    @elseif(request()->has('consignee_id'))
    <div class="alert alert-info shadow-sm">
        <i class="bx bx-info-circle me-1"></i> Please select a customer to view the ledger.
    </div>
    @endif
</div>
@endsection
