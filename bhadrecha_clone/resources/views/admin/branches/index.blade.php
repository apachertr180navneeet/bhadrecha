@extends('admin.layouts.app')

@section('content')
@php
    $totalBranches = method_exists($branches, 'total') ? $branches->total() : $branches->count();
    $activeCount = $branches->where('status', 'active')->count();
    $inactiveCount = $branches->where('status', '!=', 'active')->count();
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-git-branch"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Branches</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">Branches</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.branches.trashed') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-trash me-1"></i> Recycle Bin
                </a>
                <a href="{{ route('admin.branches.create') }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-plus me-1"></i> Add Branch
                </a>
            </div>
        </div>
    </div>

    {{-- 3-Card KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Total Branches</div>
                    <div class="kpi-value">{{ $totalBranches }}</div>
                    <div class="kpi-sub">Registered branch offices</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-git-branch"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-emerald">
                <div>
                    <div class="kpi-label">Active (Page)</div>
                    <div class="kpi-value">{{ $activeCount }}</div>
                    <div class="kpi-sub">Operational branches</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-check-circle"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-amber">
                <div>
                    <div class="kpi-label">Inactive (Page)</div>
                    <div class="kpi-value">{{ $inactiveCount }}</div>
                    <div class="kpi-sub">Paused branches</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-pause-circle"></i></div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by name, email, phone..." value="{{ request('search') }}">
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
                @if(request()->hasAny(['search','status']))
                <a href="{{ route('admin.branches.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Clear</a>
                @endif
            </div>
        </form>
    </div>

    {{-- Branches Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>Branch Directory</h6>
            <span class="badge bg-label-primary fw-semibold">{{ $totalBranches }} Branch{{ $totalBranches === 1 ? '' : 'es' }}</span>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th class="text-center text-nowrap">Actions</th>
                        <th>Name</th>
                        <th>Company</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>City</th>
                        <th class="text-center">Users</th>
                        <th class="text-nowrap">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($branches as $index => $branch)
                    <tr>
                        <td class="text-muted fw-semibold">{{ $branches->firstItem() + $index }}</td>
                        <td class="text-center text-nowrap">
                            <div class="d-inline-flex align-items-center gap-1">
                                <a href="{{ route('admin.branches.show', $branch->id) }}" class="btn btn-tbl-action btn-tbl-view" title="View"><i class="bx bx-show"></i></a>
                                <a href="{{ route('admin.branches.edit', $branch->id) }}" class="btn btn-tbl-action btn-tbl-edit" title="Edit"><i class="bx bx-edit"></i></a>
                                <form action="{{ route('admin.branches.toggle-status', $branch->id) }}" method="POST" class="d-inline">@csrf
                                    <button type="submit" class="btn btn-tbl-action {{ $branch->status == 'active' ? 'btn-tbl-del' : 'btn-tbl-pay' }}" title="{{ $branch->status == 'active' ? 'Deactivate' : 'Activate' }}"><i class="bx bx-{{ $branch->status == 'active' ? 'pause' : 'play' }}"></i></button>
                                </form>
                                @if($branch->users_count == 0)
                                <button type="button" class="btn btn-tbl-action btn-tbl-del" onclick="handleDelete({{ $branch->id }}, '{{ $branch->name }}')" title="Delete"><i class="bx bx-trash"></i></button>
                                @endif
                            </div>
                        </td>
                        <td class="fw-bold text-dark">{{ $branch->name }}</td>
                        <td class="text-muted">{{ $branch->company->name ?? '-' }}</td>
                        <td class="text-muted">{{ $branch->email ?? '-' }}</td>
                        <td>{{ $branch->phone ?? '-' }}</td>
                        <td>{{ $branch->city ?? '-' }}</td>
                        <td class="text-center"><span class="badge bg-label-primary">{{ $branch->users_count }}</span></td>
                        <td><span class="badge bg-label-{{ $branch->status == 'active' ? 'success' : 'danger' }}">{{ ucfirst($branch->status) }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="bx bx-git-branch inv-empty-icon d-block mb-2"></i>
                            <div class="fw-semibold">No branches found</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($branches->hasPages())
        <div class="px-3 py-2 border-top bg-light">
            {{ $branches->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>

<form id="delete-form" method="POST" class="d-none">@csrf @method('DELETE')</form>
@endsection

@section('script')
<script>
    function handleDelete(id, name) {
        Swal.fire({ title: 'Delete Branch?', text: "This will delete branch '" + name + "'!", icon: 'error', showCancelButton: true, confirmButtonColor: '#d33', cancelButtonColor: '#3085d6', confirmButtonText: 'Yes, delete it!' }).then((result) => {
            if (result.isConfirmed) { const form = document.getElementById('delete-form'); form.action = "{{ url('admin/branches') }}/" + id; form.submit(); }
        })
    }
</script>
@endsection
