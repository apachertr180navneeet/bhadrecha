@extends('admin.layouts.app')

@section('content')
@php
    $totalLeaves = method_exists($leaves, 'total') ? $leaves->total() : $leaves->count();
    $pendingCount = $leaves->where('status', 'pending')->count();
    $approvedCount = $leaves->where('status', 'approved')->count();
    $rejectedCount = $leaves->where('status', 'rejected')->count();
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
                <span class="fuel-hero-icon"><i class="bx bx-calendar-minus"></i></span>
                <div>
                    <h4 class="fw-bold text-white mb-1 fuel-hero-title">Leave Management</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Leaves</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                @if(!auth()->user()->isSuperAdmin() && !auth()->user()->isCompanyAdmin())
                <a href="{{ route('admin.leaves.create') }}" class="btn btn-erp-orange btn-sm">
                    <i class="bx bx-plus me-1"></i> Apply Leave
                </a>
                @endif
            </div>
        </div>
    </div>

    {{-- 4-Card KPI Strip --}}
    <div class="row g-3 mb-3">
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-featured">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Total Applications</div>
                        <div class="kpi-value">{{ $totalLeaves }}</div>
                        <div class="kpi-sub">Matching leave requests</div>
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
                        <div class="kpi-value">{{ $pendingCount }}</div>
                        <div class="kpi-sub">Awaiting review</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-time-five"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-emerald">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Approved (This Page)</div>
                        <div class="kpi-value">{{ $approvedCount }}</div>
                        <div class="kpi-sub">Sanctioned leaves</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-check-circle"></i></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="erp-kpi-card kpi-danger">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="kpi-label">Rejected (This Page)</div>
                        <div class="kpi-value">{{ $rejectedCount }}</div>
                        <div class="kpi-sub">Declined requests</div>
                    </div>
                    <div class="kpi-icon"><i class="bx bx-x-circle"></i></div>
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
                    <option value="">All Companies</option>
                    @foreach($companies as $c)
                        <option value="{{ $c->id }}" {{ request('company_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">All</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Leave Type</label>
                <select name="leave_type" class="form-select form-select-sm">
                    <option value="">All</option>
                    <option value="sick" {{ request('leave_type') == 'sick' ? 'selected' : '' }}>Sick</option>
                    <option value="casual" {{ request('leave_type') == 'casual' ? 'selected' : '' }}>Casual</option>
                    <option value="annual" {{ request('leave_type') == 'annual' ? 'selected' : '' }}>Annual</option>
                    <option value="other" {{ request('leave_type') == 'other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-erp-orange btn-sm flex-fill"><i class="bx bx-filter-alt me-1"></i> Filter</button>
                <a href="{{ route('admin.leaves.index') }}" class="btn btn-outline-secondary erp-btn-cancel btn-sm flex-fill">Reset</a>
            </div>
        </form>
    </div>

    {{-- Leaves Table --}}
    <div class="fuel-table-card">
        <div class="px-3 py-2 border-bottom bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-table me-1 text-primary"></i>Leave Applications</h6>
            <span class="badge bg-label-primary fw-semibold">{{ $totalLeaves }} Record{{ $totalLeaves === 1 ? '' : 's' }}</span>
        </div>
        <div class="table-responsive">
            <table class="table fuel-table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-center text-nowrap">Actions</th>
                        <th>Employee</th>
                        <th>Company</th>
                        <th>Type</th>
                        <th>Duration</th>
                        <th class="text-center">Days</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Approved By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaves as $leave)
                    <tr>
                        <td class="text-center text-nowrap">
                            @if($leave->status === 'pending' && (auth()->user()->isSuperAdmin() || auth()->user()->isCompanyAdmin()))
                                @if(auth()->user()->isCompanyAdmin() && $leave->user->company_id !== auth()->user()->company_id)
                                    <span class="text-muted small">-</span>
                                @else
                                <div class="d-inline-flex align-items-center gap-1">
                                    <form method="POST" action="{{ route('admin.leaves.approve', $leave->id) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-tbl-action btn-tbl-pay" title="Approve"><i class="bx bx-check"></i></button>
                                    </form>
                                    <button type="button" class="btn btn-tbl-action btn-tbl-del" title="Reject" onclick="openRejectModal({{ $leave->id }})"><i class="bx bx-x"></i></button>
                                </div>
                                @endif
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td>
                            <span class="fw-semibold text-dark">{{ $leave->user->full_name }}</span>
                            <small class="d-block text-muted">{{ $leave->user->roles->first()?->name ?? 'N/A' }}</small>
                        </td>
                        <td class="text-nowrap"><span class="badge bg-label-info">{{ $leave->user->company?->name ?? '-' }}</span></td>
                        <td class="text-nowrap"><span class="badge bg-label-secondary">{{ ucfirst($leave->leave_type) }}</span></td>
                        <td class="text-nowrap">{{ $leave->start_date->format('d M') }} - {{ $leave->end_date->format('d M Y') }}</td>
                        <td class="text-center text-nowrap">
                            <span class="billing-lr-pill">{{ $leave->start_date->diffInDays($leave->end_date) + 1 }}d</span>
                        </td>
                        <td><small class="text-muted">{{ Str::limit($leave->reason, 40) }}</small></td>
                        <td class="text-nowrap">
                            <span class="leave-status status-{{ $leave->status }}">{{ ucfirst($leave->status) }}</span>
                        </td>
                        <td class="text-nowrap"><small class="text-muted">{{ $leave->approver?->full_name ?? '-' }}</small></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="bx bx-calendar-x inv-empty-icon"></i>
                            No leave records found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($leaves->hasPages())
        <div class="px-3 py-2 border-top bg-light d-flex justify-content-end">
            {{ $leaves->links() }}
        </div>
        @endif
    </div>
</div>

{{-- Reject Leave Modal --}}
<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0 erp-modal-content">
            <div class="modal-header erp-modal-header">
                <h5 class="modal-title fw-bold text-white erp-modal-title mb-0">
                    <i class="bx bx-x-circle erp-sort-icon me-2"></i>Reject Leave
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body erp-modal-body p-4">
                <form method="POST" action="" id="rejectForm">
                    @csrf
                    <p class="text-muted mb-3">Are you sure you want to reject this leave application?</p>
                    <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                        <button type="button" class="btn btn-outline-secondary erp-btn-cancel btn-sm" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger btn-sm"><i class="bx bx-x me-1"></i> Reject</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function openRejectModal(leaveId) {
    document.getElementById('rejectForm').action = '{{ route('admin.leaves.reject', '') }}/' + leaveId;
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}
</script>
@endsection
