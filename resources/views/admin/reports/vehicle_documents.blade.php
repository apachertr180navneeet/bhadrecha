@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-file"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Vehicle Document Expiry Report</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Reports</a></li>
                            <li class="breadcrumb-item active">Vehicle Documents</li>
                        </ol>
                    </nav>
                </div>
            </div>
            @if($documents->count() > 0)
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.reports.vehicle-documents.export', 'excel') . '?' . http_build_query(request()->except('page')) }}" class="btn btn-success btn-sm">
                    <i class="bx bx-spreadsheet me-1"></i> Export Excel
                </a>
                <a href="{{ route('admin.reports.vehicle-documents.export', 'pdf') . '?' . http_build_query(request()->except('page')) }}" class="btn btn-danger btn-sm">
                    <i class="bx bxs-file-pdf me-1"></i> Export PDF
                </a>
            </div>
            @endif
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" action="{{ route('admin.reports.vehicle-documents') }}" class="row g-2 align-items-end">
            <div class="col-md-3 col-sm-6">
                <label class="form-label">Expiring Within (Days)</label>
                <input type="number" name="threshold_days" class="form-control form-control-sm" value="{{ $thresholdDays }}" min="1">
            </div>
            <div class="col-md-3 col-sm-6">
                <label class="form-label">Document Type</label>
                <select name="document_type" class="form-select form-select-sm">
                    <option value="">All Documents</option>
                    @foreach($documentFields as $field => $label)
                        <option value="{{ $field }}" {{ request('document_type') == $field ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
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
                <a href="{{ route('admin.reports.vehicle-documents') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Reset</a>
            </div>
        </form>
    </div>

    @if($documents->count() > 0)
    {{-- 3-Card KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-danger">
                <div>
                    <div class="kpi-label">Expired</div>
                    <div class="kpi-value">{{ $totalExpired }}</div>
                    <div class="kpi-sub">Immediate renewal needed</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-error-circle"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-amber">
                <div>
                    <div class="kpi-label">Expiring Within 7 Days</div>
                    <div class="kpi-value">{{ $totalWarning }}</div>
                    <div class="kpi-sub">Critical upcoming renewals</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-time-five"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-featured">
                <div>
                    <div class="kpi-label">Expiring Within {{ $thresholdDays }} Days</div>
                    <div class="kpi-value">{{ $totalUpcoming }}</div>
                    <div class="kpi-sub">Within selected threshold</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-calendar-exclamation"></i></div>
            </div>
        </div>
    </div>

    {{-- Document Expiry Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>Document Expiry List</h6>
            <span class="badge bg-label-primary fw-semibold">{{ $documents->count() }} Document{{ $documents->count() === 1 ? '' : 's' }}</span>
        </div>
        <div class="table-responsive p-2">
            <table class="table fuel-table align-middle mb-0" id="vehDocTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Vehicle</th>
                        <th>Company</th>
                        <th>Document</th>
                        <th>Expiry Date</th>
                        <th>Days Left</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($documents as $doc)
                    @php $dl = $doc['days_left']; @endphp
                    <tr>
                        <td class="text-muted fw-semibold">{{ $loop->iteration }}</td>
                        <td class="text-nowrap">
                            <span class="billing-lr-pill">{{ $doc['vehicle_number'] }}</span>
                        </td>
                        <td class="text-muted">{{ $doc['company_name'] ?? 'N/A' }}</td>
                        <td class="fw-semibold text-dark">{{ $doc['document'] }}</td>
                        <td class="text-nowrap">{{ \Carbon\Carbon::parse($doc['expiry_date'])->format('d-m-Y') }}</td>
                        <td>
                            <span class="badge bg-label-{{ $dl <= 0 ? 'danger' : ($dl <= 7 ? 'warning' : 'info') }}">
                                {{ $dl <= 0 ? 'Expired' : $dl . ' days' }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="fuel-table-card">
        <div class="text-center py-5 text-muted">
            <i class="bx bx-check-circle inv-empty-icon text-success d-block mb-2"></i>
            <h6 class="fw-bold text-dark mb-1">No expiring documents found</h6>
            <p class="text-muted mb-0">All vehicle documents are valid for the next {{ $thresholdDays }} days.</p>
        </div>
    </div>
    @endif

</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#vehDocTable').DataTable({
        order: [[5, 'asc']],
        pageLength: 25,
        language: { searchPlaceholder: 'Search...' }
    });
});
</script>
@endpush
