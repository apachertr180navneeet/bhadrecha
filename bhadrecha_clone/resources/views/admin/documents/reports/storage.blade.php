@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-hdd"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Storage Usage Analysis</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb fuel-breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.documents.dashboard') }}">Documents</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Storage Report</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.documents.dashboard') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i>Vault Dashboard
                </a>
                <a href="{{ route('admin.documents.trash') }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-trash me-1"></i>Trash Bin
                </a>
            </div>
        </div>
    </div>

    {{-- KPI Summary Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Active Storage Used</div>
                    <div class="kpi-value">{{ $metrics['formatted_total_size'] }}</div>
                    <div class="kpi-sub">{{ number_format($metrics['total_documents']) }} Total Files</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-hdd"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Trash Storage</div>
                    <div class="kpi-value">{{ $metrics['formatted_trashed_size'] }}</div>
                    <div class="kpi-sub">{{ $metrics['trashed_count'] }} Files in Trash Bin</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-trash"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Uploads Today</div>
                    <div class="kpi-value">{{ $metrics['uploaded_today'] }}</div>
                    <div class="kpi-sub">Files uploaded today</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-cloud-upload"></i></span>
            </div>
        </div>
    </div>

    {{-- Top 10 Largest Files Table Card --}}
    <div class="card fuel-table-card border-0 mb-3">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="bx bx-file text-primary"></i>
                <h6 class="mb-0 fw-semibold">Top 10 Largest Files</h6>
                <span class="badge bg-label-primary">{{ count($metrics['largest_files']) }}</span>
            </div>
        </div>

        <div class="table-responsive text-nowrap">
            <table class="table fuel-table mb-0">
                <thead>
                    <tr>
                        <th width="60">#</th>
                        <th class="text-center" width="100">Actions</th>
                        <th>Doc Number</th>
                        <th>Document Name</th>
                        <th>Format</th>
                        <th>Size</th>
                        <th>Uploaded By</th>
                        <th>Upload Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($metrics['largest_files'] as $index => $doc)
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
                                <span class="badge bg-label-dark">{{ strtoupper($doc->file_extension) }}</span>
                            </td>
                            <td class="fw-semibold text-dark">{{ $doc->formatted_file_size }}</td>
                            <td class="text-muted">{{ $doc->uploader?->full_name ?? 'System' }}</td>
                            <td class="text-muted">{{ $doc->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <span class="inv-empty-icon mb-2"><i class="bx bx-hdd"></i></span>
                                <div class="fw-semibold text-dark">No Storage Records Available</div>
                                <div class="text-muted small">Uploaded files will appear in this storage breakdown.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
