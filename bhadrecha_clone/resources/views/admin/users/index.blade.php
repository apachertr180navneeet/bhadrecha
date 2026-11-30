@extends('admin.layouts.app')

@section('content')
@php
    $totalUsers = method_exists($users, 'total') ? $users->total() : $users->count();
    $activeCount = $users->where('status', 'active')->count();
    $inactiveCount = $users->where('status', '!=', 'active')->count();
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-user"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Users</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Admin</a></li>
                            <li class="breadcrumb-item active">Users</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                @if(auth()->check() && auth()->user()->hasRole('Super Admin'))
                    <a href="{{ route('admin.two-factor.index') }}" class="btn btn-outline-light btn-sm">
                        <i class="bx bx-lock-alt me-1"></i> Manage 2FA
                    </a>
                @endif
                <a href="{{ route('admin.users.create') }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-plus me-1"></i> Add User
                </a>
            </div>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-3" role="alert">
            <i class="bx bx-error-circle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- 3-Card KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Total Users</div>
                    <div class="kpi-value">{{ $totalUsers }}</div>
                    <div class="kpi-sub">Registered staff accounts</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-group"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-emerald">
                <div>
                    <div class="kpi-label">Active (Page)</div>
                    <div class="kpi-value">{{ $activeCount }}</div>
                    <div class="kpi-sub">Enabled user logins</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-check-circle"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-amber">
                <div>
                    <div class="kpi-label">Inactive (Page)</div>
                    <div class="kpi-value">{{ $inactiveCount }}</div>
                    <div class="kpi-sub">Disabled user logins</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-pause-circle"></i></div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3 col-sm-6">
                <label class="form-label">Company</label>
                <select name="company_id" class="form-select form-select-sm">
                    <option value="">All Companies</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}" {{ request('company_id') == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 col-sm-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-2 col-sm-6">
                <label class="form-label">Role</label>
                <select name="role" class="form-select form-select-sm">
                    <option value="">All Roles</option>
                    @foreach($allRoles as $role)
                        <option value="{{ $role }}" {{ request('role') == $role ? 'selected' : '' }}>{{ $role }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 col-sm-6">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Search by name, email..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-erp-orange btn-sm flex-fill"><i class="bx bx-search me-1"></i> Filter</button>
                @if(request()->hasAny(['search','status','company_id','role']))
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm">Reset</a>
                @endif
            </div>
        </form>
    </div>

    {{-- Users Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>User Directory</h6>
            <span class="badge bg-label-primary fw-semibold">{{ $totalUsers }} User{{ $totalUsers === 1 ? '' : 's' }}</span>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th class="text-center text-nowrap">Actions</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Company</th>
                        <th>Branch</th>
                        <th>Role</th>
                        <th class="text-nowrap">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $user)
                        <tr>
                            <td class="text-muted fw-semibold">{{ $users->firstItem() + $index }}</td>
                            <td class="text-center text-nowrap">
                                @canany(['view users', 'edit users', 'delete users'])
                                <div class="d-inline-flex align-items-center gap-1">
                                    @can('view users')
                                    <a class="btn btn-tbl-action btn-tbl-view" href="{{ route('admin.users.show', $user->id) }}" title="View"><i class="bx bx-show"></i></a>
                                    @endcan
                                    @can('edit users')
                                    <a class="btn btn-tbl-action btn-tbl-edit" href="{{ route('admin.users.edit', $user->id) }}" title="Edit"><i class="bx bx-edit-alt"></i></a>
                                    <form action="{{ route('admin.users.toggle-status', $user->id) }}" method="POST" class="d-inline">@csrf
                                        <button type="submit" class="btn btn-tbl-action {{ $user->status == 'active' ? 'btn-tbl-del' : 'btn-tbl-pay' }}" title="{{ $user->status == 'active' ? 'Deactivate' : 'Activate' }}"><i class="bx bx-{{ $user->status == 'active' ? 'pause' : 'play' }}"></i></button>
                                    </form>
                                    @endcan
                                    @can('delete users')
                                    <button type="button" class="btn btn-tbl-action btn-tbl-del" onclick="handleDelete({{ $user->id }}, '{{ $user->first_name }} {{ $user->last_name }}')" title="Delete"><i class="bx bx-trash"></i></button>
                                    @endcan
                                </div>
                                @endcanany
                            </td>
                            <td class="fw-bold text-dark">{{ $user->first_name }} {{ $user->last_name }}</td>
                            <td class="text-muted">{{ $user->email }}</td>
                            <td>{{ $user->phone }}</td>
                            <td class="text-muted">{{ $user->company->name ?? 'N/A' }}</td>
                            <td class="text-muted">{{ $user->branch->name ?? 'N/A' }}</td>
                            <td>
                                @if($user->roles->isNotEmpty())
                                    <span class="badge bg-label-info">{{ $user->roles->pluck('name')->implode(', ') }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td><span class="badge bg-label-{{ $user->status == 'active' ? 'success' : 'danger' }}">{{ ucfirst($user->status) }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="bx bx-user-x inv-empty-icon d-block mb-2"></i>
                                <div class="fw-semibold">No users found</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
        <div class="px-3 py-2 border-top bg-light">
            {{ $users->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>

<form id="delete-form" method="POST" class="d-none">@csrf @method('DELETE')</form>
@endsection

@section('script')
<script>
    function handleDelete(id, name) {
        Swal.fire({ title: 'Delete User?', text: "This will delete user '" + name + "'!", icon: 'error', showCancelButton: true, confirmButtonColor: '#d33', cancelButtonColor: '#3085d6', confirmButtonText: 'Yes, delete it!' }).then((result) => {
            if (result.isConfirmed) { const form = document.getElementById('delete-form'); form.action = "{{ url('admin/users') }}/" + id; form.submit(); }
        })
    }
</script>
@endsection
