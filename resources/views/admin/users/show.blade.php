@extends('admin.layouts.app')

@section('content')
@php
    $fullName = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
    $initials = strtoupper(
        substr($user->first_name ?? '', 0, 1) . substr($user->last_name ?? '', 0, 1)
    ) ?: 'U';
    $roleNames = $user->roles->pluck('name')->implode(', ');
    $accessibleCount = $user->relationLoaded('accessibleBranches') ? $user->accessibleBranches->count() : 0;
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon fw-bold">{{ $initials }}</span>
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
                            <li class="breadcrumb-item active" aria-current="page">{{ $fullName ?: 'User Details' }}</li>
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
            <i class="bx bx-error-circle me-1"></i>{{ session('error') }}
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
                    <div class="kpi-sub">Member since {{ $user->created_at->format('M Y') }}</div>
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

    {{-- Main Profile & Access Layout --}}
    <div class="row g-3">

        {{-- Left Column: Profile & Contact Card --}}
        <div class="col-12 col-lg-5">
            <div class="card billing-panel-card border-0 h-100">
                <div class="card-body p-3 p-md-4">

                    {{-- Profile Identity Box --}}
                    <div class="billing-panel-box-white text-center mb-3">
                        <div class="d-inline-flex align-items-center justify-content-center mb-2">
                            <span class="inv-empty-icon fw-bold fs-4">{{ $initials }}</span>
                        </div>
                        <h5 class="fw-bold text-dark mb-1">{{ $fullName ?: 'N/A' }}</h5>
                        <div class="d-flex justify-content-center flex-wrap gap-1 mb-3">
                            @forelse($user->roles as $role)
                                <span class="badge bg-label-primary">{{ $role->name }}</span>
                            @empty
                                <span class="badge bg-label-secondary">No Role</span>
                            @endforelse
                            <span class="badge bg-label-{{ $user->status == 'active' ? 'success' : 'danger' }}">
                                {{ ucfirst($user->status) }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-center flex-wrap gap-2">
                            @if($user->email)
                                <a href="mailto:{{ $user->email }}" class="btn btn-outline-primary btn-sm">
                                    <i class="bx bx-envelope me-1"></i>Email
                                </a>
                            @endif
                            @if($user->phone)
                                <a href="tel:{{ $user->phone }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="bx bx-phone me-1"></i>Call
                                </a>
                            @endif
                        </div>
                    </div>

                    {{-- Contact & Organization Info --}}
                    <div class="billing-panel-box">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i class="bx bx-id-card text-primary"></i>
                            <h6 class="mb-0 fw-semibold">Contact &amp; Organization</h6>
                        </div>

                        <div class="d-flex align-items-start gap-2 pb-2 mb-2 border-bottom">
                            <i class="bx bx-envelope text-muted mt-1"></i>
                            <div>
                                <div class="small text-muted">Email Address</div>
                                <div class="fw-medium text-dark text-break">{{ $user->email ?: 'N/A' }}</div>
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-2 pb-2 mb-2 border-bottom">
                            <i class="bx bx-phone text-muted mt-1"></i>
                            <div>
                                <div class="small text-muted">Phone Number</div>
                                <div class="fw-medium text-dark">{{ $user->phone ?: 'N/A' }}</div>
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-2 pb-2 mb-2 border-bottom">
                            <i class="bx bx-buildings text-muted mt-1"></i>
                            <div>
                                <div class="small text-muted">Company</div>
                                <div class="fw-medium text-dark">{{ $user->company->name ?? 'N/A' }}</div>
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-2">
                            <i class="bx bx-calendar text-muted mt-1"></i>
                            <div>
                                <div class="small text-muted">Created At</div>
                                <div class="fw-medium text-dark">{{ $user->created_at->format('d M Y, h:i A') }}</div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Right Column: Access Scope & Location --}}
        <div class="col-12 col-lg-7">

            {{-- Role & Branch Access Card --}}
            <div class="card billing-panel-card border-0 mb-3">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i class="bx bx-shield-quarter text-primary"></i>
                        <h6 class="mb-0 fw-semibold">Role &amp; Branch Access</h6>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <div class="billing-panel-box-white h-100">
                                <div class="small text-muted text-uppercase fw-semibold mb-1">Primary Branch</div>
                                <div class="fw-semibold text-dark d-flex align-items-center gap-1">
                                    <i class="bx bx-map-pin text-primary"></i>
                                    <span>{{ $user->branch->name ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="billing-panel-box-white h-100">
                                <div class="small text-muted text-uppercase fw-semibold mb-1">Assigned Role(s)</div>
                                @if($user->roles->count() > 0)
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach($user->roles as $role)
                                            <span class="badge bg-label-primary">
                                                <i class="bx bx-key me-1"></i>{{ $role->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-muted small">No role assigned</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="billing-panel-box">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <div class="small text-muted text-uppercase fw-semibold">Accessible Branches</div>
                            <span class="badge bg-label-info">{{ $accessibleCount }} Branches</span>
                        </div>
                        @if($user->relationLoaded('accessibleBranches') && $user->accessibleBranches->count() > 0)
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($user->accessibleBranches as $b)
                                    <span class="badge bg-white text-dark border fw-medium px-2 py-1">
                                        <i class="bx bx-git-branch text-primary me-1"></i>{{ $b->name }}
                                    </span>
                                @endforeach
                            </div>
                        @else
                            <div class="text-muted small">None (Primary branch access only)</div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Address & Location Card --}}
            <div class="card billing-panel-card border-0">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i class="bx bx-map text-primary"></i>
                        <h6 class="mb-0 fw-semibold">Address &amp; Location</h6>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-12 col-sm-4">
                            <div class="billing-panel-box-white h-100">
                                <div class="small text-muted text-uppercase fw-semibold mb-1">City</div>
                                <div class="fw-semibold text-dark">{{ $user->city ?? 'N/A' }}</div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-4">
                            <div class="billing-panel-box-white h-100">
                                <div class="small text-muted text-uppercase fw-semibold mb-1">State</div>
                                <div class="fw-semibold text-dark">{{ $user->state ?? 'N/A' }}</div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-4">
                            <div class="billing-panel-box-white h-100">
                                <div class="small text-muted text-uppercase fw-semibold mb-1">Country</div>
                                <div class="fw-semibold text-dark">{{ $user->country ?? 'N/A' }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="billing-panel-box">
                        <div class="small text-muted text-uppercase fw-semibold mb-1">Street Address</div>
                        <div class="fw-medium text-dark">{{ $user->address ?? 'N/A' }}</div>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
