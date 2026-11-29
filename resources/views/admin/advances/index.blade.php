@extends('admin.layouts.app')

@section('content')
@php
    $totalAdvances = method_exists($advances, 'total') ? $advances->total() : $advances->count();
    $pendingAdvances = $advances->where('status', 'pending')->count();
    $pageAdvanceSum = $advances->sum('amount');
    $pageBalanceSum = $advances->whereIn('status', ['approved', 'paid'])->sum('balance');
@endphp

<div class="container-fluid flex-grow-1 container-p-y fuel-outstanding-wrap">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm mb-3">
        <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-3">
        <i class="bx bx-x-circle me-1"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- Compact Hero Header --}}
    <div class="fuel-hero mb-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative fuel-hero-inner">
            <div class="d-flex align-items-center gap-3">
                <span class="fuel-hero-icon"><i class="bx bx-money"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Salary Advance Management</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Advances</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <a href="{{ route('admin.advances.create') }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-plus me-1"></i> Request Advance
                </a>
            </div>
        </div>
    </div>

    {{-- 4-Card KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Total Requests</div>
                        <div class="kpi-value">{{ $totalAdvances }}</div>
                        <div class="kpi-sub">Matching advance entries</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-list-check"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-amber">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Pending (This Page)</div>
                        <div class="kpi-value">{{ $pendingAdvances }}</div>
                        <div class="kpi-sub">Awaiting approval</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-time-five"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-featured">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Page Amount</div>
                        <div class="kpi-value">₹{{ number_format($pageAdvanceSum, 2) }}</div>
                        <div class="kpi-sub">Requested on current page</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-rupee"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Pending Balance</div>
                        <div class="kpi-value">₹{{ number_format($pageBalanceSum, 2) }}</div>
                        <div class="kpi-sub">Approved/paid balance</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-wallet"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="fuel-filter-card p-3 mb-3">
        <form method="GET" class="row g-2 align-items-end">
            @if(auth()->user()->isSuperAdmin())
            <div class="col-md-3">
                <label class="form-label">Company</label>
                <select name="company_id" class="form-select form-select-sm">
                    <option value="">All</option>
                    @foreach($companies as $c)
                        <option value="{{ $c->id }}" {{ request('company_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-erp-orange btn-sm flex-fill"><i class="bx bx-filter-alt me-1"></i> Filter</button>
                <a href="{{ route('admin.advances.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm flex-fill">Reset</a>
            </div>
        </form>
    </div>

    {{-- Advances Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>Salary Advance Requests</h6>
            <span class="badge bg-label-primary fw-semibold">{{ $totalAdvances }} Record{{ $totalAdvances === 1 ? '' : 's' }}</span>
        </div>
        <div class="table-responsive">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        @if(auth()->user()->isSuperAdmin() || auth()->user()->isCompanyAdmin())
                        <th class="text-center text-nowrap">Actions</th>
                        @endif
                        <th>Employee</th>
                        <th>Company</th>
                        <th class="text-end">Amount</th>
                        <th>Type</th>
                        <th class="text-end">Balance</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Approved By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($advances as $adv)
                    <tr>
                        @if(auth()->user()->isSuperAdmin() || auth()->user()->isCompanyAdmin())
                        <td class="text-center text-nowrap">
                            @if($adv->status === 'pending')
                                @if(auth()->user()->isCompanyAdmin() && $adv->user->company_id !== auth()->user()->company_id)
                                    <span class="text-muted small">-</span>
                                @else
                                <div class="d-inline-flex align-items-center gap-1">
                                    <form method="POST" action="{{ route('admin.advances.approve', $adv->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-tbl-action btn-tbl-pay" title="Approve"><i class="bx bx-check"></i></button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.advances.reject', $adv->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-tbl-action btn-tbl-del" title="Reject"><i class="bx bx-x"></i></button>
                                    </form>
                                </div>
                                @endif
                            @elseif($adv->status === 'approved')
                                <form method="POST" action="{{ route('admin.advances.mark-paid', $adv->id) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-erp-orange fastag-xs-btn" title="Mark Paid"><i class="bx bx-money me-1"></i>Mark Paid</button>
                                </form>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        @endif
                        <td>
                            <span class="fw-semibold text-dark">{{ $adv->user->full_name }}</span>
                            @if(auth()->user()->isSuperAdmin() || auth()->user()->isCompanyAdmin())
                            <small class="d-block text-muted">{{ $adv->user->roles->first()?->name ?? 'N/A' }}</small>
                            @endif
                        </td>
                        <td class="text-nowrap"><span class="badge bg-label-info">{{ $adv->user->company?->name ?? '-' }}</span></td>
                        <td class="text-end fw-bold text-dark text-nowrap">₹{{ number_format($adv->amount, 2) }}</td>
                        <td class="text-nowrap">
                            <span class="badge bg-label-secondary">
                                {{ $adv->deduction_type === 'monthly' ? 'Monthly' : 'Full' }}
                            </span>
                            @if($adv->deduction_type === 'monthly')
                                <br><small class="text-muted">₹{{ number_format($adv->monthly_deduction, 2) }}/mo</small>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            @if($adv->status === 'approved' || $adv->status === 'paid')
                                <span class="fw-bold {{ $adv->balance > 0 ? 'text-warning' : 'text-success' }}">₹{{ number_format($adv->balance, 2) }}</span>
                                @if($adv->is_cleared || $adv->status === 'paid')
                                    <br><span class="badge bg-label-success">Cleared</span>
                                @endif
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td><small class="text-muted">{{ Str::limit($adv->reason, 50) }}</small></td>
                        <td class="text-nowrap"><span class="adv-status status-{{ $adv->status }}">{{ ucfirst($adv->status) }}</span></td>
                        <td class="text-nowrap"><small class="text-muted">{{ $adv->approver?->full_name ?? '-' }}</small></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isSuperAdmin() || auth()->user()->isCompanyAdmin() ? 9 : 8 }}" class="text-center py-5 text-muted">
                            <i class="bx bx-money inv-empty-icon"></i>
                            No advance records found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($advances->hasPages())
        <div class="px-3 py-2 border-top bg-light d-flex justify-content-end">
            {{ $advances->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
