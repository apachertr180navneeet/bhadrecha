@extends('admin.layouts.app')

@section('content')
@php
    $totalModels = method_exists($models, 'total') ? $models->total() : $models->count();
    $activeCount = $models->where('status', 'active')->count();
    $inactiveCount = $models->where('status', '!=', 'active')->count();
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-layer"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Tyre Models</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Masters</a></li>
                            <li class="breadcrumb-item active">Tyre Models</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.masters.tyre-models.trashed') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-trash me-1"></i> Recycle Bin
                </a>
                <a href="{{ route('admin.masters.tyre-models.create') }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-plus me-1"></i> Add Tyre Model
                </a>
            </div>
        </div>
    </div>

    {{-- 3-Card KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Total Models</div>
                    <div class="kpi-value">{{ $totalModels }}</div>
                    <div class="kpi-sub">Registered tyre model series</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-layer"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-emerald">
                <div>
                    <div class="kpi-label">Active (Page)</div>
                    <div class="kpi-value">{{ $activeCount }}</div>
                    <div class="kpi-sub">Available for tyre stock</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-check-circle"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-amber">
                <div>
                    <div class="kpi-label">Inactive (Page)</div>
                    <div class="kpi-value">{{ $inactiveCount }}</div>
                    <div class="kpi-sub">Paused tyre models</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-pause-circle"></i></div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" action="{{ route('admin.masters.tyre-models.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by model name or code..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Tyre Brand</label>
                <select name="tyre_brand_id" class="form-select form-select-sm">
                    <option value="">All Brands</option>
                    @foreach($brands as $b)
                        <option value="{{ $b->id }}" {{ request('tyre_brand_id') == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-erp-orange btn-sm flex-fill"><i class="bx bx-search me-1"></i> Filter</button>
                @if(request()->hasAny(['search','tyre_brand_id','status']))
                <a href="{{ route('admin.masters.tyre-models.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Clear</a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tyre Models Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>Tyre Model Directory</h6>
            <span class="badge bg-label-primary fw-semibold">{{ $totalModels }} Model{{ $totalModels === 1 ? '' : 's' }}</span>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th class="text-center text-nowrap">Actions</th>
                        <th>Model Name</th>
                        <th>Tyre Brand</th>
                        <th>Model Code</th>
                        <th>Description</th>
                        <th class="text-nowrap">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($models as $key => $model)
                    <tr>
                        <td class="text-muted fw-semibold text-nowrap">{{ ($models->currentPage() - 1) * $models->perPage() + $key + 1 }}</td>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <a href="{{ route('admin.masters.tyre-models.edit', $model->id) }}" class="btn btn-tbl-action btn-tbl-edit" title="Edit"><i class="bx bx-edit"></i></a>
                                <form action="{{ route('admin.masters.tyre-models.toggle-status', $model->id) }}" method="POST" class="d-inline">@csrf
                                    <button type="submit" class="btn btn-tbl-action {{ $model->status == 'active' ? 'btn-tbl-del' : 'btn-tbl-pay' }}" title="{{ $model->status == 'active' ? 'Deactivate' : 'Activate' }}"><i class="bx bx-{{ $model->status == 'active' ? 'pause' : 'play' }}"></i></button>
                                </form>
                                <button type="button" class="btn btn-tbl-action btn-tbl-del" onclick="handleDelete({{ $model->id }}, '{{ addslashes($model->name) }}')" title="Delete"><i class="bx bx-trash"></i></button>
                            </div>
                        </td>
                        <td class="text-nowrap fw-bold text-dark"><i class="bx bx-layer text-primary me-1"></i>{{ $model->name }}</td>
                        <td class="text-nowrap">
                            <span class="badge bg-label-primary"><i class="bx bx-disc me-1"></i>{{ $model->brand->name ?? '-' }}</span>
                        </td>
                        <td class="text-nowrap">
                            @if($model->code)
                                <span class="billing-lr-pill">{{ $model->code }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-muted text-nowrap">{{ Str::limit($model->description ?? '-', 40) }}</td>
                        <td class="text-nowrap"><span class="badge bg-label-{{ $model->status == 'active' ? 'success' : 'danger' }}">{{ ucfirst($model->status) }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bx bx-layer inv-empty-icon d-block mb-2"></i>
                            <div class="fw-semibold">No tyre models found</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($models->hasPages())
        <div class="px-3 py-2 border-top bg-light">
            {{ $models->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>

<form id="delete-form" method="POST" class="d-none">@csrf @method('DELETE')</form>
@endsection

@section('script')
<script>
    function handleDelete(id, name) {
        Swal.fire({
            title: 'Delete Tyre Model?',
            text: "Are you sure you want to delete '" + name + "'?",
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
                form.action = "{{ url('admin/masters/tyre-models') }}/" + id;
                form.submit();
            }
        });
    }
</script>
@endsection
