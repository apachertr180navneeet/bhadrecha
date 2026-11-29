@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-calculator"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">GST &amp; Tax Report</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Reports</a></li>
                            <li class="breadcrumb-item active">GST &amp; Tax</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.reports.gst-tax.export', 'excel') . '?' . http_build_query(request()->except('page')) }}" class="btn btn-success btn-sm">
                    <i class="bx bx-spreadsheet me-1"></i> Export Excel
                </a>
                <a href="{{ route('admin.reports.gst-tax.export', 'pdf') . '?' . http_build_query(request()->except('page')) }}" class="btn btn-danger btn-sm">
                    <i class="bx bxs-file-pdf me-1"></i> Export PDF
                </a>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" action="{{ route('admin.reports.gst-tax') }}" class="row g-2 align-items-end">
            <div class="col-md-2 col-sm-6">
                <label class="form-label">From Date</label>
                <input type="date" max="9999-12-31" name="from_date" class="form-control form-control-sm" value="{{ $fromDate }}">
            </div>
            <div class="col-md-2 col-sm-6">
                <label class="form-label">To Date</label>
                <input type="date" max="9999-12-31" name="to_date" class="form-control form-control-sm" value="{{ $toDate }}">
            </div>
            <div class="col-md-2 col-sm-6">
                <label class="form-label">GST Rate</label>
                <select name="gst_master_id" class="form-select form-select-sm">
                    <option value="">All Rates</option>
                    @foreach($gstMasters as $gm)
                        <option value="{{ $gm->id }}" {{ request('gst_master_id') == $gm->id ? 'selected' : '' }}>{{ $gm->gst_rate }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 col-sm-6">
                <label class="form-label">Vehicle</label>
                <select name="vehicle_id" class="form-select form-select-sm">
                    <option value="">All Vehicles</option>
                    @foreach($vehicles as $v)
                        <option value="{{ $v->id }}" {{ request('vehicle_id') == $v->id ? 'selected' : '' }}>{{ $v->vehicle_number }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 col-sm-6 d-flex gap-2">
                <button type="submit" class="btn btn-erp-orange btn-sm flex-fill"><i class="bx bx-filter-alt me-1"></i> Filter</button>
                <a href="{{ route('admin.reports.gst-tax') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Reset</a>
            </div>
        </form>
    </div>

    {{-- 4-Card KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Total Bills</div>
                    <div class="kpi-value">{{ $totalBills }}</div>
                    <div class="kpi-sub">Taxable consignments</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-receipt"></i></div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Total Freight</div>
                    <div class="kpi-value">₹{{ number_format($totalFreight, 0) }}</div>
                    <div class="kpi-sub">Base freight value</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-package"></i></div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-amber">
                <div>
                    <div class="kpi-label">Total GST</div>
                    <div class="kpi-value">₹{{ number_format($totalGst, 0) }}</div>
                    <div class="kpi-sub">Tax amount collected</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-calculator"></i></div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-emerald">
                <div>
                    <div class="kpi-label">Total Amount</div>
                    <div class="kpi-value">₹{{ number_format($totalAmount, 0) }}</div>
                    <div class="kpi-sub">Gross billed value</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-rupee"></i></div>
            </div>
        </div>
    </div>

    @if($gstBreakdown->count() > 0)
    {{-- GST Rate-wise Summary --}}
    <div class="fuel-table-card mb-3">
        <div class="px-3 py-2 border-bottom bg-light d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-pie-chart-alt-2 me-1 text-primary"></i>GST Rate-wise Summary</h6>
            <span class="badge bg-label-primary fw-semibold">{{ $gstBreakdown->count() }} Slab{{ $gstBreakdown->count() === 1 ? '' : 's' }}</span>
        </div>
        <div class="table-responsive">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>GST Rate</th>
                        <th class="text-center">Bills</th>
                        <th class="text-end">Freight</th>
                        <th class="text-end">GST Amount</th>
                        <th class="text-end">Other Charges</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($gstBreakdown as $rate => $data)
                    <tr>
                        <td class="fw-bold text-dark">{{ $rate }}</td>
                        <td class="text-center"><span class="badge bg-label-primary">{{ $data['count'] }}</span></td>
                        <td class="text-end text-nowrap">₹{{ number_format($data['freight'], 0) }}</td>
                        <td class="text-end text-nowrap fw-semibold text-warning">₹{{ number_format($data['gst'], 0) }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($data['other'], 0) }}</td>
                        <td class="text-end text-nowrap fw-bold text-dark">₹{{ number_format($data['total'], 0) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <th>Total</th>
                        <th class="text-center">{{ $totalBills }}</th>
                        <th class="text-end text-nowrap">₹{{ number_format($totalFreight, 0) }}</th>
                        <th class="text-end text-nowrap">₹{{ number_format($totalGst, 0) }}</th>
                        <th class="text-end text-nowrap">₹{{ number_format($totalOtherCharges, 0) }}</th>
                        <th class="text-end text-nowrap">₹{{ number_format($totalAmount, 0) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    @endif

    {{-- Bill-wise Details --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>Bill-wise Details</h6>
            <span class="badge bg-label-primary fw-semibold">{{ count($bulties) }} Bill{{ count($bulties) === 1 ? '' : 's' }}</span>
        </div>
        <div class="table-responsive p-2">
            <table class="table fuel-table align-middle mb-0" id="gstTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>LR No</th>
                        <th>Date</th>
                        <th>Consignor</th>
                        <th>Consignee</th>
                        <th>From → To</th>
                        <th>Vehicle</th>
                        <th class="text-end">Freight</th>
                        <th class="text-center">GST Rate</th>
                        <th class="text-end">GST</th>
                        <th class="text-end">Other</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bulties as $b)
                    <tr>
                        <td class="text-muted fw-semibold">{{ $loop->iteration }}</td>
                        <td class="text-nowrap">
                            <span class="billing-lr-pill">{{ $b->lr_no }}</span>
                        </td>
                        <td class="text-nowrap">{{ $b->lr_date->format('d-m-Y') }}</td>
                        <td>{{ $b->consignor?->name ?? '-' }}</td>
                        <td>{{ $b->consignee?->name ?? '-' }}</td>
                        <td class="text-muted">{{ $b->originCity?->name ?? '-' }} → {{ $b->destinationCity?->name ?? '-' }}</td>
                        <td class="text-nowrap fw-semibold text-dark">{{ $b->vehicle?->vehicle_number ?? '-' }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($b->freight_charges, 0) }}</td>
                        <td class="text-center"><span class="badge bg-label-info">{{ $b->gstMaster?->gst_rate ?? 'N/A' }}</span></td>
                        <td class="text-end text-nowrap">₹{{ number_format($b->gst_amount, 0) }}</td>
                        <td class="text-end text-nowrap">₹{{ number_format($b->other_charges, 0) }}</td>
                        <td class="text-end text-nowrap fw-bold text-dark">₹{{ number_format($b->total_amount, 0) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="12" class="text-center py-5 text-muted">
                            <i class="bx bx-calculator inv-empty-icon d-block mb-2"></i>
                            <div class="fw-semibold">No bills found with GST for the selected period.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#gstTable').DataTable({
        order: [[1, 'asc']],
        pageLength: 25,
        language: { searchPlaceholder: 'Search...' }
    });
});
</script>
@endpush
