@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-buildings"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">{{ $company->name }}</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.companies.index') }}">Companies</a></li>
                            <li class="breadcrumb-item active">Details</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.companies.index') }}" class="btn btn-erp-glass-back btn-sm">
                    <i class="bx bx-arrow-back me-1"></i> Back
                </a>
                <a href="{{ route('admin.companies.edit', $company->id) }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-edit-alt me-1"></i> Edit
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
                    <div class="kpi-value">{{ $branches->count() }}</div>
                    <div class="kpi-sub">Linked branch offices</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-git-branch"></i></div>
            </div>
        </div>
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
            <div class="erp-kpi-card {{ $company->status == 'active' ? 'kpi-emerald' : 'kpi-danger' }}">
                <div>
                    <div class="kpi-label">Status</div>
                    <div class="kpi-value">{{ ucfirst($company->status) }}</div>
                    <div class="kpi-sub">Created {{ $company->created_at->format('d M Y') }}</div>
                </div>
                <div class="kpi-icon"><i class="bx bx-check-shield"></i></div>
            </div>
        </div>
    </div>

    {{-- Company Information Panel --}}
    <div class="billing-panel-card mb-3">
        <div class="billing-panel-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0"><i class="bx bx-info-circle me-2"></i>Company Information</h5>
            <span class="badge bg-label-{{ $company->status == 'active' ? 'success' : 'danger' }}">{{ ucfirst($company->status) }}</span>
        </div>
        <div class="card-body p-3">
            <div class="billing-panel-box-white mb-0">
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Name</div>
                        <div class="fw-bold text-dark">{{ $company->name }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Email</div>
                        <div class="fw-semibold text-dark">{{ $company->email ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Phone</div>
                        <div class="fw-semibold text-dark">{{ $company->phone ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">GST Number</div>
                        <div class="fw-semibold text-dark font-monospace">{{ $company->gst_number ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">State</div>
                        <div class="fw-semibold text-dark">{{ $company->state ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted fw-semibold">Created At</div>
                        <div class="fw-semibold text-dark">{{ $company->created_at->format('d M Y, h:i A') }}</div>
                    </div>
                    <div class="col-12">
                        <div class="small text-muted fw-semibold">Address</div>
                        <div class="text-dark">{{ $company->address ?? 'N/A' }}</div>
                    </div>
                    @if($company->declaration)
                    <div class="col-md-6">
                        <div class="small text-muted fw-semibold">Declaration</div>
                        <div class="text-dark">{{ $company->declaration }}</div>
                    </div>
                    @endif
                    @if($company->disclaimer)
                    <div class="col-md-6">
                        <div class="small text-muted fw-semibold">Disclaimer</div>
                        <div class="text-dark">{{ $company->disclaimer }}</div>
                    </div>
                    @endif
                    @if($company->logo)
                    <div class="col-12 border-top pt-2">
                        <div class="small text-muted fw-semibold mb-1">Logo</div>
                        <img src="{{ Str::startsWith($company->logo, 'http') ? $company->logo : asset('uploads/' . $company->logo) }}" alt="Logo" class="img-thumbnail erp-logo-preview">
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Branches & Users Tables --}}
    <div class="row g-3">
        <div class="col-lg-6">
            <div class="fuel-table-card h-100">
                <div class="px-3 py-2 border-bottom bg-light d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-git-branch me-1 text-primary"></i>Branches</h6>
                    <a href="{{ route('admin.branches.create', ['company_id' => $company->id]) }}" class="btn btn-erp-orange btn-sm">
                        <i class="bx bx-plus me-1"></i> Add Branch
                    </a>
                </div>
                <div class="table-responsive text-nowrap">
                    <table class="table fuel-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>City</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($branches as $branch)
                            <tr>
                                <td class="fw-semibold text-dark">{{ $branch->name }}</td>
                                <td class="text-muted">{{ $branch->city ?? '-' }}</td>
                                <td><span class="badge bg-label-{{ $branch->status == 'active' ? 'success' : 'danger' }}">{{ ucfirst($branch->status) }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center py-4 text-muted">No branches found</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="fuel-table-card h-100">
                <div class="px-3 py-2 border-bottom bg-light d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-user me-1 text-primary"></i>Users</h6>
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
                                <th>Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                            <tr>
                                <td class="fw-semibold text-dark">{{ $user->full_name }}</td>
                                <td class="text-muted">{{ $user->email }}</td>
                                <td><span class="badge bg-label-info">{{ $user->roles->pluck('name')->implode(', ') ?: 'N/A' }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center py-4 text-muted">No users found</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
