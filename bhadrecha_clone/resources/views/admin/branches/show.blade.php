@extends('admin.layouts.app')

@section('content')
@php
    $branchStatus = $branch->status ?? 'inactive';
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-git-branch"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">{{ $branch->name }}</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.branches.index') }}">Branches</a></li>
                            <li class="breadcrumb-item active">Details</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.branches.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back
                </a>
                <a href="{{ route('admin.branches.edit', $branch->id) }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-edit-alt me-1"></i> Edit
                </a>
            </div>
        </div>
    </div>

    {{-- 3-Card KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="erp-kpi-card kpi-featured">
                <div>
                    <div class="kpi-label">Total Users</div>
                    <div class="kpi-value">{{ $users->count() }}</div>
                    <div class="kpi-sub">Assigned staff accounts</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-user"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Operating Company</div>
                    <div class="kpi-value">{{ $branch->company->name ?? 'N/A' }}</div>
                    <div class="kpi-sub">{{ $branch->city ?? 'N/A' }}, {{ $branch->state ?? 'N/A' }}</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-buildings"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="erp-kpi-card {{ $branchStatus == 'active' ? 'kpi-emerald' : 'kpi-danger' }}">
                <div>
                    <div class="kpi-label">Status</div>
                    <div class="kpi-value">{{ ucfirst($branchStatus) }}</div>
                    <div class="kpi-sub">Created {{ $branch->created_at->format('d M Y') }}</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-check-shield"></i></div>
            </div>
        </div>
    </div>

    {{-- Branch Details Panel --}}
    <div class="billing-panel-card mb-3">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bx bx-info-circle me-2"></i>Branch Information</h5>
            <span class="badge bg-label-{{ $branchStatus == 'active' ? 'success' : 'danger' }}">{{ ucfirst($branchStatus) }}</span>
        </div>
        <div class="card-body p-3">
            <div class="billing-panel-box-white mb-0">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Name</div>
                        <div class="fw-bold text-dark">{{ $branch->name }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Company</div>
                        <div class="fw-semibold text-dark">{{ $branch->company->name ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Email</div>
                        <div class="fw-semibold text-dark">{{ $branch->email ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Phone</div>
                        <div class="fw-semibold text-dark">{{ $branch->phone ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">State / City</div>
                        <div class="fw-semibold text-dark">{{ $branch->state ?? 'N/A' }} / {{ $branch->city ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Created At</div>
                        <div class="fw-semibold text-dark">{{ $branch->created_at->format('d M Y, h:i A') }}</div>
                    </div>
                    <div class="col-12">
                        <div class="small text-muted fw-semibold">Address</div>
                        <div class="text-dark">{{ $branch->address ?? 'N/A' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Assigned Users Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-user me-1 text-primary"></i>Assigned Users</h6>
            <a href="{{ route('admin.users.create') }}" class="btn btn-erp-orange btn-sm">
                <i class="bx bx-plus me-1"></i> Add User
            </a>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td class="fw-semibold text-dark">{{ $user->full_name }}</td>
                        <td class="text-muted">{{ $user->email }}</td>
                        <td>{{ $user->phone ?? '-' }}</td>
                        <td><span class="badge bg-label-info">{{ $user->roles->pluck('name')->implode(', ') ?: 'N/A' }}</span></td>
                        <td><span class="badge bg-label-{{ ($user->status ?? 'inactive') == 'active' ? 'success' : 'danger' }}">{{ ucfirst($user->status ?? 'inactive') }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4 text-muted">No users assigned</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
