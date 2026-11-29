@extends('admin.layouts.app')

@section('content')
@php
    $totalMatched = $documents->count();
    $expiredCount = $documents->filter(fn($d) => $d->is_expired)->count();
    $expiringSoonCount = $documents->filter(fn($d) => !$d->is_expired && $d->is_expiring_soon)->count();
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-calendar-exclamation"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Document Expiry Compliance</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb fuel-breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.documents.dashboard') }}">Documents</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Expiry Report</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.documents.dashboard') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i>Vault Dashboard
                </a>
                <a href="{{ route('admin.documents.index') }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-folder-open me-1"></i>Document Explorer
                </a>
            </div>
        </div>
    </div>

    {{-- KPI Summary Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Matched Documents</div>
                    <div class="kpi-value">{{ $totalMatched }}</div>
                    <div class="kpi-sub">For selected timeframe</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-file"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Already Expired</div>
                    <div class="kpi-value text-danger">{{ $expiredCount }}</div>
                    <div class="kpi-sub">Immediate renewal required</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-error-circle"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Expiring Soon</div>
                    <div class="kpi-value text-warning">{{ $expiringSoonCount }}</div>
                    <div class="kpi-sub">Upcoming compliance renewals</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-time"></i></span>
            </div>
        </div>
    </div>

    {{-- Timeframe Filter Toolbar --}}
    <div class="card fuel-filter-card border-0 mb-3">
        <div class="card-body py-2 px-3 d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-2">
            <div class="erp-segmented-tabs">
                <a href="{{ route('admin.documents.reports.expiry', ['timeframe' => 'all']) }}"
                   class="erp-seg-btn {{ $filter === 'all' ? 'active seg-orange' : '' }}">
                    <i class="bx bx-layer"></i>All
                </a>
                <a href="{{ route('admin.documents.reports.expiry', ['timeframe' => 'today']) }}"
                   class="erp-seg-btn {{ $filter === 'today' ? 'active seg-danger' : '' }}">
                    <i class="bx bx-error-circle"></i>Today
                </a>
                <a href="{{ route('admin.documents.reports.expiry', ['timeframe' => '7_days']) }}"
                   class="erp-seg-btn {{ $filter === '7_days' ? 'active seg-orange' : '' }}">
                    <i class="bx bx-time"></i>7 Days
                </a>
                <a href="{{ route('admin.documents.reports.expiry', ['timeframe' => '15_days']) }}"
                   class="erp-seg-btn {{ $filter === '15_days' ? 'active seg-orange' : '' }}">
                    <i class="bx bx-calendar"></i>15 Days
                </a>
                <a href="{{ route('admin.documents.reports.expiry', ['timeframe' => '30_days']) }}"
                   class="erp-seg-btn {{ $filter === '30_days' ? 'active' : '' }}">
                    <i class="bx bx-calendar-week"></i>30 Days
                </a>
                <a href="{{ route('admin.documents.reports.expiry', ['timeframe' => 'expired']) }}"
                   class="erp-seg-btn {{ $filter === 'expired' ? 'active seg-danger' : '' }}">
                    <i class="bx bx-x-circle"></i>Expired
                </a>
            </div>

            <div class="col-12 col-lg-3">
                <input type="text"
                       id="expiry_quick_search"
                       class="form-control form-control-sm"
                       placeholder="Quick search doc #, title, category...">
            </div>
        </div>
    </div>

    {{-- Expiry Compliance Table Card --}}
    <div class="card fuel-table-card border-0 mb-3">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="bx bx-list-check text-primary"></i>
                <h6 class="mb-0 fw-semibold">Compliance &amp; Expiry Schedule</h6>
                <span class="badge bg-label-primary">{{ $totalMatched }}</span>
            </div>
        </div>

        <div class="table-responsive text-nowrap">
            <table class="table fuel-table mb-0">
                <thead>
                    <tr>
                        <th width="60">#</th>
                        <th class="text-center" width="100">Actions</th>
                        <th>Document Number</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Company</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($documents as $index => $doc)
                        <tr>
                            <td class="text-muted fw-medium">{{ $index + 1 }}</td>
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <a href="{{ route('admin.documents.show', $doc->id) }}"
                                       class="btn-tbl-action btn-tbl-view"
                                       title="View Document">
                                        <i class="bx bx-show"></i>
                                    </a>
                                    <a href="{{ route('admin.documents.download', $doc->id) }}"
                                       class="btn-tbl-action btn-tbl-edit"
                                       title="Download Document">
                                        <i class="bx bx-download"></i>
                                    </a>
                                </div>
                            </td>
                            <td>
                                <span class="fw-semibold text-primary">{{ $doc->document_number }}</span>
                            </td>
                            <td class="fw-medium text-dark">{{ $doc->name }}</td>
                            <td>
                                @if($doc->category?->name)
                                    <span class="badge bg-label-info">{{ $doc->category->name }}</span>
                                @else
                                    <span class="text-muted">&mdash;</span>
                                @endif
                            </td>
                            <td class="text-muted">{{ $doc->company?->name ?? 'N/A' }}</td>
                            <td>
                                @if($doc->is_expired)
                                    <span class="badge bg-label-danger">{{ $doc->expiry_date->format('d M Y') }} (Expired)</span>
                                @elseif($doc->is_expiring_soon)
                                    <span class="badge bg-label-warning">{{ $doc->expiry_date->format('d M Y') }}</span>
                                @else
                                    <span class="badge bg-label-success">{{ $doc->expiry_date->format('d M Y') }}</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-label-secondary">{{ ucfirst($doc->status) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <span class="inv-empty-icon mb-2"><i class="bx bx-calendar-check"></i></span>
                                <div class="fw-semibold text-dark">No Expiring Documents Found</div>
                                <div class="text-muted small">All documents in the selected timeframe are compliant.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@section('script')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var searchInput = document.getElementById('expiry_quick_search');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            var q = this.value.toLowerCase().trim();
            document.querySelectorAll('.fuel-table tbody tr').forEach(function(row) {
                if (row.querySelector('td[colspan]')) return;
                var match = row.textContent.toLowerCase().indexOf(q) !== -1;
                row.classList.toggle('d-none', !match);
            });
        });
    }
});
</script>
@endsection
