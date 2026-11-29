@extends('admin.layouts.app')

@section('content')
@php
    $totalPermissions = method_exists($permissions, 'total') ? $permissions->total() : $permissions->count();
    $pageGroups = $permissions->pluck('group')->filter()->unique()->count();
    $pageRoles = $permissions->sum(fn($p) => $p->roles->count());
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-key"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Permissions</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb fuel-breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Permissions</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.permissions.create') }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-plus-circle me-1"></i>Add Permission
                </a>
            </div>
        </div>
    </div>

    {{-- KPI Summary Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Total Permissions</div>
                    <div class="kpi-value">{{ $totalPermissions }}</div>
                    <div class="kpi-sub">Registered system permissions</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-key"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Groups (Page)</div>
                    <div class="kpi-value">{{ $pageGroups }}</div>
                    <div class="kpi-sub">Distinct groups on current page</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-collection"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Assigned Roles (Page)</div>
                    <div class="kpi-value">{{ $pageRoles }}</div>
                    <div class="kpi-sub">Role links across listed permissions</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-shield-quarter"></i></span>
            </div>
        </div>
    </div>

    {{-- Permissions Table Card --}}
    <div class="card fuel-table-card border-0 mb-3">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="bx bx-list-ul text-primary"></i>
                <h6 class="mb-0 fw-semibold">All Permissions</h6>
                <span class="badge bg-label-primary">{{ $totalPermissions }}</span>
            </div>
        </div>

        <div class="table-responsive text-nowrap">
            <table class="table fuel-table mb-0">
                <thead>
                    <tr>
                        <th width="60">#</th>
                        <th width="110">Actions</th>
                        <th>Permission Name</th>
                        <th>Group</th>
                        <th class="text-center">Roles</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($permissions as $index => $permission)
                        <tr>
                            <td class="text-muted fw-medium">
                                {{ (method_exists($permissions, 'firstItem') && $permissions->firstItem()) ? $permissions->firstItem() + $index : $loop->iteration }}
                            </td>
                            <td>
                                <div class="d-inline-flex align-items-center gap-1">
                                    <a href="{{ route('admin.permissions.edit', $permission->id) }}"
                                       class="btn-tbl-action btn-tbl-edit"
                                       title="Edit Permission">
                                        <i class="bx bx-edit-alt"></i>
                                    </a>
                                    @if($permission->roles->count() == 0)
                                        <button type="button"
                                                class="btn-tbl-action btn-tbl-del"
                                                onclick="handleDelete({{ $permission->id }}, '{{ addslashes($permission->name) }}')"
                                                title="Delete Permission">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <code class="fw-semibold text-primary">{{ $permission->name }}</code>
                            </td>
                            <td>
                                @if($permission->group)
                                    <span class="badge bg-label-secondary">{{ $permission->group }}</span>
                                @else
                                    <span class="text-muted">&mdash;</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge bg-label-info">{{ $permission->roles->count() }}</span>
                            </td>
                            <td class="text-muted">{{ $permission->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <span class="inv-empty-icon mb-2"><i class="bx bx-key"></i></span>
                                <div class="fw-semibold text-dark">No Permissions Found</div>
                                <div class="text-muted small mb-3">Create a permission to define granular access controls.</div>
                                <a href="{{ route('admin.permissions.create') }}" class="btn btn-erp-orange btn-sm">
                                    <i class="bx bx-plus-circle me-1"></i>Add Permission
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($permissions, 'hasPages') && $permissions->hasPages())
            <div class="card-footer bg-transparent border-top d-flex flex-wrap justify-content-between align-items-center gap-2 py-2 px-3">
                <div class="small text-muted">
                    Showing {{ $permissions->firstItem() }} to {{ $permissions->lastItem() }} of {{ $permissions->total() }} permissions
                </div>
                <div>
                    {{ $permissions->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>

</div>

<form id="delete-form" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endsection

@section('script')
<script>
function handleDelete(id, name) {
    Swal.fire({
        title: 'Delete Permission?',
        text: "This will delete permission '" + name + "'!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#FD5523',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            var form = document.getElementById('delete-form');
            form.action = "{{ url('admin/permissions') }}/" + id;
            form.submit();
        }
    });
}
</script>
@endsection
