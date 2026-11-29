@extends('admin.layouts.app')

@section('content')
@php
    $totalRoles = method_exists($roles, 'total') ? $roles->total() : $roles->count();
    $pagePermissions = $roles->sum(fn($r) => $r->permissions->count());
    $pageUsers = $roles->sum(fn($r) => $r->users->count());
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-shield-quarter"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Roles &amp; Permissions</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb fuel-breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Roles</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                @can('create roles')
                    <a href="{{ route('admin.roles.create') }}" class="btn btn-erp-orange btn-sm">
                        <i class="bx bx-plus-circle me-1"></i>Add Role
                    </a>
                @endcan
            </div>
        </div>
    </div>

    {{-- KPI Summary Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Total Roles</div>
                    <div class="kpi-value">{{ $totalRoles }}</div>
                    <div class="kpi-sub">Configured access roles</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-shield-quarter"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Permissions (Page)</div>
                    <div class="kpi-value">{{ $pagePermissions }}</div>
                    <div class="kpi-sub">Across {{ $roles->count() }} listed role(s)</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-lock-open-alt"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Assigned Users (Page)</div>
                    <div class="kpi-value">{{ $pageUsers }}</div>
                    <div class="kpi-sub">Users linked to listed roles</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-user-check"></i></span>
            </div>
        </div>
    </div>

    {{-- Roles Table Card --}}
    <div class="card fuel-table-card border-0 mb-3">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="bx bx-list-ul text-primary"></i>
                <h6 class="mb-0 fw-semibold">All Roles</h6>
                <span class="badge bg-label-primary">{{ $totalRoles }}</span>
            </div>
        </div>

        <div class="table-responsive text-nowrap">
            <table class="table fuel-table mb-0">
                <thead>
                    <tr>
                        <th width="60">#</th>
                        <th width="110">Actions</th>
                        <th>Role Name</th>
                        <th>Permissions</th>
                        <th>Users</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roles as $role)
                        <tr>
                            <td class="text-muted fw-medium">
                                {{ $loop->iteration + ($roles->currentPage() - 1) * $roles->perPage() }}
                            </td>
                            <td>
                                <div class="d-inline-flex align-items-center gap-1">
                                    @can('edit roles')
                                        <a href="{{ route('admin.roles.edit', $role->id) }}"
                                           class="btn-tbl-action btn-tbl-edit"
                                           title="Edit Role">
                                            <i class="bx bx-edit-alt"></i>
                                        </a>
                                    @endcan
                                    @can('delete roles')
                                        @if($role->users->count() == 0)
                                            <button type="button"
                                                    class="btn-tbl-action btn-tbl-del"
                                                    onclick="handleDelete({{ $role->id }}, '{{ addslashes($role->name) }}')"
                                                    title="Delete Role">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        @endif
                                    @endcan
                                </div>
                            </td>
                            <td>
                                <span class="fw-semibold text-dark">{{ $role->name }}</span>
                            </td>
                            <td>
                                <span class="badge bg-label-primary">
                                    <i class="bx bx-key me-1"></i>{{ $role->permissions->count() }} Permissions
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-label-info">
                                    <i class="bx bx-user me-1"></i>{{ $role->users->count() }} Users
                                </span>
                            </td>
                            <td class="text-muted">{{ $role->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <span class="inv-empty-icon mb-2"><i class="bx bx-shield-x"></i></span>
                                <div class="fw-semibold text-dark">No Roles Found</div>
                                <div class="text-muted small mb-3">Create a role to start assigning module permissions.</div>
                                @can('create roles')
                                    <a href="{{ route('admin.roles.create') }}" class="btn btn-erp-orange btn-sm">
                                        <i class="bx bx-plus-circle me-1"></i>Add Role
                                    </a>
                                @endcan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($roles, 'hasPages') && $roles->hasPages())
            <div class="card-footer bg-transparent border-top d-flex flex-wrap justify-content-between align-items-center gap-2 py-2 px-3">
                <div class="small text-muted">
                    Showing {{ $roles->firstItem() }} to {{ $roles->lastItem() }} of {{ $roles->total() }} roles
                </div>
                <div>
                    {{ $roles->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>

</div>

<form id="delete-form" action="" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endsection

@section('script')
<script>
function handleDelete(id, name) {
    Swal.fire({
        title: 'Are you sure?',
        text: "Delete role '" + name + "'? This cannot be undone.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#FD5523',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            var form = document.getElementById('delete-form');
            form.action = "{{ url('admin/roles') }}/" + id;
            form.submit();
        }
    });
}
</script>
@endsection
