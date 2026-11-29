@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3 position-relative">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-file"></i></span>
                <div>
                    <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                        <h4 class="fw-bold text-white mb-0 fuel-hero-title">{{ $document->name }}</h4>
                        <span class="badge bg-white text-dark fw-semibold">{{ $document->document_number }}</span>
                        <span class="badge bg-label-info">v{{ $document->version }}</span>
                        @if($document->status === 'active')
                            <span class="badge bg-label-success">Active</span>
                        @elseif($document->status === 'expired' || $document->is_expired)
                            <span class="badge bg-label-danger">Expired</span>
                        @else
                            <span class="badge bg-label-secondary">{{ ucfirst($document->status) }}</span>
                        @endif
                    </div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb fuel-breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.documents.index') }}">Documents</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $document->document_number }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.documents.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i>Back
                </a>
                <a href="{{ route('admin.documents.preview', $document->id) }}" class="btn btn-erp-glass-back btn-sm" target="_blank">
                    <i class="bx bx-show-alt me-1"></i>Preview
                </a>
                <a href="{{ route('admin.documents.download', $document->id) }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-download me-1"></i>Download
                </a>
                <button type="button" class="btn btn-erp-glass-back btn-sm" data-bs-toggle="modal" data-bs-target="#uploadVersionModal">
                    <i class="bx bx-cloud-upload me-1"></i>New Version
                </button>
                <a href="{{ route('admin.documents.edit', $document->id) }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-edit-alt me-1"></i>Edit
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- KPI Summary Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Current Version</div>
                    <div class="kpi-value">v{{ $document->version }}</div>
                    <div class="kpi-sub">{{ $document->versions->count() }} stored version(s)</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-history"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">File Size</div>
                    <div class="kpi-value">{{ $document->formatted_file_size }}</div>
                    <div class="kpi-sub">{{ strtoupper($document->file_extension) }} format</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-hdd"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Total Downloads</div>
                    <div class="kpi-value">{{ $document->downloads_count }}</div>
                    <div class="kpi-sub">{{ $document->downloads->count() }} logged download(s)</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-download"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Expiry Date</div>
                    <div class="kpi-value">{{ $document->expiry_date ? $document->expiry_date->format('d M Y') : 'N/A' }}</div>
                    <div class="kpi-sub">
                        @if($document->expiry_date)
                            {{ $document->is_expired ? 'Expired' : ($document->is_expiring_soon ? 'Expiring soon' : 'Active validity') }}
                        @else
                            No expiry set
                        @endif
                    </div>
                </div>
                <span class="kpi-icon"><i class="bx bx-calendar-exclamation"></i></span>
            </div>
        </div>
    </div>

    <div class="row g-3">

        {{-- Left Column: File Overview & Compliance --}}
        <div class="col-12 col-lg-4">
            <div class="card billing-panel-card border-0 mb-3">
                <div class="card-body p-3">
                    <div class="billing-panel-box-white mb-3">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i class="bx bx-file text-primary"></i>
                            <h6 class="mb-0 fw-semibold">File Overview</h6>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm table-borderless mb-0">
                                <tbody>
                                    <tr>
                                        <th class="text-muted fw-medium ps-0" width="42%">File Name</th>
                                        <td class="fw-semibold text-dark text-break">{{ $document->original_file_name }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-medium ps-0">Format</th>
                                        <td><span class="badge bg-label-dark">{{ strtoupper($document->file_extension) }}</span></td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-medium ps-0">File Size</th>
                                        <td>{{ $document->formatted_file_size }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-medium ps-0">MIME Type</th>
                                        <td class="small text-muted text-break">{{ $document->mime_type }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-medium ps-0">Category</th>
                                        <td><span class="badge bg-label-info">{{ $document->category?->name ?? 'N/A' }}</span></td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-medium ps-0">Folder</th>
                                        <td>{{ $document->folder?->name ?? 'Root' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-medium ps-0">Company</th>
                                        <td>{{ $document->company?->name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-medium ps-0">Branch</th>
                                        <td>{{ $document->branch?->name ?? 'All Branches' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-medium ps-0">Uploaded By</th>
                                        <td>{{ $document->uploader?->full_name ?? 'System' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-medium ps-0">Upload Date</th>
                                        <td class="text-muted">{{ $document->created_at->format('d M Y, h:i A') }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-medium ps-0">Downloads</th>
                                        <td><span class="badge bg-label-success">{{ $document->downloads_count }}</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="billing-panel-box">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i class="bx bx-calendar text-primary"></i>
                            <h6 class="mb-0 fw-semibold">Dates &amp; Compliance</h6>
                        </div>

                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <div class="billing-panel-box-white h-100">
                                    <div class="small text-muted text-uppercase fw-semibold mb-1">Issue Date</div>
                                    <div class="fw-semibold text-dark small">
                                        {{ $document->issue_date ? $document->issue_date->format('d M Y') : 'N/A' }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="billing-panel-box-white h-100">
                                    <div class="small text-muted text-uppercase fw-semibold mb-1">Effective Date</div>
                                    <div class="fw-semibold text-dark small">
                                        {{ $document->effective_date ? $document->effective_date->format('d M Y') : 'N/A' }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="billing-panel-box-white mb-2">
                            <div class="small text-muted text-uppercase fw-semibold mb-1">Expiry Date</div>
                            @if($document->expiry_date)
                                @if($document->is_expired)
                                    <span class="badge bg-label-danger">{{ $document->expiry_date->format('d F Y') }} (EXPIRED)</span>
                                @elseif($document->is_expiring_soon)
                                    <span class="badge bg-label-warning">{{ $document->expiry_date->format('d F Y') }} (Expiring Soon)</span>
                                @else
                                    <span class="badge bg-label-success">{{ $document->expiry_date->format('d F Y') }}</span>
                                @endif
                            @else
                                <span class="text-muted small">No Expiry Date Set</span>
                            @endif
                        </div>

                        @if($document->tags)
                            <div class="billing-panel-box-white">
                                <div class="small text-muted text-uppercase fw-semibold mb-2">Tags</div>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($document->tags as $tag)
                                        <span class="badge bg-label-secondary">#{{ $tag }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: Versions, Downloads & Audit Trail --}}
        <div class="col-12 col-lg-8">
            <div class="card billing-panel-card border-0">
                <div class="card-header bg-transparent border-bottom pb-0 pt-3 px-3">
                    <ul class="nav nav-tabs border-bottom-0" role="tablist">
                        <li class="nav-item">
                            <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#tab-versions">
                                <i class="bx bx-history me-1"></i>Version History ({{ $document->versions->count() }})
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#tab-downloads">
                                <i class="bx bx-download me-1"></i>Download Logs ({{ $document->downloads->count() }})
                            </button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#tab-activities">
                                <i class="bx bx-list-check me-1"></i>Audit Trail ({{ $document->activities->count() }})
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="card-body p-3">
                    <div class="tab-content p-0">

                        {{-- Version History Tab --}}
                        <div class="tab-pane fade show active" id="tab-versions" role="tabpanel">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <h6 class="fw-semibold mb-0">Version Changelog &amp; Past Files</h6>
                                <button type="button" class="btn btn-erp-orange btn-sm" data-bs-toggle="modal" data-bs-target="#uploadVersionModal">
                                    <i class="bx bx-plus me-1"></i>Upload New Version
                                </button>
                            </div>
                            <div class="card fuel-table-card border mb-0">
                                <div class="table-responsive text-nowrap">
                                    <table class="table fuel-table mb-0">
                                        <thead>
                                            <tr>
                                                <th class="text-center" width="70">Action</th>
                                                <th>Version</th>
                                                <th>Original File Name</th>
                                                <th>Size</th>
                                                <th>Uploaded By</th>
                                                <th>Changelog</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($document->versions as $ver)
                                                <tr>
                                                    <td class="text-center">
                                                        <a href="{{ route('admin.documents.versions.download', $ver->id) }}"
                                                           class="btn-tbl-action btn-tbl-view"
                                                           title="Download Version">
                                                            <i class="bx bx-download"></i>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-label-primary">v{{ $ver->version_number }}</span>
                                                        @if($ver->version_number == $document->version)
                                                            <span class="badge bg-label-success ms-1">Latest</span>
                                                        @endif
                                                    </td>
                                                    <td class="fw-medium text-dark">{{ $ver->original_file_name }}</td>
                                                    <td class="text-muted">{{ $ver->formatted_file_size }}</td>
                                                    <td class="text-muted small">{{ $ver->uploader?->full_name ?? 'System' }}</td>
                                                    <td class="text-muted small">{{ Str::limit($ver->changelog ?? 'N/A', 30) }}</td>
                                                    <td class="text-muted small">{{ $ver->created_at->format('d M Y, h:i A') }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center py-4 text-muted small">No version history found.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        {{-- Download Logs Tab --}}
                        <div class="tab-pane fade" id="tab-downloads" role="tabpanel">
                            <h6 class="fw-semibold mb-3">Download History</h6>
                            <div class="card fuel-table-card border mb-0">
                                <div class="table-responsive text-nowrap">
                                    <table class="table fuel-table mb-0">
                                        <thead>
                                            <tr>
                                                <th>User</th>
                                                <th>IP Address</th>
                                                <th>Downloaded At</th>
                                                <th>User Agent</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($document->downloads as $dl)
                                                <tr>
                                                    <td class="fw-semibold text-dark">{{ $dl->user?->full_name ?? 'System' }}</td>
                                                    <td><code>{{ $dl->ip_address }}</code></td>
                                                    <td class="text-muted small">{{ $dl->downloaded_at->format('d M Y, h:i A') }}</td>
                                                    <td class="text-muted small">{{ Str::limit($dl->user_agent, 40) }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-center py-4">
                                                        <span class="inv-empty-icon mb-2"><i class="bx bx-download"></i></span>
                                                        <div class="fw-semibold text-dark">No Downloads Yet</div>
                                                        <div class="text-muted small">Download activity will be logged here.</div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        {{-- Audit Trail Tab --}}
                        <div class="tab-pane fade" id="tab-activities" role="tabpanel">
                            <h6 class="fw-semibold mb-3">Audit Logs</h6>
                            @forelse($document->activities as $act)
                                <div class="billing-panel-box-white mb-2">
                                    <div class="d-flex align-items-start gap-3">
                                        <span class="badge bg-label-info p-2">
                                            <i class="bx bx-user-check"></i>
                                        </span>
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-center gap-2">
                                                <span class="fw-semibold text-dark">{{ ucfirst($act->action) }}</span>
                                                <small class="text-muted">{{ $act->created_at->diffForHumans() }}</small>
                                            </div>
                                            <p class="mb-1 text-dark small">{{ $act->description }}</p>
                                            <small class="text-muted">By {{ $act->user?->full_name ?? 'System' }} &bull; IP: {{ $act->ip_address }}</small>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4">
                                    <span class="inv-empty-icon mb-2"><i class="bx bx-list-check"></i></span>
                                    <div class="fw-semibold text-dark">No Activity Logs</div>
                                    <div class="text-muted small">Audit events for this document will appear here.</div>
                                </div>
                            @endforelse
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

{{-- Upload New Version Modal --}}
<div class="modal fade" id="uploadVersionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('admin.documents.versions.store', $document->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header modal-header-premium">
                    <h5 class="modal-title fw-bold mb-0">Upload New Version: {{ $document->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3 p-md-4">
                    <p class="text-muted small mb-3">
                        Current active version is <strong>v{{ $document->version }}</strong>. Uploading a new file preserves previous versions and increments the version number.
                    </p>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold mb-1" for="new_version_file">
                            Select Replacement File <span class="text-danger">*</span>
                        </label>
                        <input type="file" id="new_version_file" name="document_file" class="form-control form-control-sm" required>
                    </div>

                    <div>
                        <label class="form-label small fw-semibold mb-1" for="version_changelog">Version Changelog / Notes</label>
                        <textarea id="version_changelog"
                                  name="changelog"
                                  class="form-control form-control-sm"
                                  rows="3"
                                  placeholder="Describe changes in this version..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-erp-orange btn-sm">
                        <i class="bx bx-upload me-1"></i>Upload &amp; Increment Version
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
