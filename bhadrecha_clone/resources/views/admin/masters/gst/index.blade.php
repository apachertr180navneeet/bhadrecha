@extends('admin.layouts.app')

@section('content')
@php
    $totalGst = method_exists($gstMasters, 'total') ? $gstMasters->total() : $gstMasters->count();
    $activeCount = $gstMasters->where('status', 'active')->count();
    $inactiveCount = $gstMasters->where('status', '!=', 'active')->count();
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-receipt"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">GST Master</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Masters</a></li>
                            <li class="breadcrumb-item active">GST Master</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="button" class="btn btn-erp-glass-back btn-sm" data-bs-toggle="modal" data-bs-target="#importModal">
                    <i class="bx bx-import me-1"></i> Import
                </button>
                <a href="{{ route('admin.masters.gst.download-template') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-download me-1"></i> Template
                </a>
                <a href="{{ route('admin.masters.gst.trashed') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-trash me-1"></i> Recycle Bin
                </a>
                <a href="{{ route('admin.masters.gst.create') }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-plus me-1"></i> Add New GST
                </a>
            </div>
        </div>
    </div>

    {{-- 3-Card KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Total GST Rates</div>
                    <div class="kpi-value">{{ $totalGst }}</div>
                    <div class="kpi-sub">Configured tax slabs</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-receipt"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-emerald">
                <div>
                    <div class="kpi-label">Active (Page)</div>
                    <div class="kpi-value">{{ $activeCount }}</div>
                    <div class="kpi-sub">Available for billing</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-check-circle"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-amber">
                <div>
                    <div class="kpi-label">Inactive (Page)</div>
                    <div class="kpi-value">{{ $inactiveCount }}</div>
                    <div class="kpi-sub">Paused GST records</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-pause-circle"></i></div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" action="{{ route('admin.masters.gst.index') }}" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by GST Rate..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-erp-orange btn-sm flex-fill"><i class="bx bx-search me-1"></i> Search</button>
                @if(request()->anyFilled(['search', 'status']))
                <a href="{{ route('admin.masters.gst.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Clear</a>
                @endif
            </div>
        </form>
    </div>

    {{-- GST Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>GST Rate Directory</h6>
            <span class="badge bg-label-primary fw-semibold">{{ $totalGst }} Record{{ $totalGst === 1 ? '' : 's' }}</span>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th class="text-center text-nowrap">Actions</th>
                        <th>GST Rate</th>
                        <th>Percentage</th>
                        <th>Description</th>
                        <th class="text-nowrap">Status</th>
                        <th class="text-nowrap">Created Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($gstMasters as $key => $gst)
                    <tr>
                        <td class="text-muted fw-semibold text-nowrap">{{ ($gstMasters->currentPage() - 1) * $gstMasters->perPage() + $key + 1 }}</td>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <a href="{{ route('admin.masters.gst.edit', $gst->id) }}" class="btn btn-tbl-action btn-tbl-edit" title="Edit"><i class="bx bx-edit"></i></a>
                                <form action="{{ route('admin.masters.gst.toggle-status', $gst->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-tbl-action {{ $gst->status == 'active' ? 'btn-tbl-del' : 'btn-tbl-pay' }}" title="{{ $gst->status == 'active' ? 'Deactivate' : 'Activate' }}">
                                        <i class="bx bx-{{ $gst->status == 'active' ? 'pause' : 'play' }}"></i>
                                    </button>
                                </form>
                                <button type="button" class="btn btn-tbl-action btn-tbl-del" onclick="handleDelete({{ $gst->id }})" title="Delete"><i class="bx bx-trash"></i></button>
                            </div>
                        </td>
                        <td class="text-nowrap"><span class="billing-lr-pill">{{ $gst->gst_rate }}</span></td>
                        <td class="text-nowrap fw-bold text-dark">{{ $gst->percentage }}%</td>
                        <td class="text-muted text-nowrap">{{ $gst->description ?? '-' }}</td>
                        <td class="text-nowrap">
                            @if($gst->status === 'active')
                                <span class="badge bg-label-success">Active</span>
                            @else
                                <span class="badge bg-label-danger">Inactive</span>
                            @endif
                        </td>
                        <td class="text-muted text-nowrap">{{ $gst->created_at->format('d M Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bx bx-receipt inv-empty-icon d-block mb-2"></i>
                            <div class="fw-semibold">No GST records found</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($gstMasters->hasPages())
        <div class="px-3 py-2 border-top bg-light">
            {{ $gstMasters->links() }}
        </div>
        @endif
    </div>
</div>

<form id="delete-form" method="POST" class="d-none">@csrf @method('DELETE')</form>

<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content erp-modal-content">
            <form method="POST" action="{{ route('admin.masters.gst.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header erp-modal-header">
                    <h5 class="modal-title erp-modal-title"><i class="bx bx-import me-2"></i>Import GST Records</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body erp-modal-body">
                    <p class="small text-muted mb-3">Download the template first, fill it in, then upload here.</p>
                    <div class="mb-2">
                        <label class="form-label small fw-bold text-dark mb-1">Choose Excel File (xlsx, xls, csv) <span class="text-danger">*</span></label>
                        <input type="file" name="file" class="form-control form-control-sm" accept=".xlsx,.xls,.csv" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary erp-btn-cancel btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-erp-orange btn-sm"><i class="bx bx-upload me-1"></i> Import</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    function handleDelete(id) {
        Swal.fire({
            title: 'Delete GST Master?',
            text: 'Are you sure? This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Yes, Delete it',
            cancelButtonText: 'Cancel',
            customClass: { confirmButton: 'btn btn-danger me-3', cancelButton: 'btn btn-secondary' },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('delete-form');
                form.action = "{{ url('admin/masters/gst') }}/" + id;
                form.submit();
            }
        })
    }
</script>
@endsection
