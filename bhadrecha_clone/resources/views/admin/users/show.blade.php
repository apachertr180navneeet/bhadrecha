@extends('admin.layouts.app')

@section('content')
@php
    $fullName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
    $roleNames = $user->roles->pluck('name')->implode(', ');
    $accessibleCount = $user->relationLoaded('accessibleBranches') ? $user->accessibleBranches->count() : 0;
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-user"></i></span>
                <div>
                    <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                        <h4 class="fw-bold text-white mb-0 fuel-hero-title">{{ $fullName ?: 'User Details' }}</h4>
                        <span class="badge bg-label-{{ $user->status == 'active' ? 'success' : 'danger' }}">
                            {{ ucfirst($user->status) }}
                        </span>
                    </div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb fuel-breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Users</a></li>
                            <li class="breadcrumb-item active" aria-current="page">User Details</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.users.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i>Back to List
                </a>
                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-edit-alt me-1"></i>Edit User
                </a>
            </div>
        </div>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- KPI Summary Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Account Status</div>
                    <div class="kpi-value">{{ ucfirst($user->status) }}</div>
                    <div class="kpi-sub">{{ $user->email }}</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-check-shield"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Assigned Roles</div>
                    <div class="kpi-value">{{ $user->roles->count() }}</div>
                    <div class="kpi-sub">{{ $roleNames ?: 'No role assigned' }}</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-shield-quarter"></i></span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="erp-kpi-card">
                <div>
                    <div class="kpi-label">Accessible Branches</div>
                    <div class="kpi-value">{{ $accessibleCount }}</div>
                    <div class="kpi-sub">Primary: {{ $user->branch->name ?? 'N/A' }}</div>
                </div>
                <span class="kpi-icon"><i class="bx bx-git-branch"></i></span>
            </div>
        </div>
    </div>

    {{-- Details Panel --}}
    <div class="card billing-panel-card border-0 mb-3">
        <div class="card-body p-3 p-md-4">
            <div class="row g-3">
                <div class="col-12 col-lg-6">
                    <div class="billing-panel-box-white h-100">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i class="bx bx-id-card text-primary"></i>
                            <h6 class="mb-0 fw-semibold">Account &amp; Access</h6>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm table-borderless mb-0">
                                <tbody>
                                    <tr>
                                        <th class="text-muted fw-medium ps-0" width="160">Full Name</th>
                                        <td class="fw-semibold text-dark">{{ $fullName ?: 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-medium ps-0">Email</th>
                                        <td>{{ $user->email }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-medium ps-0">Phone</th>
                                        <td>{{ $user->phone ?: 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-medium ps-0">Company</th>
                                        <td>{{ $user->company->name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-medium ps-0">Primary Branch</th>
                                        <td>{{ $user->branch->name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-medium ps-0">Accessible Branches</th>
                                        <td>
                                            @if($user->relationLoaded('accessibleBranches') && $user->accessibleBranches->count() > 0)
                                                <div class="d-flex flex-wrap gap-1">
                                                    @foreach($user->accessibleBranches as $b)
                                                        <span class="badge bg-label-info">{{ $b->name }}</span>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="text-muted">None (Primary only)</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-medium ps-0">Role(s)</th>
                                        <td>
                                            @if($user->roles->count() > 0)
                                                <div class="d-flex flex-wrap gap-1">
                                                    @foreach($user->roles as $role)
                                                        <span class="badge bg-label-primary">{{ $role->name }}</span>
                                                    @endforeach
                                                </div>
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-medium ps-0">Status</th>
                                        <td>
                                            <span class="badge bg-label-{{ $user->status == 'active' ? 'success' : 'danger' }}">
                                                {{ ucfirst($user->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-6">
                    <div class="billing-panel-box h-100">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i class="bx bx-map-pin text-primary"></i>
                            <h6 class="mb-0 fw-semibold">Location &amp; Timeline</h6>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm table-borderless mb-0">
                                <tbody>
                                    <tr>
                                        <th class="text-muted fw-medium ps-0" width="150">Address</th>
                                        <td>{{ $user->address ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-medium ps-0">City</th>
                                        <td>{{ $user->city ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-medium ps-0">State</th>
                                        <td>{{ $user->state ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-medium ps-0">Country</th>
                                        <td>{{ $user->country ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fw-medium ps-0">Created At</th>
                                        <td class="text-muted">{{ $user->created_at->format('d M Y, h:i A') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
