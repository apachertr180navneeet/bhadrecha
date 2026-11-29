@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 position-relative">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-folder-open"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Document Vault Dashboard</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb fuel-breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.documents.index') }}">Documents</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Overview</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                @if(auth()->user()->isSuperAdmin() && $companies->count() > 0)
                    <form action="{{ route('admin.documents.dashboard') }}" method="GET" id="companySelectForm" class="d-flex align-items-center">
                        <select name="company_id"
                                class="form-select form-select-sm"
                                onchange="document.getElementById('companySelectForm').submit();"
                                aria-label="Filter by Company">
                            <option value="">All Companies</option>
                            @foreach($companies as $comp)
                                <option value="{{ $comp->id }}" {{ $companyId == $comp->id ? 'selected' : '' }}>
                                    {{ $comp->name }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                @endif
                <a href="{{ route('admin.documents.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-folder-open me-1"></i>Document Explorer
                </a>
                <a href="{{ route('admin.documents.create') }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-cloud-upload me-1"></i>Upload Document
                </a>
            </div>
        </div>
    </div>

    {{-- KPI Summary Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Total Documents</div>
                    <div class="kpi-value">{{ number_format($metrics['total_documents']) }}</div>
                    <div class="kpi-sub">+{{ $metrics['uploaded_today'] }} uploaded today</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-file"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Used Storage</div>
                    <div class="kpi-value">{{ $metrics['formatted_total_size'] }}</div>
                    <div class="kpi-sub">{{ $metrics['formatted_trashed_size'] }} in trash</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-hard-drive"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Expiring Soon (30d)</div>
                    <div class="kpi-value text-warning">{{ $metrics['expiring_30_days'] }}</div>
                    <div class="kpi-sub">
                        <a href="{{ route('admin.documents.reports.expiry') }}" class="text-warning fw-semibold text-decoration-none">
                            View Expiry Report &rarr;
                        </a>
                    </div>
                </div>
                <span class="kpi-icon"><i class="bx bx-time"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Expiring Today</div>
                    <div class="kpi-value text-danger">{{ $metrics['expiring_today'] }}</div>
                    <div class="kpi-sub">{{ $metrics['expiring_7_days'] }} expiring in 7 days</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-error-circle"></i></span>
            </div>
        </div>
    </div>

    {{-- Expiring Today Alerts Banner --}}
    @if($expiringTodayDocs->count() > 0)
        <div class="alert alert-danger d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3" role="alert">
            <div class="d-flex align-items-center gap-2">
                <i class="bx bx-error-alt fs-4"></i>
                <div>
                    <div class="fw-bold small">Attention Required: {{ $expiringTodayDocs->count() }} Documents Expire Today</div>
                    <div class="small">
                        @foreach($expiringTodayDocs as $expDoc)
                            <span class="badge bg-danger me-1">{{ $expDoc->name }} ({{ $expDoc->document_number }})</span>
                        @endforeach
                    </div>
                </div>
            </div>
            <a href="{{ route('admin.documents.reports.expiry', ['timeframe' => 'today']) }}" class="btn btn-sm btn-danger">
                Review Now
            </a>
        </div>
    @endif

    {{-- Recent Uploads & Most Downloaded --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-lg-7">
            <div class="card fuel-table-card border-0 h-100">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bx bx-history text-primary"></i>
                        <h6 class="mb-0 fw-semibold">Recently Uploaded Documents</h6>
                    </div>
                    <a href="{{ route('admin.documents.index') }}" class="btn btn-outline-primary btn-sm">
                        View All
                    </a>
                </div>

                <div class="table-responsive text-nowrap">
                    <table class="table fuel-table mb-0">
                        <thead>
                            <tr>
                                <th width="70">Action</th>
                                <th>Doc Number</th>
                                <th>Document Name</th>
                                <th>Category</th>
                                <th>Uploaded By</th>
                                <th>Uploaded At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentUploads as $recent)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.documents.show', $recent->id) }}"
                                           class="btn-tbl-action btn-tbl-view"
                                           title="View Document">
                                            <i class="bx bx-show"></i>
                                        </a>
                                    </td>
                                    <td>
                                        <span class="fw-semibold text-primary">{{ $recent->document_number }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bx bx-file-blank text-muted"></i>
                                            <span class="fw-medium text-dark">{{ Str::limit($recent->name, 25) }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-label-info">{{ $recent->category?->name ?? 'N/A' }}</span>
                                    </td>
                                    <td class="text-muted small">{{ $recent->uploader?->full_name ?? 'System' }}</td>
                                    <td class="text-muted small">{{ $recent->created_at->diffForHumans() }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <span class="inv-empty-icon mb-2"><i class="bx bx-file"></i></span>
                                        <div class="fw-semibold text-dark">No Recent Uploads</div>
                                        <div class="text-muted small">Upload your first document to see activity here.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="card billing-panel-card border-0 h-100">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bx bx-download text-primary"></i>
                            <h6 class="mb-0 fw-semibold">Most Downloaded</h6>
                        </div>
                        <span class="badge bg-label-success">Top Files</span>
                    </div>

                    @if($mostDownloaded->count() > 0)
                        <div class="d-flex flex-column gap-2">
                            @foreach($mostDownloaded as $popular)
                                <div class="billing-panel-box-white d-flex justify-content-between align-items-center gap-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-label-success p-2">
                                            <i class="bx bx-file"></i>
                                        </span>
                                        <div>
                                            <div class="fw-semibold text-dark small">{{ Str::limit($popular->name, 28) }}</div>
                                            <div class="small text-muted">
                                                {{ $popular->category?->name ?? 'Uncategorized' }} &bull; v{{ $popular->version }}
                                            </div>
                                        </div>
                                    </div>
                                    <span class="badge bg-label-success rounded-pill">
                                        {{ $popular->downloads_count }} Downloads
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <span class="inv-empty-icon mb-2"><i class="bx bx-download"></i></span>
                            <div class="fw-semibold text-dark">No Download History</div>
                            <div class="text-muted small">Most downloaded files will appear here.</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Category Distribution --}}
    <div class="card billing-panel-card border-0">
        <div class="card-body p-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div class="d-flex align-items-center gap-2">
                    <i class="bx bx-category text-primary"></i>
                    <h6 class="mb-0 fw-semibold">Category Distribution</h6>
                </div>
                <a href="{{ route('admin.documents.categories.index') }}" class="btn btn-outline-primary btn-sm">
                    <i class="bx bx-cog me-1"></i>Manage Categories
                </a>
            </div>

            <div class="row g-2">
                @forelse($categoriesDistribution as $cat)
                    <div class="col-12 col-sm-6 col-md-4 col-xl-3">
                        <div class="billing-panel-box-white d-flex align-items-center justify-content-between h-100">
                            <div>
                                <div class="fw-semibold text-dark small mb-1">{{ $cat->name }}</div>
                                <span class="badge bg-label-primary">{{ $cat->documents_count }} Files</span>
                            </div>
                            <span class="badge bg-label-secondary p-2">
                                <i class="bx bx-folder fs-5"></i>
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-4 text-muted small">
                        No document categories found.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection
